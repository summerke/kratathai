@php use App\Support\Money; @endphp
<x-layouts.app :title="__('Menu card')" :description="__('The menu card of Krata Thai in Deurne: starters, soups, curries, wok dishes, desserts and drinks.')">
    <section class="relative isolate overflow-hidden bg-ink py-16 text-center text-cream sm:py-20">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
        <div class="container-shop">
            <p class="font-script text-3xl text-gold">{{ $settings->shopName() }}</p>
            <h1 class="mt-2 text-5xl font-bold sm:text-6xl">{{ __('Menu card') }}</h1>
            @if ($intro = $settings->get('menu_card_intro'))
                <p class="mx-auto mt-5 max-w-xl text-lg text-cream/80">{{ $intro }}</p>
            @endif
        </div>
    </section>

    @if ($sections->isEmpty())
        <div class="container-shop py-20 text-center">
            <p class="text-lg text-subtle">{{ __('The menu card is being prepared. Come back a little later.') }}</p>
        </div>
    @else
        {{-- Jump to a section; sticks under the header while scrolling. --}}
        <nav class="sticky top-20 z-30 border-b border-line/70 bg-cream/95 backdrop-blur sm:top-24" aria-label="{{ __('Menu card sections') }}">
            <ul class="container-shop flex gap-2 overflow-x-auto py-3 [scrollbar-width:none]" role="list">
                @foreach ($sections as $section)
                    <li class="shrink-0">
                        <a href="#kaart-{{ $section->id }}" class="inline-flex min-h-10 items-center rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-accent hover:text-accent">{{ $section->name }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="container-shop py-12 sm:py-16">
            <div class="mx-auto max-w-4xl space-y-16">
                @foreach ($sections as $section)
                    <section id="kaart-{{ $section->id }}" class="scroll-mt-40 sm:scroll-mt-44" aria-labelledby="kaart-{{ $section->id }}-heading">
                        <div class="text-center">
                            <h2 id="kaart-{{ $section->id }}-heading" class="text-3xl font-bold sm:text-4xl">{{ $section->name }}</h2>
                            <div class="ornament mx-auto mt-4 max-w-xs" aria-hidden="true">
                                <svg class="size-3" viewBox="0 0 12 12" fill="currentColor"><path d="M6 0 12 6 6 12 0 6Z" /></svg>
                            </div>
                            @if ($section->description)
                                <p class="mx-auto mt-4 max-w-xl text-subtle">{{ $section->description }}</p>
                            @endif
                        </div>

                        <ul class="mt-8 grid gap-x-12 gap-y-6 md:grid-cols-2" role="list">
                            @foreach ($section->items as $item)
                                <li class="group">
                                    <div class="flex items-baseline gap-3">
                                        <h3 class="font-display text-lg font-bold leading-snug">
                                            @if ($item->code)
                                                <span class="mr-1 font-sans text-sm font-bold text-gold-dark">{{ $item->code }}</span>
                                            @endif
                                            {{ $item->name }}
                                        </h3>
                                        <span class="min-w-4 flex-1 translate-y-[-4px] border-b border-dotted border-subtle/40" aria-hidden="true"></span>
                                        @if ($item->price !== null)
                                            <span class="font-bold tabular-nums text-accent">{{ Money::format($item->price) }}</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <x-shop.spice-level :level="$item->spice_level" />
                                        @if ($item->is_vegetarian)
                                            <span class="rounded-full bg-basil/10 px-2 py-0.5 text-xs font-semibold text-basil">{{ __('Vegetarian') }}</span>
                                        @endif
                                    </div>
                                    @if ($item->description)
                                        <p class="mt-1 text-sm leading-relaxed text-subtle">{{ $item->description }}</p>
                                    @endif
                                    @if ($item->price_note)
                                        <p class="mt-0.5 text-sm italic text-subtle">{{ $item->price_note }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            <div class="mx-auto mt-20 flex max-w-4xl flex-col items-center gap-4 rounded-(--radius-card) bg-gold-soft px-6 py-10 text-center sm:px-10">
                <h2 class="text-2xl font-bold">{{ __('Hungry already?') }}</h2>
                <p class="text-ink-soft">{{ __('Reserve a table, or order online and pick it up in about 30 minutes.') }}</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('reservations.create') }}" wire:navigate class="btn-primary">{{ __('Reserve a table') }}</a>
                    <a href="{{ route('menu') }}" wire:navigate class="btn-secondary">{{ __('Order online') }}</a>
                </div>
            </div>
        </div>
    @endif
</x-layouts.app>
