<x-layouts.app :title="__('Catering & parties')" :description="__('Thai catering, Japanese BBQ, Thai hotpot and parties for weddings and anniversaries at Krata Thai in Deurne.')">
    <section class="relative isolate overflow-hidden bg-ink py-16 text-cream sm:py-20">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
        <div class="container-shop">
            <p class="font-script text-3xl text-gold">{{ __('Together at the table') }}</p>
            <h1 class="mt-1 max-w-3xl text-4xl font-bold sm:text-6xl">{{ __('Catering, parties and table experiences') }}</h1>
            <p class="mt-5 max-w-2xl text-lg text-cream/80">{{ __('From a Thai buffet at your home to a wedding in our restaurant: we make it a feast with Thai flavours.') }}</p>
        </div>
    </section>

    <div class="container-shop py-16 sm:py-20">
        <ul class="grid gap-6 md:grid-cols-2" role="list">
            @foreach ([
                ['title' => __('Japanese BBQ'), 'text' => __('Grill meat, fish and vegetables yourself at your table. Cosy, interactive and delicious with our Thai sauces.')],
                ['title' => __('Thai hotpot'), 'text' => __('A pot of bubbling, fragrant broth in the middle of the table, in which you cook thin slices of meat, seafood, noodles and vegetables.')],
                ['title' => __('Catering'), 'text' => __('A Thai buffet or shared dishes at your home or office, from saté and spring rolls to curries and wok dishes.')],
                ['title' => __('Parties, weddings and anniversaries'), 'text' => __('Celebrate with family and friends in our restaurant, with a menu we put together with you.')],
            ] as $offer)
                <li class="card p-7 sm:p-8">
                    <div class="ornament max-w-16" aria-hidden="true"><svg class="size-3" viewBox="0 0 12 12" fill="currentColor"><path d="M6 0 12 6 6 12 0 6Z" /></svg></div>
                    <h2 class="mt-4 text-2xl font-bold">{{ $offer['title'] }}</h2>
                    <p class="mt-2 leading-relaxed text-ink-soft">{{ $offer['text'] }}</p>
                </li>
            @endforeach
        </ul>

        <div class="mt-14 grid items-center gap-8 rounded-[2rem] bg-gold-soft p-8 sm:p-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="text-3xl font-bold">{{ __('Let us know what you have in mind') }}</h2>
                <p class="mt-3 text-lg text-ink-soft">{{ __('Call or email Johan and Wanida with the date, the number of guests and your wishes. We will make you a proposal.') }}</p>
            </div>
            <div class="flex flex-col gap-3">
                @if ($phone = $settings->get('contact_phone'))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn-primary min-h-12">{{ __('Call :phone', ['phone' => $phone]) }}</a>
                @endif
                @if ($email = $settings->get('contact_email'))
                    <a href="mailto:{{ $email }}?subject={{ rawurlencode(__('Catering or party')) }}" class="btn-secondary min-h-12">{{ __('Email us') }}</a>
                @endif
                <a href="{{ route('reservations.create') }}" wire:navigate class="btn-ghost">{{ __('Or reserve a table') }}</a>
            </div>
        </div>
    </div>
</x-layouts.app>
