@props(['level'])
{{-- Chilies for the spice level, with the level as text for screen readers and on hover. --}}
@if ($level)
    <span {{ $attributes->class(['inline-flex items-center gap-0.5 align-middle text-accent']) }} title="{{ $level->getLabel() }}">
        <span class="sr-only">{{ $level->getLabel() }}</span>
        @if ($level->chilies() === 0)
            <span class="rounded-full bg-gold-soft px-2 py-0.5 text-xs font-semibold text-gold-dark" aria-hidden="true">{{ $level->getLabel() }}</span>
        @else
            @for ($i = 0; $i < $level->chilies(); $i++)
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.6 3.2c-.5-.3-1.1-.1-1.4.4-.2.4-.6.8-1.1 1-.9-.5-2.1-.5-3 .2-.8.6-1.1 1.6-.9 2.5C9 9.4 6.5 12.6 4.4 16c-.9 1.5-1.6 3-1.4 4 .2.7.8 1 1.6 1 2.6-.2 6.8-2.6 9.6-5.4 2.3-2.3 3.8-4.9 3.6-7.1.9-.4 1.6-1.2 1.7-2.2.1-.8-.2-1.5-.7-2 .4-.4.7-.9.9-1.5.2-.5 0-1.1-.5-1.4Z" /></svg>
            @endfor
        @endif
    </span>
@endif
