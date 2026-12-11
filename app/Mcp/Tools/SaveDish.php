<?php

namespace App\Mcp\Tools;

use App\Enums\Allergen;
use App\Enums\DishLabel;
use App\Models\Category;
use App\Models\Dish;
use App\Support\Money;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Create a dish, or change one when dish_id is given (only the fields you pass change). Price in euros incl. VAT. A new category name is created. option_group_ids replaces the dish\'s option groups; ids come from list_menu. removable_ingredients replaces what a guest can leave out.')]
class SaveDish extends Tool
{
    protected string $name = 'save_dish';

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'dish_id' => ['nullable', 'integer', 'exists:dishes,id'],
            'name' => ['required_without:dish_id', 'string', 'max:255'],
            'category' => ['required_without:dish_id', 'string', 'max:255'],
            'price' => ['required_without:dish_id', 'numeric', 'min:0', 'max:1000'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'vat_rate' => ['sometimes', 'integer', Rule::in([9, 21])],
            'labels' => ['sometimes', 'array'],
            'labels.*' => [Rule::enum(DishLabel::class)],
            'allergens' => ['sometimes', 'array'],
            'allergens.*' => [Rule::enum(Allergen::class)],
            'option_group_ids' => ['sometimes', 'array'],
            'option_group_ids.*' => ['integer', 'exists:option_groups,id'],
            'removable_ingredients' => ['sometimes', 'array'],
            'removable_ingredients.*' => ['string', 'max:100'],
            'allows_note' => ['sometimes', 'boolean'],
            'kitchen_points' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $dish = isset($data['dish_id']) ? Dish::query()->findOrFail($data['dish_id']) : new Dish(['vat_rate' => 9, 'is_active' => true]);
        $attributes = array_intersect_key($data, array_flip(['name', 'description', 'vat_rate', 'labels', 'allergens', 'allows_note', 'kitchen_points', 'is_active']));

        if (isset($data['price'])) {
            $attributes['price'] = Money::fromDecimal($data['price']);
        }

        if (isset($data['category'])) {
            $attributes['category_id'] = Category::query()->firstOrCreate(
                ['name' => trim($data['category'])],
                ['slug' => Str::slug($data['category']), 'sort_order' => (int) Category::query()->max('sort_order') + 1],
            )->id;
        }

        $created = ! $dish->exists;
        $dish->fill($attributes)->save();

        if (array_key_exists('option_group_ids', $data)) {
            $dish->optionGroups()->sync(collect($data['option_group_ids'])->values()->mapWithKeys(fn (int $id, int $index): array => [$id => ['sort_order' => $index]])->all());
        }

        if (array_key_exists('removable_ingredients', $data)) {
            $dish->ingredients()->delete();
            collect($data['removable_ingredients'])->map(fn (string $name): string => trim($name))->filter()->unique()->values()
                ->each(fn (string $name, int $index) => $dish->ingredients()->create(['name' => $name, 'sort_order' => $index]));
        }

        return Response::json([$created ? 'created' : 'updated' => true, 'dish' => McpData::dish($dish->fresh())]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'dish_id' => $schema->integer()->description('Id from list_menu to change an existing dish. Leave out to create one.'),
            'name' => $schema->string()->description('Required for a new dish.'),
            'category' => $schema->string()->description('Category name, e.g. "Pizza". Required for a new dish.'),
            'price' => $schema->number()->description('Euros incl. VAT, e.g. 12.50. Required for a new dish.'),
            'description' => $schema->string(),
            'vat_rate' => $schema->integer()->enum([9, 21])->description('9 for food and soft drinks (default), 21 for alcohol.'),
            'labels' => $schema->array()->items($schema->string()->enum(array_column(DishLabel::cases(), 'value'))),
            'allergens' => $schema->array()->items($schema->string()->enum(array_column(Allergen::cases(), 'value'))),
            'option_group_ids' => $schema->array()->items($schema->integer())->description('Replaces the option groups, in this order.'),
            'removable_ingredients' => $schema->array()->items($schema->string())->description('Replaces the ingredients a guest can leave out of this dish, e.g. ["Sla", "Ui"].'),
            'allows_note' => $schema->boolean()->description('Guest can add a note like "no onion".'),
            'kitchen_points' => $schema->integer()->description('Weight towards slot capacity when capacity counts kitchen points.'),
            'is_active' => $schema->boolean()->description('false takes the dish off the menu.'),
        ];
    }
}
