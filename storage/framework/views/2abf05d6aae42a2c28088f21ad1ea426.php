<?php use App\Enums\FulfilmentType; use App\Support\Money; ?>
<section class="card p-5" aria-labelledby="fulfilment-heading">
    <h2 id="fulfilment-heading" class="font-semibold"><?php echo e(__('Pickup or delivery?')); ?></h2>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($enabledTypes) > 1): ?>
        <div class="mt-3 grid grid-cols-2 gap-1 rounded-full bg-muted p-1" role="radiogroup">
            <button type="button" wire:click="choosePickup" role="radio" aria-checked="<?php echo e($type === 'pickup' ? 'true' : 'false'); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cursor-pointer rounded-full px-3 py-2 text-sm font-semibold transition', 'bg-white shadow-sm' => $type === 'pickup', 'text-subtle hover:text-ink' => $type !== 'pickup']); ?>"><?php echo e(__('Pickup')); ?></button>
            <button type="button" wire:click="showDelivery" role="radio" aria-checked="<?php echo e($type === 'delivery' ? 'true' : 'false'); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cursor-pointer rounded-full px-3 py-2 text-sm font-semibold transition', 'bg-white shadow-sm' => $type === 'delivery', 'text-subtle hover:text-ink' => $type !== 'delivery']); ?>"><?php echo e(__('Delivery')); ?></button>
        </div>
    <?php elseif($enabledTypes === []): ?>
        <p class="mt-2 text-sm text-subtle"><?php echo e(__('We are not taking orders at the moment.')); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'pickup' && $chosenType === FulfilmentType::Pickup): ?>
        <p class="mt-3 text-sm text-subtle">
            <?php echo e(__('You pick up your order at the time you choose.')); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pickupAddress): ?>
                <span class="mt-1 block whitespace-pre-line text-ink"><?php echo e($pickupAddress); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>
    <?php elseif($type === 'delivery'): ?>
        <form wire:submit="checkPostalCode" class="mt-3">
            <label for="fulfilment-postal-code" class="label"><?php echo e(__('Your postal code')); ?></label>
            <div class="flex gap-2">
                <input id="fulfilment-postal-code" type="text" wire:model="postalCode" autocomplete="postal-code" placeholder="1234 AB" class="input uppercase" <?php $__errorArgs = ['postalCode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" aria-describedby="postal-code-error" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>>
                <button type="submit" class="btn-secondary shrink-0 px-4"><?php echo e(__('Check')); ?></button>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['postalCode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p id="postal-code-error" class="field-error"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </form>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($zone && $chosenType === FulfilmentType::Delivery): ?>
            <p class="mt-3 flex items-start gap-2 text-sm">
                <svg class="mt-0.5 size-4 shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                <span>
                    <?php echo e(__('We deliver to :zone.', ['zone' => $zone->name])); ?>

                    <span class="block text-subtle">
                        <?php echo e(__('Minimum order :minimum, delivery :cost', ['minimum' => Money::format($zone->minimum_order), 'cost' => $zone->delivery_cost > 0 ? Money::format($zone->delivery_cost) : __('free')])); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($zone->free_delivery_from && $zone->delivery_cost > 0): ?><?php echo e(__(', free from :amount', ['amount' => Money::format($zone->free_delivery_from)])); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>.
                    </span>
                </span>
            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php elseif(count($enabledTypes) > 1): ?>
        <p class="mt-3 text-sm text-subtle"><?php echo e(__('Choose how you want to receive your order.')); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</section>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/fulfilment-chooser.blade.php ENDPATH**/ ?>