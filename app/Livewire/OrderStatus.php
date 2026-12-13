<?php

namespace App\Livewire;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\Cart;
use App\Services\GuestOrders;
use App\Services\MolliePaymentService;
use App\Services\OrderPaymentHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Throwable;

/**
 * Where Mollie sends the guest back to, with the live order status. Also syncs the payment status itself,
 * because the webhook can arrive later than the guest (and never arrives on a local .test domain).
 */
class OrderStatus extends Component
{
    public Order $order;

    /**
     * Whether this visitor may see the order; decided once, on the page request that carries the signature.
     */
    #[Locked]
    public bool $isAllowed = false;

    public function mount(Order $order, GuestOrders $guestOrders): void
    {
        $this->order = $order;
        $this->isAllowed = $this->mayView($order, $guestOrders);

        if ($this->isAllowed) {
            $this->refreshStatus();
        }
    }

    /**
     * Through the signed link from the mail (until a day after the slot), as the guest who placed it in this browser,
     * as its account holder, or as an admin.
     */
    private function mayView(Order $order, GuestOrders $guestOrders): bool
    {
        $user = Auth::user();

        return request()->hasValidSignature()
            || in_array($order->ulid, $guestOrders->ulids(), true)
            || ($user instanceof User && ($order->user_id === $user->id || $user->is_admin));
    }

    public function refreshStatus(): void
    {
        if (! $this->isAllowed) {
            return;
        }

        $this->order->refresh();

        if ($this->order->payment_status === PaymentStatus::Open && $this->order->mollie_payment_id) {
            try {
                $status = PaymentStatus::tryFrom(app(MolliePaymentService::class)->fetchStatus($this->order->mollie_payment_id));

                if ($status !== null && $status !== PaymentStatus::Open) {
                    app(ActivityLogger::class)->actingAs('system', 'Mollie', fn () => app(OrderPaymentHandler::class)->apply($this->order, $status));
                }
            } catch (Throwable $exception) {
                Log::warning('Could not fetch the Mollie status', ['order' => $this->order->number, 'exception' => $exception]);
            }

            $this->order->refresh();
        }

        if ($this->order->isConfirmed() && session('checkout.pending_order') === $this->order->ulid) {
            app(Cart::class)->clear();
            session()->forget('checkout.pending_order');
            $this->dispatch('cart-updated');
        }
    }

    public function render(): View
    {
        if (! $this->isAllowed) {
            return view('livewire.order-link-expired')->title(__('Link expired'));
        }

        return view('livewire.order-status', [
            'items' => $this->order->items()->get(),
        ])->title(__('Order :number', ['number' => $this->order->number]));
    }
}
