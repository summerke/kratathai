<x-shop.auth-card :title="__('Forgot your password?')" :intro="__('Enter your email address and we will send you a link to choose a new password.')">
    @if ($sent)
        <p class="rounded-xl bg-[#e6efdc] px-4 py-3 text-sm text-basil" role="status">{{ __('If there is an account with this email address, you will receive an email in a few minutes.') }}</p>
    @else
        <form wire:submit="sendLink" class="space-y-5" novalidate>
            <x-shop.field :label="__('Email address')" name="email" type="email" autocomplete="email" inputmode="email" />
            <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled">{{ __('Send link') }}</button>
        </form>
    @endif
    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" wire:navigate class="text-subtle underline underline-offset-2 hover:text-ink">{{ __('Back to log in') }}</a>
    </p>
</x-shop.auth-card>
