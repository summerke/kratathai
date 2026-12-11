<x-shop.auth-card :title="__('Log in')" :intro="__('See your orders and order your favourites faster.')">
    <form wire:submit="login" class="space-y-5" novalidate>
        <x-shop.field :label="__('Email address')" name="email" type="email" autocomplete="email" inputmode="email" />
        <x-shop.field :label="__('Password')" name="password" type="password" autocomplete="current-password" />
        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" wire:model="remember" class="size-4 rounded accent-ink">
                {{ __('Remember me') }}
            </label>
            <a href="{{ route('password.request') }}" wire:navigate class="text-subtle underline underline-offset-2 hover:text-ink">{{ __('Forgot your password?') }}</a>
        </div>
        <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled">{{ __('Log in') }}</button>
    </form>
    <p class="mt-6 text-center text-sm text-subtle">
        {{ __('No account yet?') }}
        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-ink underline underline-offset-2">{{ __('Create an account') }}</a>
    </p>
</x-shop.auth-card>
