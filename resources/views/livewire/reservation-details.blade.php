@php use App\Enums\ReservationStatus; @endphp
<div class="container-shop py-12 sm:py-16">
    <div class="mx-auto max-w-xl">
        <div class="card overflow-hidden">
            @php $isOff = in_array($reservation->status, [ReservationStatus::Cancelled, ReservationStatus::Declined], true); @endphp
            <div @class(['relative isolate px-6 py-10 text-center sm:px-10', 'bg-ink text-cream' => ! $isOff, 'bg-muted' => $isOff])>
                @if ($reservation->status === ReservationStatus::Pending)
                    <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
                    <p class="font-script text-3xl text-gold">{{ __('Thank you!') }}</p>
                    <h1 class="mt-2 text-3xl font-bold">{{ __('We have received your request') }}</h1>
                    <p class="mt-3 text-cream/80">{{ __('We will confirm your reservation by email as soon as possible.') }}</p>
                @elseif ($reservation->status === ReservationStatus::Declined)
                    <h1 class="text-3xl font-bold">{{ __('We could not confirm this reservation') }}</h1>
                    @if ($reservation->decline_reason)
                        <p class="mt-3 text-subtle">{{ $reservation->decline_reason }}</p>
                    @endif
                @elseif ($reservation->status === ReservationStatus::Cancelled)
                    <h1 class="text-3xl font-bold">{{ __('This reservation is cancelled') }}</h1>
                @else
                    <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
                    <p class="font-script text-3xl text-gold">{{ __('See you soon!') }}</p>
                    <h1 class="mt-2 text-3xl font-bold">{{ __('Your table is reserved') }}</h1>
                @endif
            </div>
            <dl class="divide-y divide-line px-6 sm:px-10">
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Date') }}</dt><dd class="font-semibold capitalize">{{ $reservation->date->translatedFormat('l j F Y') }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Time') }}</dt><dd class="font-semibold tabular-nums">{{ $reservation->time }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Persons') }}</dt><dd class="font-semibold">{{ $reservation->party_size }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Name') }}</dt><dd class="font-semibold">{{ $reservation->name }}</dd></div>
                @if ($reservation->notes)
                    <div class="py-4"><dt class="text-subtle">{{ __('Notes') }}</dt><dd class="mt-1">{{ $reservation->notes }}</dd></div>
                @endif
            </dl>
            <div class="border-t border-line bg-surface px-6 py-6 sm:px-10">
                @if ($address = $settings->get('address'))
                    <p class="whitespace-pre-line text-sm text-subtle">{{ $settings->shopName() }}<br>{{ $address }}</p>
                @endif
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('menu-card') }}" wire:navigate class="btn-secondary">{{ __('View the menu card') }}</a>
                    @if ($reservation->canBeCancelledByGuest())
                        <button type="button" wire:click="cancel" wire:confirm="{{ __('Are you sure you want to cancel this reservation?') }}" class="btn-ghost text-danger">{{ __('Cancel reservation') }}</button>
                    @endif
                </div>
                @error('cancel') <p class="field-error" role="alert">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>
