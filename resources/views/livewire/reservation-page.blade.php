<div>
    <section class="relative isolate overflow-hidden bg-ink py-14 text-cream sm:py-16">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
        <div class="container-shop">
            <p class="font-script text-3xl text-gold">{{ __('Welcome') }}</p>
            <h1 class="mt-1 text-4xl font-bold sm:text-5xl">{{ __('Reserve a table') }}</h1>
            <p class="mt-4 max-w-xl text-lg text-cream/80">{{ __('Choose your group, the day and the time; you get a confirmation by email right away.') }}</p>
        </div>
    </section>

    <div class="container-shop grid gap-10 py-12 lg:grid-cols-12">
        @if (! $settings->reservationsEnabled())
            <div class="card p-8 lg:col-span-8">
                <h2 class="text-2xl font-bold">{{ __('Reserving online is not possible right now') }}</h2>
                <p class="mt-2 text-subtle">{{ __('Please call us, we are happy to help.') }}</p>
                @if ($phone = $settings->get('contact_phone'))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn-primary mt-6">{{ $phone }}</a>
                @endif
            </div>
        @else
            <form wire:submit="book" class="min-w-0 space-y-8 lg:col-span-8" novalidate>
                {{-- Step 1: group and moment --}}
                <fieldset class="card min-w-0 p-6 sm:p-8">
                    <legend class="sr-only">{{ __('When and with how many') }}</legend>
                    <h2 class="flex items-center gap-3 text-2xl font-bold">
                        <span class="grid size-9 place-items-center rounded-full bg-accent font-sans text-base text-white" aria-hidden="true">1</span>
                        {{ __('When and with how many') }}
                    </h2>

                    <div class="mt-6">
                        <span id="party-label" class="label">{{ __('Persons') }}</span>
                        <div class="flex items-center gap-3" role="group" aria-labelledby="party-label">
                            <button type="button" wire:click="$set('partySize', {{ max(1, $partySize - 1) }})" class="grid size-11 cursor-pointer place-items-center rounded-full border border-line bg-white text-xl transition hover:border-ink disabled:opacity-40" @disabled($partySize <= 1) aria-label="{{ __('One person less') }}">−</button>
                            <output class="min-w-16 text-center font-display text-3xl font-bold tabular-nums" aria-live="polite">{{ $partySize }}</output>
                            <button type="button" wire:click="$set('partySize', {{ $partySize + 1 }})" class="grid size-11 cursor-pointer place-items-center rounded-full border border-line bg-white text-xl transition hover:border-ink disabled:opacity-40" @disabled($partySize >= $settings->reservationMaxPartySize()) aria-label="{{ __('One person more') }}">+</button>
                        </div>
                        <p class="mt-2 text-sm text-subtle">
                            {{ __('More than :max persons? Please call us, then we plan your table and menu together.', ['max' => $settings->reservationMaxPartySize()]) }}
                        </p>
                    </div>

                    <div class="mt-8">
                        <span id="date-label" class="label">{{ __('Date') }}</span>
                        @if (empty($this->dates))
                            <p class="rounded-xl bg-muted px-4 py-3 text-sm">{{ __('There are no days available for this group at the moment. Please call us.') }}</p>
                        @else
                            <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-2" role="radiogroup" aria-labelledby="date-label">
                                @foreach (array_slice($this->dates, 0, 21) as $option)
                                    @php $day = \Illuminate\Support\Carbon::parse($option); @endphp
                                    <label wire:key="date-{{ $option }}" @class([
                                        'relative flex w-20 shrink-0 cursor-pointer flex-col items-center rounded-2xl border px-2 py-3 text-center transition has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-ink',
                                        'border-accent bg-accent text-white shadow-md shadow-accent/25' => $date === $option,
                                        'border-line bg-white hover:border-ink' => $date !== $option,
                                    ])>
                                        <input type="radio" wire:model.live="date" value="{{ $option }}" class="sr-only">
                                        <span class="text-xs font-semibold uppercase tracking-wide opacity-80">{{ $day->isToday() ? __('Today') : ($day->isTomorrow() ? __('Tomorrow') : $day->translatedFormat('D')) }}</span>
                                        <span class="font-display text-2xl font-bold tabular-nums">{{ $day->format('j') }}</span>
                                        <span class="text-xs opacity-80">{{ $day->translatedFormat('M') }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if ($date)
                        <div class="mt-6">
                            <span id="time-label" class="label">{{ __('Arrival time') }}</span>
                            <div class="grid grid-cols-3 gap-2 sm:grid-cols-5" role="radiogroup" aria-labelledby="time-label" wire:loading.class="opacity-50" wire:target="date,partySize">
                                @foreach ($this->times as $option)
                                    <label wire:key="time-{{ $date }}-{{ $option['time'] }}" @class([
                                        'relative flex min-h-12 items-center justify-center rounded-xl border text-sm font-semibold tabular-nums transition has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-ink',
                                        'cursor-pointer border-accent bg-accent text-white' => $time === $option['time'],
                                        'cursor-pointer border-line bg-white hover:border-ink' => $option['is_available'] && $time !== $option['time'],
                                        'cursor-not-allowed border-dashed border-line bg-muted/50 text-subtle line-through' => ! $option['is_available'],
                                    ])>
                                        <input type="radio" wire:model.live="time" value="{{ $option['time'] }}" class="sr-only" @disabled(! $option['is_available'])>
                                        {{ $option['time'] }}
                                        @if (! $option['is_available'])<span class="sr-only">({{ __('full') }})</span>@endif
                                    </label>
                                @endforeach
                            </div>
                            @error('time')
                                <p class="field-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </fieldset>

                {{-- Step 2: details --}}
                <fieldset @class(['card min-w-0 p-6 transition sm:p-8', 'opacity-60' => ! $time])>
                    <legend class="sr-only">{{ __('Your details') }}</legend>
                    <h2 class="flex items-center gap-3 text-2xl font-bold">
                        <span class="grid size-9 place-items-center rounded-full bg-accent font-sans text-base text-white" aria-hidden="true">2</span>
                        {{ __('Your details') }}
                    </h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <x-shop.field :label="__('Name')" name="name" autocomplete="name" class="sm:col-span-2" />
                        <x-shop.field :label="__('Email address')" name="email" type="email" autocomplete="email" inputmode="email" />
                        <x-shop.field :label="__('Phone number')" name="phone" type="tel" autocomplete="tel" inputmode="tel" />
                        <div class="sm:col-span-2">
                            <label for="notes" class="label">{{ __('Notes') }} <span class="font-normal text-subtle">({{ __('optional') }})</span></label>
                            <textarea id="notes" wire:model.blur="notes" rows="3" maxlength="1000" class="input py-3" placeholder="{{ __('e.g. a birthday, a high chair or an allergy') }}"></textarea>
                            @error('notes') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn-primary mt-8 min-h-12 w-full text-base sm:w-auto sm:px-10" wire:loading.attr="disabled" wire:target="book" @disabled(! $time)>
                        <span wire:loading.remove wire:target="book">{{ __('Reserve') }}@if ($time) · {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('D j M') }} {{ $time }}@endif</span>
                        <span wire:loading wire:target="book">{{ __('One moment…') }}</span>
                    </button>
                </fieldset>
            </form>

            <aside class="space-y-5 lg:col-span-4">
                <div class="card p-6">
                    <h2 class="text-lg font-bold">{{ __('Good to know') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-soft" role="list">
                        <li class="flex gap-2"><span class="text-gold" aria-hidden="true">◆</span> {{ __('Your reservation is confirmed right away by email.') }}</li>
                        <li class="flex gap-2"><span class="text-gold" aria-hidden="true">◆</span> {{ __('Cancelling is possible through the link in that email.') }}</li>
                        <li class="flex gap-2"><span class="text-gold" aria-hidden="true">◆</span> {{ __('Japanese BBQ or Thai hotpot? Mention it in the notes.') }}</li>
                    </ul>
                </div>
                @if ($settings->showOpeningHours())
                    <div class="card p-6">
                        <h2 class="text-lg font-bold">{{ __('Opening hours') }}</h2>
                        <dl class="mt-3 space-y-1 text-sm">
                            @foreach ($settings->openingHours()->rows() as $row)
                                <div @class(['flex justify-between gap-4', 'font-bold text-accent' => $row['is_today']])>
                                    <dt class="capitalize">{{ $row['label'] }}</dt>
                                    <dd class="tabular-nums">{{ $row['hours'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </aside>
        @endif
    </div>
</div>
