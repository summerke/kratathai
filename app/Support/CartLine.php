<?php

namespace App\Support;

use App\Models\Dish;
use App\Models\DishIngredient;
use App\Models\Option;
use App\Models\PromotionItem;
use Illuminate\Support\Collection;

class CartLine
{
    /**
     * @param  Collection<int, Option>  $options
     * @param  Collection<int, DishIngredient>  $removedIngredients
     */
    public function __construct(
        public readonly string $key,
        public readonly Dish $dish,
        public readonly Collection $options,
        public readonly ?string $note,
        public readonly int $quantity,
        public readonly Collection $removedIngredients = new Collection,
        public readonly ?PromotionItem $promotionItem = null,
    ) {}

    /**
     * The dish's price on the order date: the promotion price when a promotion runs, else the normal price.
     */
    public function dishPrice(): int
    {
        return $this->promotionItem?->price ?? $this->dish->price;
    }

    public function promotionName(): ?string
    {
        return $this->promotionItem?->promotion->name;
    }

    /**
     * Dish price plus the extra price of the chosen options.
     */
    public function unitPrice(): int
    {
        return $this->dishPrice() + (int) $this->options->sum('price');
    }

    public function total(): int
    {
        return $this->unitPrice() * $this->quantity;
    }

    public function kitchenPoints(): int
    {
        return max(1, $this->dish->kitchen_points) * $this->quantity;
    }

    public function optionsLabel(): ?string
    {
        $labels = $this->options->map(fn (Option $option): string => $option->name)
            ->merge($this->removedIngredients->map(fn (DishIngredient $ingredient): string => $ingredient->removalText()));

        return $labels->isEmpty() ? null : $labels->join(', ');
    }

    /**
     * What the order item keeps, so later menu changes do not alter the order.
     *
     * @return list<array{group: string, name: string, price: int}>
     */
    public function optionsSnapshot(): array
    {
        return $this->options->map(fn (Option $option): array => [
            'group' => $option->group->name,
            'name' => $option->name,
            'price' => $option->price,
        ])->values()->all();
    }

    /**
     * @return list<string>
     */
    public function removedIngredientNames(): array
    {
        return $this->removedIngredients->pluck('name')->values()->all();
    }
}
