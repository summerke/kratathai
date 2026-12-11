<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['settings']));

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

foreach (array_filter((['settings']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<footer class="relative isolate mt-24 overflow-hidden bg-ink text-cream/80 [&_.text-subtle]:text-cream/65 [&_a:hover]:text-cream">
    <div class="pattern-lattice absolute inset-0 -z-10 opacity-30" aria-hidden="true"></div>
    <div class="h-1.5 bg-gradient-to-r from-brand-red via-gold to-brand-red" aria-hidden="true"></div>
    <div class="container-shop grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <?php if (isset($component)) { $__componentOriginalcea4c5ee3b90d05de2dee57227f83341 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcea4c5ee3b90d05de2dee57227f83341 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.logo','data' => ['shopName' => $settings->shopName(),'inverted' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['shop-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($settings->shopName()),'inverted' => true]); ?>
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
            <p class="mt-4 max-w-xs text-sm text-subtle"><?php echo e($settings->get('shop_tagline') ?? __('Thai food in the heart of Deurne.')); ?></p>
            <p class="mt-6 flex items-center gap-2 text-sm text-subtle">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                <?php echo e(__('Secure payment with iDEAL')); ?>

            </p>
        </div>

        <div>
            <h2 class="font-display text-lg font-bold text-gold"><?php echo e(__('Contact')); ?></h2>
            <ul class="mt-3 space-y-2 text-sm text-subtle" role="list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($address = $settings->get('address')): ?>
                    <li class="whitespace-pre-line"><?php echo e($address); ?></li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($phone = $settings->get('contact_phone')): ?>
                    <li><a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="hover:underline"><?php echo e($phone); ?></a></li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($email = $settings->get('contact_email')): ?>
                    <li><a href="mailto:<?php echo e($email); ?>" class="hover:underline"><?php echo e($email); ?></a></li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->showOpeningHours()): ?>
            <div>
                <h2 class="font-display text-lg font-bold text-gold"><?php echo e(__('Opening hours')); ?></h2>
                <dl class="mt-3 space-y-1 text-sm text-subtle">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $settings->openingHours()->rows(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex justify-between gap-4', 'font-semibold text-cream' => $row['is_today']]); ?>">
                            <dt class="capitalize"><?php echo e($row['label']); ?></dt>
                            <dd class="tabular-nums"><?php echo e($row['hours']); ?></dd>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </dl>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <nav aria-label="<?php echo e(__('Footer navigation')); ?>">
            <h2 class="font-display text-lg font-bold text-gold"><?php echo e(__('Explore')); ?></h2>
            <ul class="mt-3 space-y-2 text-sm text-subtle" role="list">
                <li><a href="<?php echo e(route('menu-card')); ?>" wire:navigate class="hover:underline"><?php echo e(__('Menu card')); ?></a></li>
                <li><a href="<?php echo e(route('menu')); ?>" wire:navigate class="hover:underline"><?php echo e(__('Order & pickup')); ?></a></li>
                <li><a href="<?php echo e(route('reservations.create')); ?>" wire:navigate class="hover:underline"><?php echo e(__('Reserve a table')); ?></a></li>
                <li><a href="<?php echo e(route('catering')); ?>" wire:navigate class="hover:underline"><?php echo e(__('Catering & parties')); ?></a></li>
            </ul>
        </nav>
    </div>
    <div class="border-t border-cream/10">
        <p class="container-shop py-6 text-xs text-subtle">© <?php echo e(now()->year); ?> <?php echo e($settings->shopName()); ?> · <?php echo e(__('Thai food in the heart of Deurne')); ?></p>
    </div>
</footer>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/shop/footer.blade.php ENDPATH**/ ?>