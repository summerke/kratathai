<div class="container-shop max-w-xl py-14 text-center sm:py-20">
    <div class="mx-auto grid size-16 place-items-center rounded-full bg-muted text-subtle">
        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
    </div>
    <h1 class="mt-6 text-4xl font-semibold">{{ __('This link has expired') }}</h1>
    <p class="mt-3 text-subtle">{{ app(\App\Services\ShopSettings::class)->fulfilmentEnabled(\App\Enums\FulfilmentType::Delivery) ? __('The link to your order works until a day after your pickup or delivery time. With an account you can always see your orders.') : __('The link to your order works until a day after your pickup time. With an account you can always see your orders.') }}</p>
    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
        <a href="{{ route('login') }}" wire:navigate class="btn-primary">{{ __('Log in') }}</a>
        <a href="{{ route('menu') }}" wire:navigate class="btn-secondary">{{ __('Back to the menu') }}</a>
    </div>
</div>
