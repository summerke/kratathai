<?php

namespace App\Mcp\Tools;

use App\Models\OpeningException;
use App\Services\ShopSettings;
use App\Support\OpeningHours;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Read or change opening hours. action "status" reads the week and upcoming exception days; "set_week_day" changes one weekday; "set_exception" closes a date or gives it other hours; "remove_exception" restores the normal hours on a date. Time slots follow these hours (or the separate kitchen hours when those are switched on).')]
class SetOpeningHours extends Tool
{
    protected string $name = 'set_opening_hours';

    public function handle(Request $request, ShopSettings $settings): Response
    {
        $data = $request->validate([
            'action' => ['required', 'in:status,set_week_day,set_exception,remove_exception'],
            'weekday' => ['required_if:action,set_week_day', 'nullable', 'integer', 'between:1,7'],
            'date' => ['required_if:action,set_exception,remove_exception', 'nullable', 'date'],
            'closed' => ['sometimes', 'boolean'],
            'opens' => ['nullable', 'date_format:H:i'],
            'closes' => ['nullable', 'date_format:H:i', 'after:opens'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $closed = $data['closed'] ?? false;

        if (in_array($data['action'], ['set_week_day', 'set_exception'], true) && ! $closed && (empty($data['opens']) || empty($data['closes']))) {
            return Response::error('Give opens and closes (HH:MM), or closed=true.');
        }

        match ($data['action']) {
            'set_week_day' => $settings->update(['opening_hours' => collect($settings->all()['opening_hours'])
                ->map(fn (array $day): array => (int) $day['day'] === (int) $data['weekday']
                    ? ['day' => (int) $day['day'], 'is_open' => ! $closed, 'opens' => $closed ? null : $data['opens'], 'closes' => $closed ? null : $data['closes']]
                    : $day)
                ->values()->all()]),
            'set_exception' => OpeningException::query()->updateOrCreate(
                ['date' => $data['date']],
                ['is_closed' => $closed, 'opens' => $closed ? null : $data['opens'], 'closes' => $closed ? null : $data['closes'], 'note' => $data['note'] ?? null],
            ),
            'remove_exception' => OpeningException::query()->whereDate('date', $data['date'])->delete(),
            'status' => null,
        };

        return Response::json([
            'week' => collect((new OpeningHours($settings->all()['opening_hours']))->rows())->map(fn (array $row): array => ['day' => $row['label'], 'hours' => $row['hours']])->all(),
            'separate_kitchen_hours' => (bool) $settings->get('kitchen_hours_enabled'),
            'exception_days' => OpeningException::query()->whereDate('date', '>=', today())->orderBy('date')->get()
                ->map(fn (OpeningException $exception): array => [
                    'date' => $exception->date->toDateString(),
                    'hours' => $exception->is_closed ? 'closed' : "{$exception->opens}-{$exception->closes}",
                    'note' => $exception->note,
                ])->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'action' => $schema->string()->enum(['status', 'set_week_day', 'set_exception', 'remove_exception'])->required(),
            'weekday' => $schema->integer()->description('1 = Monday … 7 = Sunday, for set_week_day.'),
            'date' => $schema->string()->format('date')->description('For set_exception and remove_exception.'),
            'closed' => $schema->boolean()->description('true = closed that day.'),
            'opens' => $schema->string()->description('HH:MM'),
            'closes' => $schema->string()->description('HH:MM, after opens.'),
            'note' => $schema->string()->description('For set_exception, e.g. "Christmas".'),
        ];
    }
}
