@php
    // A planned holiday goes before the popups the owner made by hand.
    $popup = app(\App\Services\HolidayPopup::class)->current() ?? \App\Models\Announcement::query()
        ->visible()
        ->displayedAs(\App\Enums\AnnouncementDisplay::Popup)
        ->orderBy('sort_order')
        ->first();
@endphp

@if ($popup)
    {{-- Remembered per browser session, so it greets each visit once instead of every page. --}}
    <div
        x-data="{
            open: false,
            init() { this.open = sessionStorage.getItem(@js($popup->dismissKey())) === null },
            close() { this.open = false; sessionStorage.setItem(@js($popup->dismissKey()), '1') },
        }"
        x-show="open"
        x-cloak
        x-on:keydown.escape.window="close()"
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="popup-title"
    >
        <div x-show="open" x-transition.opacity.duration.200ms x-on:click="close()" class="absolute inset-0 bg-ink/60 backdrop-blur-sm" aria-hidden="true"></div>

        <div
            x-show="open"
            x-transition:enter="transition duration-300 ease-out-soft"
            x-transition:enter-start="translate-y-2 scale-95 opacity-0"
            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition duration-150 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="scale-95 opacity-0"
            x-trap.noscroll="open"
            class="relative flex max-h-[85dvh] w-full max-w-lg flex-col overflow-hidden rounded-3xl bg-surface shadow-2xl"
        >
            <div class="h-1.5 shrink-0 bg-gradient-to-r from-brand-red via-gold to-brand-red" aria-hidden="true"></div>

            <button type="button" x-on:click="close()" class="absolute right-3 top-4 z-10 grid size-11 cursor-pointer place-items-center rounded-full bg-white/90 text-ink shadow-sm transition hover:bg-white" aria-label="{{ __('Close') }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>

            <div class="overflow-y-auto overscroll-contain">
                @if ($popup->imageUrl())
                    <img src="{{ $popup->imageUrl() }}" alt="" class="aspect-[16/9] w-full object-cover">
                @endif

                <div class="px-6 pb-8 pt-8 text-center sm:px-10">
                    <x-shop.logo :shop-name="app(\App\Services\ShopSettings::class)->shopName()" class="mx-auto h-24 justify-center" />
                    <h2 id="popup-title" class="mt-5 font-display text-3xl font-bold text-accent text-balance sm:text-4xl">{{ $popup->title }}</h2>
                    <div class="ornament mx-auto mt-4 max-w-40" aria-hidden="true"></div>
                    @if ($popup->body)
                        <p class="mt-5 whitespace-pre-line text-pretty text-ink-soft">{{ $popup->body }}</p>
                    @endif

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                        @if ($popup->link_url)
                            <a href="{{ $popup->link_url }}" x-on:click="close()" class="btn-primary">{{ $popup->link_label ?: __('Read more') }}</a>
                        @endif
                        <button type="button" x-on:click="close()" @class(['cursor-pointer', 'btn-secondary' => $popup->link_url, 'btn-primary' => ! $popup->link_url])>{{ __('Got it') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
