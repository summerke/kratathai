<?php

namespace App\Console\Commands;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\ActivityLogger;
use App\Services\OrderPaymentHandler;
use App\Services\OrderPayments;
use App\Services\ShopSettings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

#[Signature('shop:sync-open-payments')]
#[Description('Fetch the payment status of open orders whose slot hold has run out, in case a webhook was missed')]
class SyncOpenPayments extends Command
{
    public function handle(OrderPayments $payments, OrderPaymentHandler $handler, ShopSettings $settings): int
    {
        $orders = Order::query()
            ->where('payment_status', PaymentStatus::Open)
            ->where(fn (Builder $query) => $query->whereNotNull('mollie_payment_id')->orWhereNotNull('paynl_order_id'))
            ->where('created_at', '<', now()->subMinutes($settings->paymentHoldMinutes()))
            ->where('created_at', '>', now()->subDays(3))
            ->get();

        foreach ($orders as $order) {
            try {
                $status = $payments->fetchStatus($order);
            } catch (Throwable $exception) {
                report($exception);

                continue;
            }

            if ($status !== null && $status !== PaymentStatus::Open) {
                app(ActivityLogger::class)->actingAs('system', $order->paymentProvider()->getLabel(), fn () => $handler->apply($order, $status));
                $this->line("{$order->number}: {$status->value}");
            }
        }

        return self::SUCCESS;
    }
}
