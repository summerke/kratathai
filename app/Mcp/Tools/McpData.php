<?php

namespace App\Mcp\Tools;

use App\Models\Dish;
use App\Models\Option;
use App\Models\OptionGroup;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Money;

/**
 * Shapes models into the arrays the MCP tools return. Amounts are given in cents and formatted.
 */
class McpData
{
    /**
     * @return array<string, mixed>
     */
    public static function dish(Dish $dish): array
    {
        $dish->loadMissing(['category', 'optionGroups.options', 'ingredients']);

        return [
            'id' => $dish->id,
            'name' => $dish->name,
            'category' => $dish->category?->name,
            'description' => $dish->description,
            'price_cents' => $dish->price,
            'price' => Money::format($dish->price),
            'vat_rate' => $dish->vat_rate,
            'labels' => $dish->labels->map->value->all(),
            'allergens' => $dish->allergens->map->value->all(),
            'allows_note' => $dish->allows_note,
            'kitchen_points' => $dish->kitchen_points,
            'is_active' => $dish->is_active,
            'sold_out_today' => $dish->isSoldOutToday(),
            'option_group_ids' => $dish->optionGroups->pluck('id')->all(),
            'removable_ingredients' => $dish->ingredients->pluck('name')->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function optionGroup(OptionGroup $group): array
    {
        return [
            'id' => $group->id,
            'name' => $group->name,
            'internal_name' => $group->internal_name,
            'min_choices' => $group->min_choices,
            'max_choices' => $group->max_choices,
            'options' => $group->options->map(fn (Option $option): array => [
                'id' => $option->id,
                'name' => $option->name,
                'extra_price' => Money::format($option->price),
                'allergens' => $option->allergens?->map->value->all() ?? [],
                'is_active' => $option->is_active,
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function orderSummary(Order $order): array
    {
        return [
            'number' => $order->number,
            'slot' => $order->slot_date->toDateString().' '.$order->slot_time,
            'type' => $order->fulfilment_type->value,
            'customer' => $order->customer_name,
            'total' => Money::format($order->total),
            'status' => $order->status->value,
            'payment_status' => $order->payment_status->value,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function order(Order $order): array
    {
        $order->loadMissing(['items', 'deliveryZone']);

        return [
            ...self::orderSummary($order),
            'placed_at' => $order->created_at?->format('Y-m-d H:i'),
            'paid_at' => $order->paid_at?->format('Y-m-d H:i'),
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
            'address' => $order->isDelivery() ? $order->deliveryAddress() : null,
            'delivery_zone' => $order->deliveryZone?->name,
            'notes' => $order->notes,
            'internal_notes' => $order->internal_notes,
            'subtotal' => Money::format($order->subtotal),
            'delivery_cost' => Money::format($order->delivery_cost),
            'tip' => Money::format($order->tip),
            'items' => $order->items->map(fn (OrderItem $item): array => [
                'name' => $item->name,
                'options' => $item->addedOptionsLabel(),
                'left_out' => $item->removedIngredientsLabel(),
                'note' => $item->note,
                'quantity' => $item->quantity,
                'total' => Money::format($item->total),
            ])->all(),
            'admin_url' => route('filament.admin.resources.orders.view', $order),
        ];
    }
}
