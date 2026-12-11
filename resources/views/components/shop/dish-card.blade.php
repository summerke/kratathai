@props(['dish', 'isFavorite' => false, 'promotion' => null])
@php use App\Support\Money; @endphp
<div class="relative h-full">
    <button type="button" wire:click="openDish({{ $dish->id }})" class="card group flex h-full w-full cursor-pointer flex-col overflow-hidden text-left transition duration-300 ease-out-soft hover:-translate-y-0.5 hover:shadow-lg">
        <span @class(['relative block overflow-hidden bg-muted', 'aspect-[16/10]' => $dish->imageUrl(), 'aspect-[16/5]' => ! $dish->imageUrl()])>
            @if ($dish->imageUrl())
                <img src="{{ $dish->imageUrl() }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 ease-out-soft group-hover:scale-105">
            @else
                <span class="grid size-full place-items-center bg-[radial-gradient(circle_at_30%_20%,var(--color-accent-soft),var(--color-muted)_60%)] font-display text-5xl font-extrabold text-accent/25 uppercase" aria-hidden="true">{{ mb_substr($dish->name, 0, 1) }}</span>
            @endif
            @if ($dish->labels->isNotEmpty() || $dish->isSoldOutToday() || $promotion)
                <span class="absolute left-3 top-3 flex flex-wrap gap-1">
                    @if ($promotion)
                        <span class="rounded-full bg-accent px-2.5 py-1 text-xs font-bold text-white shadow-sm">{{ $promotion->promotion->name }}</span>
                    @endif
                    @if ($dish->isSoldOutToday())
                        <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-danger shadow-sm">{{ __('Sold out today') }}</span>
                    @endif
                    @foreach ($dish->labels as $label)
                        <x-shop.dish-label :label="$label" class="shadow-sm" />
                    @endforeach
                </span>
            @endif
        </span>
        <span class="flex flex-1 flex-col p-5">
            <span class="font-display text-lg font-bold">{{ $dish->name }}</span>
            @if ($dish->description)
                <span class="mt-1 line-clamp-2 text-sm text-subtle">{{ $dish->description }}</span>
            @endif
            <span class="mt-auto flex items-center justify-between pt-4">
                @if ($promotion)
                    <span class="flex flex-wrap items-baseline gap-x-2 tabular-nums">
                        <span class="text-lg font-bold text-accent">{{ Money::format($promotion->price) }}</span>
                        <span class="text-sm text-subtle line-through decoration-1"><span class="sr-only">{{ __('was') }}</span>{{ Money::format($dish->price) }}</span>
                    </span>
                @else
                    <span class="text-lg font-bold tabular-nums">{{ Money::format($dish->price) }}</span>
                @endif
                <span class="grid size-10 place-items-center rounded-full bg-accent text-white shadow-md shadow-accent/30 transition duration-300 ease-out-soft group-hover:rotate-90 group-hover:bg-accent-dark" aria-hidden="true">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
                </span>
            </span>
        </span>
        <span class="sr-only">{{ __('Add') }}</span>
    </button>
    <button type="button" wire:click="toggleFavorite({{ $dish->id }})" class="absolute right-3 top-3 grid size-10 cursor-pointer place-items-center rounded-full bg-white/95 shadow-sm transition hover:scale-110" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}" aria-label="{{ $isFavorite ? __('Remove :dish from favourites', ['dish' => $dish->name]) : __('Add :dish to favourites', ['dish' => $dish->name]) }}">
        <svg @class(['size-5', 'text-accent' => $isFavorite, 'text-subtle' => ! $isFavorite]) viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
    </button>
</div>
