<?php

namespace App\Models;

use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A snapshot of a cart line: name, options and prices are copied so later menu changes do not alter old orders.
 */
#[Fillable(['order_id', 'dish_id', 'name', 'options', 'removed_ingredients', 'note', 'unit_price', 'quantity', 'total', 'vat_rate', 'promotion_name'])]
class OrderItem extends Model
{
    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'options' => 'array',
            'removed_ingredients' => 'array',
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'total' => 'integer',
            'vat_rate' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Dish, $this>
     */
    public function dish(): BelongsTo
    {
        return $this->belongsTo(Dish::class)->withTrashed();
    }

    /**
     * e.g. "Large, garlic sauce, no lettuce".
     */
    public function optionsLabel(): ?string
    {
        $labels = array_filter([$this->addedOptionsLabel(), $this->removedIngredientsLabel()]);

        return $labels === [] ? null : implode(', ', $labels);
    }

    /**
     * The chosen extras and choices, e.g. "Large, garlic sauce".
     */
    public function addedOptionsLabel(): ?string
    {
        $names = collect($this->options ?? [])->pluck('name');

        return $names->isEmpty() ? null : $names->join(', ');
    }

    /**
     * The ingredients left out, e.g. "No lettuce, no onion".
     */
    public function removedIngredientsLabel(): ?string
    {
        $labels = collect($this->removed_ingredients ?? [])->map(fn (string $name): string => DishIngredient::removalLabel($name));

        return $labels->isEmpty() ? null : $labels->join(', ');
    }
}
