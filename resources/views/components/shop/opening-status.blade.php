@props(['inverted' => false])
@php
    $hours = app(\App\Services\ReservationPlanner::class)->hoursOn(today());
    $isOpenNow = $hours !== null && now()->format('H:i') >= $hours['opens'] && now()->format('H:i') < $hours['closes'];
@endphp
<span {{ $attributes->class(['inline-flex min-h-11 items-center gap-2.5 rounded-full border px-5 text-sm', 'border-cream/20 text-cream' => $inverted, 'border-line bg-white text-ink' => ! $inverted]) }}>
    <span @class(['size-2 rounded-full ring-4', 'bg-emerald-400 ring-emerald-400/25' => $isOpenNow, 'bg-gold ring-gold/25' => ! $isOpenNow]) aria-hidden="true"></span>
    @if ($hours === null)
        {{ __('Closed today') }}
    @elseif ($isOpenNow)
        {{ __('Open now') }} <span class="font-semibold tabular-nums">{{ __('until :time', ['time' => $hours['closes']]) }}</span>
    @else
        {{ __('Today') }} <span class="font-semibold tabular-nums">{{ $hours['opens'] }} – {{ $hours['closes'] }}</span>
    @endif
</span>
