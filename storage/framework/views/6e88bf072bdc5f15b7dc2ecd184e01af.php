<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['inverted' => false]));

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

foreach (array_filter((['inverted' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $hours = app(\App\Services\ReservationPlanner::class)->hoursOn(today());
    $isOpenNow = $hours !== null && now()->format('H:i') >= $hours['opens'] && now()->format('H:i') < $hours['closes'];
?>
<span <?php echo e($attributes->class(['inline-flex min-h-11 items-center gap-2.5 rounded-full border px-5 text-sm', 'border-cream/20 text-cream' => $inverted, 'border-line bg-white text-ink' => ! $inverted])); ?>>
    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['size-2 rounded-full ring-4', 'bg-emerald-400 ring-emerald-400/25' => $isOpenNow, 'bg-gold ring-gold/25' => ! $isOpenNow]); ?>" aria-hidden="true"></span>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hours === null): ?>
        <?php echo e(__('Closed today')); ?>

    <?php elseif($isOpenNow): ?>
        <?php echo e(__('Open now')); ?> <span class="font-semibold tabular-nums"><?php echo e(__('until :time', ['time' => $hours['closes']])); ?></span>
    <?php else: ?>
        <?php echo e(__('Today')); ?> <span class="font-semibold tabular-nums"><?php echo e($hours['opens']); ?> – <?php echo e($hours['closes']); ?></span>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</span>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/shop/opening-status.blade.php ENDPATH**/ ?>