<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;

/**
 * is_admin is not fillable on purpose: only `shop:create-admin` (or code that sets it explicitly) makes an admin.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, OAuthenticatable
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_admin;
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * @return BelongsToMany<Dish, $this>
     */
    public function favoriteDishes(): BelongsToMany
    {
        return $this->belongsToMany(Dish::class, 'favorite_dishes')->withPivot('created_at');
    }

    /**
     * Guests place orders without an account; the orders they placed in this browser session become theirs
     * when they log in or register. The session is the proof they placed them, not the email address.
     *
     * @param  list<string>  $orderUlids
     */
    public function claimOrders(array $orderUlids): int
    {
        if ($orderUlids === []) {
            return 0;
        }

        return Order::query()->whereIn('ulid', $orderUlids)->whereNull('user_id')->update(['user_id' => $this->id]);
    }
}
