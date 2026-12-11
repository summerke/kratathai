@php $slots = $this->slots(); $date = \Carbon\CarbonImmutable::parse($this->date); @endphp
<x-filament-panels::page>
    <style>
        .sl-bar { display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; }
        .sl-table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        .sl-table th { text-align: left; font-size: .8rem; text-transform: uppercase; letter-spacing: .04em; opacity: .6; padding: .5rem .75rem; }
        .sl-table td { padding: .5rem .75rem; border-top: 1px solid rgba(127,127,127,.15); vertical-align: middle; }
        .sl-time { font-weight: 700; font-size: 1.05rem; }
        .sl-meter { height: .5rem; width: 8rem; border-radius: 999px; background: rgba(127,127,127,.2); overflow: hidden; }
        .sl-meter > span { display: block; height: 100%; background: #16a34a; }
        .sl-meter > span.full { background: #dc2626; }
        .sl-actions { display: flex; gap: .5rem; align-items: center; justify-content: flex-end; }
        .sl-capacity { width: 5rem; }
        .sl-muted { opacity: .55; }
    </style>

    <x-filament::section>
        <div class="sl-bar">
            <x-filament::button color="gray" icon="heroicon-o-chevron-left" wire:click="shiftDate(-1)" :label-sr-only="true">{{ __('Previous day') }}</x-filament::button>
            <x-filament::input.wrapper>
                <x-filament::input type="date" wire:model.live="date" />
            </x-filament::input.wrapper>
            <x-filament::button color="gray" icon="heroicon-o-chevron-right" wire:click="shiftDate(1)" :label-sr-only="true">{{ __('Next day') }}</x-filament::button>
            <strong style="text-transform:capitalize">{{ $date->translatedFormat('l j F') }}</strong>
            <div style="margin-left:auto">
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="type">
                        <option value="pickup">{{ __('Pickup') }}</option>
                        <option value="delivery">{{ __('Delivery') }}</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
        </div>
    </x-filament::section>

    <x-filament::section>
        @if ($slots === [])
            <p class="sl-muted">{{ __('Closed on this day. Change the hours under Settings or Exception days.') }}</p>
        @else
            <table class="sl-table">
                <thead>
                    <tr>
                        <th>{{ __('Time') }}</th>
                        <th>{{ __('Booked') }}</th>
                        <th></th>
                        <th>{{ __('Status') }}</th>
                        <th style="text-align:right">{{ __('Maximum') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($slots as $slot)
                        <tr wire:key="slot-{{ $this->date }}-{{ $this->type }}-{{ $slot->time() }}" @class(['sl-muted' => $slot->isTooSoon && ! $slot->booked])>
                            <td class="sl-time">{{ $slot->time() }}</td>
                            <td>{{ $slot->booked }} / {{ $slot->capacity }}</td>
                            <td>
                                <div class="sl-meter"><span @class(['full' => $slot->isFull()]) style="width: {{ $slot->capacity > 0 ? min(100, round($slot->booked / $slot->capacity * 100)) : 100 }}%"></span></div>
                            </td>
                            <td>
                                @if ($slot->isClosed)
                                    <x-filament::badge color="danger">{{ __('Closed') }}</x-filament::badge>
                                @elseif ($slot->isFull())
                                    <x-filament::badge color="warning">{{ __('Full') }}</x-filament::badge>
                                @elseif ($slot->isTooSoon)
                                    <x-filament::badge color="gray">{{ __('Too soon') }}</x-filament::badge>
                                @else
                                    <x-filament::badge color="success">{{ __('Open') }}</x-filament::badge>
                                @endif
                                @if ($slot->hasOverride && ! $slot->isClosed)
                                    <x-filament::badge color="info">{{ __('Changed') }}</x-filament::badge>
                                @endif
                            </td>
                            <td>
                                <div class="sl-actions">
                                    <x-filament::input.wrapper class="sl-capacity">
                                        <x-filament::input type="number" min="0" wire:model="capacities.{{ $slot->time() }}" placeholder="{{ $slot->capacity }}" wire:keydown.enter="saveCapacity('{{ $slot->time() }}')" />
                                    </x-filament::input.wrapper>
                                    <x-filament::button size="sm" wire:click="saveCapacity('{{ $slot->time() }}')">{{ __('Save') }}</x-filament::button>
                                    <x-filament::button size="sm" :color="$slot->isClosed ? 'success' : 'danger'" outlined wire:click="toggleClosed('{{ $slot->time() }}')">
                                        {{ $slot->isClosed ? __('Open') : __('Close') }}
                                    </x-filament::button>
                                    @if ($slot->hasOverride)
                                        <x-filament::button size="sm" color="gray" wire:click="resetSlot('{{ $slot->time() }}')">{{ __('Reset') }}</x-filament::button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </x-filament::section>
</x-filament-panels::page>
