<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An ingredient of a dish that a guest can leave out, shown as "No lettuce".
 */
#[Fillable(['dish_id', 'name', 'sort_order'])]
class DishIngredient extends Model
{
    public static function removalLabel(string $ingredient): string
    {
        return __('No :ingredient', ['ingredient' => mb_strtolower($ingredient)]);
    }

    public function removalText(): string
    {
        return self::removalLabel($this->name);
    }

    /**
     * @return BelongsTo<Dish, $this>
     */
    public function dish(): BelongsTo
    {
        return $this->belongsTo(Dish::class);
    }
}
