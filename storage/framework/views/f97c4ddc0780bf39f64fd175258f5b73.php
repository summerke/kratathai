<?php use App\Enums\FulfilmentType; use App\Support\Money; ?>
<section class="card bg-surface p-5" aria-labelledby="summary-heading">
    <h2 id="summary-heading" class="font-semibold"><?php echo e(__('Your order')); ?></h2>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lines->isEmpty()): ?>
        <p class="mt-3 text-sm text-subtle"><?php echo e(__('Nothing here yet. Choose something from the menu.')); ?></p>
    <?php else: ?>
        <ul class="mt-3 divide-y divide-line" role="list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li class="py-3" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'line-'.e($line->key).''; ?>wire:key="line-<?php echo e($line->key); ?>">
                    <div class="flex justify-between gap-3 text-sm">
                        <div>
                            <p class="font-medium"><?php echo e($line->dish->name); ?></p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($line->promotionName()): ?>
                                <p class="text-xs font-semibold text-accent"><?php echo e($line->promotionName()); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($line->optionsLabel()): ?>
                                <p class="text-subtle"><?php echo e($line->optionsLabel()); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($line->note): ?>
                                <p class="text-subtle italic">“<?php echo e($line->note); ?>”</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="tabular-nums"><?php echo e(Money::format($line->total())); ?></p>
                    </div>
                    <div class="mt-2 flex items-center rounded-full border border-line bg-white w-fit">
                        <button type="button" wire:click="updateQuantity('<?php echo e($line->key); ?>', <?php echo e($line->quantity - 1); ?>)" class="grid size-9 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="<?php echo e($line->quantity === 1 ? __('Remove') : __('Decrease quantity')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($line->quantity === 1): ?>
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                            <?php else: ?>
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" /></svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </button>
                        <span class="w-7 text-center text-sm font-medium tabular-nums"><?php echo e($line->quantity); ?></span>
                        <button type="button" wire:click="updateQuantity('<?php echo e($line->key); ?>', <?php echo e($line->quantity + 1); ?>)" class="grid size-9 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="<?php echo e(__('Increase quantity')); ?>">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
                        </button>
                    </div>
                </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ul>

        <dl class="mt-2 space-y-2 border-t border-line pt-3 text-sm">
            <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Subtotal')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($subtotal)); ?></dd></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === FulfilmentType::Delivery && $zone): ?>
                <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Delivery cost')); ?></dt><dd class="tabular-nums"><?php echo e($deliveryCost === 0 ? __('Free') : Money::format($deliveryCost)); ?></dd></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="flex justify-between border-t border-line pt-2 text-base font-semibold"><dt><?php echo e(__('Total')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($subtotal + $deliveryCost)); ?></dd></div>
        </dl>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($missingForMinimum > 0): ?>
            <p class="mt-3 rounded-xl bg-accent-soft px-3 py-2 text-sm"><?php echo e(__('Add :amount more to reach the minimum order for delivery.', ['amount' => Money::format($missingForMinimum)])); ?></p>
        <?php elseif($type === null): ?>
            <p class="mt-3 text-sm text-subtle"><?php echo e(__('Choose pickup or delivery to continue.')); ?></p>
        <?php elseif($type === FulfilmentType::Delivery && ! $zone): ?>
            <p class="mt-3 text-sm text-subtle"><?php echo e(__('Check your postal code to continue.')); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canCheckout): ?>
            <a href="<?php echo e(route('checkout')); ?>" wire:navigate class="btn-primary mt-4 w-full"><?php echo e(__('Choose a time and pay')); ?></a>
        <?php else: ?>
            <button type="button" class="btn-primary mt-4 w-full" disabled><?php echo e(__('Choose a time and pay')); ?></button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</section>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/order-summary.blade.php ENDPATH**/ ?>