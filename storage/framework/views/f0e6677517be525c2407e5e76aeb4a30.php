<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['shopName']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['shopName']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $links = [
        ['route' => 'home', 'label' => __('Home')],
        ['route' => 'menu-card', 'label' => __('Menu card')],
        ['route' => 'menu', 'label' => __('Order & pickup')],
        ['route' => 'reservations.create', 'label' => __('Reserve')],
        ['route' => 'catering', 'label' => __('Catering & parties')],
    ];
?>
<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 border-b border-line/70 bg-cream/90 backdrop-blur supports-[backdrop-filter]:bg-cream/80">
    <div class="container-shop flex h-16 items-center gap-4 sm:h-18">
        <a href="<?php echo e(route('home')); ?>" wire:navigate class="rounded-lg" aria-label="<?php echo e($shopName); ?>, <?php echo e(__('home')); ?>">
            <?php if (isset($component)) { $__componentOriginalcea4c5ee3b90d05de2dee57227f83341 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcea4c5ee3b90d05de2dee57227f83341 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.logo','data' => ['shopName' => $shopName]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['shop-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($shopName)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcea4c5ee3b90d05de2dee57227f83341)): ?>
<?php $attributes = $__attributesOriginalcea4c5ee3b90d05de2dee57227f83341; ?>
<?php unset($__attributesOriginalcea4c5ee3b90d05de2dee57227f83341); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcea4c5ee3b90d05de2dee57227f83341)): ?>
<?php $component = $__componentOriginalcea4c5ee3b90d05de2dee57227f83341; ?>
<?php unset($__componentOriginalcea4c5ee3b90d05de2dee57227f83341); ?>
<?php endif; ?>
        </a>

        <nav class="ml-6 hidden items-center gap-1 lg:flex" aria-label="<?php echo e(__('Main navigation')); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route($link['route'])); ?>" wire:navigate <?php if(request()->routeIs($link['route'])): ?> aria-current="page" <?php endif; ?>
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses(['relative rounded-full px-3 py-2 text-sm font-semibold transition hover:text-accent', 'text-accent' => request()->routeIs($link['route'])]); ?>"><?php echo e($link['label']); ?></a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>

        <div class="ml-auto flex items-center gap-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('account.orders')); ?>" wire:navigate class="inline-flex min-h-11 items-center gap-2 rounded-full px-3 text-sm font-medium transition hover:bg-white" aria-label="<?php echo e(__('My orders')); ?>">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    <span class="hidden xl:inline"><?php echo e(__('My orders')); ?></span>
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" wire:navigate class="inline-flex min-h-11 items-center gap-2 rounded-full px-3 text-sm font-medium transition hover:bg-white" aria-label="<?php echo e(__('Log in')); ?>">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    <span class="hidden xl:inline"><?php echo e(__('Log in')); ?></span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('cart-counter', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-4071902973-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
            <button type="button" @click="open = ! open" class="grid size-11 cursor-pointer place-items-center rounded-full transition hover:bg-white lg:hidden" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="<?php echo e(__('Menu')); ?>">
                <svg x-show="! open" class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                <svg x-show="open" x-cloak class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" x-show="open" x-cloak x-transition.opacity.duration.150ms class="border-t border-line/70 bg-cream lg:hidden" aria-label="<?php echo e(__('Main navigation')); ?>">
        <ul class="container-shop grid gap-1 py-3" role="list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li>
                    <a href="<?php echo e(route($link['route'])); ?>" wire:navigate @click="open = false" <?php if(request()->routeIs($link['route'])): ?> aria-current="page" <?php endif; ?>
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-12 items-center rounded-xl px-4 text-base font-semibold transition hover:bg-white', 'bg-white text-accent' => request()->routeIs($link['route'])]); ?>"><?php echo e($link['label']); ?></a>
                </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ul>
    </nav>
</header>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/shop/header.blade.php ENDPATH**/ ?>