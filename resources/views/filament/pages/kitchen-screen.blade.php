@php use App\Enums\OrderStatus; $slots = $this->slots(); $upcoming = $this->upcomingCount(); @endphp
<x-filament-panels::page>
    {{-- Filament's stylesheet only holds its own classes, so this screen brings its own styles. --}}
    <style>
        .ks-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
        .ks-sound { display: flex; align-items: center; gap: .75rem; padding: .75rem 1rem; border-radius: .75rem; background: #fff7ed; color: #9a3412; font-weight: 600; }
        .ks-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fill, minmax(20rem, 1fr)); align-items: stretch; }
        .ks-slot { display: flex; flex-direction: column; border-radius: 1rem; background: rgb(var(--gray-100, 243 244 246)); padding: .75rem; }
        .dark .ks-slot { background: rgba(255,255,255,.04); }
        .ks-slot-title { font-size: 1.5rem; font-weight: 800; padding: .25rem .5rem .75rem; font-variant-numeric: tabular-nums; }
        .ks-order { display: flex; flex-direction: column; border-radius: .75rem; background: #fff; padding: 1rem; box-shadow: 0 1px 2px rgba(0,0,0,.06); margin-bottom: .75rem; border-left: 6px solid #e5e7eb; }
        .dark .ks-order { background: rgb(24 24 27); }
        .ks-order[data-status="paid"] { border-left-color: #dc2626; animation: ks-pulse 2s ease-in-out 3; }
        .ks-order[data-status="in_kitchen"] { border-left-color: #f59e0b; }
        .ks-order[data-status="ready_for_pickup"], .ks-order[data-status="out_for_delivery"] { border-left-color: #3b82f6; }
        .ks-order[data-status="completed"] { opacity: .55; }
        /* Rows of slots line up: the last order fills its column and every button sits at the bottom. */
        .ks-order:last-child { flex: 1; margin-bottom: 0; }
        .ks-action { margin-top: auto; }
        .ks-head { display: flex; justify-content: space-between; gap: .5rem; align-items: baseline; }
        .ks-number { font-size: 1.25rem; font-weight: 800; }
        .ks-guest { font-size: .95rem; opacity: .75; margin-top: .125rem; }
        .ks-items { margin: .75rem 0; font-size: 1.25rem; line-height: 1.35; }
        .ks-items li { padding: .25rem 0; }
        .ks-qty { font-weight: 800; }
        .ks-options { display: block; font-size: 1rem; opacity: .8; }
        .ks-removed { display: block; font-size: 1rem; font-weight: 800; color: #b91c1c; text-transform: uppercase; letter-spacing: .02em; }
        .ks-note { display: block; font-size: 1rem; font-weight: 700; color: #b91c1c; }
        .ks-remark { font-size: 1rem; padding: .5rem .75rem; border-radius: .5rem; background: #fef3c7; color: #78350f; margin-bottom: .75rem; }
        .ks-collect { font-size: 1rem; font-weight: 800; padding: .5rem .75rem; border-radius: .5rem; background: #dcfce7; color: #14532d; margin-bottom: .75rem; }
        .ks-empty { text-align: center; padding: 4rem 1rem; font-size: 1.25rem; opacity: .6; }
        @if ($this instanceof \App\Filament\Pages\KitchenDisplay)
            .fi-page { padding: 1.5rem; }
        @endif
        @keyframes ks-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(220,38,38,0); } 50% { box-shadow: 0 0 0 6px rgba(220,38,38,.25); } }
    </style>

    <div
        wire:poll.10s="checkForNewOrders"
        x-data="{
            soundOn: false,
            audio: null,
            enableSound() {
                this.audio = new (window.AudioContext || window.webkitAudioContext)();
                this.soundOn = true;
                this.beep();
            },
            beep() {
                if (! this.audio) return;
                [0, 0.35, 0.7].forEach((delay) => {
                    const oscillator = this.audio.createOscillator();
                    const gain = this.audio.createGain();
                    oscillator.type = 'sine';
                    oscillator.frequency.value = 880;
                    gain.gain.setValueAtTime(0.0001, this.audio.currentTime + delay);
                    gain.gain.exponentialRampToValueAtTime(0.5, this.audio.currentTime + delay + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, this.audio.currentTime + delay + 0.3);
                    oscillator.connect(gain).connect(this.audio.destination);
                    oscillator.start(this.audio.currentTime + delay);
                    oscillator.stop(this.audio.currentTime + delay + 0.32);
                });
            },
        }"
        x-on:kitchen-new-order.window="beep()"
        style="display:flex;flex-direction:column;gap:1.5rem"
    >
        <div class="ks-bar">
            {{-- Browsers only play sound after a click on the page. --}}
            <div x-show="! soundOn" class="ks-sound">
                <span>{{ __('Sound is off. Click to hear new orders.') }}</span>
                <x-filament::button color="warning" x-on:click="enableSound()" icon="heroicon-o-speaker-wave">{{ __('Sound on') }}</x-filament::button>
            </div>
            <x-filament::badge x-show="soundOn" x-cloak color="success" icon="heroicon-o-speaker-wave">{{ __('Sound on') }}</x-filament::badge>
            <label style="display:flex;align-items:center;gap:.5rem;margin-left:auto;">
                <x-filament::input.checkbox wire:model.live="showCompleted" />
                <span>{{ __('Show completed') }}</span>
            </label>
            @if ($upcoming > 0)
                <x-filament::badge color="gray">{{ trans_choice(':count order for later days|:count orders for later days', $upcoming) }}</x-filament::badge>
            @endif
        </div>

        @if ($slots->isEmpty())
            <div class="ks-empty">{{ __('No orders for today yet.') }}</div>
        @else
            <div class="ks-grid">
                @foreach ($slots as $slotLabel => $orders)
                    <section class="ks-slot" wire:key="slot-{{ $slotLabel }}">
                        <h2 class="ks-slot-title">{{ $slotLabel }}</h2>
                        @foreach ($orders as $order)
                            <article class="ks-order" data-status="{{ $order->status->value }}" wire:key="order-{{ $order->id }}">
                                <div class="ks-head">
                                    <span class="ks-number">#{{ substr($order->number, -4) }}</span>
                                    <x-filament::badge :color="$order->status->getColor()">{{ $order->status->getLabel() }}</x-filament::badge>
                                </div>
                                <div class="ks-guest">
                                    {{ $order->customer_name }}
                                    @if ($order->isDelivery())
                                        · {{ $order->deliveryAddress() }}
                                    @endif
                                </div>
                                <ul class="ks-items">
                                    @foreach ($order->items as $item)
                                        <li>
                                            <span class="ks-qty">{{ $item->quantity }}×</span> {{ $item->name }}
                                            @if ($item->addedOptionsLabel())
                                                <span class="ks-options">{{ $item->addedOptionsLabel() }}</span>
                                            @endif
                                            @if ($item->removedIngredientsLabel())
                                                <span class="ks-removed">{{ $item->removedIngredientsLabel() }}</span>
                                            @endif
                                            @if ($item->note)
                                                <span class="ks-note">“{{ $item->note }}”</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                                @if ($order->notes)
                                    <p class="ks-remark">{{ $order->notes }}</p>
                                @endif
                                @if ($order->isToBePaidOnHandover())
                                    <p class="ks-collect">{{ $order->paymentMethodLabel() }}: {{ \App\Support\Money::format($order->total) }}</p>
                                @endif
                                @if ($next = $order->status->next($order->fulfilment_type))
                                    <div class="ks-action">
                                        <x-filament::button wire:click="advance({{ $order->id }})" size="xl" :color="$next === OrderStatus::Completed ? 'success' : 'primary'" icon="heroicon-m-arrow-right" icon-position="after" style="width:100%">
                                            {{ $next->actionLabel($order->fulfilment_type) }}
                                        </x-filament::button>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
