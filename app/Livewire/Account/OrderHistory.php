<?php

namespace App\Livewire\Account;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * The guest's own orders: the ones still on their way on top, with live status, then the history.
 */
class OrderHistory extends Component
{
    use WithPagination;

    public function render(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $placed = $user->orders()->where(fn ($query) => $query->whereIn('payment_status', PaymentStatus::confirmed())->orWhere('payment_status', PaymentStatus::Refunded));

        return view('livewire.account.order-history', [
            'activeOrders' => (clone $placed)->with('items')->whereIn('status', OrderStatus::open())->orderBy('slot_date')->orderBy('slot_time')->get(),
            'pastOrders' => (clone $placed)->with('items')->whereNotIn('status', OrderStatus::open())->latest('slot_date')->latest('slot_time')->paginate(10),
            'favoriteCount' => $user->favoriteDishes()->count(),
        ])->title(__('My orders'));
    }

    /**
     * Shown as "Saturday 13 December, 18:30 · Pickup".
     */
    public function label(Order $order): string
    {
        return $order->slotLabel().' · '.$order->fulfilment_type->getLabel();
    }
}
