@php($settings = app(\App\Services\ShopSettings::class))
<x-mail::message>
# {{ __('Your order is cancelled') }}

{{ __('Hi :name, unfortunately we had to cancel your order :number for :slot. Our apologies.', ['name' => \App\Support\MailText::plain($order->customer_name), 'number' => $order->number, 'slot' => $order->slotLabel()]) }}

@if (filled($order->cancellation_reason))
**{{ __('Reason') }}:** {{ \App\Support\MailText::plain($order->cancellation_reason) }}
@endif

@if ($order->payment_status === \App\Enums\PaymentStatus::Refunded)
{{ __('We have refunded :amount. It is usually back in your account within a few working days.', ['amount' => \App\Support\Money::format($order->total)]) }}
@elseif ($order->isToBePaidOnHandover())
{{ $order->isDelivery() ? __('You were going to pay on delivery, so there is nothing to pay.') : __('You were going to pay on pickup, so there is nothing to pay.') }}
@else
{{ __('Questions about your payment? Please call us.') }}
@endif

@include('mail.orders._items')

@if ($phone = $settings->get('contact_phone'))
**{{ __('Phone') }}:** {{ $phone }}
@endif

{{ __('Kind regards,') }}<br>
{{ $settings->shopName() }}
</x-mail::message>
