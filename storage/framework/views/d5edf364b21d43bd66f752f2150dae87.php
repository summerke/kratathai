<?php use App\Support\Money; use App\Enums\FulfilmentType; $isDelivery = $type === FulfilmentType::Delivery; ?>
<div class="container-shop py-10 sm:py-14">
    <h1 class="text-4xl font-semibold sm:text-5xl"><?php echo e(__('Checkout')); ?></h1>

    <form wire:submit="placeOrder" class="mt-10 grid gap-10 lg:grid-cols-12" novalidate>
        <div class="space-y-10 lg:col-span-7">
            <section aria-labelledby="slot-heading">
                <h2 id="slot-heading" class="text-xl font-semibold"><?php echo e($isDelivery ? __('When should we deliver?') : __('When will you pick up?')); ?></h2>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($days === []): ?>
                    <p class="mt-4 rounded-2xl bg-accent-soft px-5 py-4"><?php echo e(__('There are no times available at the moment. Please try again later.')); ?></p>
                <?php else: ?>
                    <div class="mt-4 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="<?php echo e(__('Day')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php $date = $day['date']->toDateString(); ?>
                            <button type="button" role="tab" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'day-'.e($date).''; ?>wire:key="day-<?php echo e($date); ?>" wire:click="chooseDate('<?php echo e($date); ?>')" aria-selected="<?php echo e($slotDate === $date ? 'true' : 'false'); ?>"
                                    class="<?php echo \Illuminate\Support\Arr::toCssClasses(['shrink-0 cursor-pointer rounded-2xl border px-4 py-2.5 text-left text-sm transition', 'border-ink bg-ink text-white' => $slotDate === $date, 'border-line hover:border-ink' => $slotDate !== $date]); ?>">
                                <span class="block font-semibold"><?php echo e($day['date']->isToday() ? __('Today') : ($day['date']->isTomorrow() ? __('Tomorrow') : ucfirst($day['date']->translatedFormat('l')))); ?></span>
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['block', 'text-white/80' => $slotDate === $date, 'text-subtle' => $slotDate !== $date]); ?>"><?php echo e($day['date']->translatedFormat('j F')); ?></span>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4" role="radiogroup" aria-label="<?php echo e(__('Time')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <label <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'slot-'.e($slot->date()).'-'.e($slot->time()).''; ?>wire:key="slot-<?php echo e($slot->date()); ?>-<?php echo e($slot->time()); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cursor-pointer rounded-xl border px-3 py-2.5 text-center text-sm font-medium tabular-nums transition has-focus-visible:outline-2 has-focus-visible:outline-ink', 'border-ink bg-ink text-white' => $slotTime === $slot->time(), 'border-line hover:border-ink' => $slotTime !== $slot->time()]); ?>">
                                <input type="radio" wire:model.live="slotTime" value="<?php echo e($slot->time()); ?>" class="sr-only">
                                <?php echo e($slot->time()); ?>

                            </label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['slotTime'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="field-error"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slotTime !== '' && ! in_array($slotTime, $slotTimes, true)): ?>
                        <p class="field-error"><?php echo e(__('This time slot is no longer available. Please choose another one.')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            <section aria-labelledby="contact-heading">
                <h2 id="contact-heading" class="text-xl font-semibold"><?php echo e(__('Your details')); ?></h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Name'),'name' => 'customerName','autocomplete' => 'name','class' => 'sm:col-span-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Name')),'name' => 'customerName','autocomplete' => 'name','class' => 'sm:col-span-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $attributes = $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $component = $__componentOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Email address'),'name' => 'customerEmail','type' => 'email','autocomplete' => 'email','inputmode' => 'email']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Email address')),'name' => 'customerEmail','type' => 'email','autocomplete' => 'email','inputmode' => 'email']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $attributes = $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $component = $__componentOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Phone number'),'name' => 'customerPhone','type' => 'tel','autocomplete' => 'tel','optional' => ! $isDelivery]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Phone number')),'name' => 'customerPhone','type' => 'tel','autocomplete' => 'tel','optional' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(! $isDelivery)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $attributes = $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $component = $__componentOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
                </div>
            </section>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDelivery): ?>
                <section aria-labelledby="address-heading">
                    <h2 id="address-heading" class="text-xl font-semibold"><?php echo e(__('Delivery address')); ?></h2>
                    <div class="mt-5 grid gap-5 sm:grid-cols-6">
                        <div class="sm:col-span-2">
                            <p class="label"><?php echo e(__('Postal code')); ?></p>
                            <p class="flex min-h-11 items-center justify-between rounded-xl bg-muted px-4">
                                <span class="font-medium"><?php echo e($postalCode); ?></span>
                                <a href="<?php echo e(route('cart')); ?>" wire:navigate class="text-sm text-subtle underline underline-offset-2 hover:text-ink"><?php echo e(__('Change')); ?></a>
                            </p>
                        </div>
                        <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('House number'),'name' => 'houseNumber','autocomplete' => 'address-line2','class' => 'sm:col-span-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('House number')),'name' => 'houseNumber','autocomplete' => 'address-line2','class' => 'sm:col-span-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $attributes = $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $component = $__componentOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
                        <div class="hidden sm:col-span-2 sm:block"></div>
                        <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Street'),'name' => 'street','autocomplete' => 'address-line1','class' => 'sm:col-span-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Street')),'name' => 'street','autocomplete' => 'address-line1','class' => 'sm:col-span-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $attributes = $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $component = $__componentOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('City'),'name' => 'city','autocomplete' => 'address-level2','class' => 'sm:col-span-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('City')),'name' => 'city','autocomplete' => 'address-level2','class' => 'sm:col-span-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $attributes = $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__attributesOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89)): ?>
<?php $component = $__componentOriginal6f791aae6c057a08746ed7a5aec4de89; ?>
<?php unset($__componentOriginal6f791aae6c057a08746ed7a5aec4de89); ?>
<?php endif; ?>
                    </div>
                </section>
            <?php elseif($address = $settings->get('address')): ?>
                <section class="card bg-surface p-5">
                    <h2 class="font-semibold"><?php echo e(__('Pickup address')); ?></h2>
                    <p class="mt-1 whitespace-pre-line text-sm text-subtle"><?php echo e($address); ?></p>
                </section>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <section aria-labelledby="notes-heading">
                <h2 id="notes-heading" class="text-xl font-semibold"><?php echo e(__('Notes with your order')); ?> <span class="text-base font-normal text-subtle">(<?php echo e(__('optional')); ?>)</span></h2>
                <p class="mt-1 text-sm text-subtle"><?php echo e(__('Wishes for a dish? Add them per dish in the menu. Anything else goes here.')); ?></p>
                <label for="notes" class="sr-only"><?php echo e(__('Notes with your order')); ?></label>
                <textarea id="notes" wire:model.blur="notes" rows="3" maxlength="1000" class="input mt-3 py-3" placeholder="<?php echo e($isDelivery ? __('e.g. ring the bell twice, or an allergy we should know about') : __('e.g. an allergy we should know about')); ?>"></textarea>
            </section>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->tipsEnabled()): ?>
                <section aria-labelledby="tip-heading">
                    <h2 id="tip-heading" class="text-xl font-semibold"><?php echo e(__('Add a tip?')); ?></h2>
                    <p class="mt-1 text-sm text-subtle"><?php echo e(__('The whole tip goes to the team.')); ?></p>
                    <div class="mt-4 flex flex-wrap gap-2" role="radiogroup">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [0, 100, 200, 300, 500]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <label <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tip-'.e($amount).''; ?>wire:key="tip-<?php echo e($amount); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cursor-pointer rounded-full border px-4 py-2 text-sm font-medium tabular-nums transition has-focus-visible:outline-2 has-focus-visible:outline-ink', 'border-ink bg-ink text-white' => $tip === $amount, 'border-line hover:border-ink' => $tip !== $amount]); ?>">
                                <input type="radio" wire:model.live="tip" value="<?php echo e($amount); ?>" class="sr-only">
                                <?php echo e($amount === 0 ? __('No tip') : Money::format($amount)); ?>

                            </label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </section>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <aside class="lg:col-span-5">
            <div class="card bg-surface p-6 lg:sticky lg:top-24">
                <h2 class="text-lg font-semibold"><?php echo e(__('Your order')); ?></h2>
                <p class="mt-1 text-sm text-subtle"><?php echo e($type->getLabel()); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slotTime !== '' && $slotDate !== ''): ?> · <?php echo e(\Illuminate\Support\Carbon::parse($slotDate.' '.$slotTime)->translatedFormat('l j F, H:i')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                <ul class="mt-4 divide-y divide-line" role="list">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="flex justify-between gap-3 py-3 text-sm" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'summary-'.e($line->key).''; ?>wire:key="summary-<?php echo e($line->key); ?>">
                            <div>
                                <p class="font-medium"><?php echo e($line->quantity); ?>× <?php echo e($line->dish->name); ?></p>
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
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>

                <dl class="mt-4 space-y-3 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Subtotal')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($subtotal)); ?></dd></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDelivery): ?>
                        <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Delivery cost')); ?></dt><dd class="tabular-nums"><?php echo e($deliveryCost === 0 ? __('Free') : Money::format($deliveryCost)); ?></dd></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tip > 0): ?>
                        <div class="flex justify-between"><dt class="text-subtle"><?php echo e(__('Tip')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($tip)); ?></dd></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex justify-between border-t border-line pt-3 text-base font-semibold"><dt><?php echo e(__('Total')); ?></dt><dd class="tabular-nums"><?php echo e(Money::format($total)); ?></dd></div>
                </dl>

                <button type="submit" class="btn-primary mt-6 w-full" wire:loading.attr="disabled" wire:target="placeOrder" <?php if($days === []): echo 'disabled'; endif; ?>>
                    <span wire:loading.remove wire:target="placeOrder"><?php echo e(__('Pay :amount', ['amount' => Money::format($total)])); ?></span>
                    <span wire:loading wire:target="placeOrder"><?php echo e(__('Redirecting to payment…')); ?></span>
                </button>
                <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-subtle">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                    <?php echo e(__('Secure payment via Mollie (iDEAL, cards and more)')); ?>

                </p>
            </div>
        </aside>
    </form>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/checkout-page.blade.php ENDPATH**/ ?>