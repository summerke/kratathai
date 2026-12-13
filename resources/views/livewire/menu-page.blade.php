@php
    use App\Support\Money;
    $cart = app(\App\Services\Cart::class);
    $cartCount = $cart->count();
    $today = collect($settings->openingHours()->rows())->firstWhere('is_today', true);
@endphp
<div>
    <section class="container-shop pt-4 sm:pt-6">
        <div class="relative isolate overflow-hidden rounded-[2rem] bg-ink px-6 py-12 text-cream sm:px-12 sm:py-16">
            {{-- Decorative plates, pure CSS so the hero works without photos. --}}
            <div class="pointer-events-none absolute -right-24 -top-24 -z-10 size-80 rounded-full border-[28px] border-accent/80 sm:size-[26rem]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 right-24 -z-10 hidden size-56 rounded-full bg-basil/70 sm:block" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-40 top-16 -z-10 hidden size-10 rounded-full bg-cream/90 lg:block" aria-hidden="true"></div>

            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-accent-soft/80">{{ $settings->fulfilmentEnabled(\App\Enums\FulfilmentType::Delivery) ? __('Pickup & delivery') : __('Order & pickup') }}</p>
            <h1 class="mt-4 max-w-3xl text-5xl leading-[0.95] font-bold sm:text-7xl">{{ $settings->shopName() }}</h1>
            <p class="mt-5 max-w-xl text-lg text-cream/80">{{ $settings->get('shop_tagline') ?? ($settings->fulfilmentEnabled(\App\Enums\FulfilmentType::Delivery) ? __('Order online for pickup or delivery.') : __('Order online for pickup.')) }}</p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#menu" class="btn-primary">{{ __('View the menu') }}</a>
                @if ($today)
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-cream/20 px-5 text-sm">
                        <span class="size-2 rounded-full bg-basil ring-4 ring-basil/30" aria-hidden="true"></span>
                        {{ __('Today') }} <span class="font-semibold tabular-nums">{{ $today['hours'] }}</span>
                    </span>
                @endif
            </div>
        </div>
    </section>

    <div id="menu" class="container-shop grid scroll-mt-24 gap-10 sm:scroll-mt-28 py-10 lg:grid-cols-12">
        <div class="min-w-0 lg:col-span-8">
            <div class="relative mb-6">
                <label for="menu-search" class="sr-only">{{ __('Search the menu') }}</label>
                <svg class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-subtle" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input id="menu-search" type="search" maxlength="100" wire:model.live.debounce.300ms="search" placeholder="{{ __('Search the menu, e.g. kroket or vegan') }}" autocomplete="off" class="input min-h-13 rounded-full pl-12 shadow-sm">
            </div>

            @if ($categories->isEmpty())
                <div class="card grid place-items-center px-6 py-20 text-center">
                    @if ($isSearching)
                        <h2 class="text-xl font-semibold">{{ __('Nothing found for ":search"', ['search' => $search]) }}</h2>
                        <button type="button" wire:click="$set('search', '')" class="btn-secondary mt-5">{{ __('Show the whole menu') }}</button>
                    @else
                        <h2 class="text-xl font-semibold">{{ __('The menu is being prepared') }}</h2>
                        <p class="mt-1 text-subtle">{{ __('Come back a little later.') }}</p>
                    @endif
                </div>
            @else
                @if ($promotionDishes->isNotEmpty())
                    <section id="acties" class="scroll-mt-40 pb-10 sm:scroll-mt-44" aria-labelledby="promotions-heading">
                        <h2 id="promotions-heading" class="text-3xl font-bold text-accent">{{ __('Promotions') }}</h2>
                        <p class="mt-1 text-subtle">
                            {{ $promotionItems->map->promotion->unique('id')->map(fn ($promotion) => $promotion->name.' · '.$promotion->periodLabel())->join(' — ') }}
                        </p>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2" role="list">
                            @foreach ($promotionDishes as $dish)
                                <li wire:key="promotion-{{ $dish->id }}">
                                    <x-shop.dish-card :dish="$dish" :is-favorite="in_array($dish->id, $favoriteIds, true)" :promotion="$promotionItems->get($dish->id)" />
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($favorites->isNotEmpty())
                    <section id="favorieten" class="scroll-mt-40 pb-10 sm:scroll-mt-44" aria-labelledby="favorites-heading">
                        <h2 id="favorites-heading" class="flex items-center gap-2 text-3xl font-bold">
                            <svg class="size-7 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" /></svg>
                            {{ __('Your favourites') }}
                        </h2>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2" role="list">
                            @foreach ($favorites as $dish)
                                <li wire:key="favorite-{{ $dish->id }}">
                                    <x-shop.dish-card :dish="$dish" :is-favorite="true" :promotion="$promotionItems->get($dish->id)" />
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <nav class="sticky top-20 z-30 -mx-4 sm:top-24 mb-8 overflow-x-auto bg-cream/95 px-4 py-3 backdrop-blur sm:mx-0 sm:px-0" aria-label="{{ __('Categories') }}">
                    <ul class="flex gap-2 whitespace-nowrap">
                        @foreach ($categories as $category)
                            <li><a href="#{{ $category->slug }}" class="inline-block rounded-full bg-white px-5 py-2.5 text-sm font-semibold shadow-sm ring-1 ring-line transition hover:bg-ink hover:text-cream hover:ring-ink">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                @foreach ($categories as $category)
                    <section id="{{ $category->slug }}" class="scroll-mt-40 pb-10 sm:scroll-mt-44" aria-labelledby="category-{{ $category->id }}" wire:key="category-{{ $category->id }}">
                        <div class="flex flex-wrap items-baseline gap-x-3">
                            <h2 id="category-{{ $category->id }}" class="text-3xl font-bold">{{ $category->name }}</h2>
                            @if ($category->hasDaypart())
                                <span class="text-sm text-subtle">{{ __('Served :from – :until', ['from' => $category->available_from, 'until' => $category->available_until]) }}</span>
                            @endif
                        </div>
                        @if ($category->description)
                            <p class="mt-1 text-subtle">{{ $category->description }}</p>
                        @endif

                        <ul class="mt-5 grid gap-3 sm:grid-cols-2" role="list">
                            @foreach ($category->dishes as $dish)
                                <li wire:key="dish-{{ $category->id }}-{{ $dish->id }}">
                                    <x-shop.dish-card :dish="$dish" :is-favorite="in_array($dish->id, $favoriteIds, true)" :promotion="$promotionItems->get($dish->id)" />
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            @endif
        </div>

        <aside class="hidden lg:col-span-4 lg:block">
            <div class="sticky top-28 space-y-4">
                <livewire:fulfilment-chooser />
                <livewire:order-summary />
            </div>
        </aside>
    </div>

    @if ($cartCount > 0)
        <div class="sticky bottom-0 z-30 border-t border-line bg-white/95 p-3 backdrop-blur lg:hidden">
            <a href="{{ route('cart') }}" wire:navigate class="btn-primary w-full justify-between">
                <span>{{ trans_choice('View order (:count dish)|View order (:count dishes)', $cartCount) }}</span>
                <span class="tabular-nums">{{ Money::format($cart->subtotal()) }}</span>
            </a>
        </div>
    @endif

    @if ($dish = $this->dish)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-black/40 sm:items-center sm:p-6" x-data x-on:keydown.escape.window="$wire.closeDish()" role="dialog" aria-modal="true" aria-labelledby="dish-title">
            <div class="absolute inset-0" wire:click="closeDish" aria-hidden="true"></div>
            <form wire:submit="addToCart" class="relative flex max-h-[92dvh] w-full max-w-lg flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl" x-trap.noscroll="true">
                @if ($dish->imageUrl())
                    <img src="{{ $dish->imageUrl() }}" alt="" class="aspect-[16/9] w-full object-cover">
                @endif
                <div class="overflow-y-auto p-6">
                    <div class="flex items-start justify-between gap-4">
                        <h2 id="dish-title" class="text-2xl font-semibold">{{ $dish->name }}</h2>
                        <button type="button" wire:click="closeDish" class="-m-2 grid size-10 shrink-0 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="{{ __('Close') }}">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    @if ($promotion = $this->promotionItem)
                        <p class="mt-2 flex flex-wrap items-baseline gap-x-2 rounded-xl bg-accent-soft px-3 py-2 text-sm">
                            <span class="font-bold text-accent tabular-nums">{{ Money::format($promotion->price) }}</span>
                            <span class="text-subtle line-through decoration-1 tabular-nums"><span class="sr-only">{{ __('was') }}</span>{{ Money::format($dish->price) }}</span>
                            <span class="font-medium">{{ __(':promotion, until :date', ['promotion' => $promotion->promotion->name, 'date' => $promotion->promotion->ends_on->translatedFormat('j F')]) }}</span>
                        </p>
                    @endif
                    @if ($dish->labels->isNotEmpty())
                        <div class="mt-2 flex flex-wrap gap-1">
                            @foreach ($dish->labels as $label)
                                <x-shop.dish-label :label="$label" />
                            @endforeach
                        </div>
                    @endif
                    @if ($dish->description)
                        <p class="mt-3 text-ink-soft">{{ $dish->description }}</p>
                    @endif
                    <p class="mt-3 text-sm text-subtle" aria-live="polite">
                        <span class="font-medium text-ink">{{ __('Allergens') }}:</span>
                        {{ $this->dishAllergens->isEmpty() ? __('none') : $this->dishAllergens->map->getLabel()->join(', ') }}
                        @if ($dish->optionGroups->isNotEmpty())
                            <span class="block text-xs">{{ __('Including your choices below.') }}</span>
                        @endif
                    </p>
                    @if ($dish->isSoldOutToday())
                        <p class="mt-3 rounded-xl bg-red-50 px-4 py-3 text-sm text-danger">{{ __('Sold out today. You can still order it for another day.') }}</p>
                    @endif

                    @foreach ($dish->optionGroups as $group)
                        <fieldset class="mt-6" wire:key="group-{{ $group->id }}">
                            <legend class="flex w-full items-baseline justify-between gap-3">
                                <span class="font-semibold">{{ $group->name }}</span>
                                <span @class(['text-xs', 'font-semibold text-accent' => $group->isRequired(), 'text-subtle' => ! $group->isRequired()])>{{ $group->choiceHint() }}</span>
                            </legend>
                            <div class="mt-2 divide-y divide-line rounded-2xl border border-line">
                                @foreach ($group->options as $option)
                                    <label class="flex cursor-pointer items-center gap-3 px-4 py-3" wire:key="option-{{ $option->id }}">
                                        @if ($group->max_choices === 1)
                                            <input type="radio" wire:model.live="selection.{{ $group->id }}" value="{{ $option->id }}" class="size-4 accent-ink">
                                        @else
                                            <input type="checkbox" wire:model.live="selection.{{ $group->id }}" value="{{ $option->id }}" class="size-4 rounded accent-ink">
                                        @endif
                                        <span class="flex-1">
                                            {{ $option->name }}
                                            @if ($option->allergens?->isNotEmpty())
                                                <span class="block text-xs text-subtle">{{ __('Contains :allergens', ['allergens' => mb_strtolower($option->allergens->map->getLabel()->join(', '))]) }}</span>
                                            @endif
                                        </span>
                                        @if ($option->price > 0)
                                            <span class="text-sm text-subtle tabular-nums">+ {{ Money::format($option->price) }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    @if ($dish->ingredients->isNotEmpty())
                        <fieldset class="mt-6">
                            <legend class="flex w-full items-baseline justify-between gap-3">
                                <span class="font-semibold">{{ __('Leave out') }}</span>
                                <span class="text-xs text-subtle">{{ __('Tick what to leave out') }}</span>
                            </legend>
                            <div class="mt-2 divide-y divide-line rounded-2xl border border-line">
                                @foreach ($dish->ingredients as $ingredient)
                                    <label class="flex cursor-pointer items-center gap-3 px-4 py-3" wire:key="ingredient-{{ $ingredient->id }}">
                                        <input type="checkbox" wire:model.live="without" value="{{ $ingredient->id }}" class="size-4 rounded accent-ink">
                                        <span class="flex-1">{{ $ingredient->removalText() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    @if ($dish->allows_note)
                        <div class="mt-6">
                            <label for="note" class="label">{{ __('Note for the kitchen') }} <span class="font-normal text-subtle">({{ __('optional') }})</span></label>
                            <input id="note" type="text" wire:model="note" maxlength="200" placeholder="{{ __('e.g. no onion') }}" class="input">
                        </div>
                    @endif

                    @error('selection')
                        <p class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 border-t border-line p-4">
                    <div class="flex items-center rounded-full border border-line">
                        <button type="button" wire:click="$set('quantity', {{ max(1, $quantity - 1) }})" class="grid size-11 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="{{ __('Decrease quantity') }}">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" /></svg>
                        </button>
                        <span class="w-8 text-center font-medium tabular-nums">{{ $quantity }}</span>
                        <button type="button" wire:click="$set('quantity', {{ min(20, $quantity + 1) }})" class="grid size-11 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="{{ __('Increase quantity') }}">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
                        </button>
                    </div>
                    <button type="submit" class="btn-primary flex-1 justify-between" wire:loading.attr="disabled" wire:target="addToCart">
                        <span>{{ __('Add') }}</span>
                        <span class="tabular-nums">{{ Money::format($this->dishTotal) }}</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
