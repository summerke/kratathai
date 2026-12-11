<x-mail::message>
# {{ __('Your order is on its way') }}

{{ __('Hi :name, our driver is on the way with order :number to :address.', ['name' => \App\Support\MailText::plain($order->customer_name), 'number' => $order->number, 'address' => \App\Support\MailText::plain($order->deliveryAddress())]) }}

{{ __('Enjoy your meal!') }}<br>
{{ app(\App\Services\ShopSettings::class)->shopName() }}
</x-mail::message>
