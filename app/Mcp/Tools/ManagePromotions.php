<?php

namespace App\Mcp\Tools;

use App\Models\Promotion;
use App\Models\PromotionItem;
use App\Support\Money;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Promotion periods with their own dish prices, e.g. "December: frikandel for € 1". action "list" shows current and planned promotions (include_ended for old ones); "save" creates one, or changes one when promotion_id is given (items replaces all its dish prices). Prices are euros incl. VAT; they apply to orders for slots within the dates, both included. Switch one off with is_active=false.')]
class ManagePromotions extends Tool
{
    protected string $name = 'manage_promotions';

    public function handle(Request $request): Response
    {
        $isNewPromotion = $request->get('action') === 'save' && blank($request->get('promotion_id'));

        $data = $request->validate([
            'action' => ['required', 'in:list,save'],
            'include_ended' => ['sometimes', 'boolean'],
            'promotion_id' => ['nullable', 'integer', 'exists:promotions,id'],
            'name' => [Rule::requiredIf($isNewPromotion), 'nullable', 'string', 'max:60'],
            'starts_on' => [Rule::requiredIf($isNewPromotion), 'nullable', 'date'],
            'ends_on' => [Rule::requiredIf($isNewPromotion), 'nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
            'items' => [Rule::requiredIf($isNewPromotion), 'array', 'min:1'],
            'items.*.dish_id' => ['required', 'integer', 'distinct', 'exists:dishes,id'],
            'items.*.price' => ['required', 'numeric', 'min:0', 'max:1000'],
        ]);

        if ($data['action'] === 'save') {
            $promotion = isset($data['promotion_id']) ? Promotion::query()->findOrFail($data['promotion_id']) : new Promotion(['is_active' => true]);
            $promotion->fill(array_intersect_key($data, array_flip(['name', 'starts_on', 'ends_on', 'is_active'])));

            // Checked on the combined dates: a change may give only one of them.
            if ($promotion->ends_on->lt($promotion->starts_on)) {
                return Response::error('The end date is before the start date.');
            }

            DB::transaction(function () use ($data, $promotion): void {
                $promotion->save();

                if (isset($data['items'])) {
                    $promotion->items()->delete();

                    foreach ($data['items'] as $item) {
                        $promotion->items()->create(['dish_id' => $item['dish_id'], 'price' => Money::fromDecimal($item['price'])]);
                    }
                }
            });
        }

        $promotions = Promotion::query()
            ->with('items.dish')
            ->when(! ($data['include_ended'] ?? false), fn ($query) => $query->whereDate('ends_on', '>=', today()))
            ->orderBy('starts_on')
            ->get();

        return Response::json([
            'promotions' => $promotions->map(fn (Promotion $promotion): array => [
                'id' => $promotion->id,
                'name' => $promotion->name,
                'starts_on' => $promotion->starts_on->toDateString(),
                'ends_on' => $promotion->ends_on->toDateString(),
                'is_active' => $promotion->is_active,
                'running_today' => $promotion->is_active && today()->betweenIncluded($promotion->starts_on, $promotion->ends_on),
                'items' => $promotion->items->map(fn (PromotionItem $item): array => [
                    'dish_id' => $item->dish_id,
                    'dish' => $item->dish?->name,
                    'promotion_price' => Money::format($item->price),
                    'normal_price' => $item->dish ? Money::format($item->dish->price) : null,
                ])->all(),
            ])->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'action' => $schema->string()->enum(['list', 'save'])->required(),
            'include_ended' => $schema->boolean()->description('For list: also promotions that have ended.'),
            'promotion_id' => $schema->integer()->description('For save: change this promotion. Leave out to create one.'),
            'name' => $schema->string()->description('Shown to guests, e.g. "Decemberactie".'),
            'starts_on' => $schema->string()->format('date'),
            'ends_on' => $schema->string()->format('date')->description('Last day, included.'),
            'is_active' => $schema->boolean(),
            'items' => $schema->array()->items($schema->object([
                'dish_id' => $schema->integer()->required(),
                'price' => $schema->number()->description('Promotion price in euros incl. VAT.')->required(),
            ]))->description('Dish ids from list_menu with their promotion price. Replaces all prices of the promotion.'),
        ];
    }
}
