<x-shop.auth-card :title="__('Create an account')" :intro="app(\App\Services\ShopSettings::class)->showsOrderStatus() ? __('Follow your orders, see what you ordered before and keep your favourites.') : __('See what you ordered before and keep your favourites.')">
    <form wire:submit="register" class="space-y-5" novalidate>
        <x-shop.field :label="__('Name')" name="name" autocomplete="name" />
        <x-shop.field :label="__('Email address')" name="email" type="email" autocomplete="email" inputmode="email" />
        <x-shop.field :label="__('Password')" name="password" type="password" autocomplete="new-password" />
        <x-shop.field :label="__('Repeat password')" name="password_confirmation" type="password" autocomplete="new-password" />
        <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled">{{ __('Create an account') }}</button>
    </form>
    <p class="mt-6 text-center text-sm text-subtle">
        {{ __('Already have an account?') }}
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-ink underline underline-offset-2">{{ __('Log in') }}</a>
    </p>
</x-shop.auth-card>
