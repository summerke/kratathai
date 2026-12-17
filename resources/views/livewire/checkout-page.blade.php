@php use App\Support\Money; use App\Enums\FulfilmentType; $isDelivery = $type === FulfilmentType::Delivery; @endphp
<div class="container-shop py-10 sm:py-14">
    <h1 class="text-4xl font-semibold sm:text-5xl">{{ __('Checkout') }}</h1>

    <form wire:submit="placeOrder" class="mt-10 grid gap-10 lg:grid-cols-12" novalidate>
        {{-- Honeypot: off-screen and skipped by keyboard and screen readers, so only bots fill it in. --}}
        <div class="absolute -left-[9999px] size-px overflow-hidden" aria-hidden="true">
            <label for="website">Website</label>
            <input id="website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="space-y-10 lg:col-span-7">
            <section aria-labelledby="slot-heading">
                <h2 id="slot-heading" class="text-xl font-semibold">{{ $isDelivery ? __('When should we deliver?') : __('When will you pick up?') }}</h2>
                @if ($sameDayOrderDeadline !== null)
                    <p class="mt-1 text-sm text-subtle">{{ __('You can order for today until :time.', ['time' => $sameDayOrderDeadline]) }}</p>
                @endif

                @if ($days === [])
                    <p class="mt-4 rounded-2xl bg-accent-soft px-5 py-4">{{ __('There are no times available at the moment. Please try again later.') }}</p>
                @else
                    <div class="mt-4 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="{{ __('Day') }}">
                        @foreach ($days as $day)
                            @php $date = $day['date']->toDateString(); @endphp
                            <button type="button" role="tab" wire:key="day-{{ $date }}" wire:click="chooseDate('{{ $date }}')" aria-selected="{{ $slotDate === $date ? 'true' : 'false' }}"
                                    @class(['shrink-0 cursor-pointer rounded-2xl border px-4 py-2.5 text-left text-sm transition', 'border-ink bg-ink text-white' => $slotDate === $date, 'border-line hover:border-ink' => $slotDate !== $date])>
                                <span class="block font-semibold">{{ $day['date']->isToday() ? __('Today') : ($day['date']->isTomorrow() ? __('Tomorrow') : ucfirst($day['date']->translatedFormat('l'))) }}</span>
                                <span @class(['block', 'text-white/80' => $slotDate === $date, 'text-subtle' => $slotDate !== $date])>{{ $day['date']->translatedFormat('j F') }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4" role="radiogroup" aria-label="{{ __('Time') }}">
                        @foreach ($availableSlots as $slot)
                            <label wire:key="slot-{{ $slot->date() }}-{{ $slot->time() }}" @class(['cursor-pointer rounded-xl border px-3 py-2.5 text-center text-sm font-medium tabular-nums transition has-focus-visible:outline-2 has-focus-visible:outline-ink', 'border-ink bg-ink text-white' => $slotTime === $slot->time(), 'border-line hover:border-ink' => $slotTime !== $slot->time()])>
                                <input type="radio" wire:model.live="slotTime" value="{{ $slot->time() }}" class="sr-only">
                                {{ $slot->time() }}
                            </label>
                        @endforeach
                    </div>
                    @error('slotTime')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                    @if ($slotTime !== '' && ! in_array($slotTime, $slotTimes, true))
                        <p class="field-error">{{ __('This time slot is no longer available. Please choose another one.') }}</p>
                    @endif
                @endif
            </section>

            <section aria-labelledby="contact-heading">
                <h2 id="contact-heading" class="text-xl font-semibold">{{ __('Your details') }}</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-shop.field :label="__('Name')" name="customerName" autocomplete="name" class="sm:col-span-2" />
                    <x-shop.field :label="__('Email address')" name="customerEmail" type="email" autocomplete="email" inputmode="email" />
                    <x-shop.field :label="__('Phone number')" name="customerPhone" type="tel" autocomplete="tel" :optional="! $isDelivery && ! $paysOnHandover" />
                </div>
            </section>

            @if ($isDelivery)
                <section aria-labelledby="address-heading">
                    <h2 id="address-heading" class="text-xl font-semibold">{{ __('Delivery address') }}</h2>
                    <div class="mt-5 grid gap-5 sm:grid-cols-6">
                        <div class="sm:col-span-2">
                            <p class="label">{{ __('Postal code') }}</p>
                            <p class="flex min-h-11 items-center justify-between rounded-xl bg-muted px-4">
                                <span class="font-medium">{{ $postalCode }}</span>
                                <a href="{{ route('cart') }}" wire:navigate class="text-sm text-subtle underline underline-offset-2 hover:text-ink">{{ __('Change') }}</a>
                            </p>
                        </div>
                        <x-shop.field :label="__('House number')" name="houseNumber" autocomplete="address-line2" class="sm:col-span-2" />
                        <div class="hidden sm:col-span-2 sm:block"></div>
                        <x-shop.field :label="__('Street')" name="street" autocomplete="address-line1" class="sm:col-span-4" />
                        <x-shop.field :label="__('City')" name="city" autocomplete="address-level2" class="sm:col-span-2" />
                    </div>
                </section>
            @elseif ($address = $settings->get('address'))
                <section class="card bg-surface p-5">
                    <h2 class="font-semibold">{{ __('Pickup address') }}</h2>
                    <p class="mt-1 whitespace-pre-line text-sm text-subtle">{{ $address }}</p>
                </section>
            @endif

            <section aria-labelledby="notes-heading">
                <h2 id="notes-heading" class="text-xl font-semibold">{{ __('Notes with your order') }} <span class="text-base font-normal text-subtle">({{ __('optional') }})</span></h2>
                <p class="mt-1 text-sm text-subtle">{{ __('Wishes for a dish? Add them per dish in the menu. Anything else goes here.') }}</p>
                <label for="notes" class="sr-only">{{ __('Notes with your order') }}</label>
                <textarea id="notes" wire:model.blur="notes" rows="3" maxlength="1000" class="input mt-3 py-3" placeholder="{{ $isDelivery ? __('e.g. ring the bell twice, or an allergy we should know about') : __('e.g. an allergy we should know about') }}"></textarea>
            </section>

            <section aria-labelledby="payment-heading">
                <h2 id="payment-heading" class="text-xl font-semibold">{{ __('How do you want to pay?') }}</h2>
                @if ($paymentMethods === [])
                    <p class="mt-4 rounded-2xl bg-accent-soft px-5 py-4">{{ __('Ordering online is not possible at the moment. Please call us to place your order.') }}</p>
                @else
                    <div @class(['mt-4 grid gap-3', 'sm:grid-cols-2' => count($paymentMethods) === 2, 'sm:grid-cols-3' => count($paymentMethods) === 3]) role="radiogroup" aria-labelledby="payment-heading">
                        @foreach ($paymentMethods as $method)
                            <label wire:key="payment-{{ $method->value }}" @class(['relative flex cursor-pointer flex-col gap-1 rounded-2xl border p-4 text-sm transition has-focus-visible:outline-2 has-focus-visible:outline-ink', 'border-ink bg-ink text-white' => $paymentMethod === $method->value, 'border-line bg-white hover:border-ink' => $paymentMethod !== $method->value])>
                                <input type="radio" wire:model.live="paymentMethod" value="{{ $method->value }}" class="sr-only">
                                <span class="font-semibold">{{ $method->checkoutTitle($type) }}</span>
                                <span @class(['text-white/80' => $paymentMethod === $method->value, 'text-subtle' => $paymentMethod !== $method->value])>{{ $method->checkoutDescription($type) }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </section>

            @if ($settings->tipsEnabled())
                <section aria-labelledby="tip-heading">
                    <h2 id="tip-heading" class="text-xl font-semibold">{{ __('Add a tip?') }}</h2>
                    <p class="mt-1 text-sm text-subtle">{{ __('The whole tip goes to the team.') }}</p>
                    <div class="mt-4 flex flex-wrap gap-2" role="radiogroup">
                        @foreach ([0, 100, 200, 300, 500] as $amount)
                            <label wire:key="tip-{{ $amount }}" @class(['cursor-pointer rounded-full border px-4 py-2 text-sm font-medium tabular-nums transition has-focus-visible:outline-2 has-focus-visible:outline-ink', 'border-ink bg-ink text-white' => $tip === $amount, 'border-line hover:border-ink' => $tip !== $amount])>
                                <input type="radio" wire:model.live="tip" value="{{ $amount }}" class="sr-only">
                                {{ $amount === 0 ? __('No tip') : Money::format($amount) }}
                            </label>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="lg:col-span-5">
            <div class="card bg-surface p-6 lg:sticky lg:top-28">
                <h2 class="text-lg font-semibold">{{ __('Your order') }}</h2>
                <p class="mt-1 text-sm text-subtle">{{ $type->getLabel() }}@if ($slotTime !== '' && $slotDate !== '') · {{ \Illuminate\Support\Carbon::parse($slotDate.' '.$slotTime)->translatedFormat('l j F, H:i') }}@endif</p>
                <ul class="mt-4 divide-y divide-line" role="list">
                    @foreach ($lines as $line)
                        <li class="flex justify-between gap-3 py-3 text-sm" wire:key="summary-{{ $line->key }}">
                            <div>
                                <p class="font-medium">{{ $line->quantity }}× {{ $line->dish->name }}</p>
                                @if ($line->promotionName())
                                    <p class="text-xs font-semibold text-accent">{{ $line->promotionName() }}</p>
                                @endif
                                @if ($line->optionsLabel())
                                    <p class="text-subtle">{{ $line->optionsLabel() }}</p>
                                @endif
                                @if ($line->note)
                                    <p class="text-subtle italic">“{{ $line->note }}”</p>
                                @endif
                            </div>
                            <p class="tabular-nums">{{ Money::format($line->total()) }}</p>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-4 space-y-3 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-subtle">{{ __('Subtotal') }}</dt><dd class="tabular-nums">{{ Money::format($subtotal) }}</dd></div>
                    @if ($isDelivery)
                        <div class="flex justify-between"><dt class="text-subtle">{{ __('Delivery cost') }}</dt><dd class="tabular-nums">{{ $deliveryCost === 0 ? __('Free') : Money::format($deliveryCost) }}</dd></div>
                    @endif
                    @if ($tip > 0)
                        <div class="flex justify-between"><dt class="text-subtle">{{ __('Tip') }}</dt><dd class="tabular-nums">{{ Money::format($tip) }}</dd></div>
                    @endif
                    <div class="flex justify-between border-t border-line pt-3 text-base font-semibold"><dt>{{ __('Total') }}</dt><dd class="tabular-nums">{{ Money::format($total) }}</dd></div>
                </dl>

                <button type="submit" class="btn-primary mt-6 w-full" wire:loading.attr="disabled" wire:target="placeOrder" @disabled($days === [] || $paymentMethods === [])>
                    @if ($paysOnHandover)
                        <span wire:loading.remove wire:target="placeOrder">{{ __('Place order') }} · {{ Money::format($total) }}</span>
                        <span wire:loading wire:target="placeOrder">{{ __('Placing your order…') }}</span>
                    @else
                        <span wire:loading.remove wire:target="placeOrder">{{ __('Pay :amount', ['amount' => Money::format($total)]) }}</span>
                        <span wire:loading wire:target="placeOrder">{{ __('Redirecting to payment…') }}</span>
                    @endif
                </button>
                @if ($paysOnHandover)
                    <p class="mt-3 text-center text-xs text-subtle">{{ __('You pay :method.', ['method' => mb_strtolower(\App\Enums\PaymentMethod::from($paymentMethod)->labelFor($type))]) }}</p>
                @else
                    <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-subtle">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                    {{ __('Secure payment via :provider (iDEAL, cards and more)', ['provider' => app(\App\Services\ShopSettings::class)->paymentProvider()->getLabel()]) }}
                </p>
                @endif
            </div>
        </aside>
    </form>
</div>
