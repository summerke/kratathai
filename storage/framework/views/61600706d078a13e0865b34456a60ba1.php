<div class="container-shop max-w-xl py-10 sm:py-14">
    <h1 class="text-3xl font-semibold sm:text-4xl"><?php echo e(__('Your order')); ?></h1>
    <div class="mt-8 space-y-4">
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('fulfilment-chooser', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3297903493-0', $__key);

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
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('order-summary', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3297903493-1', $__key);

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
    </div>
    <div class="mt-6 text-center">
        <a href="<?php echo e(route('menu')); ?>" wire:navigate class="btn-ghost"><?php echo e(__('Back to the menu')); ?></a>
    </div>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/cart-page.blade.php ENDPATH**/ ?>