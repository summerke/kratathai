#!/usr/bin/env bash
#
# Deploys the committed HEAD to the server: tests, builds assets, uploads, migrates and checks the site.
#
#   ./deploy.sh               run tests, then deploy
#   ./deploy.sh --skip-tests  deploy without running the tests first
#
# Override the defaults with environment variables, e.g. DEPLOY_HOST=root@1.2.3.4 ./deploy.sh
# The server needs once: the site user, the folder with a .env, nginx + certificate, a database,
# `php artisan passport:keys`, `php artisan storage:link`, a cron for schedule:run and a queue worker.
# After each deploy the code belongs to root; the site user can only write in storage and bootstrap/cache.
set -euo pipefail

DEPLOY_HOST="${DEPLOY_HOST:-root@195.201.221.44}"
DEPLOY_KEY="${DEPLOY_KEY:-$HOME/.ssh/claude_server}"
DEPLOY_PATH="${DEPLOY_PATH:-/var/www/kratathai.robinwelten.nl}"
DEPLOY_USER="${DEPLOY_USER:-kratathai}"
DEPLOY_PHP="${DEPLOY_PHP:-php8.5}"
DEPLOY_URL="${DEPLOY_URL:-https://kratathai.robinwelten.nl}"

cd "$(dirname "$0")"

step() { printf '\n\033[1;32m==> %s\033[0m\n' "$1"; }
fail() { printf '\n\033[1;31m%s\033[0m\n' "$1" >&2; exit 1; }
ssh_server() { ssh -o BatchMode=yes -o IdentitiesOnly=yes -i "$DEPLOY_KEY" "$DEPLOY_HOST" "$@"; }

step "Checking"
[[ -z "$(git status --porcelain)" ]] || fail "There are uncommitted changes. Commit or stash them first."
COMMIT="$(git rev-parse --short HEAD)"
echo "Commit $COMMIT to $DEPLOY_HOST:$DEPLOY_PATH"

if [[ "${1:-}" != "--skip-tests" ]]; then
    step "Tests"
    php artisan test --compact
fi

step "Building assets"
npm run build >/dev/null

PACKAGE="$(mktemp -t kratathai-release).tar"
trap 'rm -f "$PACKAGE"' EXIT
COPYFILE_DISABLE=1 git archive --format=tar -o "$PACKAGE" HEAD
COPYFILE_DISABLE=1 tar -rf "$PACKAGE" public/build

step "Uploading"
REMOTE_PACKAGE="/tmp/kratathai-$COMMIT-$$.tar"
ssh_server "umask 077 && cat > '$REMOTE_PACKAGE'" < "$PACKAGE"

step "Installing"
ssh_server "DEPLOY_PATH='$DEPLOY_PATH' DEPLOY_USER='$DEPLOY_USER' DEPLOY_PHP='$DEPLOY_PHP' COMMIT='$COMMIT' PACKAGE='$REMOTE_PACKAGE' bash -s" <<'REMOTE'
set -euo pipefail
RELEASE="$(mktemp -d /tmp/kratathai-release.XXXX)"
ARTISAN="sudo -u $DEPLOY_USER -H $DEPLOY_PHP artisan"

# PHP runs as the site user, so that user may only write in storage and bootstrap/cache: if PHP is ever
# compromised, it can not change the code. The code belongs to root and is only readable for everyone else;
# .env is readable for the site user, not writable.
lock_code() {
    chown -R root:root "$DEPLOY_PATH"
    chmod -R u=rwX,go=rX "$DEPLOY_PATH"
    chown -R "$DEPLOY_USER:$DEPLOY_USER" "$DEPLOY_PATH/storage" "$DEPLOY_PATH/bootstrap/cache"
    # Logs and compiled views are for the site user only; storage/app/public stays readable for nginx.
    chmod -R o-rwx "$DEPLOY_PATH/storage/logs" "$DEPLOY_PATH/storage/framework"
    [[ -f "$DEPLOY_PATH/.env" ]] && chown "root:$DEPLOY_USER" "$DEPLOY_PATH/.env" && chmod 640 "$DEPLOY_PATH/.env"
    # Passport refuses keys that others can read, the public key included.
    for key in "$DEPLOY_PATH"/storage/oauth-*.key; do
        [[ -f "$key" ]] && chmod 600 "$key"
    done
    return 0
}

cleanup() {
    rm -rf "$RELEASE" "$PACKAGE"
    # Never leave the code writable for PHP, nor the site in maintenance mode, when a step fails.
    lock_code || true
    cd "$DEPLOY_PATH" && $ARTISAN up >/dev/null 2>&1 || true
}
trap cleanup EXIT

tar -xf "$PACKAGE" -C "$RELEASE" 2>/dev/null

cd "$DEPLOY_PATH"
# The first deploy finds an empty folder: nothing to put in maintenance mode yet.
if [[ -f artisan ]]; then
    $ARTISAN down --retry=5 >/dev/null
fi

# -rlt instead of -a: never copy the permissions of the temporary folder onto the site folder.
# public/css, js and fonts only hold assets that filament:assets publishes on the server.
rsync -rlt --delete \
    --exclude=/.env --exclude=/storage --exclude=/vendor \
    --exclude=/public/css --exclude=/public/js --exclude=/public/fonts --exclude=/public/storage \
    "$RELEASE"/ "$DEPLOY_PATH"/
rsync -rlt --ignore-existing "$RELEASE"/storage/ "$DEPLOY_PATH"/storage/

# Installing writes vendor and public/css, js and fonts, which composer and artisan do as the site user,
# while the site is in maintenance mode. Locked again right after.
chown -R "$DEPLOY_USER:$DEPLOY_USER" "$DEPLOY_PATH"
sudo -u "$DEPLOY_USER" -H COMPOSER_HOME="/var/lib/$DEPLOY_USER/.composer" composer install --no-dev --optimize-autoloader --no-interaction --quiet
$ARTISAN migrate --force --no-interaction
$ARTISAN filament:assets >/dev/null
$ARTISAN optimize >/dev/null
$ARTISAN queue:restart >/dev/null
echo "$COMMIT" | sudo -u "$DEPLOY_USER" tee storage/app/release >/dev/null
lock_code
$ARTISAN up
systemctl reload "$DEPLOY_PHP-fpm"
REMOTE

step "Checking the site"
for path in / /admin/login /up /.well-known/oauth-authorization-server; do
    code="$(curl -s -o /dev/null -w '%{http_code}' "$DEPLOY_URL$path")"
    printf '  %-24s %s\n' "$path" "$code"
    [[ "$code" == 200 || "$code" == 302 ]] || fail "$path returned $code"
done

step "Done: $COMMIT is live on $DEPLOY_URL"
