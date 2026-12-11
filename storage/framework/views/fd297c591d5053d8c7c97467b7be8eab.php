<?php
    $settings = app(\App\Services\ShopSettings::class);
    $announcements = \App\Models\Announcement::query()->visible()->orderBy('sort_order')->get();
    $styles = [
        'info' => 'bg-ink text-white',
        'success' => 'bg-accent-soft text-ink',
        'warning' => 'bg-amber-100 text-amber-950',
        'danger' => 'bg-red-700 text-white',
    ];
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->holidayModeActive()): ?>
    <div role="status" class="bg-accent text-white">
        <div class="container-shop flex items-center justify-center gap-3 py-2.5 text-center text-sm">
            <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
            <p>
                <span class="font-semibold"><?php echo e($settings->holidayMessage()); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($settings->acceptsOrders())): ?>
                    <span class="opacity-90"><?php echo e(__('Ordering is paused for now.')); ?></span>
                <?php else: ?>
                    <span class="opacity-90"><?php echo e(__('You can already order for a day after that.')); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <div
        x-data="{ open: localStorage.getItem(<?php echo \Illuminate\Support\Js::from($announcement->dismissKey())->toHtml() ?>) === null }"
        x-show="open"
        x-transition.opacity.duration.200ms
        role="region"
        aria-label="<?php echo e(__('Notice')); ?>"
        class="<?php echo e($styles[$announcement->type->value] ?? $styles['info']); ?>"
    >
        <div class="container-shop flex items-center justify-center gap-3 py-2.5 text-center text-sm">
            <p>
                <span class="font-semibold"><?php echo e($announcement->title); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($announcement->body): ?>
                    <span class="opacity-90"><?php echo e($announcement->body); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($announcement->link_url): ?>
                    <a href="<?php echo e($announcement->link_url); ?>" class="ml-1 font-semibold underline underline-offset-2"><?php echo e($announcement->link_label ?: __('Read more')); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($announcement->is_dismissible): ?>
                <button type="button" x-on:click="open = false; localStorage.setItem(<?php echo \Illuminate\Support\Js::from($announcement->dismissKey())->toHtml() ?>, '1')" class="-mr-2 grid size-9 shrink-0 cursor-pointer place-items-center rounded-full opacity-80 transition hover:opacity-100" aria-label="<?php echo e(__('Close notice')); ?>">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/components/shop/notices.blade.php ENDPATH**/ ?>