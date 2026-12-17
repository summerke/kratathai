<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The Pay.nl calls the shop needs. Amounts are sent in cents, as the order stores them.
 */
class PayNlPaymentService
{
    private const string ORDERS_URL = 'https://connect.pay.nl/v1/orders';

    private const string TRANSACTIONS_URL = 'https://rest.pay.nl/v2/transactions';

    /**
     * Creates a Pay.nl order for the order and returns the checkout URL.
     */
    public function createPayment(Order $order): string
    {
        $payment = $this->request()->post(self::ORDERS_URL, array_filter([
            'serviceId' => $this->credentials()['service_id'],
            'amount' => ['value' => $order->total, 'currency' => 'EUR'],
            'description' => Str::limit(__('Order :number', ['number' => $order->number]).' - '.app(ShopSettings::class)->shopName(), 125),
            'reference' => (string) $order->number,
            'returnUrl' => $order->trackingUrl(),
            'exchangeUrl' => $this->exchangeUrl($order),
            'integration' => ['test' => $this->credentials()['test_mode']],
        ]))->throw()->json();

        if (blank($payment['id'] ?? null) || blank($payment['links']['redirect'] ?? null)) {
            throw new RuntimeException('Pay.nl returned no payment id or checkout URL.');
        }

        $order->update(['paynl_order_id' => $payment['id']]);

        return $payment['links']['redirect'];
    }

    /**
     * Null while there is nothing to change: the payment is still under way, or in a state the shop does not act on
     * (chargeback, refund in progress, paid amount differs).
     */
    public function fetchStatus(string $paynlOrderId): ?PaymentStatus
    {
        $code = $this->fetchOrder($paynlOrderId)['status']['code'] ?? null;

        if ($code === null) {
            throw new RuntimeException('Pay.nl returned no payment status.');
        }

        $code = (int) $code;

        return match (true) {
            // -82 is a partial refund: the order itself stays paid.
            $code === 100, $code === -82 => PaymentStatus::Paid,
            $code === -81 => PaymentStatus::Refunded,
            $code === -80 => PaymentStatus::Expired,
            in_array($code, [-60, -63, -64], true) => PaymentStatus::Failed,
            in_array($code, [-51, -71, -72], true) => null,
            $code < 0 => PaymentStatus::Canceled,
            default => null,
        };
    }

    public function refund(Order $order): void
    {
        // Refunds go by Pay.'s own order id, which differs from the id the status is fetched with.
        $transactionId = $this->fetchOrder($order->paynl_order_id)['orderId']
            ?? throw new RuntimeException('Pay.nl returned no order id to refund.');

        $this->request()->patch(self::TRANSACTIONS_URL.'/'.rawurlencode($transactionId).'/refund', [
            'amount' => ['value' => $order->total, 'currency' => 'EUR'],
            'description' => __('Refund order :number', ['number' => $order->number]),
        ])->throw();
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchOrder(string $paynlOrderId): array
    {
        return (array) $this->request()->get(self::ORDERS_URL.'/'.rawurlencode($paynlOrderId).'/status')->throw()->json();
    }

    private function request(): PendingRequest
    {
        $credentials = $this->credentials();

        return Http::withBasicAuth($credentials['at_code'], $credentials['token'])
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(15);
    }

    /**
     * @return array{at_code: string, token: string, service_id: string, test_mode: bool}
     */
    private function credentials(): array
    {
        return app(ShopSettings::class)->payNlCredentials()
            ?? throw new RuntimeException('Pay.nl is not set up: fill in the codes and token under Settings.');
    }

    /**
     * Pay.nl cannot reach local .test domains either, see MolliePaymentService.
     */
    private function exchangeUrl(Order $order): ?string
    {
        $url = route('webhooks.paynl', $order);

        return str_contains((string) parse_url($url, PHP_URL_HOST), '.test') || str_contains($url, 'localhost') ? null : $url;
    }
}
