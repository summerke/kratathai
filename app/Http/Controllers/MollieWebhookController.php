<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\ActivityLogger;
use App\Services\MolliePaymentService;
use App\Services\OrderPaymentHandler;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Mollie posts only the payment id; the status is always fetched from Mollie itself, so a forged call changes nothing.
 */
class MollieWebhookController extends Controller
{
    public function __invoke(Request $request, MolliePaymentService $mollie, OrderPaymentHandler $handler): Response
    {
        $paymentId = (string) $request->input('id');

        if ($paymentId === '') {
            return response('Missing id', 400);
        }

        $order = Order::query()->where('mollie_payment_id', $paymentId)->first();

        if ($order === null) {
            // Unknown payment: answer 200 so Mollie stops retrying.
            return response('OK');
        }

        $status = PaymentStatus::tryFrom($mollie->fetchStatus($paymentId));

        if ($status !== null) {
            app(ActivityLogger::class)->actingAs('system', 'Mollie', fn () => $handler->apply($order, $status));
        }

        return response('OK');
    }
}
