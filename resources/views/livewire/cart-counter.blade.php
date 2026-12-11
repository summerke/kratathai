<a href="{{ route('cart') }}" wire:navigate class="relative grid size-11 place-items-center rounded-full transition hover:bg-muted" aria-label="{{ trans_choice('Your order, :count dish|Your order, :count dishes', $count) }}">
    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
    @if ($count > 0)
        <span wire:key="count-{{ $count }}" class="absolute right-0.5 top-0.5 grid min-w-5 place-items-center rounded-full bg-accent px-1 text-[11px] font-bold leading-5 text-white tabular-nums animate-[pop_250ms_var(--ease-out-soft)]">{{ $count }}</span>
    @endif
</a>
