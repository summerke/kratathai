<x-mail::table>
| {{ __('Dish') }} | {{ __('Qty') }} | {{ __('Price') }} |
|:--|:--:|--:|
@foreach ($order->items as $item)
| {{ $item->name }}@if ($item->promotion_name) ({{ $item->promotion_name }})@endif @if ($item->optionsLabel())<br><small>{{ $item->optionsLabel() }}</small>@endif @if ($item->note)<br><small>“{{ \App\Support\MailText::plain($item->note) }}”</small>@endif | {{ $item->quantity }} | {{ \App\Support\Money::format($item->total) }} |
@endforeach
@if ($order->delivery_cost > 0)
| {{ __('Delivery cost') }} | | {{ \App\Support\Money::format($order->delivery_cost) }} |
@endif
@if ($order->tip > 0)
| {{ __('Tip') }} | | {{ \App\Support\Money::format($order->tip) }} |
@endif
| **{{ __('Total') }}** | | **{{ \App\Support\Money::format($order->total) }}** |
</x-mail::table>
