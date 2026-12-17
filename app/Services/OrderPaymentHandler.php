<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\NewOrderReceived;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Applies a payment status reported by the payment provider to an order. Safe to call more than once.
 *
 * A failed, expired or canceled payment cancels the order, which gives its slot place back.
 * A payment that still succeeds after its hold ran out is accepted: the guest paid, so the kitchen makes it,
 * even when the slot has filled up meanwhile.
 */
class OrderPaymentHandler
{
    public function __construct(private readonly ShopSettings $settings) {}

    public function apply(Order $order, PaymentStatus $status): void
    {
        $becamePaid = DB::transaction(function () use ($order, $status): bool {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);
            $wasPaid = $order->isPaid();

            if (($wasPaid && $status->isFinalFailure()) || ($order->payment_status === PaymentStatus::Refunded && $status === PaymentStatus::Paid)) {
                return false;
            }

            $order->payment_status = $status;

            if ($status === PaymentStatus::Paid && ! $wasPaid) {
                $order->paid_at = now();
                $order->status = OrderStatus::Paid;
            }

            if (($status->isFinalFailure() && $order->status === OrderStatus::Pending) || $status === PaymentStatus::Refunded) {
                $order->status = OrderStatus::Cancelled;
            }

            $order->save();

            return $status === PaymentStatus::Paid && ! $wasPaid;
        });

        $order->refresh();

        if ($becamePaid) {
            $this->notifyPlaced($order);
        }
    }

    /**
     * Confirmation to the guest and a notice to the restaurant, once an order is paid or placed to pay on pickup.
     */
    public function notifyPlaced(Order $order): void
    {
        Mail::to($order->customer_email)->queue(new OrderConfirmation($order));

        if ($adminEmail = $this->settings->orderNotificationEmail()) {
            Mail::to($adminEmail)->queue(new NewOrderReceived($order));
        }
    }
}
