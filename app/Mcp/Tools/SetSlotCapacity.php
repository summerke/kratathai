<?php

namespace App\Mcp\Tools;

use App\Enums\FulfilmentType;
use App\Exceptions\ShopException;
use App\Services\SlotOverrides;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;

#[IsIdempotent]
#[Description('Change the maximum of one or more slots on a date, close them, or reset them to the default. Orders already placed stay. Find times with list_slots.')]
class SetSlotCapacity extends Tool
{
    protected string $name = 'set_slot_capacity';

    public function handle(Request $request, SlotOverrides $overrides): Response
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', Rule::enum(FulfilmentType::class)],
            'times' => ['required', 'array', 'min:1'],
            'times.*' => ['date_format:H:i'],
            'capacity' => ['nullable', 'integer', 'min:0', 'max:100'],
            'closed' => ['sometimes', 'boolean'],
            'reset' => ['sometimes', 'boolean'],
        ]);

        $reset = $data['reset'] ?? false;
        $slots = [];

        try {
            foreach ($data['times'] as $time) {
                $slots[] = $overrides->update(
                    date: $data['date'],
                    time: $time,
                    type: FulfilmentType::from($data['type']),
                    capacity: $reset ? null : ($data['capacity'] ?? null),
                    isClosed: ! $reset && ($data['closed'] ?? false),
                )->toArray();
            }
        } catch (ShopException $exception) {
            return Response::error($exception->getMessage());
        }

        return Response::json(['slots' => $slots]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'date' => $schema->string()->format('date')->required(),
            'type' => $schema->string()->enum(['pickup', 'delivery'])->required(),
            'times' => $schema->array()->items($schema->string())->description('Slot start times, e.g. ["18:00", "18:15"].')->required(),
            'capacity' => $schema->integer()->description('New maximum. Leave out to keep the default maximum.'),
            'closed' => $schema->boolean()->description('true closes the slots.'),
            'reset' => $schema->boolean()->description('true removes changes: default maximum, open.'),
        ];
    }
}
