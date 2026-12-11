<?php

namespace App\Models;

use App\Enums\Allergen;
use App\Enums\DishLabel;
use Carbon\CarbonInterface;
use Database\Factories\DishFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id', 'name', 'description', 'image_path', 'price', 'vat_rate', 'labels', 'allergens',
    'allows_note', 'kitchen_points', 'is_active', 'sold_out_on', 'sort_order',
])]
class Dish extends Model
{
    /** @use HasFactory<DishFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'vat_rate' => 'integer',
            'labels' => AsEnumCollection::of(DishLabel::class),
            'allergens' => AsEnumCollection::of(Allergen::class),
            'allows_note' => 'boolean',
            'kitchen_points' => 'integer',
            'is_active' => 'boolean',
            'sold_out_on' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany<OptionGroup, $this>
     */
    public function optionGroups(): BelongsToMany
    {
        return $this->belongsToMany(OptionGroup::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }

    /**
     * The dish's own allergens plus those of the chosen options, in the order of the EU list.
     *
     * @param  iterable<Option>  $options
     * @return Collection<int, Allergen>
     */
    public function allergensWith(iterable $options): Collection
    {
        $present = collect($options)
            ->flatMap(fn (Option $option) => $option->allergens ?? [])
            ->merge($this->allergens ?? [])
            ->map(fn (Allergen $allergen): string => $allergen->value)
            ->unique();

        return collect(Allergen::cases())->filter(fn (Allergen $allergen): bool => $present->contains($allergen->value))->values();
    }

    /**
     * @return HasMany<PromotionItem, $this>
     */
    public function promotionItems(): HasMany
    {
        return $this->hasMany(PromotionItem::class);
    }

    /**
     * Ingredients the guest can leave out.
     *
     * @return HasMany<DishIngredient, $this>
     */
    public function ingredients(): HasMany
    {
        return $this->hasMany(DishIngredient::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<Dish>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * "Sold out today" only applies to slots on that date, so it switches itself off the next day.
     */
    public function isSoldOutOn(CarbonInterface $date): bool
    {
        return $this->sold_out_on !== null && $this->sold_out_on->isSameDay($date);
    }

    public function isSoldOutToday(): bool
    {
        return $this->isSoldOutOn(today());
    }

    /**
     * Whether a guest can get this dish in the slot starting at this moment.
     */
    public function isAvailableFor(CarbonInterface $slotStart): bool
    {
        return $this->is_active
            && ! $this->trashed()
            && ! $this->isSoldOutOn($slotStart)
            && $this->category !== null
            && $this->category->is_active
            && $this->category->isServedAt($slotStart->format('H:i'));
    }

    /**
     * An uploaded photo, or a full URL for a photo hosted elsewhere (the demo menu links to the current website).
     */
    public function imageUrl(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        if (str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
