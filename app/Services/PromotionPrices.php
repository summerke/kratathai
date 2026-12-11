<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\PromotionItem;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Which promotion prices apply on a date. When promotions overlap, the guest gets the lowest price.
 */
class PromotionPrices
{
    /**
     * The applicable promotion item per dish id on this date.
     *
     * @param  list<int>|null  $dishIds  Limit to these dishes; null for all.
     * @return Collection<int, PromotionItem>
     */
    public function on(CarbonInterface $date, ?array $dishIds = null): Collection
    {
        return PromotionItem::query()
            ->with('promotion')
            ->whereHas('promotion', fn ($query) => $query->runningOn($date))
            ->when($dishIds !== null, fn ($query) => $query->whereIn('dish_id', $dishIds))
            ->orderBy('price')
            ->orderBy('id')
            ->get()
            ->unique('dish_id')
            ->keyBy('dish_id');
    }

    /**
     * Promotions running on this date, e.g. for a banner.
     *
     * @return Collection<int, Promotion>
     */
    public function running(CarbonInterface $date): Collection
    {
        return Promotion::query()->runningOn($date)->has('items')->orderBy('ends_on')->get();
    }
}
