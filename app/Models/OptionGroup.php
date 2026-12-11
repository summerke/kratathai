<?php

namespace App\Models;

use Database\Factories\OptionGroupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A choice a guest makes for a dish, e.g. "Size" (exactly 1) or "Sauce" (0–2). Shared between dishes.
 */
#[Fillable(['name', 'internal_name', 'min_choices', 'max_choices'])]
class OptionGroup extends Model
{
    /** @use HasFactory<OptionGroupFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_choices' => 'integer',
            'max_choices' => 'integer',
        ];
    }

    /**
     * @return HasMany<Option, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return BelongsToMany<Dish, $this>
     */
    public function dishes(): BelongsToMany
    {
        return $this->belongsToMany(Dish::class);
    }

    public function isRequired(): bool
    {
        return $this->min_choices > 0;
    }

    public function allowsSeveral(): bool
    {
        return $this->max_choices === null || $this->max_choices > 1;
    }

    public function adminLabel(): string
    {
        return $this->internal_name ? "{$this->name} ({$this->internal_name})" : $this->name;
    }

    /**
     * Human rule for the guest, e.g. "choose 1" or "up to 2".
     */
    public function choiceHint(): string
    {
        return match (true) {
            $this->min_choices > 0 && $this->min_choices === $this->max_choices => __('Choose :count', ['count' => $this->min_choices]),
            $this->min_choices > 0 && $this->max_choices === null => __('Choose at least :count', ['count' => $this->min_choices]),
            $this->min_choices > 0 => __('Choose :min to :max', ['min' => $this->min_choices, 'max' => $this->max_choices]),
            $this->max_choices !== null => __('Optional, up to :count', ['count' => $this->max_choices]),
            default => __('Optional'),
        };
    }
}
