<x-mail::message>
# {{ __('New reservation') }}

**{{ $reservation->label() }}** · {{ trans_choice(':count person|:count persons', $reservation->party_size) }}<br>
{{ \App\Support\MailText::plain($reservation->name) }} · {{ \App\Support\MailText::plain($reservation->phone) }} · {{ \App\Support\MailText::plain($reservation->email) }}

@if ($reservation->notes)
**{{ __('Notes') }}:** {{ \App\Support\MailText::plain($reservation->notes) }}
@endif

<x-mail::button :url="route('filament.admin.resources.reservations.index')">
{{ __('Open in admin') }}
</x-mail::button>
</x-mail::message>
