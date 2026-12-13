<x-mail::message>
# {{ $reservation->status === \App\Enums\ReservationStatus::Pending ? __('New reservation request') : __('New reservation') }}

**{{ $reservation->label() }}** · {{ trans_choice(':count person|:count persons', $reservation->party_size) }}<br>
{{ \App\Support\MailText::plain($reservation->name) }} · {{ \App\Support\MailText::plain($reservation->phone) }} · {{ \App\Support\MailText::plain($reservation->email) }}

@if ($reservation->notes)
**{{ __('Notes') }}:** {{ \App\Support\MailText::plain($reservation->notes) }}
@endif

@if ($reservation->status === \App\Enums\ReservationStatus::Pending)
{{ __('The guest is waiting for your answer.') }}

<x-mail::button :url="$reservation->decisionUrl()" color="success">
{{ __('Confirm or decline') }}
</x-mail::button>
@else
<x-mail::button :url="route('filament.admin.resources.reservations.index')">
{{ __('Open in admin') }}
</x-mail::button>
@endif
</x-mail::message>
