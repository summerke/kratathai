<x-mail::message>
# {{ __('New order :number', ['number' => $order->number]) }}

**{{ $order->fulfilment_type->getLabel() }}:** {{ $order->slotLabel() }}<br>
{{ \App\Support\MailText::plain($order->customer_name) }} · {{ \App\Support\MailText::plain($order->customer_phone) }} · {{ \App\Support\MailText::plain($order->customer_email) }}
@if ($order->isDelivery())
<br>{{ \App\Support\MailText::plain($order->deliveryAddress()) }}
@endif

@include('mail.orders._items')

**{{ __('Payment method') }}:** {{ $order->paymentMethodLabel() }}

@if ($order->notes)
**{{ __('Notes') }}:** {{ \App\Support\MailText::plain($order->notes) }}
@endif

<x-mail::button :url="route('filament.admin.resources.orders.view', $order)">
{{ __('Open in admin') }}
</x-mail::button>
</x-mail::message>
