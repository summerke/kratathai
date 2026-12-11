<?php use App\Enums\ReservationStatus; ?>
<div class="container-shop py-12 sm:py-16">
    <div class="mx-auto max-w-xl">
        <div class="card overflow-hidden">
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['relative isolate px-6 py-10 text-center sm:px-10', 'bg-ink text-cream' => $reservation->status !== ReservationStatus::Cancelled, 'bg-muted' => $reservation->status === ReservationStatus::Cancelled]); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->status !== ReservationStatus::Cancelled): ?>
                    <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
                    <p class="font-script text-3xl text-gold"><?php echo e(__('See you soon!')); ?></p>
                    <h1 class="mt-2 text-3xl font-bold"><?php echo e(__('Your table is reserved')); ?></h1>
                <?php else: ?>
                    <h1 class="text-3xl font-bold"><?php echo e(__('This reservation is cancelled')); ?></h1>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <dl class="divide-y divide-line px-6 sm:px-10">
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle"><?php echo e(__('Date')); ?></dt><dd class="font-semibold capitalize"><?php echo e($reservation->date->translatedFormat('l j F Y')); ?></dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle"><?php echo e(__('Time')); ?></dt><dd class="font-semibold tabular-nums"><?php echo e($reservation->time); ?></dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle"><?php echo e(__('Persons')); ?></dt><dd class="font-semibold"><?php echo e($reservation->party_size); ?></dd></div>
                <div class="flex justify-between gap-4 py-4"><dt class="text-subtle"><?php echo e(__('Name')); ?></dt><dd class="font-semibold"><?php echo e($reservation->name); ?></dd></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->notes): ?>
                    <div class="py-4"><dt class="text-subtle"><?php echo e(__('Notes')); ?></dt><dd class="mt-1"><?php echo e($reservation->notes); ?></dd></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </dl>
            <div class="border-t border-line bg-surface px-6 py-6 sm:px-10">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($address = $settings->get('address')): ?>
                    <p class="whitespace-pre-line text-sm text-subtle"><?php echo e($settings->shopName()); ?><br><?php echo e($address); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="<?php echo e(route('menu-card')); ?>" wire:navigate class="btn-secondary"><?php echo e(__('View the menu card')); ?></a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->canBeCancelledByGuest()): ?>
                        <button type="button" wire:click="cancel" wire:confirm="<?php echo e(__('Are you sure you want to cancel this reservation?')); ?>" class="btn-ghost text-danger"><?php echo e(__('Cancel reservation')); ?></button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['cancel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="field-error" role="alert"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/reservation-details.blade.php ENDPATH**/ ?>