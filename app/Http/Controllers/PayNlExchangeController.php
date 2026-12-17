<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ActivityLogger;
use App\Services\OrderPaymentHandler;
use App\Services\OrderPayments;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * Pay.nl's webhook. The order is in the URL and the status is always fetched from Pay.nl itself, so the body is
 * not trusted and a forged call changes nothing. A failing fetch gives a 500, which makes Pay.nl retry.
 */
class PayNlExchangeController extends Controller
{
    public function __invoke(Request $request, Order $order, OrderPayments $payments, OrderPaymentHandler $handler): SymfonyResponse
    {
        if ($order->paynl_order_id !== null) {
            $status = $payments->fetchStatus($order);

            if ($status !== null) {
                app(ActivityLogger::class)->actingAs('system', 'Pay.nl', fn () => $handler->apply($order, $status));
            }
        }

        // JSON exchanges expect a "result" key, the older ones a body that starts with TRUE.
        return $request->isJson() ? response()->json(['result' => true]) : new Response('TRUE|OK');
    }
}
