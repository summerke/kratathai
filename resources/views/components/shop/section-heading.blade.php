@props(['eyebrow' => null, 'title', 'id' => null, 'align' => 'left', 'inverted' => false])
<div @class(['max-w-2xl', 'mx-auto text-center' => $align === 'center'])>
    @if ($eyebrow)
        <p @class(['font-script text-2xl', 'text-gold-dark' => ! $inverted, 'text-gold' => $inverted])>{{ $eyebrow }}</p>
    @endif
    <h2 @if ($id) id="{{ $id }}" @endif @class(['mt-1 text-3xl font-bold leading-tight sm:text-4xl', 'text-cream' => $inverted])>{{ $title }}</h2>
    @if ($slot->isNotEmpty())
        <p @class(['mt-3 text-lg', 'text-subtle' => ! $inverted, 'text-cream/75' => $inverted])>{{ $slot }}</p>
    @endif
</div>
