<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Exceptions\ShopException;
use App\Models\DeliveryZone;
use App\Models\Dish;
use App\Models\DishIngredient;
use App\Models\Option;
use App\Models\OptionGroup;
use App\Support\CartLine;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * The guest's order in progress, kept in the session: the lines plus pickup or delivery (with postal code).
 *
 * @phpstan-type StoredLine array{dish_id: int, option_ids: list<int>, note: ?string, quantity: int, removed_ingredient_ids?: list<int>}
 */
class Cart
{
    private const string LINES_KEY = 'cart';

    private const string FULFILMENT_KEY = 'cart_fulfilment';

    public function __construct(
        private readonly Session $session,
        private readonly ShopSettings $settings,
        private readonly PromotionPrices $promotionPrices,
    ) {}

    /**
     * @param  list<int>  $optionIds
     * @param  list<int>  $removedIngredientIds  Ingredients of this dish the guest leaves out.
     *
     * @throws ShopException
     */
    public function add(Dish $dish, array $optionIds = [], ?string $note = null, int $quantity = 1, array $removedIngredientIds = []): void
    {
        if (! $this->settings->acceptsOrders()) {
            throw new ShopException(__('We are not taking orders at the moment.'));
        }

        if (! $dish->is_active || $dish->trashed() || ! $dish->category?->is_active) {
            throw new ShopException(__('This dish is no longer available.'));
        }

        $options = $this->validatedOptions($dish, $optionIds);
        $removedIngredientIds = $this->validatedRemovedIngredients($dish, $removedIngredientIds);
        $note = $dish->allows_note && filled($note) ? mb_substr(trim((string) $note), 0, 200) : null;
        $optionIds = $options->pluck('id')->sort()->values()->all();
        $key = $this->keyFor($dish, $optionIds, $removedIngredientIds, $note);
        $lines = $this->storedLines();

        $lines[$key] = [
            'dish_id' => $dish->id,
            'option_ids' => $optionIds,
            'removed_ingredient_ids' => $removedIngredientIds,
            'note' => $note,
            'quantity' => min(99, ($lines[$key]['quantity'] ?? 0) + max(1, $quantity)),
        ];

        $this->session->put(self::LINES_KEY, $lines);
    }

    public function update(string $key, int $quantity): void
    {
        $lines = $this->storedLines();

        if (! isset($lines[$key])) {
            return;
        }

        if ($quantity < 1) {
            $this->remove($key);

            return;
        }

        $lines[$key]['quantity'] = min(99, $quantity);
        $this->session->put(self::LINES_KEY, $lines);
    }

    public function remove(string $key): void
    {
        $lines = $this->storedLines();
        unset($lines[$key]);
        $this->session->put(self::LINES_KEY, $lines);
    }

    public function clear(): void
    {
        $this->session->forget(self::LINES_KEY);
    }

    /**
     * Lines whose dish or options have disappeared are dropped silently.
     *
     * @param  CarbonInterface|null  $pricesOn  Date whose promotion prices apply: the slot date at checkout, else today.
     * @return Collection<int, CartLine>
     */
    public function lines(?CarbonInterface $pricesOn = null): Collection
    {
        $stored = $this->storedLines();

        if ($stored === []) {
            return collect();
        }

        $dishIds = array_values(array_unique(array_column($stored, 'dish_id')));
        $dishes = Dish::query()->with(['category', 'optionGroups.options', 'ingredients'])->whereIn('id', $dishIds)->get()->keyBy('id');
        $promotionItems = $this->promotionPrices->on($pricesOn ?? today(), $dishIds);

        return collect($stored)->map(function (array $line, string $key) use ($dishes, $promotionItems): ?CartLine {
            /** @var Dish|null $dish */
            $dish = $dishes->get($line['dish_id']);

            if ($dish === null || ! $dish->is_active) {
                return null;
            }

            $available = $dish->optionGroups->flatMap(fn (OptionGroup $group) => $group->options->each(fn (Option $option) => $option->setRelation('group', $group)))->keyBy('id');
            $options = collect($line['option_ids'])->map(fn (int $id): ?Option => $available->get($id));

            $removedIngredients = collect($line['removed_ingredient_ids'] ?? [])->map(fn (int $id): ?DishIngredient => $dish->ingredients->firstWhere('id', $id));

            // A choice or left-out ingredient that no longer exists: drop the line rather than make something else.
            if ($options->contains(null) || $removedIngredients->contains(null)) {
                return null;
            }

            return new CartLine($key, $dish, $options->values(), $line['note'], $line['quantity'], $removedIngredients->values(), $promotionItems->get($dish->id));
        })->filter()->values();
    }

    public function count(): int
    {
        return (int) array_sum(array_column($this->storedLines(), 'quantity'));
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    public function subtotal(): int
    {
        return $this->lines()->sum(fn (CartLine $line): int => $line->total());
    }

    /**
     * How heavily this order counts towards slot capacity: 1, or the kitchen points of its dishes.
     *
     * @param  Collection<int, CartLine>|null  $lines
     */
    public function capacityWeight(?Collection $lines = null): int
    {
        if (! $this->settings->capacityInPoints()) {
            return 1;
        }

        return max(1, ($lines ?? $this->lines())->sum(fn (CartLine $line): int => $line->kitchenPoints()));
    }

    public function choosePickup(): void
    {
        $this->session->put(self::FULFILMENT_KEY, ['type' => FulfilmentType::Pickup->value, 'postal_code' => $this->postalCode()]);
    }

    /**
     * @throws ShopException When the postal code is invalid or outside every delivery zone.
     */
    public function chooseDelivery(string $postalCode): DeliveryZone
    {
        if (! DeliveryZone::isValidPostalCode($postalCode)) {
            throw new ShopException(__('Enter a Dutch postal code, e.g. 1234 AB.'));
        }

        $zone = DeliveryZone::forPostalCode($postalCode);

        if ($zone === null) {
            throw new ShopException(__('Sorry, we do not deliver to this postal code. You can still pick up your order.'));
        }

        $this->session->put(self::FULFILMENT_KEY, ['type' => FulfilmentType::Delivery->value, 'postal_code' => DeliveryZone::normalizePostalCode($postalCode)]);

        return $zone;
    }

    public function fulfilmentType(): ?FulfilmentType
    {
        $type = FulfilmentType::tryFrom((string) ($this->session->get(self::FULFILMENT_KEY)['type'] ?? ''));

        return $type !== null && $this->settings->fulfilmentEnabled($type) ? $type : null;
    }

    public function postalCode(): ?string
    {
        return $this->session->get(self::FULFILMENT_KEY)['postal_code'] ?? null;
    }

    public function deliveryZone(): ?DeliveryZone
    {
        if ($this->fulfilmentType() !== FulfilmentType::Delivery || $this->postalCode() === null) {
            return null;
        }

        return DeliveryZone::forPostalCode($this->postalCode());
    }

    public function deliveryCost(?int $subtotal = null): int
    {
        return $this->deliveryZone()?->deliveryCostFor($subtotal ?? $this->subtotal()) ?? 0;
    }

    /**
     * Amount still needed to reach the zone's minimum order, or 0.
     */
    public function missingForMinimum(?int $subtotal = null): int
    {
        $zone = $this->deliveryZone();

        return $zone === null ? 0 : max(0, $zone->minimum_order - ($subtotal ?? $this->subtotal()));
    }

    /**
     * @param  list<int>  $optionIds
     * @return Collection<int, Option>
     *
     * @throws ShopException When a choice does not belong to the dish or a group's minimum/maximum is not met.
     */
    public function validatedOptions(Dish $dish, array $optionIds): Collection
    {
        $optionIds = array_values(array_unique(array_map('intval', $optionIds)));
        $groups = $dish->optionGroups()->with(['options' => fn ($query) => $query->where('is_active', true)])->get();
        $chosen = collect();

        foreach ($groups as $group) {
            $inGroup = $group->options->whereIn('id', $optionIds)->each(fn (Option $option) => $option->setRelation('group', $group));
            $count = $inGroup->count();

            if ($count < $group->min_choices || ($group->max_choices !== null && $count > $group->max_choices)) {
                throw new ShopException(__('":group": :hint.', ['group' => $group->name, 'hint' => mb_strtolower($group->choiceHint())]));
            }

            $chosen = $chosen->merge($inGroup);
        }

        if ($chosen->count() !== count($optionIds)) {
            throw new ShopException(__('One of the chosen options is no longer available.'));
        }

        return $chosen->values();
    }

    /**
     * @param  list<int>  $removedIngredientIds
     * @return list<int>
     *
     * @throws ShopException When an ingredient is not on this dish.
     */
    private function validatedRemovedIngredients(Dish $dish, array $removedIngredientIds): array
    {
        $removedIngredientIds = array_values(array_unique(array_map('intval', $removedIngredientIds)));
        $onDish = $dish->ingredients()->whereIn('id', $removedIngredientIds)->pluck('id')->sort()->values()->all();

        if (count($onDish) !== count($removedIngredientIds)) {
            throw new ShopException(__('One of the chosen options is no longer available.'));
        }

        return $onDish;
    }

    /**
     * @param  list<int>  $optionIds
     * @param  list<int>  $removedIngredientIds
     */
    private function keyFor(Dish $dish, array $optionIds, array $removedIngredientIds, ?string $note): string
    {
        return $dish->id.'-'.substr(md5(implode(',', $optionIds).'|'.implode(',', $removedIngredientIds).'|'.$note), 0, 10);
    }

    /**
     * @return array<string, StoredLine>
     */
    private function storedLines(): array
    {
        return $this->session->get(self::LINES_KEY, []);
    }
}
