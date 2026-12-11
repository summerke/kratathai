<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Session\Session;

/**
 * Remembers which orders were placed in this browser session, so they can be added to the guest's
 * account when they log in or register afterwards.
 */
class GuestOrders
{
    private const string SESSION_KEY = 'orders.placed';

    public function __construct(private readonly Session $session) {}

    public function remember(Order $order): void
    {
        $this->session->put(self::SESSION_KEY, array_values(array_unique([...$this->ulids(), $order->ulid])));
    }

    /**
     * @return list<string>
     */
    public function ulids(): array
    {
        return $this->session->get(self::SESSION_KEY, []);
    }

    /**
     * Email address of the most recent order placed in this session, or null.
     */
    public function latestEmail(): ?string
    {
        if ($this->ulids() === []) {
            return null;
        }

        return Order::query()->whereIn('ulid', $this->ulids())->latest('id')->value('customer_email');
    }

    public function claimFor(User $user): int
    {
        $claimed = $user->claimOrders($this->ulids());
        $this->session->forget(self::SESSION_KEY);

        return $claimed;
    }
}
