<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Closure;
use Illuminate\Container\Attributes\Singleton;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Writes the log of orders and reservations. Who did it follows from the request: a logged-in admin, otherwise
 * the guest, and on the console the system. Code that acts for someone else (the Mollie webhook, the button in
 * the restaurant's mail) says so with actingAs().
 */
#[Singleton]
class ActivityLogger
{
    /**
     * @var array{type: string, name: ?string}|null
     */
    private ?array $actor = null;

    /**
     * @template TResult
     *
     * @param  Closure(): TResult  $callback
     * @return TResult
     */
    public function actingAs(string $type, ?string $name, Closure $callback): mixed
    {
        $previous = $this->actor;
        $this->actor = ['type' => $type, 'name' => $name];

        try {
            return $callback();
        } finally {
            $this->actor = $previous;
        }
    }

    /**
     * @param  string|null  $guestName  The name of the guest the record belongs to, used when a guest acts.
     */
    public function record(Model $subject, string $event, string $description, ?string $guestName = null): void
    {
        $user = Auth::user();

        [$type, $name, $userId] = match (true) {
            $this->actor !== null => [$this->actor['type'], $this->actor['name'], null],
            $user instanceof User && $user->is_admin => ['admin', $user->name, $user->id],
            app()->runningInConsole() && ! app()->runningUnitTests() => ['system', null, null],
            default => ['guest', $guestName, $user?->id],
        };

        ActivityLog::create([
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'event' => $event,
            'description' => mb_substr($description, 0, 500),
            'actor_type' => $type,
            'user_id' => $userId,
            'actor_name' => $name,
        ]);
    }
}
