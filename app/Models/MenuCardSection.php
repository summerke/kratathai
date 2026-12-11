<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A heading on the restaurant's menu card (the dine-in card on the website), apart from the order menu.
 */
#[Fillable(['name', 'description', 'is_active', 'sort_order'])]
class MenuCardSection extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<MenuCardItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(MenuCardItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<MenuCardSection>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
