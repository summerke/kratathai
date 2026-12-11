<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // OAuth for the MCP server: consent screen from laravel/mcp, short-lived access tokens.
        Passport::authorizationView(fn (array $parameters) => response()->view('mcp::authorize', $parameters));
        Passport::tokensExpireIn(now()->addHours(8));
        Passport::refreshTokensExpireIn(now()->addDays(30));

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
