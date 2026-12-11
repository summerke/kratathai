@php
    $settings = app(\App\Services\ShopSettings::class);
    $announcements = \App\Models\Announcement::query()->visible()->displayedAs(\App\Enums\AnnouncementDisplay::Banner)->orderBy('sort_order')->get();
    $styles = [
        'info' => 'bg-ink text-white',
        'success' => 'bg-accent-soft text-ink',
        'warning' => 'bg-amber-100 text-amber-950',
        'danger' => 'bg-red-700 text-white',
    ];
@endphp

@if ($settings->holidayModeActive())
    <div role="status" class="bg-accent text-white">
        <div class="container-shop flex items-center justify-center gap-3 py-2.5 text-center text-sm">
            <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
            <p>
                <span class="font-semibold">{{ $settings->holidayMessage() }}</span>
                @unless ($settings->acceptsOrders())
                    <span class="opacity-90">{{ __('Ordering is paused for now.') }}</span>
                @else
                    <span class="opacity-90">{{ __('You can already order for a day after that.') }}</span>
                @endunless
            </p>
        </div>
    </div>
@endif

@foreach ($announcements as $announcement)
    <div
        x-data="{ open: localStorage.getItem(@js($announcement->dismissKey())) === null }"
        x-show="open"
        x-transition.opacity.duration.200ms
        role="region"
        aria-label="{{ __('Notice') }}"
        class="{{ $styles[$announcement->type->value] ?? $styles['info'] }}"
    >
        <div class="container-shop flex items-center justify-center gap-3 py-2.5 text-center text-sm">
            <p>
                <span class="font-semibold">{{ $announcement->title }}</span>
                @if ($announcement->body)
                    <span class="opacity-90">{{ $announcement->body }}</span>
                @endif
                @if ($announcement->link_url)
                    <a href="{{ $announcement->link_url }}" class="ml-1 font-semibold underline underline-offset-2">{{ $announcement->link_label ?: __('Read more') }}</a>
                @endif
            </p>
            @if ($announcement->is_dismissible)
                <button type="button" x-on:click="open = false; localStorage.setItem(@js($announcement->dismissKey()), '1')" class="-mr-2 grid size-11 shrink-0 cursor-pointer place-items-center rounded-full opacity-80 transition hover:opacity-100" aria-label="{{ __('Close notice') }}">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            @endif
        </div>
    </div>
@endforeach
