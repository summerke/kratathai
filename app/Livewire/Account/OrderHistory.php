<?php

namespace App\Livewire\Account;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\ShopSettings;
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

    public function render(ShopSettings $settings): View
    {
        /** @var User $user */
        $user = Auth::user();
        $placed = $user->orders()->where(fn ($query) => $query->whereIn('payment_status', PaymentStatus::confirmed())->orWhere('payment_status', PaymentStatus::Refunded));
        $showsStatus = $settings->showsOrderStatus();

        // Without statuses the kitchen may never complete an order, so the slot date decides what is still to come.
        $isActive = fn ($query) => $showsStatus
            ? $query->whereIn('status', OrderStatus::open())
            : $query->whereIn('status', OrderStatus::open())->whereDate('slot_date', '>=', today());

        return view('livewire.account.order-history', [
            'showsStatus' => $showsStatus,
            'activeOrders' => (clone $placed)->with('items')->where($isActive)->orderBy('slot_date')->orderBy('slot_time')->get(),
            'pastOrders' => (clone $placed)->with('items')->whereNot($isActive)->latest('slot_date')->latest('slot_time')->paginate(10),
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
