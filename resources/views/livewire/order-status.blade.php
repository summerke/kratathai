@php
    use App\Support\Money;
    use App\Enums\PaymentStatus;
    use App\Enums\OrderStatus;
    $isOpen = $order->payment_status === PaymentStatus::Open && $order->status === OrderStatus::Pending;
    $isFailed = $order->payment_status->isFinalFailure() || ($order->status === OrderStatus::Cancelled && ! $order->isConfirmed());
    $showsStatus = app(\App\Services\ShopSettings::class)->showsOrderStatus();
    $isActive = $showsStatus && $order->isConfirmed() && in_array($order->status, OrderStatus::open(), true);
    $steps = $order->isDelivery()
        ? [OrderStatus::Paid, OrderStatus::InKitchen, OrderStatus::OutForDelivery, OrderStatus::Completed]
        : [OrderStatus::Paid, OrderStatus::InKitchen, OrderStatus::ReadyForPickup, OrderStatus::Completed];
    $currentStep = array_search($order->status, $steps, true);
@endphp
<div class="container-shop max-w-2xl py-14 sm:py-20" @if ($isOpen) wire:poll.3s="refreshStatus" @elseif ($isActive) wire:poll.15s="refreshStatus" @endif>
    <div class="text-center">
        @if ($order->status === OrderStatus::Cancelled && $order->isPaid() === false && $order->payment_status === PaymentStatus::Refunded)
            <h1 class="text-4xl font-semibold">{{ __('Order cancelled') }}</h1>
            <p class="mt-3 text-subtle">{{ __('The amount has been refunded.') }}</p>
        @elseif ($order->isConfirmed() && $order->status !== OrderStatus::Cancelled)
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-green-50 text-success">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
            </div>
            <h1 class="mt-6 text-4xl font-semibold">{{ __('Thank you for your order!') }}</h1>
            <p class="mt-3 text-lg">
                {{ $order->isDelivery() ? __('We deliver on :slot.', ['slot' => $order->slotLabel()]) : __('You can pick up your order on :slot.', ['slot' => $order->slotLabel()]) }}
            </p>
            @if ($order->isToBePaidOnHandover())
                <p class="mt-3 inline-flex rounded-full bg-gold-soft px-4 py-1.5 font-semibold text-gold-dark">{{ $order->paymentMethodLabel() }}: {{ Money::format($order->total) }}</p>
            @endif
            <p class="mt-3 text-subtle">{{ __('We have sent a confirmation to :email.', ['email' => $order->customer_email]) }}</p>
        @elseif ($isFailed)
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-red-50 text-danger">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </div>
            <h1 class="mt-6 text-4xl font-semibold">{{ __('Payment not completed') }}</h1>
            <p class="mt-3 text-subtle">{{ __('Your order has not been placed. Your order is still there, so you can try again.') }}</p>
            <a href="{{ route('cart') }}" wire:navigate class="btn-primary mt-8">{{ __('Back to your order') }}</a>
        @else
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-muted">
                <svg class="size-8 animate-spin text-subtle" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="2.5"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            </div>
            <h1 class="mt-6 text-4xl font-semibold">{{ __('Waiting for your payment') }}</h1>
            <p class="mt-3 text-subtle">{{ __('This page updates by itself once the payment is confirmed.') }}</p>
        @endif
    </div>

    @if ($showsStatus && $order->isConfirmed() && $currentStep !== false)
        <ol class="mt-12 grid grid-cols-4 gap-2" aria-label="{{ __('Status') }}">
            @foreach ($steps as $index => $step)
                <li class="text-center">
                    <span @class(['mx-auto block h-1.5 rounded-full', 'bg-accent' => $index <= $currentStep, 'bg-line' => $index > $currentStep])></span>
                    <span @class(['mt-2 block text-xs sm:text-sm', 'font-semibold' => $index === $currentStep, 'text-subtle' => $index !== $currentStep])>{{ $step->getLabel() }}</span>
                </li>
            @endforeach
        </ol>
    @endif

    @unless ($isFailed)
        <section class="card mt-12 p-6" aria-labelledby="order-heading">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="order-heading" class="text-lg font-semibold">{{ __('Order :number', ['number' => $order->number]) }}</h2>
                @if ($showsStatus)
                    <span class="rounded-full bg-muted px-3 py-1 text-xs font-semibold">{{ $order->status->getLabel() }}</span>
                @endif
            </div>
            <ul class="mt-4 divide-y divide-line text-sm" role="list">
                @foreach ($items as $item)
                    <li class="flex justify-between gap-4 py-3">
                        <span>
                            {{ $item->quantity }}× {{ $item->name }}
                            @if ($item->optionsLabel())
                                <span class="block text-subtle">{{ $item->optionsLabel() }}</span>
                            @endif
                            @if ($item->note)
                                <span class="block text-subtle italic">“{{ $item->note }}”</span>
                            @endif
                        </span>
                        <span class="tabular-nums">{{ Money::format($item->total) }}</span>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-2 space-y-2 border-t border-line pt-4 text-sm">
                @if ($order->isDelivery())
                    <div class="flex justify-between"><dt class="text-subtle">{{ __('Delivery cost') }}</dt><dd class="tabular-nums">{{ $order->delivery_cost === 0 ? __('Free') : Money::format($order->delivery_cost) }}</dd></div>
                @endif
                @if ($order->tip > 0)
                    <div class="flex justify-between"><dt class="text-subtle">{{ __('Tip') }}</dt><dd class="tabular-nums">{{ Money::format($order->tip) }}</dd></div>
                @endif
                <div class="flex justify-between text-base font-semibold"><dt>{{ __('Total') }}</dt><dd class="tabular-nums">{{ Money::format($order->total) }}</dd></div>
                <div class="flex justify-between"><dt class="text-subtle">{{ __('Payment method') }}</dt><dd>{{ $order->paymentMethodLabel() }}</dd></div>
            </dl>
            <div class="mt-6 border-t border-line pt-4 text-sm">
                <p class="font-medium">{{ $order->fulfilment_type->getLabel() }} · {{ $order->slotLabel() }}</p>
                @if ($order->isDelivery())
                    <p class="text-subtle">{{ $order->deliveryAddress() }}</p>
                @elseif ($address = app(\App\Services\ShopSettings::class)->get('address'))
                    <p class="whitespace-pre-line text-subtle">{{ $address }}</p>
                @endif
            </div>
        </section>
        @if ($order->user_id === null && auth()->guest() && $order->isConfirmed())
            <section class="card mt-6 flex flex-wrap items-center gap-4 bg-ink p-6 text-cream">
                <div class="flex-1">
                    <h2 class="font-semibold">{{ __('Create an account') }}</h2>
                    <p class="text-sm text-cream/75">{{ $showsStatus ? __('Then you can follow this order, see what you ordered before and save favourites.') : __('Then you can see what you ordered before and save favourites.') }}</p>
                </div>
                <a href="{{ route('register') }}" wire:navigate class="btn-primary">{{ __('Create an account') }}</a>
            </section>
        @endif
        <div class="mt-8 text-center">
            <a href="{{ route('menu') }}" wire:navigate class="btn-secondary">{{ __('Back to the menu') }}</a>
        </div>
    @endunless
</div>
