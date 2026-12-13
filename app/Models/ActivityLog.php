<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One line in the log of an order or reservation: what happened, when, and who did it.
 * actor_type is "guest", "admin", "email" (the button in the restaurant's mail) or "system" (payments, timers).
 */
#[Fillable(['subject_type', 'subject_id', 'event', 'description', 'actor_type', 'user_id', 'actor_name'])]
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Who did it, as the restaurant reads it, e.g. "Beheer · Johan" or "Gast · Sam Jansen".
     */
    public function actorLabel(): string
    {
        $type = match ($this->actor_type) {
            'admin' => __('Admin'),
            'guest' => __('Guest'),
            'email' => __('Restaurant (via email)'),
            default => __('System'),
        };

        return filled($this->actor_name) ? "{$type} · {$this->actor_name}" : $type;
    }
}
