<?php

namespace App\Services;

use App\Models\Order;
use App\Support\Money;
use Mollie\Api\MollieApiClient;
use Mollie\Laravel\Facades\Mollie;

class MolliePaymentService
{
    /**
     * Creates a Mollie payment for the order and returns the checkout URL.
     */
    public function createPayment(Order $order): string
    {
        $payment = $this->client()->payments->create([
            'amount' => [
                'currency' => 'EUR',
                'value' => Money::toDecimalString($order->total),
            ],
            'description' => __('Order :number', ['number' => $order->number]).' – '.app(ShopSettings::class)->shopName(),
            'redirectUrl' => route('orders.show', $order),
            'webhookUrl' => $this->webhookUrl(),
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->number,
            ],
        ]);

        $order->update(['mollie_payment_id' => $payment->id]);

        return $payment->getCheckoutUrl();
    }

    /**
     * Current Mollie status, e.g. "paid", "open", "failed", "expired" or "canceled".
     */
    public function fetchStatus(string $paymentId): string
    {
        $payment = $this->client()->payments->get($paymentId);

        if ($payment->isPaid() && $payment->hasRefunds() && (float) $payment->amountRefunded?->value >= (float) $payment->amount->value) {
            return 'refunded';
        }

        return $payment->status;
    }

    public function refund(Order $order): void
    {
        $payment = $this->client()->payments->get($order->mollie_payment_id);

        $payment->refund([
            'amount' => ['currency' => 'EUR', 'value' => Money::toDecimalString($order->total)],
            'description' => __('Refund order :number', ['number' => $order->number]),
        ]);
    }

    /**
     * The Mollie client with the key the owner saved in the admin (or MOLLIE_KEY when none is saved).
     */
    private function client(): MollieApiClient
    {
        $client = Mollie::api();
        $apiKey = app(ShopSettings::class)->mollieApiKey();

        if ($apiKey !== null) {
            $client->setApiKey($apiKey);
        }

        return $client;
    }

    /**
     * Mollie cannot reach local .test domains, so the webhook is left out there and the
     * order page polls the status instead.
     */
    private function webhookUrl(): ?string
    {
        $url = route('webhooks.mollie');

        return str_contains((string) parse_url($url, PHP_URL_HOST), '.test') || str_contains($url, 'localhost') ? null : $url;
    }
}
