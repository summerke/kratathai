<?php
    use App\Support\Money;
    use App\Enums\PaymentStatus;
    use App\Enums\OrderStatus;
    $isOpen = $order->payment_status === PaymentStatus::Open && $order->status === OrderStatus::Pending;
    $isFailed = $order->payment_status->isFinalFailure() || ($order->status === OrderStatus::Cancelled && ! $order->isPaid());
    $isActive = $order->isPaid() && in_array($order->status, OrderStatus::open(), true);
    $steps = $order->isDelivery()
        ? [OrderStatus::Paid, OrderStatus::InKitchen, OrderStatus::OutForDelivery, OrderStatus::Completed]
        : [OrderStatus::Paid, OrderStatus::InKitchen, OrderStatus::ReadyForPickup, OrderStatus::Completed];
    $currentStep = array_search($order->status, $steps, true);
?>
<div class="container-shop max-w-2xl py-14 sm:py-20" <?php if($isOpen): ?> wire:poll.3s="refreshStatus" <?php elseif($isActive): ?> wire:poll.15s="refreshStatus" <?php endif; ?>>
    <div class="text-center">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->status === OrderStatus::Cancelled && $order->isPaid() === false && $order->payment_status === PaymentStatus::Refunded): ?>
            <h1 class="text-4xl font-semibold"><?php echo e(__('Order cancelled')); ?></h1>
            <p class="mt-3 text-subtle"><?php echo e(__('The amount has been refunded.')); ?></p>
        <?php elseif($order->isPaid() && $order->status !== OrderStatus::Cancelled): ?>
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-green-50 text-success">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
            </div>
            <h1 class="mt-6 text-4xl font-semibold"><?php echo e(__('Thank you for your order!')); ?></h1>
            <p class="mt-3 text-lg">
                <?php echo e($order->isDelivery() ? __('We deliver on :slot.', ['slot' => $order->slotLabel()]) : __('You can pick up your order on :slot.', ['slot' => $order->slotLabel()])); ?>

            </p>
            <p class="mt-1 text-subtle"><?php echo e(__('We have sent a confirmation to :email.', ['email' => $order->customer_email])); ?></p>
        <?php elseif($isFailed): ?>
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-red-50 text-danger">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </div>
            <h1 class="mt-6 text-4xl font-semibold"><?php echo e(__('Payment not completed')); ?></h1>
            <p class="mt-3 text-subtle"><?php echo e(__('Your order has not been placed. Your order is still there, so you can try again.')); ?></p>
            <a href="<?php echo e(route('cart')); ?>" wire:navigate class="btn-primary mt-8"><?php echo e(__('Back to your order')); ?></a>
        <?php else: ?>
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-muted">
                <svg class="size-8 animate-spin text-subtle" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="2.5"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            </div>
            <h1 class="mt-6 text-4xl font-semibold"><?php echo e(__('Waiting for your payment')); ?></h1>
            <p class="mt-3 text-subtle"><?php echo e(__('This page updates by itself once the payment is confirmed.')); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->isPaid() && $currentStep !== false): ?>
        <ol class="mt-12 grid grid-cols-4 gap-2" aria-label="<?php echo e(__('Status')); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li class="text-center">
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mx-auto block h-1.5 rounded-full', 'bg-accent' => $index <= $currentStep, 'bg-line' => $index > $currentStep]); ?>"></span>
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-2 block text-xs sm:text-sm', 'font-semibold' => $index === $currentStep, 'text-subtle' => $index !== $currentStep]); ?>"><?php echo e($step->getLabel()); ?></span>
                </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ol>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($isFailed)): ?>
        <section class="card mt-12 p-6" aria-labelledby="order-heading">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="order-heading" class="text-lg font-semibold"><?php echo e(__('Order :number', ['number' => $order->number])); ?></h2>
                <span class="rounded-full bg-muted px-3 py-1 text-xs font-semibold"><?php echo e($order->status->getLabel()); ?></span>
            </div>
            <ul class="mt-4 divide-y divide-line text-sm" role="list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="flex justify-between gap-4 py-3">
                        <span>
                            <?php echo e($item->quantity); ?>× <?php echo e($item->name); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->optionsLabel()): ?>
                                <span class="block text-subtle"><?php echo e($item->optionsLabel()); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->note): ?>
                                <span class="block text-subtle italic">“<?php echo e($item->note); ?>”</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                        <span class="tabular-nums"><?php echo e(Money::format($item->total)); ?></span>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
            <dl class="mt-2 space-y-2 border-t border-line pt-4 text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->isDelivery()): ?>
                    <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Delivery cost')); ?></dt><dd class="tabular-nums"><?php echo e($order->delivery_cost === 0 ? __('Free') : Money::format($order->delivery_cost)); ?></dd></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->tip > 0): ?>
                    <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Tip')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($order->tip)); ?></dd></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="flex justify-between text-base font-semibold"><dt><?php echo e(__('Total')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($order->total)); ?></dd></div>
            </dl>
            <div class="mt-6 border-t border-line pt-4 text-sm">
                <p class="font-medium"><?php echo e($order->fulfilment_type->getLabel()); ?> · <?php echo e($order->slotLabel()); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->isDelivery()): ?>
                    <p class="text-subtle"><?php echo e($order->deliveryAddress()); ?></p>
                <?php elseif($address = app(\App\Services\ShopSettings::class)->get('address')): ?>
                    <p class="whitespace-pre-line text-subtle"><?php echo e($address); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->user_id === null && auth()->guest() && $order->isPaid()): ?>
            <section class="card mt-6 flex flex-wrap items-center gap-4 bg-ink p-6 text-cream">
                <div class="flex-1">
                    <h2 class="font-semibold"><?php echo e(__('Create an account')); ?></h2>
                    <p class="text-sm text-cream/75"><?php echo e(__('Then you can follow this order, see what you ordered before and save favourites.')); ?></p>
                </div>
                <a href="<?php echo e(route('register')); ?>" wire:navigate class="btn-primary"><?php echo e(__('Create an account')); ?></a>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="mt-8 text-center">
            <a href="<?php echo e(route('menu')); ?>" wire:navigate class="btn-secondary"><?php echo e(__('Back to the menu')); ?></a>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/order-status.blade.php ENDPATH**/ ?>