@props(['settings'])
<footer class="relative isolate mt-24 overflow-hidden bg-ink text-cream/80 [&_.text-subtle]:text-cream/65 [&_a:hover]:text-cream">
    <div class="pattern-lattice absolute inset-0 -z-10 opacity-30" aria-hidden="true"></div>
    <div class="h-1.5 bg-gradient-to-r from-brand-red via-gold to-brand-red" aria-hidden="true"></div>
    <div class="container-shop grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <x-shop.logo :shop-name="$settings->shopName()" inverted class="h-24" />
            <p class="mt-4 max-w-xs text-sm text-subtle">{{ $settings->get('shop_tagline') ?? __('Thai food in the heart of Deurne.') }}</p>
            @if ($settings->onlinePaymentAvailable())
                <p class="mt-6 flex items-center gap-2 text-sm text-subtle">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                    {{ __('Secure payment with iDEAL') }}
                </p>
            @endif
        </div>

        <div>
            <h2 class="font-display text-lg font-bold text-gold">{{ __('Contact') }}</h2>
            <ul class="mt-3 text-sm text-subtle" role="list">
                @if ($address = $settings->get('address'))
                    <li class="whitespace-pre-line py-1 leading-6">{{ $address }}</li>
                @endif
                @if ($phone = $settings->get('contact_phone'))
                    <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="inline-flex min-h-8 items-center hover:underline">{{ $phone }}</a></li>
                @endif
                @if ($email = $settings->get('contact_email'))
                    <li><a href="mailto:{{ $email }}" class="inline-flex min-h-8 items-center hover:underline">{{ $email }}</a></li>
                @endif
            </ul>
        </div>

        @if ($settings->showOpeningHours())
            <div>
                <h2 class="font-display text-lg font-bold text-gold">{{ __('Opening hours') }}</h2>
                <dl class="mt-3 text-sm text-subtle">
                    @foreach ($settings->openingHours()->rows() as $row)
                        <div @class(['flex min-h-8 items-center justify-between gap-4', 'font-semibold text-cream' => $row['is_today']])>
                            <dt class="capitalize">{{ $row['label'] }}</dt>
                            <dd class="tabular-nums">{{ $row['hours'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif

        <nav aria-label="{{ __('Footer navigation') }}">
            <h2 class="font-display text-lg font-bold text-gold">{{ __('Explore') }}</h2>
            <ul class="mt-3 text-sm text-subtle" role="list">
                <li><a href="{{ route('menu-card') }}" wire:navigate class="inline-flex min-h-8 items-center hover:underline">{{ __('Menu card') }}</a></li>
                <li><a href="{{ route('menu') }}" wire:navigate class="inline-flex min-h-8 items-center hover:underline">{{ __('Order & pickup') }}</a></li>
                <li><a href="{{ route('reservations.create') }}" wire:navigate class="inline-flex min-h-8 items-center hover:underline">{{ __('Reserve a table') }}</a></li>
                <li><a href="{{ route('catering') }}" wire:navigate class="inline-flex min-h-8 items-center hover:underline">{{ __('Catering & parties') }}</a></li>
            </ul>
        </nav>
    </div>
    <div class="border-t border-cream/10">
        <p class="container-shop py-6 text-xs text-subtle">© {{ now()->year }} {{ $settings->shopName() }} · {{ __('Thai food in the heart of Deurne') }}</p>
    </div>
</footer>
