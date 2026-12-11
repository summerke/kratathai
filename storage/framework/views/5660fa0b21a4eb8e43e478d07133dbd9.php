<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['dish', 'isFavorite' => false, 'promotion' => null]));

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

foreach (array_filter((['dish', 'isFavorite' => false, 'promotion' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php use App\Support\Money; ?>
<div class="relative h-full">
    <button type="button" wire:click="openDish(<?php echo e($dish->id); ?>)" class="card group flex h-full w-full cursor-pointer flex-col overflow-hidden text-left transition duration-300 ease-out-soft hover:-translate-y-0.5 hover:shadow-lg">
        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['relative block overflow-hidden bg-muted', 'aspect-[16/10]' => $dish->imageUrl(), 'aspect-[16/5]' => ! $dish->imageUrl()]); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->imageUrl()): ?>
                <img src="<?php echo e($dish->imageUrl()); ?>" alt="" loading="lazy" class="size-full object-cover transition duration-500 ease-out-soft group-hover:scale-105">
            <?php else: ?>
                <span class="grid size-full place-items-center bg-[radial-gradient(circle_at_30%_20%,var(--color-accent-soft),var(--color-muted)_60%)] font-display text-5xl font-extrabold text-accent/25 uppercase" aria-hidden="true"><?php echo e(mb_substr($dish->name, 0, 1)); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->labels->isNotEmpty() || $dish->isSoldOutToday() || $promotion): ?>
                <span class="absolute left-3 top-3 flex flex-wrap gap-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($promotion): ?>
                        <span class="rounded-full bg-accent px-2.5 py-1 text-xs font-bold text-white shadow-sm"><?php echo e($promotion->promotion->name); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->isSoldOutToday()): ?>
                        <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-danger shadow-sm"><?php echo e(__('Sold out today')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dish->labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.dish-label','data' => ['label' => $label,'class' => 'shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.dish-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($label),'class' => 'shadow-sm']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4)): ?>
<?php $attributes = $__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4; ?>
<?php unset($__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4)): ?>
<?php $component = $__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4; ?>
<?php unset($__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4); ?>
<?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </span>
        <span class="flex flex-1 flex-col p-5">
            <span class="font-display text-lg font-bold"><?php echo e($dish->name); ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->description): ?>
                <span class="mt-1 line-clamp-2 text-sm text-subtle"><?php echo e($dish->description); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <span class="mt-auto flex items-center justify-between pt-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($promotion): ?>
                    <span class="flex flex-wrap items-baseline gap-x-2 tabular-nums">
                        <span class="text-lg font-bold text-accent"><?php echo e(Money::format($promotion->price)); ?></span>
                        <span class="text-sm text-subtle line-through decoration-1"><span class="sr-only"><?php echo e(__('was')); ?></span><?php echo e(Money::format($dish->price)); ?></span>
                    </span>
                <?php else: ?>
                    <span class="text-lg font-bold tabular-nums"><?php echo e(Money::format($dish->price)); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="grid size-10 place-items-center rounded-full bg-accent text-white shadow-md shadow-accent/30 transition duration-300 ease-out-soft group-hover:rotate-90 group-hover:bg-accent-dark" aria-hidden="true">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
                </span>
            </span>
        </span>
        <span class="sr-only"><?php echo e(__('Add')); ?></span>
    </button>
    <button type="button" wire:click="toggleFavorite(<?php echo e($dish->id); ?>)" class="absolute right-3 top-3 grid size-10 cursor-pointer place-items-center rounded-full bg-white/95 shadow-sm transition hover:scale-110" aria-pressed="<?php echo e($isFavorite ? 'true' : 'false'); ?>" aria-label="<?php echo e($isFavorite ? __('Remove :dish from favourites', ['dish' => $dish->name]) : __('Add :dish to favourites', ['dish' => $dish->name])); ?>">
        <svg class="<?php echo \Illuminate\Support\Arr::toCssClasses(['size-5', 'text-accent' => $isFavorite, 'text-subtle' => ! $isFavorite]); ?>" viewBox="0 0 24 24" fill="<?php echo e($isFavorite ? 'currentColor' : 'none'); ?>" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
    </button>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/shop/dish-card.blade.php ENDPATH**/ ?>