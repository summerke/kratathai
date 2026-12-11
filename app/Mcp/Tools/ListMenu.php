<?php

namespace App\Mcp\Tools;

use App\Models\Category;
use App\Models\Dish;
use App\Models\OptionGroup;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('The whole menu: categories (with optional daypart) and their dishes with price, VAT, labels, allergens, availability and option group ids, plus all option groups with their options. Use these ids in save_dish and set_dish_availability.')]
class ListMenu extends Tool
{
    protected string $name = 'list_menu';

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'include_inactive' => ['sometimes', 'boolean'],
        ]);
        $includeInactive = $data['include_inactive'] ?? false;

        $categories = Category::query()
            ->with(['dishes' => fn ($query) => $query->when(! $includeInactive, fn ($query) => $query->active())->with('optionGroups')])
            ->orderBy('sort_order')
            ->get();

        return Response::json([
            'categories' => $categories->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'is_active' => $category->is_active,
                'daypart' => $category->hasDaypart() ? "{$category->available_from}-{$category->available_until}" : null,
                'dishes' => $category->dishes->map(fn (Dish $dish): array => McpData::dish($dish))->all(),
            ])->all(),
            'option_groups' => OptionGroup::query()->with('options')->orderBy('name')->get()->map(fn (OptionGroup $group): array => McpData::optionGroup($group))->all(),
            'allowed_labels' => ['vegetarian', 'vegan', 'spicy', 'new'],
            'allowed_allergens' => ['gluten', 'crustaceans', 'eggs', 'fish', 'peanuts', 'soy', 'milk', 'nuts', 'celery', 'mustard', 'sesame', 'sulphites', 'lupin', 'molluscs'],
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'include_inactive' => $schema->boolean()->description('Also dishes that are switched off. Default false.'),
        ];
    }
}
