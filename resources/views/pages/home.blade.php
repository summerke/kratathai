@php use App\Support\Money; @endphp
<x-layouts.app :description="__('Krata Thai: authentic Thai food in the heart of Deurne. Reserve a table, view the menu card or order online for pickup.')">
    {{-- Hero --}}
    <section class="relative isolate overflow-hidden bg-ink text-cream" aria-labelledby="hero-heading">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-70" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-gradient-to-t from-ink to-transparent" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-40 top-1/2 -z-10 size-[36rem] -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgb(231_39_45/0.45),transparent_65%)]" aria-hidden="true"></div>

        <div class="container-shop grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-12 lg:py-28">
            <div class="lg:col-span-7">
                <p class="font-script text-3xl text-gold sm:text-4xl">{{ __('Sawasdee kha!') }}</p>
                <h1 id="hero-heading" class="mt-3 text-5xl leading-[1.02] font-bold sm:text-6xl lg:text-7xl">{{ __('Thai food in the heart of Deurne') }}</h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-cream/80">{{ __('Johan and Wanida welcome you. Authentic recipes, ingredients from specialist suppliers and an open kitchen where you watch Wanida cook.') }}</p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ route('menu') }}" wire:navigate class="btn-primary min-h-12 px-7 text-base">
                        {{ __('Order online') }}
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                    @if ($settings->reservationsEnabled())
                        <a href="{{ route('reservations.create') }}" wire:navigate class="btn min-h-12 border border-gold/60 px-7 text-base text-cream hover:border-gold hover:bg-gold/10">{{ __('Reserve a table') }}</a>
                    @endif
                </div>
                <div class="mt-6">
                    <x-shop.opening-status inverted />
                </div>
            </div>

            <div class="relative lg:col-span-5" aria-hidden="true">
                @php $photos = $featuredDishes->filter(fn ($dish) => $dish->imageUrl())->take(3)->values(); @endphp
                @if ($photos->count() >= 3)
                    <div class="relative mx-auto grid max-w-md grid-cols-2 gap-4">
                        <img src="{{ $photos[0]->imageUrl() }}" alt="" class="col-span-2 aspect-[4/3] w-full rounded-[1.75rem] object-cover shadow-2xl ring-1 ring-gold/30" fetchpriority="high">
                        <img src="{{ $photos[1]->imageUrl() }}" alt="" loading="lazy" class="aspect-square w-full rounded-[1.5rem] object-cover shadow-xl ring-1 ring-gold/30">
                        <img src="{{ $photos[2]->imageUrl() }}" alt="" loading="lazy" class="aspect-square w-full translate-y-6 rounded-[1.5rem] object-cover shadow-xl ring-1 ring-gold/30">
                    </div>
                @else
                    <div class="mx-auto grid aspect-square max-w-sm place-items-center rounded-full border-[18px] border-brand-red/80 bg-ink-soft/40 shadow-2xl">
                        <x-shop.logo :shop-name="$settings->shopName()" inverted class="scale-[2.2]" />
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- The three things guests come for --}}
    <section class="container-shop -mt-10 relative z-10" aria-label="{{ __('Quick links') }}">
        <ul class="grid gap-4 md:grid-cols-3" role="list">
            @foreach ([
                ['route' => 'menu', 'title' => __('Order & pickup'), 'text' => __('Order your dishes online; they are ready in about 30 minutes.'), 'cta' => __('Order online'), 'icon' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z'],
                ['route' => 'reservations.create', 'title' => __('Reserve your table'), 'text' => __('Make sure you and your company have a place at the table.'), 'cta' => __('Reserve a table'), 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
                ['route' => 'menu-card', 'title' => __('View the menu card'), 'text' => __('Our extensive Thai menu card, from saté to curry and dessert.'), 'cta' => __('To the menu card'), 'icon' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25'],
            ] as $card)
                <li>
                    <a href="{{ route($card['route']) }}" wire:navigate class="card group flex h-full flex-col p-6 transition duration-300 ease-out-soft hover:-translate-y-1 hover:shadow-xl sm:p-7">
                        <span class="grid size-12 place-items-center rounded-2xl bg-accent-soft text-accent transition group-hover:bg-accent group-hover:text-white" aria-hidden="true">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                        </span>
                        <span class="mt-5 font-display text-xl font-bold">{{ $card['title'] }}</span>
                        <span class="mt-2 text-subtle">{{ $card['text'] }}</span>
                        <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-bold text-accent">
                            {{ $card['cta'] }}
                            <svg class="size-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- About --}}
    <section class="container-shop grid items-center gap-12 py-20 sm:py-24 lg:grid-cols-2" aria-labelledby="about-heading">
        <div>
            <x-shop.section-heading :eyebrow="__('A Thai pan')" :title="__('A piece of Thailand in Deurne')" id="about-heading" />
            <div class="mt-6 space-y-4 text-lg leading-relaxed text-ink-soft">
                <p>{{ __('Krata Thai means "Thai pan". With an extensive Thai menu we bring a piece of Thailand to Deurne: eat with us, or pick up your streetfood and dishes.') }}</p>
                <p>{{ __('Original preparation methods and ingredients from specialist suppliers give you the authentic Thai taste. And thanks to our open kitchen you look straight through a large arched window at Wanida, who cooks with years of experience.') }}</p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('menu-card') }}" wire:navigate class="btn-secondary">{{ __('View the menu card') }}</a>
                <a href="{{ route('catering') }}" wire:navigate class="btn-ghost">{{ __('Catering & parties') }}</a>
            </div>
        </div>
        <dl class="grid grid-cols-2 gap-4">
            @foreach ([
                ['value' => __('Open'), 'label' => __('kitchen: watch Wanida at work')],
                ['value' => '±30 min', 'label' => __('until your pickup order is ready')],
                ['value' => '60+', 'label' => __('dishes and drinks on the menu card')],
                ['value' => __('Fresh'), 'label' => __('ingredients from specialist suppliers')],
            ] as $fact)
                <div @class(['rounded-(--radius-card) p-6', 'bg-ink text-cream' => $loop->index === 0 || $loop->index === 3, 'bg-gold-soft' => $loop->index === 1 || $loop->index === 2])>
                    <dt class="sr-only">{{ $fact['label'] }}</dt>
                    <dd>
                        <span @class(['block font-display text-3xl font-bold', 'text-gold' => $loop->index === 0 || $loop->index === 3, 'text-accent' => $loop->index === 1 || $loop->index === 2])>{{ $fact['value'] }}</span>
                        <span @class(['mt-1 block text-sm', 'text-cream/75' => $loop->index === 0 || $loop->index === 3, 'text-ink-soft' => $loop->index === 1 || $loop->index === 2])>{{ $fact['label'] }}</span>
                    </dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- From the order menu --}}
    @if ($featuredDishes->isNotEmpty())
        <section class="bg-muted/60 py-20 sm:py-24" aria-labelledby="featured-heading">
            <div class="container-shop">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-shop.section-heading :eyebrow="__('Straight from the wok')" :title="__('Order for pickup')" id="featured-heading">
                        {{ $settings->onlinePaymentAvailable() ? __('A taste of our order menu. Pick your time, pay with iDEAL and pick it up hot.') : __('A taste of our order menu. Pick your time and pick it up hot.') }}
                    </x-shop.section-heading>
                    <a href="{{ route('menu') }}" wire:navigate class="btn-primary">{{ __('All dishes') }}</a>
                </div>
                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" role="list">
                    @foreach ($featuredDishes as $dish)
                        <li>
                            <a href="{{ route('menu') }}" wire:navigate class="card group flex h-full flex-col overflow-hidden transition duration-300 ease-out-soft hover:-translate-y-0.5 hover:shadow-lg">
                                <span class="relative block aspect-[16/10] overflow-hidden bg-muted">
                                    @if ($dish->imageUrl())
                                        <img src="{{ $dish->imageUrl() }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 ease-out-soft group-hover:scale-105">
                                    @else
                                        <span class="pattern-lattice grid size-full place-items-center bg-ink font-script text-5xl text-gold" aria-hidden="true">{{ mb_substr($dish->name, 0, 1) }}</span>
                                    @endif
                                </span>
                                <span class="flex flex-1 flex-col p-5">
                                    <span class="flex items-start justify-between gap-3">
                                        <span class="font-display text-lg font-bold">{{ $dish->name }}</span>
                                        <span class="font-bold tabular-nums text-accent">{{ Money::format($dish->price) }}</span>
                                    </span>
                                    @if ($dish->description)
                                        <span class="mt-1 line-clamp-2 text-sm text-subtle">{{ $dish->description }}</span>
                                    @endif
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Japanese BBQ, hotpot and parties --}}
    <section class="container-shop py-20 sm:py-24" aria-labelledby="experience-heading">
        <div class="relative isolate overflow-hidden rounded-[2rem] bg-ink px-6 py-14 text-cream sm:px-12 lg:px-16">
            <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <x-shop.section-heading :eyebrow="__('Together at the table')" :title="__('Japanese BBQ, Thai hotpot and parties')" id="experience-heading" inverted>
                    {{ __('Grill at your table or share a bubbling Thai hotpot. Celebrating a birthday, wedding or anniversary? We gladly cater for you, here or at your place.') }}
                </x-shop.section-heading>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="{{ route('catering') }}" wire:navigate class="btn-primary">{{ __('Catering & parties') }}</a>
                    <a href="{{ route('reservations.create') }}" wire:navigate class="btn border border-gold/60 text-cream hover:bg-gold/10">{{ __('Reserve a table') }}</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Visit --}}
    <section class="container-shop grid gap-10 pb-4 lg:grid-cols-3" aria-labelledby="visit-heading">
        <div class="lg:col-span-1">
            <x-shop.section-heading :eyebrow="__('Welcome')" :title="__('Visit us')" id="visit-heading" />
            @if ($address = $settings->get('address'))
                <p class="mt-5 whitespace-pre-line text-lg">{{ $address }}</p>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($settings->shopName().' '.str_replace("\n", ' ', $address)) }}" target="_blank" rel="noopener" class="mt-2 inline-flex min-h-11 items-center gap-1.5 font-semibold text-accent underline-offset-4 hover:underline">
                    {{ __('Plan your route') }}
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                    <span class="sr-only">({{ __('opens in a new tab') }})</span>
                </a>
            @endif
            @if ($phone = $settings->get('contact_phone'))
                <p class="mt-5"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-lg font-semibold hover:text-accent">{{ $phone }}</a></p>
            @endif
        </div>
        <div class="card p-6 sm:p-8 lg:col-span-2">
            <h3 class="text-xl font-bold">{{ __('Opening hours') }}</h3>
            <dl class="mt-4 divide-y divide-line">
                @foreach ($settings->openingHours()->rows() as $row)
                    <div @class(['flex justify-between gap-4 py-2.5', 'font-bold text-accent' => $row['is_today']])>
                        <dt class="capitalize">{{ $row['label'] }}@if ($row['is_today']) <span class="ml-1 rounded-full bg-accent-soft px-2 py-0.5 text-xs">{{ __('today') }}</span>@endif</dt>
                        <dd class="tabular-nums">{{ $row['hours'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
</x-layouts.app>
