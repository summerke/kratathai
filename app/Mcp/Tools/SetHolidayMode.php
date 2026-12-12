<?php

namespace App\Mcp\Tools;

use App\Services\ShopSettings;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Carbon;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Holidays: periods in which the kitchen is closed and every page shows a message. action status (read), add (a period from starts_on until and including ends_on) or remove (the period starting on starts_on).')]
class SetHolidayMode extends Tool
{
    protected string $name = 'set_holiday_mode';

    public function handle(Request $request, ShopSettings $settings): Response
    {
        $data = $request->validate([
            'action' => ['required', 'in:status,add,remove'],
            'starts_on' => ['required_unless:action,status', 'date'],
            'ends_on' => ['required_if:action,add', 'date', 'after_or_equal:starts_on', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:300'],
            'accepts_orders' => ['sometimes', 'boolean'],
        ]);

        $holidays = $settings->holidays();

        if ($data['action'] === 'add') {
            $holidays[] = ['starts_on' => $data['starts_on'], 'ends_on' => $data['ends_on'], 'message' => $data['message'] ?? null];
        }

        if ($data['action'] === 'remove') {
            $holidays = array_values(array_filter($holidays, fn (array $holiday): bool => $holiday['starts_on'] !== Carbon::parse($data['starts_on'])->toDateString()));
        }

        if ($data['action'] !== 'status') {
            $settings->update(['holidays' => $holidays] + (isset($data['accepts_orders']) ? ['holiday_accepts_orders' => $data['accepts_orders']] : []));
        }

        return Response::json([
            'holidays' => $settings->holidays(),
            'on_holiday_today' => $settings->holidayModeActive(),
            'message_today' => $settings->holidayModeActive() ? $settings->holidayMessage() : null,
            'accepts_orders_for_after' => (bool) $settings->get('holiday_accepts_orders'),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'action' => $schema->string()->enum(['status', 'add', 'remove'])->required(),
            'starts_on' => $schema->string()->format('date')->description('First closed day. For remove: the start of the period to remove.'),
            'ends_on' => $schema->string()->format('date')->description('Last closed day (add).'),
            'message' => $schema->string()->description('e.g. "We are closed until 14 August". Empty: a default message with the end date.'),
            'accepts_orders' => $schema->boolean()->description('true: during a holiday guests can already order for a date after it. Applies to every holiday.'),
        ];
    }
}
