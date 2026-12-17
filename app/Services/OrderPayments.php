<?php

namespace App\Services;

use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Models\Order;

/**
 * New payments go to the provider chosen in the settings. An existing payment stays with the provider that
 * created it, so switching never breaks payments that are still open or need a refund.
 */
class OrderPayments
{
    public function __construct(
        private readonly MolliePaymentService $mollie,
        private readonly PayNlPaymentService $payNl,
        private readonly ShopSettings $settings,
    ) {}

    public function createPayment(Order $order): string
    {
        return match ($this->settings->paymentProvider()) {
            PaymentProvider::Mollie => $this->mollie->createPayment($order),
            PaymentProvider::PayNl => $this->payNl->createPayment($order),
        };
    }

    public function fetchStatus(Order $order): ?PaymentStatus
    {
        return match ($order->paymentProvider()) {
            PaymentProvider::Mollie => PaymentStatus::tryFrom($this->mollie->fetchStatus($order->mollie_payment_id)),
            PaymentProvider::PayNl => $this->payNl->fetchStatus($order->paynl_order_id),
            null => null,
        };
    }

    public function refund(Order $order): void
    {
        match ($order->paymentProvider()) {
            PaymentProvider::Mollie => $this->mollie->refund($order),
            PaymentProvider::PayNl => $this->payNl->refund($order),
            null => null,
        };
    }
}
