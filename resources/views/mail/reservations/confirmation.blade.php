@php($settings = app(\App\Services\ShopSettings::class))
<x-mail::message>
# {{ __('See you soon, :name!', ['name' => \App\Support\MailText::plain($reservation->name)]) }}

{{ __('Your table for :guests persons is reserved on :moment.', ['guests' => $reservation->party_size, 'moment' => $reservation->label()]) }}

@if ($address = $settings->get('address'))
**{{ __('Address') }}:** {{ \App\Support\MailText::plain(str_replace("\n", ', ', $address)) }}
@endif

<x-mail::button :url="route('reservations.show', $reservation)">
{{ __('View or cancel your reservation') }}
</x-mail::button>

{{ __('Kind regards,') }}<br>
{{ $settings->shopName() }}
</x-mail::message>
