<?php

namespace App\Mcp\Tools;

use App\Enums\FulfilmentType;
use App\Services\SlotPlanner;
use App\Support\Slot;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('Pickup slots and delivery moments of a day with booked, maximum, remaining, closed and too-soon. Booked counts paid orders and orders whose payment is still running.')]
class ListSlots extends Tool
{
    protected string $name = 'list_slots';

    public function handle(Request $request, SlotPlanner $planner): Response
    {
        $data = $request->validate([
            'date' => ['nullable', 'date'],
            'type' => ['nullable', Rule::in(['pickup', 'delivery', 'both'])],
        ]);

        $date = CarbonImmutable::parse($data['date'] ?? today());
        $types = ($data['type'] ?? 'both') === 'both' ? FulfilmentType::cases() : [FulfilmentType::from($data['type'])];

        return Response::json([
            'date' => $date->toDateString(),
            'kitchen_hours' => $planner->hoursOn($date),
            ...collect($types)->mapWithKeys(fn (FulfilmentType $type): array => [
                $type->value => array_map(fn (Slot $slot): array => $slot->toArray(), $planner->slotsOn($date, $type)),
            ])->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'date' => $schema->string()->format('date')->description('Default today.'),
            'type' => $schema->string()->enum(['pickup', 'delivery', 'both'])->description('Default both.'),
        ];
    }
}
