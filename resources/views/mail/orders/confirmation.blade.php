<x-mail::message>
# {{ __('Thank you for your order!') }}

@if ($order->isToBePaidOnHandover())
{{ __('Hi :name, we have received order :number.', ['name' => \App\Support\MailText::plain($order->customer_name), 'number' => $order->number]) }}
@else
{{ __('Hi :name, we have received your payment for order :number.', ['name' => \App\Support\MailText::plain($order->customer_name), 'number' => $order->number]) }}
@endif

@if ($order->isDelivery())
**{{ __('We deliver at') }}:** {{ $order->slotLabel() }}<br>
**{{ __('Delivery address') }}:** {{ \App\Support\MailText::plain($order->deliveryAddress()) }}
@else
**{{ __('Pick up at') }}:** {{ $order->slotLabel() }}<br>
@if ($address = app(\App\Services\ShopSettings::class)->get('address'))
**{{ __('Address') }}:** {{ $address }}
@endif
@endif

@include('mail.orders._items')

**{{ __('Payment method') }}:** {{ $order->paymentMethodLabel() }}

<x-mail::button :url="$order->trackingUrl()">
{{ app(\App\Services\ShopSettings::class)->showsOrderStatus() ? __('Follow your order') : __('View your order') }}
</x-mail::button>

{{ __('This link works until :date.', ['date' => $order->slotStartsAt()->addHours(\App\Models\Order::TRACKING_LINK_HOURS_AFTER_SLOT)->translatedFormat('l j F, H:i')]) }}

{{ __('Enjoy your meal!') }}<br>
{{ app(\App\Services\ShopSettings::class)->shopName() }}
</x-mail::message>
