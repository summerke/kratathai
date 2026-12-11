<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'description' => null]));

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

foreach (array_filter((['title' => null, 'description' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $settings = app(\App\Services\ShopSettings::class);
    $shopName = $settings->shopName();
?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ? $title.' · '.$shopName : $shopName); ?></title>
    <meta name="description" content="<?php echo e($description ?? $settings->get('shop_tagline') ?? __('Order online for pickup or delivery.')); ?>">
    <meta name="theme-color" content="#2a1513">
    <?php echo app('Illuminate\Foundation\Vite')->fonts(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="flex min-h-dvh flex-col bg-cream font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white"><?php echo e(__('Skip to content')); ?></a>

    <?php if (isset($component)) { $__componentOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.notices','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.notices'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae)): ?>
<?php $attributes = $__attributesOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae; ?>
<?php unset($__attributesOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae)): ?>
<?php $component = $__componentOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae; ?>
<?php unset($__componentOriginal5c67456c5937c7fe08ff1f1fa3e8d1ae); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.header','data' => ['shopName' => $shopName]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['shop-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($shopName)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af)): ?>
<?php $attributes = $__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af; ?>
<?php unset($__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af)): ?>
<?php $component = $__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af; ?>
<?php unset($__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af); ?>
<?php endif; ?>

    <main id="main" class="flex-1">
        <?php echo e($slot); ?>

    </main>

    <?php if (isset($component)) { $__componentOriginal3947bc04d2ced4d481f602a97554c6a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3947bc04d2ced4d481f602a97554c6a0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.footer','data' => ['settings' => $settings]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['settings' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($settings)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3947bc04d2ced4d481f602a97554c6a0)): ?>
<?php $attributes = $__attributesOriginal3947bc04d2ced4d481f602a97554c6a0; ?>
<?php unset($__attributesOriginal3947bc04d2ced4d481f602a97554c6a0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3947bc04d2ced4d481f602a97554c6a0)): ?>
<?php $component = $__componentOriginal3947bc04d2ced4d481f602a97554c6a0; ?>
<?php unset($__componentOriginal3947bc04d2ced4d481f602a97554c6a0); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal65c97751378495054fde86187a93820a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65c97751378495054fde86187a93820a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.toasts','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.toasts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65c97751378495054fde86187a93820a)): ?>
<?php $attributes = $__attributesOriginal65c97751378495054fde86187a93820a; ?>
<?php unset($__attributesOriginal65c97751378495054fde86187a93820a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65c97751378495054fde86187a93820a)): ?>
<?php $component = $__componentOriginal65c97751378495054fde86187a93820a; ?>
<?php unset($__componentOriginal65c97751378495054fde86187a93820a); ?>
<?php endif; ?>
</body>
</html>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/layouts/app.blade.php ENDPATH**/ ?>