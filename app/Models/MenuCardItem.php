<?php

namespace App\Models;

use App\Enums\SpiceLevel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['menu_card_section_id', 'code', 'name', 'description', 'price', 'price_note', 'spice_level', 'is_vegetarian', 'is_active', 'sort_order'])]
class MenuCardItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'spice_level' => SpiceLevel::class,
            'is_vegetarian' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<MenuCardSection, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(MenuCardSection::class, 'menu_card_section_id');
    }

    /**
     * @param  Builder<MenuCardItem>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
