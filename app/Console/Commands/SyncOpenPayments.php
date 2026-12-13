<?php

namespace App\Console\Commands;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\ActivityLogger;
use App\Services\MolliePaymentService;
use App\Services\OrderPaymentHandler;
use App\Services\ShopSettings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('shop:sync-open-payments')]
#[Description('Fetch the Mollie status of open orders whose slot hold has run out, in case a webhook was missed')]
class SyncOpenPayments extends Command
{
    public function handle(MolliePaymentService $mollie, OrderPaymentHandler $handler, ShopSettings $settings): int
    {
        $orders = Order::query()
            ->where('payment_status', PaymentStatus::Open)
            ->whereNotNull('mollie_payment_id')
            ->where('created_at', '<', now()->subMinutes($settings->paymentHoldMinutes()))
            ->where('created_at', '>', now()->subDays(3))
            ->get();

        foreach ($orders as $order) {
            try {
                $status = PaymentStatus::tryFrom($mollie->fetchStatus($order->mollie_payment_id));
            } catch (Throwable $exception) {
                report($exception);

                continue;
            }

            if ($status !== null && $status !== PaymentStatus::Open) {
                app(ActivityLogger::class)->actingAs('system', 'Mollie', fn () => $handler->apply($order, $status));
                $this->line("{$order->number}: {$status->value}");
            }
        }

        return self::SUCCESS;
    }
}
