<?php

namespace App\Mcp\Tools;

use App\Models\Order;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('Get one order by its number, with customer details, address, items and notes.')]
class GetOrder extends Tool
{
    protected string $name = 'get_order';

    public function handle(Request $request): Response
    {
        $data = $request->validate(['number' => ['required', 'string']]);
        $order = Order::query()->where('number', $data['number'])->first();

        return $order === null
            ? Response::error('No order with this number. Use list_orders to find it.')
            : Response::json(McpData::order($order));
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'number' => $schema->string()->description('Order number, e.g. 202600012.')->required(),
        ];
    }
}
