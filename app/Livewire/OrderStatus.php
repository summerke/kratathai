<?php

namespace App\Livewire;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Cart;
use App\Services\MolliePaymentService;
use App\Services\OrderPaymentHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Throwable;

/**
 * Where Mollie sends the guest back to, with the live order status. Also syncs the payment status itself,
 * because the webhook can arrive later than the guest (and never arrives on a local .test domain).
 */
class OrderStatus extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order = $order;
        $this->refreshStatus();
    }

    public function refreshStatus(): void
    {
        $this->order->refresh();

        if ($this->order->payment_status === PaymentStatus::Open && $this->order->mollie_payment_id) {
            try {
                $status = PaymentStatus::tryFrom(app(MolliePaymentService::class)->fetchStatus($this->order->mollie_payment_id));

                if ($status !== null && $status !== PaymentStatus::Open) {
                    app(OrderPaymentHandler::class)->apply($this->order, $status);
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
        return view('livewire.order-status', [
            'items' => $this->order->items()->get(),
        ])->title(__('Order :number', ['number' => $this->order->number]));
    }
}
