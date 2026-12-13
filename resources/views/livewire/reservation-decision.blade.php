<div class="container-shop py-12 sm:py-16">
    <div class="mx-auto max-w-xl">
        <div class="card overflow-hidden">
            <div class="bg-ink px-6 py-8 text-center text-cream sm:px-10">
                <h1 class="text-3xl font-bold">{{ __('Reservation request') }}</h1>
                <p class="mt-2 inline-flex rounded-full bg-cream/10 px-3 py-1 text-sm font-semibold">{{ $reservation->status->getLabel() }}</p>
            </div>
            <dl class="divide-y divide-line px-6 sm:px-10">
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Date') }}</dt><dd class="font-semibold capitalize">{{ $reservation->date->translatedFormat('l j F Y') }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Time') }}</dt><dd class="font-semibold tabular-nums">{{ $reservation->time }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Persons') }}</dt><dd class="font-semibold">{{ $reservation->party_size }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Name') }}</dt><dd class="font-semibold">{{ $reservation->name }}</dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle">{{ __('Phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $reservation->phone) }}" class="font-semibold underline">{{ $reservation->phone }}</a></dd></div>
                @if ($reservation->notes)
                    <div class="py-4"><dt class="text-subtle">{{ __('Notes') }}</dt><dd class="mt-1">{{ $reservation->notes }}</dd></div>
                @endif
                @if ($reservation->decline_reason)
                    <div class="py-4"><dt class="text-subtle">{{ __('Reason') }}</dt><dd class="mt-1">{{ $reservation->decline_reason }}</dd></div>
                @endif
            </dl>

            @if ($isPending)
                <div class="space-y-6 border-t border-line bg-surface px-6 py-6 sm:px-10">
                    <button type="button" wire:click="confirm" wire:loading.attr="disabled" class="btn-primary w-full">{{ __('Confirm reservation') }}</button>

                    <form wire:submit="decline" class="space-y-3">
                        <label for="decline-reason" class="label">{{ __('Or decline, with a reason for the guest') }} <span class="font-normal text-subtle">({{ __('optional') }})</span></label>
                        <textarea id="decline-reason" wire:model="declineReason" rows="2" maxlength="500" class="input py-3" placeholder="{{ __('e.g. We are fully booked that evening.') }}"></textarea>
                        @error('declineReason') <p class="field-error">{{ $message }}</p> @enderror
                        <button type="submit" wire:loading.attr="disabled" wire:confirm="{{ __('Decline this reservation? The guest gets an email.') }}" class="btn-secondary w-full">{{ __('Decline reservation') }}</button>
                    </form>
                </div>
            @endif
            @error('decision') <p class="field-error px-6 pb-6 sm:px-10" role="alert">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
