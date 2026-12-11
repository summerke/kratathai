<div>
    <section class="relative isolate overflow-hidden bg-ink py-14 text-cream sm:py-16">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
        <div class="container-shop">
            <p class="font-script text-3xl text-gold"><?php echo e(__('Welcome')); ?></p>
            <h1 class="mt-1 text-4xl font-bold sm:text-5xl"><?php echo e(__('Reserve a table')); ?></h1>
            <p class="mt-4 max-w-xl text-lg text-cream/80"><?php echo e(__('Choose your group, the day and the time; you get a confirmation by email right away.')); ?></p>
        </div>
    </section>

    <div class="container-shop grid gap-10 py-12 lg:grid-cols-12">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $settings->reservationsEnabled()): ?>
            <div class="card p-8 lg:col-span-8">
                <h2 class="text-2xl font-bold"><?php echo e(__('Reserving online is not possible right now')); ?></h2>
                <p class="mt-2 text-subtle"><?php echo e(__('Please call us, we are happy to help.')); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($phone = $settings->get('contact_phone')): ?>
                    <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="btn-primary mt-6"><?php echo e($phone); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php else: ?>
            <form wire:submit="book" class="min-w-0 space-y-8 lg:col-span-8" novalidate>
                
                <fieldset class="card min-w-0 p-6 sm:p-8">
                    <legend class="sr-only"><?php echo e(__('When and with how many')); ?></legend>
                    <h2 class="flex items-center gap-3 text-2xl font-bold">
                        <span class="grid size-9 place-items-center rounded-full bg-accent font-sans text-base text-white" aria-hidden="true">1</span>
                        <?php echo e(__('When and with how many')); ?>

                    </h2>

                    <div class="mt-6">
                        <span id="party-label" class="label"><?php echo e(__('Persons')); ?></span>
                        <div class="flex items-center gap-3" role="group" aria-labelledby="party-label">
                            <button type="button" wire:click="$set('partySize', <?php echo e(max(1, $partySize - 1)); ?>)" class="grid size-11 cursor-pointer place-items-center rounded-full border border-line bg-white text-xl transition hover:border-ink disabled:opacity-40" <?php if($partySize <= 1): echo 'disabled'; endif; ?> aria-label="<?php echo e(__('One person less')); ?>">−</button>
                            <output class="min-w-16 text-center font-display text-3xl font-bold tabular-nums" aria-live="polite"><?php echo e($partySize); ?></output>
                            <button type="button" wire:click="$set('partySize', <?php echo e($partySize + 1); ?>)" class="grid size-11 cursor-pointer place-items-center rounded-full border border-line bg-white text-xl transition hover:border-ink disabled:opacity-40" <?php if($partySize >= $settings->reservationMaxPartySize()): echo 'disabled'; endif; ?> aria-label="<?php echo e(__('One person more')); ?>">+</button>
                        </div>
                        <p class="mt-2 text-sm text-subtle">
                            <?php echo e(__('More than :max persons? Please call us, then we plan your table and menu together.', ['max' => $settings->reservationMaxPartySize()])); ?>

                        </p>
                    </div>

                    <div class="mt-8">
                        <span id="date-label" class="label"><?php echo e(__('Date')); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(empty($this->dates)): ?>
                            <p class="rounded-xl bg-muted px-4 py-3 text-sm"><?php echo e(__('There are no days available for this group at the moment. Please call us.')); ?></p>
                        <?php else: ?>
                            <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-2" role="radiogroup" aria-labelledby="date-label">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($this->dates, 0, 21); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php $day = \Illuminate\Support\Carbon::parse($option); ?>
                                    <label <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'date-'.e($option).''; ?>wire:key="date-<?php echo e($option); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'relative flex w-20 shrink-0 cursor-pointer flex-col items-center rounded-2xl border px-2 py-3 text-center transition has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-ink',
                                        'border-accent bg-accent text-white shadow-md shadow-accent/25' => $date === $option,
                                        'border-line bg-white hover:border-ink' => $date !== $option,
                                    ]); ?>">
                                        <input type="radio" wire:model.live="date" value="<?php echo e($option); ?>" class="sr-only">
                                        <span class="text-xs font-semibold uppercase tracking-wide opacity-80"><?php echo e($day->isToday() ? __('Today') : ($day->isTomorrow() ? __('Tomorrow') : $day->translatedFormat('D'))); ?></span>
                                        <span class="font-display text-2xl font-bold tabular-nums"><?php echo e($day->format('j')); ?></span>
                                        <span class="text-xs opacity-80"><?php echo e($day->translatedFormat('M')); ?></span>
                                    </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($date): ?>
                        <div class="mt-6">
                            <span id="time-label" class="label"><?php echo e(__('Arrival time')); ?></span>
                            <div class="grid grid-cols-3 gap-2 sm:grid-cols-5" role="radiogroup" aria-labelledby="time-label" wire:loading.class="opacity-50" wire:target="date,partySize">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->times; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <label <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'time-'.e($date).'-'.e($option['time']).''; ?>wire:key="time-<?php echo e($date); ?>-<?php echo e($option['time']); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'relative flex min-h-12 items-center justify-center rounded-xl border text-sm font-semibold tabular-nums transition has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-ink',
                                        'cursor-pointer border-accent bg-accent text-white' => $time === $option['time'],
                                        'cursor-pointer border-line bg-white hover:border-ink' => $option['is_available'] && $time !== $option['time'],
                                        'cursor-not-allowed border-dashed border-line bg-muted/50 text-subtle line-through' => ! $option['is_available'],
                                    ]); ?>">
                                        <input type="radio" wire:model.live="time" value="<?php echo e($option['time']); ?>" class="sr-only" <?php if(! $option['is_available']): echo 'disabled'; endif; ?>>
                                        <?php echo e($option['time']); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $option['is_available']): ?><span class="sr-only">(<?php echo e(__('full')); ?>)</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="field-error" role="alert"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </fieldset>

                
                <fieldset class="<?php echo \Illuminate\Support\Arr::toCssClasses(['card min-w-0 p-6 transition sm:p-8', 'opacity-60' => ! $time]); ?>">
                    <legend class="sr-only"><?php echo e(__('Your details')); ?></legend>
                    <h2 class="flex items-center gap-3 text-2xl font-bold">
                        <span class="grid size-9 place-items-center rounded-full bg-accent font-sans text-base text-white" aria-hidden="true">2</span>
                        <?php echo e(__('Your details')); ?>

                    </h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <?php if (isset($component)) { $__componentOriginal6f791aae6c057a08746ed7a5aec4de89 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f791aae6c057a08746ed7a5aec4de89 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Name'),'name' => 'name','autocomplete' => 'name','class' => 'sm:col-span-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Name')),'name' => 'name','autocomplete' => 'name','class' => 'sm:col-span-2']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Email address'),'name' => 'email','type' => 'email','autocomplete' => 'email','inputmode' => 'email']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Email address')),'name' => 'email','type' => 'email','autocomplete' => 'email','inputmode' => 'email']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Phone number'),'name' => 'phone','type' => 'tel','autocomplete' => 'tel','inputmode' => 'tel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Phone number')),'name' => 'phone','type' => 'tel','autocomplete' => 'tel','inputmode' => 'tel']); ?>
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
                        <div class="sm:col-span-2">
                            <label for="notes" class="label"><?php echo e(__('Notes')); ?> <span class="font-normal text-subtle">(<?php echo e(__('optional')); ?>)</span></label>
                            <textarea id="notes" wire:model.blur="notes" rows="3" maxlength="1000" class="input py-3" placeholder="<?php echo e(__('e.g. a birthday, a high chair or an allergy')); ?>"></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="field-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary mt-8 min-h-12 w-full text-base sm:w-auto sm:px-10" wire:loading.attr="disabled" wire:target="book" <?php if(! $time): echo 'disabled'; endif; ?>>
                        <span wire:loading.remove wire:target="book"><?php echo e(__('Reserve')); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($time): ?> · <?php echo e(\Illuminate\Support\Carbon::parse($date)->translatedFormat('D j M')); ?> <?php echo e($time); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
                        <span wire:loading wire:target="book"><?php echo e(__('One moment…')); ?></span>
                    </button>
                </fieldset>
            </form>

            <aside class="space-y-5 lg:col-span-4">
                <div class="card p-6">
                    <h2 class="text-lg font-bold"><?php echo e(__('Good to know')); ?></h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-soft" role="list">
                        <li class="flex gap-2"><span class="text-gold" aria-hidden="true">◆</span> <?php echo e(__('Your reservation is confirmed right away by email.')); ?></li>
                        <li class="flex gap-2"><span class="text-gold" aria-hidden="true">◆</span> <?php echo e(__('Cancelling is possible through the link in that email.')); ?></li>
                        <li class="flex gap-2"><span class="text-gold" aria-hidden="true">◆</span> <?php echo e(__('Japanese BBQ or Thai hotpot? Mention it in the notes.')); ?></li>
                    </ul>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->showOpeningHours()): ?>
                    <div class="card p-6">
                        <h2 class="text-lg font-bold"><?php echo e(__('Opening hours')); ?></h2>
                        <dl class="mt-3 space-y-1 text-sm">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $settings->openingHours()->rows(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex justify-between gap-4', 'font-bold text-accent' => $row['is_today']]); ?>">
                                    <dt class="capitalize"><?php echo e($row['label']); ?></dt>
                                    <dd class="tabular-nums"><?php echo e($row['hours']); ?></dd>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </dl>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </aside>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/reservation-page.blade.php ENDPATH**/ ?>