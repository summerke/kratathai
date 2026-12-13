<?php

namespace App\Observers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\ActivityLogger;

/**
 * Logs every order and each change of its status or payment, with who made it.
 */
class OrderObserver
{
    public function __construct(private readonly ActivityLogger $log) {}

    public function created(Order $order): void
    {
        $this->log->record($order, 'placed', __('Order placed: :type, :slot, :method', [
            'type' => mb_strtolower($order->fulfilment_type->getLabel()),
            'slot' => $order->slotLabel(),
            'method' => mb_strtolower($order->paymentMethodLabel()),
        ]), $order->customer_name);
    }

    public function updated(Order $order): void
    {
        $changes = [];

        if ($order->wasChanged('status')) {
            $from = $order->getOriginal('status');
            $changes[] = __('Status: :from → :to', ['from' => $from instanceof OrderStatus ? $from->getLabel() : '—', 'to' => $order->status->getLabel()]);
        }

        if ($order->wasChanged('payment_status')) {
            $from = $order->getOriginal('payment_status');
            $changes[] = __('Payment: :from → :to', ['from' => $from instanceof PaymentStatus ? $from->getLabel() : '—', 'to' => $order->payment_status->getLabel()]);
        }

        if ($order->wasChanged('cancellation_reason') && filled($order->cancellation_reason)) {
            $changes[] = __('Reason: :reason', ['reason' => $order->cancellation_reason]);
        }

        if ($changes !== []) {
            $this->log->record($order, $order->wasChanged('status') ? 'status' : 'payment', implode(' · ', $changes), $order->customer_name);
        }
    }
}
