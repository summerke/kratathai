<?php

namespace App\Mcp\Tools;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Money;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Carbon;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('Revenue, number of paid orders, average order value and most popular dishes for a period (default: this month).')]
class SalesSummary extends Tool
{
    protected string $name = 'sales_summary';

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'until' => ['nullable', 'date'],
        ]);

        $from = Carbon::parse($data['from'] ?? now()->startOfMonth())->startOfDay();
        $until = Carbon::parse($data['until'] ?? now())->endOfDay();

        $paid = Order::query()->where('payment_status', PaymentStatus::Paid)->whereBetween('paid_at', [$from, $until]);
        $count = (clone $paid)->count();
        $revenue = (int) (clone $paid)->sum('total');

        $topDishes = OrderItem::query()
            ->whereIn('order_id', (clone $paid)->select('id'))
            ->selectRaw('name, sum(quantity) as quantity, sum(total) as revenue')
            ->groupBy('name')
            ->orderByDesc('quantity')
            ->limit(10)
            ->get()
            ->map(fn (OrderItem $item): array => ['name' => $item->name, 'quantity' => (int) $item->quantity, 'revenue' => Money::format((int) $item->revenue)]);

        return Response::json([
            'period' => $from->toDateString().' – '.$until->toDateString(),
            'paid_orders' => $count,
            'revenue_incl_vat' => Money::format($revenue),
            'tips' => Money::format((int) (clone $paid)->sum('tip')),
            'pickup_orders' => (clone $paid)->where('fulfilment_type', 'pickup')->count(),
            'delivery_orders' => (clone $paid)->where('fulfilment_type', 'delivery')->count(),
            'per_day' => (clone $paid)->selectRaw('DATE(paid_at) as day, COUNT(*) as orders, SUM(total) as revenue')->groupBy('day')->orderBy('day')->get()
                ->map(fn ($row): array => ['day' => (string) $row->day, 'orders' => (int) $row->orders, 'revenue' => Money::format((int) $row->revenue)])->all(),
            'vat' => Money::format((int) (clone $paid)->sum('vat_total')),
            'average_order' => Money::format($count > 0 ? intdiv($revenue, $count) : 0),
            'top_dishes' => $topDishes->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'from' => $schema->string()->format('date'),
            'until' => $schema->string()->format('date'),
        ];
    }
}
