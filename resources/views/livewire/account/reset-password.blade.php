<x-shop.auth-card :title="__('Choose a new password')">
    <form wire:submit="resetPassword" class="space-y-5" novalidate>
        <x-shop.field :label="__('Email address')" name="email" type="email" autocomplete="email" inputmode="email" />
        <x-shop.field :label="__('New password')" name="password" type="password" autocomplete="new-password" />
        <x-shop.field :label="__('Repeat password')" name="password_confirmation" type="password" autocomplete="new-password" />
        <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled">{{ __('Save password') }}</button>
    </form>
</x-shop.auth-card>
