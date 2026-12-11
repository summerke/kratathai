<?php

namespace App\Livewire;

use App\Enums\Allergen;
use App\Exceptions\ShopException;
use App\Models\Category;
use App\Models\Dish;
use App\Models\OptionGroup;
use App\Models\PromotionItem;
use App\Models\User;
use App\Services\Cart;
use App\Services\PromotionPrices;
use App\Services\ShopSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * The menu: categories with dishes, and the dialog to choose options for a dish before adding it.
 */
class MenuPage extends Component
{
    public ?int $dishId = null;

    /**
     * Chosen options per option group id: one id for a single choice, a list of ids for several.
     *
     * @var array<int|string, int|string|list<int|string>|null>
     */
    public array $selection = [];

    /**
     * Ids of the dish's ingredients the guest leaves out.
     *
     * @var list<int|string>
     */
    public array $without = [];

    public string $note = '';

    public int $quantity = 1;

    private const int MAX_SEARCH_LENGTH = 100;

    #[Url(as: 'zoek', except: '')]
    public string $search = '';

    public function openDish(int $dishId): void
    {
        $this->resetErrorBag();
        $this->dishId = $dishId;
        $this->note = '';
        $this->quantity = 1;
        $this->selection = [];
        $this->without = [];
        unset($this->dish, $this->promotionItem);

        // Preselect the first choice of groups where exactly one is required (e.g. size).
        foreach ($this->dish?->optionGroups ?? [] as $group) {
            $this->selection[$group->id] = $group->min_choices === 1 && $group->max_choices === 1 ? $group->options->first()?->id : [];
        }
    }

    /**
     * Guests are sent to log in first; they come back to the menu afterwards.
     */
    public function toggleFavorite(int $dishId): void
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            session()->put('url.intended', route('menu'));
            $this->redirectRoute('login', navigate: true);

            return;
        }

        $dish = Dish::query()->active()->findOrFail($dishId);
        $changes = $user->favoriteDishes()->toggle([$dish->id => ['created_at' => now()]]);
        $added = $changes['attached'] !== [];

        $this->dispatch('notify', message: $added
            ? __(':dish is one of your favourites now.', ['dish' => $dish->name])
            : __(':dish is no longer a favourite.', ['dish' => $dish->name]));
    }

    public function closeDish(): void
    {
        $this->dishId = null;
        unset($this->dish, $this->promotionItem);
    }

    #[Computed]
    public function dish(): ?Dish
    {
        if ($this->dishId === null) {
            return null;
        }

        return Dish::query()
            ->active()
            ->with(['category', 'ingredients', 'optionGroups.options' => fn ($query) => $query->where('is_active', true)])
            ->find($this->dishId);
    }

    /**
     * Today's promotion for the open dish, if one runs.
     */
    #[Computed]
    public function promotionItem(): ?PromotionItem
    {
        return $this->dishId === null ? null : app(PromotionPrices::class)->on(today(), [$this->dishId])->get($this->dishId);
    }

    /**
     * Price of the dish with the current choices, times the quantity.
     */
    #[Computed]
    public function dishTotal(): int
    {
        $dish = $this->dish;

        if ($dish === null) {
            return 0;
        }

        $chosenIds = $this->chosenOptionIds();
        $extra = $dish->optionGroups->flatMap(fn (OptionGroup $group) => $group->options)->whereIn('id', $chosenIds)->sum('price');

        return (($this->promotionItem?->price ?? $dish->price) + (int) $extra) * max(1, $this->quantity);
    }

    /**
     * Allergens of the dish as the guest is composing it: its own plus those of the chosen options.
     *
     * @return Collection<int, Allergen>
     */
    #[Computed]
    public function dishAllergens(): Collection
    {
        $dish = $this->dish;

        if ($dish === null) {
            return collect();
        }

        $chosenIds = $this->chosenOptionIds();

        return $dish->allergensWith($dish->optionGroups->flatMap(fn (OptionGroup $group) => $group->options)->whereIn('id', $chosenIds));
    }

    public function addToCart(Cart $cart): void
    {
        $dish = $this->dish;

        if ($dish === null) {
            return;
        }

        try {
            $cart->add($dish, $this->chosenOptionIds(), $this->note, max(1, min(20, $this->quantity)), array_map('intval', $this->without));
        } catch (ShopException $exception) {
            $this->addError('selection', $exception->getMessage());

            return;
        }

        $this->closeDish();
        $this->dispatch('cart-updated');
        $this->dispatch('notify', message: __(':dish added to your order.', ['dish' => $dish->name]));
    }

    /**
     * @return list<int>
     */
    private function chosenOptionIds(): array
    {
        return collect($this->selection)
            ->flatten()
            ->filter(fn (mixed $id): bool => filled($id))
            ->map(fn (mixed $id): int => (int) $id)
            ->values()
            ->all();
    }

    public function render(ShopSettings $settings): View
    {
        $term = mb_substr(trim($this->search), 0, self::MAX_SEARCH_LENGTH);
        $matchesSearch = function (Builder $query) use ($term): void {
            if ($term === '') {
                return;
            }

            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(fn (Builder $query) => $query
                ->where('dishes.name', 'like', $like)
                ->orWhere('dishes.description', 'like', $like)
                ->orWhereHas('category', fn (Builder $query) => $query->where('name', 'like', $like)));
        };

        /** @var EloquentCollection<int, Category> $categories */
        $categories = Category::query()
            ->active()
            ->with(['dishes' => fn ($query) => $query->active()->tap($matchesSearch)])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Category $category): bool => $category->dishes->isNotEmpty());

        $user = Auth::user();
        $favoriteIds = $user instanceof User ? $user->favoriteDishes()->pluck('dishes.id')->all() : [];

        // Favourites lead the menu, in the order of the menu itself.
        $menuDishes = $categories->flatMap(fn (Category $category) => $category->dishes);
        $favorites = $menuDishes->filter(fn (Dish $dish): bool => in_array($dish->id, $favoriteIds, true))->values();
        $promotionItems = app(PromotionPrices::class)->on(today(), $menuDishes->pluck('id')->all());

        return view('livewire.menu-page', [
            'categories' => $categories,
            'favorites' => $favorites,
            'promotionItems' => $promotionItems,
            'promotionDishes' => $menuDishes->filter(fn (Dish $dish): bool => $promotionItems->has($dish->id))->unique('id')->values(),
            'favoriteIds' => $favoriteIds,
            'isSearching' => $term !== '',
            'settings' => $settings,
        ])->title(__('Menu'));
    }
}
