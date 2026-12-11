<div class="container-shop max-w-xl py-10 sm:py-14">
    <h1 class="text-3xl font-semibold sm:text-4xl">{{ __('Your order') }}</h1>
    <div class="mt-8 space-y-4">
        <livewire:fulfilment-chooser />
        <livewire:order-summary />
    </div>
    <div class="mt-6 text-center">
        <a href="{{ route('menu') }}" wire:navigate class="btn-ghost">{{ __('Back to the menu') }}</a>
    </div>
</div>
