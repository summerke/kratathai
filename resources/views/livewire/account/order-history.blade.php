@php use App\Support\Money; @endphp
<div class="container-shop max-w-3xl py-10 sm:py-14" @if ($showsStatus && $activeOrders->isNotEmpty()) wire:poll.20s @endif>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-accent">{{ __('Hi :name', ['name' => auth()->user()->name]) }}</p>
            <h1 class="mt-2 text-4xl font-bold">{{ __('My orders') }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('menu') }}#favorieten" wire:navigate class="btn-secondary">♥ {{ trans_choice(':count favourite|:count favourites', $favoriteCount) }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-ghost">{{ __('Log out') }}</button>
            </form>
        </div>
    </div>

    @if ($activeOrders->isNotEmpty())
        <section class="mt-10" aria-labelledby="active-heading">
            <h2 id="active-heading" class="text-xl font-semibold">{{ $showsStatus ? __('On its way') : __('Coming up') }}</h2>
            <ul class="mt-4 space-y-3" role="list">
                @foreach ($activeOrders as $order)
                    <li wire:key="active-{{ $order->id }}">
                        <a href="{{ route('orders.show', $order) }}" wire:navigate class="card flex items-center gap-4 border-accent/40 p-5 transition hover:shadow-lg">
                            <span class="grid size-12 shrink-0 place-items-center rounded-full bg-accent-soft text-accent" aria-hidden="true">
                                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </span>
                            <span class="flex-1">
                                <span class="block font-semibold">{{ $this->label($order) }}</span>
                                <span class="block text-sm text-subtle">{{ $order->items->map(fn ($item) => $item->quantity.'× '.$item->name)->join(', ') }}</span>
                                <span class="mt-1 block text-xs text-subtle">{{ $order->paymentMethodLabel() }} · {{ Money::format($order->total) }}</span>
                            </span>
                            @if ($showsStatus)
                                <span class="rounded-full bg-ink px-3 py-1 text-xs font-semibold text-cream">{{ $order->status->getLabel() }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-10" aria-labelledby="history-heading">
        <h2 id="history-heading" class="text-xl font-semibold">{{ __('Earlier orders') }}</h2>
        @if ($pastOrders->isEmpty())
            <div class="card mt-4 px-6 py-12 text-center">
                <p class="text-subtle">{{ __('You have not ordered anything with this account yet.') }}</p>
                <a href="{{ route('menu') }}" wire:navigate class="btn-primary mt-5">{{ __('View the menu') }}</a>
            </div>
        @else
            <ul class="card mt-4 divide-y divide-line" role="list">
                @foreach ($pastOrders as $order)
                    <li wire:key="past-{{ $order->id }}">
                        <a href="{{ route('orders.show', $order) }}" wire:navigate class="flex items-center gap-4 p-5 transition hover:bg-surface">
                            <span class="flex-1">
                                <span class="block font-medium">{{ $this->label($order) }}</span>
                                <span class="block text-sm text-subtle">{{ $order->items->map(fn ($item) => $item->quantity.'× '.$item->name)->join(', ') }}</span>
                            </span>
                            <span class="text-right">
                                <span class="block font-semibold tabular-nums">{{ Money::format($order->total) }}</span>
                                <span class="block text-xs text-subtle">@if ($showsStatus){{ $order->status->getLabel() }} · @endif{{ $order->paymentMethodLabel() }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $pastOrders->links() }}</div>
        @endif
    </section>
</div>
