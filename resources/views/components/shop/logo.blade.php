@props(['shopName', 'inverted' => false])
{{-- The Krata Thai logo: temple, wok and flames with the name. Transparent, so it works on light and dark backgrounds. --}}
<picture {{ $attributes->merge(['class' => 'inline-flex shrink-0']) }}>
    <source srcset="{{ asset('images/logo-krata-thai.webp') }}" type="image/webp">
    <img src="{{ asset('images/logo-krata-thai.png') }}" alt="{{ $shopName }}" width="600" height="445" class="h-full w-auto object-contain" decoding="async">
</picture>
