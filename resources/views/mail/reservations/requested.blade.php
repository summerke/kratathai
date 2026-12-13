@php($settings = app(\App\Services\ShopSettings::class))
<x-mail::message>
# {{ __('Thank you, :name!', ['name' => \App\Support\MailText::plain($reservation->name)]) }}

{{ __('We have received your request for a table for :guests persons on :moment. We will confirm it by email as soon as possible.', ['guests' => $reservation->party_size, 'moment' => $reservation->label()]) }}

<x-mail::button :url="route('reservations.show', $reservation)">
{{ __('View your reservation') }}
</x-mail::button>

@if ($phone = $settings->get('contact_phone'))
{{ __('Questions? Call us on :phone.', ['phone' => $phone]) }}
@endif

{{ __('Kind regards,') }}<br>
{{ $settings->shopName() }}
</x-mail::message>
