<x-mail::message>
# {{ __('Your order is ready') }}

{{ __('Hi :name, order :number is ready. You can pick it up now.', ['name' => \App\Support\MailText::plain($order->customer_name), 'number' => $order->number]) }}

@if ($address = app(\App\Services\ShopSettings::class)->get('address'))
**{{ __('Address') }}:** {{ $address }}
@endif

{{ __('Enjoy your meal!') }}<br>
{{ app(\App\Services\ShopSettings::class)->shopName() }}
</x-mail::message>
