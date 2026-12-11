<?php

namespace App\Mcp\Tools;

use App\Models\Dish;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;

#[IsIdempotent]
#[Description('Mark dishes sold out for today (switches back by itself tomorrow) or available again. Also switches dishes on or off the menu permanently with is_active.')]
class SetDishAvailability extends Tool
{
    protected string $name = 'set_dish_availability';

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'dish_ids' => ['required', 'array', 'min:1'],
            'dish_ids.*' => ['integer', 'exists:dishes,id'],
            'sold_out_today' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (! array_key_exists('sold_out_today', $data) && ! array_key_exists('is_active', $data)) {
            return Response::error('Pass sold_out_today and/or is_active.');
        }

        $dishes = Dish::query()->whereIn('id', $data['dish_ids'])->get();

        foreach ($dishes as $dish) {
            if (array_key_exists('sold_out_today', $data)) {
                $dish->sold_out_on = $data['sold_out_today'] ? today() : null;
            }

            if (array_key_exists('is_active', $data)) {
                $dish->is_active = $data['is_active'];
            }

            $dish->save();
        }

        return Response::json([
            'dishes' => $dishes->map(fn (Dish $dish): array => ['id' => $dish->id, 'name' => $dish->name, 'sold_out_today' => $dish->isSoldOutToday(), 'is_active' => $dish->is_active])->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'dish_ids' => $schema->array()->items($schema->integer())->description('Ids from list_menu.')->required(),
            'sold_out_today' => $schema->boolean()->description('true = sold out for today, false = available again.'),
            'is_active' => $schema->boolean()->description('Permanently on (true) or off (false) the menu.'),
        ];
    }
}
