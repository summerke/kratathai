<?php

namespace App\Mcp\Tools;

use App\Enums\OrderStatus;
use App\Exceptions\ShopException;
use App\Models\Order;
use App\Services\OrderFulfilment;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Move a paid order forward: "next" takes the next step (paid → in_kitchen → ready_for_pickup / out_for_delivery → completed), or give a later status. Ready, out-for-delivery and cancel email the guest. "cancel" cancels and frees the slot; refund=true refunds a paid order via its payment provider. Also saves internal notes.')]
class UpdateOrderStatus extends Tool
{
    protected string $name = 'update_order_status';

    public function handle(Request $request, OrderFulfilment $fulfilment): Response
    {
        $data = $request->validate([
            'number' => ['required', 'string'],
            'status' => ['required', 'in:next,in_kitchen,ready_for_pickup,out_for_delivery,completed,cancel,note'],
            'notify_customer' => ['sometimes', 'boolean'],
            'refund' => ['sometimes', 'boolean'],
            'reason' => ['nullable', 'string', 'max:500'],
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $order = Order::query()->where('number', $data['number'])->first();

        if ($order === null) {
            return Response::error('No order with this number. Use list_orders to find it.');
        }

        $notify = $data['notify_customer'] ?? true;

        try {
            match ($data['status']) {
                'next' => $fulfilment->advance($order, $notify),
                'cancel' => $fulfilment->cancel($order, $data['refund'] ?? false, $notify, $data['reason'] ?? null),
                'note' => null,
                default => $fulfilment->moveTo($order, OrderStatus::from($data['status']), $notify),
            };
        } catch (ShopException $exception) {
            return Response::error($exception->getMessage());
        }

        if (array_key_exists('internal_notes', $data)) {
            $order->update(['internal_notes' => $data['internal_notes']]);
        }

        return Response::json(['done' => true, 'order' => McpData::order($order->fresh())]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'number' => $schema->string()->required(),
            'status' => $schema->string()->enum(['next', 'in_kitchen', 'ready_for_pickup', 'out_for_delivery', 'completed', 'cancel', 'note'])->required(),
            'notify_customer' => $schema->boolean()->description('Email the guest for ready, out for delivery and cancel. Default true.'),
            'refund' => $schema->boolean()->description('For cancel on a paid order: refund the full amount via its payment provider. Ask the user explicitly.'),
            'reason' => $schema->string()->description('For cancel: why, in words for the guest; it is in the cancellation mail.'),
            'internal_notes' => $schema->string()->description('Replaces the internal notes (read them first with get_order).'),
        ];
    }
}
