@props(['label'])
@php
    $styles = [
        'vegetarian' => 'bg-[#e6efdc] text-basil',
        'vegan' => 'bg-basil text-white',
        'spicy' => 'bg-accent-soft text-accent-dark',
        'new' => 'bg-ink text-cream',
    ];
@endphp
<span {{ $attributes->class(['rounded-full px-2.5 py-1 text-xs font-semibold', $styles[$label->value] ?? 'bg-muted text-ink']) }}>{{ $label->getLabel() }}</span>
