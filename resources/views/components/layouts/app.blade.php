@props(['title' => null, 'description' => null])
@php
    $settings = app(\App\Services\ShopSettings::class);
    $shopName = $settings->shopName();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · '.$shopName : $shopName }}</title>
    <meta name="description" content="{{ $description ?? $settings->get('shop_tagline') ?? ($settings->fulfilmentEnabled(\App\Enums\FulfilmentType::Delivery) ? __('Order online for pickup or delivery.') : __('Order online for pickup.')) }}">
    <meta name="theme-color" content="#2a1513">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col bg-cream font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white">{{ __('Skip to content') }}</a>

    <x-shop.notices />
    <x-shop.header :shop-name="$shopName" />

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <x-shop.footer :settings="$settings" />
    <x-shop.toasts />
    <x-shop.popup />
</body>
</html>
