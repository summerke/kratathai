<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label']));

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

foreach (array_filter((['label']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $styles = [
        'vegetarian' => 'bg-[#e6efdc] text-basil',
        'vegan' => 'bg-basil text-white',
        'spicy' => 'bg-accent-soft text-accent-dark',
        'new' => 'bg-ink text-cream',
    ];
?>
<span <?php echo e($attributes->class(['rounded-full px-2.5 py-1 text-xs font-semibold', $styles[$label->value] ?? 'bg-muted text-ink'])); ?>><?php echo e($label->getLabel()); ?></span>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/shop/dish-label.blade.php ENDPATH**/ ?>