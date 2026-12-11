<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\PromotionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A promotion period with its own prices for some dishes, e.g. "December: frikandel for € 1".
 * The prices apply to orders for slots on these dates, both dates included.
 */
#[Fillable(['name', 'starts_on', 'ends_on', 'is_active'])]
class Promotion extends Model
{
    /** @use HasFactory<PromotionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<PromotionItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(PromotionItem::class);
    }

    /**
     * @param  Builder<Promotion>  $query
     */
    public function scopeRunningOn(Builder $query, CarbonInterface $date): void
    {
        $query->where('is_active', true)
            ->whereDate('starts_on', '<=', $date->toDateString())
            ->whereDate('ends_on', '>=', $date->toDateString());
    }

    /**
     * e.g. "1 – 31 December".
     */
    public function periodLabel(): string
    {
        return $this->starts_on->isSameMonth($this->ends_on)
            ? $this->starts_on->format('j').' – '.$this->ends_on->translatedFormat('j F')
            : $this->starts_on->translatedFormat('j F').' – '.$this->ends_on->translatedFormat('j F');
    }
}
