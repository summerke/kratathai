<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\ShopException;
use App\Mail\OrderOutForDelivery;
use App\Mail\OrderReadyForPickup;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

/**
 * Status changes the restaurant makes after payment, shared by the kitchen screen, the admin and the MCP tools.
 */
class OrderFulfilment
{
    public function __construct(private readonly MolliePaymentService $mollie) {}

    /**
     * Moves a paid order one step: paid → in the kitchen → ready / out for delivery → completed.
     *
     * @throws ShopException
     */
    public function advance(Order $order, bool $notifyCustomer = true): OrderStatus
    {
        $this->guardPaid($order);

        $next = $order->status->next($order->fulfilment_type)
            ?? throw new ShopException(__('Order :number cannot move on from ":status".', ['number' => $order->number, 'status' => $order->status->getLabel()]));

        $this->moveTo($order, $next, $notifyCustomer);

        return $next;
    }

    /**
     * Sets a later status directly, e.g. from the admin or MCP. Going back is not possible.
     *
     * @throws ShopException
     */
    public function moveTo(Order $order, OrderStatus $status, bool $notifyCustomer = true): void
    {
        $this->guardPaid($order);

        $flow = OrderStatus::open();
        $flow[] = OrderStatus::Completed;
        $current = array_search($order->status, $flow, true);
        $target = array_search($status, $flow, true);
        $wrongType = ($status === OrderStatus::ReadyForPickup && $order->isDelivery()) || ($status === OrderStatus::OutForDelivery && ! $order->isDelivery());

        if ($current === false || $target === false || $target <= $current || $wrongType) {
            throw new ShopException(__('Order :number cannot go from ":from" to ":to".', ['number' => $order->number, 'from' => $order->status->getLabel(), 'to' => $status->getLabel()]));
        }

        $order->update([
            'status' => $status,
            'completed_at' => $status === OrderStatus::Completed ? now() : $order->completed_at,
            // Handed over means paid in cash or by card at the counter or the door.
            ...($status === OrderStatus::Completed && $order->isToBePaidOnHandover() ? ['payment_status' => PaymentStatus::Paid, 'paid_at' => now()] : []),
        ]);

        if (! $notifyCustomer) {
            return;
        }

        match ($status) {
            OrderStatus::ReadyForPickup => Mail::to($order->customer_email)->queue(new OrderReadyForPickup($order)),
            OrderStatus::OutForDelivery => Mail::to($order->customer_email)->queue(new OrderOutForDelivery($order)),
            default => null,
        };
    }

    /**
     * Cancels the order, which gives its slot place back. A paid order is refunded through Mollie when asked.
     */
    public function cancel(Order $order, bool $refund = false): void
    {
        if ($refund && $order->isPaid() && $order->mollie_payment_id) {
            $this->mollie->refund($order);
            $order->payment_status = PaymentStatus::Refunded;
        }

        $order->status = OrderStatus::Cancelled;
        $order->save();
    }

    /**
     * @throws ShopException
     */
    private function guardPaid(Order $order): void
    {
        if (! $order->isConfirmed()) {
            throw new ShopException(__('Order :number has not been paid yet.', ['number' => $order->number]));
        }
    }
}
