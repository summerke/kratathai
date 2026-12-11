<?php use App\Support\Money; ?>
<div class="container-shop max-w-3xl py-10 sm:py-14" <?php if($activeOrders->isNotEmpty()): ?> wire:poll.20s <?php endif; ?>>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-accent"><?php echo e(__('Hi :name', ['name' => auth()->user()->name])); ?></p>
            <h1 class="mt-2 text-4xl font-bold"><?php echo e(__('My orders')); ?></h1>
        </div>
        <div class="flex gap-2">
            <a href="<?php echo e(route('menu')); ?>#favorieten" wire:navigate class="btn-secondary">♥ <?php echo e(trans_choice(':count favourite|:count favourites', $favoriteCount)); ?></a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-ghost"><?php echo e(__('Log out')); ?></button>
            </form>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeOrders->isNotEmpty()): ?>
        <section class="mt-10" aria-labelledby="active-heading">
            <h2 id="active-heading" class="text-xl font-semibold"><?php echo e(__('On its way')); ?></h2>
            <ul class="mt-4 space-y-3" role="list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activeOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'active-'.e($order->id).''; ?>wire:key="active-<?php echo e($order->id); ?>">
                        <a href="<?php echo e(route('orders.show', $order)); ?>" wire:navigate class="card flex items-center gap-4 border-accent/40 p-5 transition hover:shadow-lg">
                            <span class="grid size-12 shrink-0 place-items-center rounded-full bg-accent-soft text-accent" aria-hidden="true">
                                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </span>
                            <span class="flex-1">
                                <span class="block font-semibold"><?php echo e($this->label($order)); ?></span>
                                <span class="block text-sm text-subtle"><?php echo e($order->items->map(fn ($item) => $item->quantity.'× '.$item->name)->join(', ')); ?></span>
                            </span>
                            <span class="rounded-full bg-ink px-3 py-1 text-xs font-semibold text-cream"><?php echo e($order->status->getLabel()); ?></span>
                        </a>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="mt-10" aria-labelledby="history-heading">
        <h2 id="history-heading" class="text-xl font-semibold"><?php echo e(__('Earlier orders')); ?></h2>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pastOrders->isEmpty()): ?>
            <div class="card mt-4 px-6 py-12 text-center">
                <p class="text-subtle"><?php echo e(__('You have not ordered anything with this account yet.')); ?></p>
                <a href="<?php echo e(route('menu')); ?>" wire:navigate class="btn-primary mt-5"><?php echo e(__('View the menu')); ?></a>
            </div>
        <?php else: ?>
            <ul class="card mt-4 divide-y divide-line" role="list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pastOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'past-'.e($order->id).''; ?>wire:key="past-<?php echo e($order->id); ?>">
                        <a href="<?php echo e(route('orders.show', $order)); ?>" wire:navigate class="flex items-center gap-4 p-5 transition hover:bg-surface">
                            <span class="flex-1">
                                <span class="block font-medium"><?php echo e($this->label($order)); ?></span>
                                <span class="block text-sm text-subtle"><?php echo e($order->items->map(fn ($item) => $item->quantity.'× '.$item->name)->join(', ')); ?></span>
                            </span>
                            <span class="text-right">
                                <span class="block font-semibold tabular-nums"><?php echo e(Money::format($order->total)); ?></span>
                                <span class="block text-xs text-subtle"><?php echo e($order->status->getLabel()); ?></span>
                            </span>
                        </a>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
            <div class="mt-4"><?php echo e($pastOrders->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/account/order-history.blade.php ENDPATH**/ ?>