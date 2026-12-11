<?php

namespace App\Mcp\Tools;

use App\Services\ShopSettings;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Holiday mode: closes the kitchen until and including a date and shows a message on every page. action status (read), on or off.')]
class SetHolidayMode extends Tool
{
    protected string $name = 'set_holiday_mode';

    public function handle(Request $request, ShopSettings $settings): Response
    {
        $data = $request->validate([
            'action' => ['required', 'in:status,on,off'],
            'message' => ['nullable', 'string', 'max:300'],
            'until' => ['nullable', 'date', 'after_or_equal:today'],
            'accepts_orders' => ['sometimes', 'boolean'],
        ]);

        match ($data['action']) {
            'on' => $settings->update([
                'holiday_mode_enabled' => true,
                'holiday_message' => $data['message'] ?? null,
                'holiday_until' => $data['until'] ?? null,
                'holiday_accepts_orders' => $data['accepts_orders'] ?? false,
            ]),
            'off' => $settings->update(['holiday_mode_enabled' => false]),
            'status' => null,
        };

        return Response::json([
            'holiday_mode_active' => $settings->holidayModeActive(),
            'until' => $settings->holidayModeActive() ? $settings->holidayUntil()?->toDateString() : null,
            'message' => $settings->holidayModeActive() ? $settings->holidayMessage() : null,
            'accepts_orders_for_after' => $settings->holidayModeActive() && $settings->acceptsOrders(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'action' => $schema->string()->enum(['status', 'on', 'off'])->required(),
            'message' => $schema->string()->description('e.g. "We are closed until 14 August".'),
            'until' => $schema->string()->format('date')->description('Last closed day; switches off by itself after.'),
            'accepts_orders' => $schema->boolean()->description('true: guests can already order for a date after the holiday. Default false.'),
        ];
    }
}
