@props(['shopName'])
@php
    $links = [
        ['route' => 'home', 'label' => __('Home')],
        ['route' => 'menu-card', 'label' => __('Menu card')],
        ['route' => 'menu', 'label' => __('Order & pickup')],
        ['route' => 'reservations.create', 'label' => __('Reserve')],
        ['route' => 'catering', 'label' => __('Catering & parties')],
    ];
@endphp
<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 border-b border-line/70 bg-cream/90 backdrop-blur supports-[backdrop-filter]:bg-cream/80">
    <div class="container-shop flex h-20 items-center gap-4 sm:h-24">
        <a href="{{ route('home') }}" wire:navigate class="rounded-lg" aria-label="{{ $shopName }}, {{ __('home') }}">
            <x-shop.logo :shop-name="$shopName" class="h-16 sm:h-20" />
        </a>

        <nav class="ml-6 hidden items-center gap-1 lg:flex" aria-label="{{ __('Main navigation') }}">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" wire:navigate @if (request()->routeIs($link['route'])) aria-current="page" @endif
                    @class(['relative rounded-full px-3 py-2 text-sm font-semibold transition hover:text-accent', 'text-accent' => request()->routeIs($link['route'])])>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-1">
            @auth
                <a href="{{ route('account.orders') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 rounded-full px-3 text-sm font-medium transition hover:bg-white" aria-label="{{ __('My orders') }}">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    <span class="hidden xl:inline">{{ __('My orders') }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 rounded-full px-3 text-sm font-medium transition hover:bg-white" aria-label="{{ __('Log in') }}">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    <span class="hidden xl:inline">{{ __('Log in') }}</span>
                </a>
            @endauth
            <livewire:cart-counter />
            <button type="button" @click="open = ! open" class="grid size-11 cursor-pointer place-items-center rounded-full transition hover:bg-white lg:hidden" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="{{ __('Menu') }}">
                <svg x-show="! open" class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                <svg x-show="open" x-cloak class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" x-show="open" x-cloak x-transition.opacity.duration.150ms class="border-t border-line/70 bg-cream lg:hidden" aria-label="{{ __('Main navigation') }}">
        <ul class="container-shop grid gap-1 py-3" role="list">
            @foreach ($links as $link)
                <li>
                    <a href="{{ route($link['route']) }}" wire:navigate @click="open = false" @if (request()->routeIs($link['route'])) aria-current="page" @endif
                        @class(['flex min-h-12 items-center rounded-xl px-4 text-base font-semibold transition hover:bg-white', 'bg-white text-accent' => request()->routeIs($link['route'])])>{{ $link['label'] }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
</header>
