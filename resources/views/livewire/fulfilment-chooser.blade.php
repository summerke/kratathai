@php use App\Enums\FulfilmentType; use App\Support\Money; @endphp
<section class="card p-5" aria-labelledby="fulfilment-heading">
    <h2 id="fulfilment-heading" class="font-semibold">{{ count($enabledTypes) > 1 ? __('Pickup or delivery?') : __('Pickup') }}</h2>

    @if (count($enabledTypes) > 1)
        <div class="mt-3 grid grid-cols-2 gap-1 rounded-full bg-muted p-1" role="radiogroup">
            <button type="button" wire:click="choosePickup" role="radio" aria-checked="{{ $type === 'pickup' ? 'true' : 'false' }}" @class(['cursor-pointer rounded-full px-3 py-2 text-sm font-semibold transition', 'bg-white shadow-sm' => $type === 'pickup', 'text-subtle hover:text-ink' => $type !== 'pickup'])>{{ __('Pickup') }}</button>
            <button type="button" wire:click="showDelivery" role="radio" aria-checked="{{ $type === 'delivery' ? 'true' : 'false' }}" @class(['cursor-pointer rounded-full px-3 py-2 text-sm font-semibold transition', 'bg-white shadow-sm' => $type === 'delivery', 'text-subtle hover:text-ink' => $type !== 'delivery'])>{{ __('Delivery') }}</button>
        </div>
    @elseif ($enabledTypes === [])
        <p class="mt-2 text-sm text-subtle">{{ __('We are not taking orders at the moment.') }}</p>
    @endif

    @if ($type === 'pickup' && $chosenType === FulfilmentType::Pickup)
        <p class="mt-3 text-sm text-subtle">
            {{ __('You pick up your order at the time you choose.') }}
            @if ($pickupDeadline)
                <span class="mt-1 block font-semibold text-ink">{{ __('Order before :time to pick up today.', ['time' => $pickupDeadline]) }}</span>
            @endif
            @if ($pickupAddress)
                <span class="mt-1 block whitespace-pre-line text-ink">{{ $pickupAddress }}</span>
            @endif
        </p>
    @elseif ($type === 'delivery')
        <form wire:submit="checkPostalCode" class="mt-3">
            <label for="fulfilment-postal-code" class="label">{{ __('Your postal code') }}</label>
            <div class="flex gap-2">
                <input id="fulfilment-postal-code" type="text" wire:model="postalCode" autocomplete="postal-code" placeholder="1234 AB" class="input uppercase" @error('postalCode') aria-invalid="true" aria-describedby="postal-code-error" @enderror>
                <button type="submit" class="btn-secondary shrink-0 px-4">{{ __('Check') }}</button>
            </div>
            @error('postalCode')
                <p id="postal-code-error" class="field-error">{{ $message }}</p>
            @enderror
        </form>
        @if ($zone && $chosenType === FulfilmentType::Delivery)
            <p class="mt-3 flex items-start gap-2 text-sm">
                <svg class="mt-0.5 size-4 shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                <span>
                    {{ __('We deliver to :zone.', ['zone' => $zone->name]) }}
                    <span class="block text-subtle">
                        {{ __('Minimum order :minimum, delivery :cost', ['minimum' => Money::format($zone->minimum_order), 'cost' => $zone->delivery_cost > 0 ? Money::format($zone->delivery_cost) : __('free')]) }}@if ($zone->free_delivery_from && $zone->delivery_cost > 0){{ __(', free from :amount', ['amount' => Money::format($zone->free_delivery_from)]) }}@endif.
                    </span>
                </span>
            </p>
        @endif
    @elseif (count($enabledTypes) > 1)
        <p class="mt-3 text-sm text-subtle">{{ __('Choose how you want to receive your order.') }}</p>
    @endif
</section>
