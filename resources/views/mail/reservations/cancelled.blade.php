@php($settings = app(\App\Services\ShopSettings::class))
<x-mail::message>
@if ($byGuest)
# {{ __('Reservation cancelled by the guest') }}

**{{ $reservation->label() }}** · {{ trans_choice(':count person|:count persons', $reservation->party_size) }}<br>
{{ \App\Support\MailText::plain($reservation->name) }} · {{ \App\Support\MailText::plain($reservation->phone) }}
@else
# {{ __('Your reservation is cancelled') }}

{{ __('Unfortunately we had to cancel your reservation on :moment. Our apologies; please call us to find another moment.', ['moment' => $reservation->label()]) }}

@if ($phone = $settings->get('contact_phone'))
**{{ __('Phone') }}:** {{ $phone }}
@endif

{{ __('Kind regards,') }}<br>
{{ $settings->shopName() }}
@endif
</x-mail::message>
