@props(['shopName', 'inverted' => false])
{{-- Wordmark after the Krata Thai logo: a golden chada crown over the name in red script. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    <svg class="h-9 w-auto shrink-0 text-gold" viewBox="0 0 40 44" fill="currentColor" aria-hidden="true">
        <path d="M20 0c.9 3 2.3 5 2.3 7.2 0 1-.5 1.8-1.1 2.3l2.6 3.4c1.6-.4 3-1 3.9-2-.1 2.4-1.2 4.2-2.6 5.2l2.4 3.4c1.9-.3 3.7-1.2 4.8-2.6.2 3-1.2 5.4-3.2 6.6l1.9 3c2.4-.1 4.5-1 6-2.6-.1 3.8-2.6 6.4-5.6 7.2H8.6c-3-.8-5.5-3.4-5.6-7.2 1.5 1.6 3.6 2.5 6 2.6l1.9-3c-2-1.2-3.4-3.6-3.2-6.6 1.1 1.4 2.9 2.3 4.8 2.6l2.4-3.4c-1.4-1-2.5-2.8-2.6-5.2.9 1 2.3 1.6 3.9 2l2.6-3.4c-.6-.5-1.1-1.3-1.1-2.3C17.7 5 19.1 3 20 0Z" />
        <rect x="4" y="34" width="32" height="3.2" rx="1.6" />
        <path d="M7 39h26l-2 5H9z" class="text-brand-red" fill="currentColor" />
    </svg>
    <span @class(['font-script text-[1.65rem] leading-none', 'text-brand-red' => ! $inverted, 'text-cream' => $inverted])>{{ $shopName }}</span>
</span>
