<?php

namespace App\Mcp\Tools;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('List orders by slot time. Default: today\'s open orders (paid, not yet completed). Filter by slot date, status or guest.')]
class ListOrders extends Tool
{
    protected string $name = 'list_orders';

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in([...array_column(OrderStatus::cases(), 'value'), 'open', 'all'])],
            'date' => ['nullable', 'date'],
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'until' => ['nullable', 'date'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $status = $data['status'] ?? 'open';
        $date = $data['date'] ?? (isset($data['from']) || isset($data['until']) || isset($data['search']) ? null : today()->toDateString());

        $orders = Order::query()
            ->when($status === 'open', fn (Builder $query) => $query->whereIn('status', OrderStatus::open()))
            ->when(! in_array($status, ['open', 'all'], true), fn (Builder $query) => $query->where('status', $status))
            ->when($date, fn (Builder $query, string $date) => $query->whereDate('slot_date', $date))
            ->when($data['search'] ?? null, fn (Builder $query, string $search) => $query->where(fn (Builder $query) => $query
                ->where('number', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%")
                ->orWhere('customer_email', 'like', "%{$search}%")))
            ->when($data['from'] ?? null, fn (Builder $query, string $from) => $query->whereDate('slot_date', '>=', $from))
            ->when($data['until'] ?? null, fn (Builder $query, string $until) => $query->whereDate('slot_date', '<=', $until))
            ->orderBy('slot_date')
            ->orderBy('slot_time')
            ->limit($data['limit'] ?? 25)
            ->get();

        return Response::json([
            'status_filter' => $status,
            'date' => $date,
            'count' => $orders->count(),
            'orders' => $orders->map(fn (Order $order): array => McpData::orderSummary($order))->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'status' => $schema->string()->enum([...array_column(OrderStatus::cases(), 'value'), 'open', 'all'])->description('Default "open": paid and not completed yet. "pending" = awaiting payment.'),
            'date' => $schema->string()->format('date')->description('Slot date. Default today, unless from/until/search is given.'),
            'search' => $schema->string()->description('Order number, customer name or email.'),
            'from' => $schema->string()->format('date')->description('First slot date.'),
            'until' => $schema->string()->format('date')->description('Last slot date.'),
            'limit' => $schema->integer()->description('Default 25, max 100.'),
        ];
    }
}
