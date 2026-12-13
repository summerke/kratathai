@php use App\Enums\FulfilmentType; use App\Support\Money; @endphp
<section class="card bg-surface p-5" aria-labelledby="summary-heading">
    <h2 id="summary-heading" class="font-semibold">{{ __('Your order') }}</h2>

    @if ($lines->isEmpty())
        <p class="mt-3 text-sm text-subtle">{{ __('Nothing here yet. Choose something from the menu.') }}</p>
    @else
        <ul class="mt-3 divide-y divide-line" role="list">
            @foreach ($lines as $line)
                <li class="py-3" wire:key="line-{{ $line->key }}">
                    <div class="flex justify-between gap-3 text-sm">
                        <div>
                            <p class="font-medium">{{ $line->dish->name }}</p>
                            @if ($line->promotionName())
                                <p class="text-xs font-semibold text-accent">{{ $line->promotionName() }}</p>
                            @endif
                            @if ($line->optionsLabel())
                                <p class="text-subtle">{{ $line->optionsLabel() }}</p>
                            @endif
                            @if ($line->note)
                                <p class="text-subtle italic">“{{ $line->note }}”</p>
                            @endif
                        </div>
                        <p class="tabular-nums">{{ Money::format($line->total()) }}</p>
                    </div>
                    <div class="mt-2 flex items-center rounded-full border border-line bg-white w-fit">
                        <button type="button" wire:click="updateQuantity('{{ $line->key }}', {{ $line->quantity - 1 }})" class="grid size-11 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="{{ $line->quantity === 1 ? __('Remove') : __('Decrease quantity') }}">
                            @if ($line->quantity === 1)
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                            @else
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" /></svg>
                            @endif
                        </button>
                        <span class="w-7 text-center text-sm font-medium tabular-nums">{{ $line->quantity }}</span>
                        <button type="button" wire:click="updateQuantity('{{ $line->key }}', {{ $line->quantity + 1 }})" class="grid size-11 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="{{ __('Increase quantity') }}">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>

        <dl class="mt-2 space-y-2 border-t border-line pt-3 text-sm">
            <div class="flex justify-between"><dt class="text-subtle">{{ __('Subtotal') }}</dt><dd class="tabular-nums">{{ Money::format($subtotal) }}</dd></div>
            @if ($type === FulfilmentType::Delivery && $zone)
                <div class="flex justify-between"><dt class="text-subtle">{{ __('Delivery cost') }}</dt><dd class="tabular-nums">{{ $deliveryCost === 0 ? __('Free') : Money::format($deliveryCost) }}</dd></div>
            @endif
            <div class="flex justify-between border-t border-line pt-2 text-base font-semibold"><dt>{{ __('Total') }}</dt><dd class="tabular-nums">{{ Money::format($subtotal + $deliveryCost) }}</dd></div>
        </dl>

        @if ($missingForMinimum > 0)
            <p class="mt-3 rounded-xl bg-accent-soft px-3 py-2 text-sm">{{ __('Add :amount more to reach the minimum order for delivery.', ['amount' => Money::format($missingForMinimum)]) }}</p>
        @elseif ($type === null)
            <p class="mt-3 text-sm text-subtle">{{ app(\App\Services\ShopSettings::class)->fulfilmentEnabled(\App\Enums\FulfilmentType::Delivery) ? __('Choose pickup or delivery to continue.') : __('Choose pickup to continue.') }}</p>
        @elseif ($type === FulfilmentType::Delivery && ! $zone)
            <p class="mt-3 text-sm text-subtle">{{ __('Check your postal code to continue.') }}</p>
        @endif

        @if ($canCheckout)
            <a href="{{ route('checkout') }}" wire:navigate class="btn-primary mt-4 w-full">{{ __('Choose a time and pay') }}</a>
        @else
            <button type="button" class="btn-primary mt-4 w-full" disabled>{{ __('Choose a time and pay') }}</button>
        @endif
    @endif
</section>
