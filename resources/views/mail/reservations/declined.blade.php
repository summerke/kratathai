@php($settings = app(\App\Services\ShopSettings::class))
<x-mail::message>
# {{ __('Sorry, :name', ['name' => \App\Support\MailText::plain($reservation->name)]) }}

{{ __('Unfortunately we cannot confirm your reservation for :guests persons on :moment.', ['guests' => $reservation->party_size, 'moment' => $reservation->label()]) }}

@if (filled($reservation->decline_reason))
**{{ __('Reason') }}:** {{ \App\Support\MailText::plain($reservation->decline_reason) }}
@endif

@if ($phone = $settings->get('contact_phone'))
{{ __('Call us on :phone to find another moment.', ['phone' => $phone]) }}
@endif

{{ __('Kind regards,') }}<br>
{{ $settings->shopName() }}
</x-mail::message>
