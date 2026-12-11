<?php use App\Support\Money; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => __('Menu card'),'description' => __('The menu card of Krata Thai in Deurne: starters, soups, curries, wok dishes, desserts and drinks.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Menu card')),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('The menu card of Krata Thai in Deurne: starters, soups, curries, wok dishes, desserts and drinks.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <section class="relative isolate overflow-hidden bg-ink py-16 text-center text-cream sm:py-20">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
        <div class="container-shop">
            <p class="font-script text-3xl text-gold"><?php echo e($settings->shopName()); ?></p>
            <h1 class="mt-2 text-5xl font-bold sm:text-6xl"><?php echo e(__('Menu card')); ?></h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($intro = $settings->get('menu_card_intro')): ?>
                <p class="mx-auto mt-5 max-w-xl text-lg text-cream/80"><?php echo e($intro); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sections->isEmpty()): ?>
        <div class="container-shop py-20 text-center">
            <p class="text-lg text-subtle"><?php echo e(__('The menu card is being prepared. Come back a little later.')); ?></p>
        </div>
    <?php else: ?>
        
        <nav class="sticky top-16 z-30 border-b border-line/70 bg-cream/95 backdrop-blur sm:top-18" aria-label="<?php echo e(__('Menu card sections')); ?>">
            <ul class="container-shop flex gap-2 overflow-x-auto py-3 [scrollbar-width:none]" role="list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="shrink-0">
                        <a href="#kaart-<?php echo e($section->id); ?>" class="inline-flex min-h-10 items-center rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-accent hover:text-accent"><?php echo e($section->name); ?></a>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </nav>

        <div class="container-shop py-12 sm:py-16">
            <div class="mx-auto max-w-4xl space-y-16">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <section id="kaart-<?php echo e($section->id); ?>" class="scroll-mt-36" aria-labelledby="kaart-<?php echo e($section->id); ?>-heading">
                        <div class="text-center">
                            <h2 id="kaart-<?php echo e($section->id); ?>-heading" class="text-3xl font-bold sm:text-4xl"><?php echo e($section->name); ?></h2>
                            <div class="ornament mx-auto mt-4 max-w-xs" aria-hidden="true">
                                <svg class="size-3" viewBox="0 0 12 12" fill="currentColor"><path d="M6 0 12 6 6 12 0 6Z" /></svg>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section->description): ?>
                                <p class="mx-auto mt-4 max-w-xl text-subtle"><?php echo e($section->description); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <ul class="mt-8 grid gap-x-12 gap-y-6 md:grid-cols-2" role="list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $section->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="group">
                                    <div class="flex items-baseline gap-3">
                                        <h3 class="font-display text-lg font-bold leading-snug">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->code): ?>
                                                <span class="mr-1 font-sans text-sm font-bold text-gold-dark"><?php echo e($item->code); ?></span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php echo e($item->name); ?>

                                        </h3>
                                        <span class="min-w-4 flex-1 translate-y-[-4px] border-b border-dotted border-subtle/40" aria-hidden="true"></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->price !== null): ?>
                                            <span class="font-bold tabular-nums text-accent"><?php echo e(Money::format($item->price)); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <?php if (isset($component)) { $__componentOriginal8f28ce543ab7791a5f29b914f3dfc8c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8f28ce543ab7791a5f29b914f3dfc8c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.spice-level','data' => ['level' => $item->spice_level]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.spice-level'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['level' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item->spice_level)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8f28ce543ab7791a5f29b914f3dfc8c1)): ?>
<?php $attributes = $__attributesOriginal8f28ce543ab7791a5f29b914f3dfc8c1; ?>
<?php unset($__attributesOriginal8f28ce543ab7791a5f29b914f3dfc8c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8f28ce543ab7791a5f29b914f3dfc8c1)): ?>
<?php $component = $__componentOriginal8f28ce543ab7791a5f29b914f3dfc8c1; ?>
<?php unset($__componentOriginal8f28ce543ab7791a5f29b914f3dfc8c1); ?>
<?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->is_vegetarian): ?>
                                            <span class="rounded-full bg-basil/10 px-2 py-0.5 text-xs font-semibold text-basil"><?php echo e(__('Vegetarian')); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->description): ?>
                                        <p class="mt-1 text-sm leading-relaxed text-subtle"><?php echo e($item->description); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->price_note): ?>
                                        <p class="mt-0.5 text-sm italic text-subtle"><?php echo e($item->price_note); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </section>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="mx-auto mt-20 flex max-w-4xl flex-col items-center gap-4 rounded-(--radius-card) bg-gold-soft px-6 py-10 text-center sm:px-10">
                <h2 class="text-2xl font-bold"><?php echo e(__('Hungry already?')); ?></h2>
                <p class="text-ink-soft"><?php echo e(__('Reserve a table, or order online and pick it up in about 30 minutes.')); ?></p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="<?php echo e(route('reservations.create')); ?>" wire:navigate class="btn-primary"><?php echo e(__('Reserve a table')); ?></a>
                    <a href="<?php echo e(route('menu')); ?>" wire:navigate class="btn-secondary"><?php echo e(__('Order online')); ?></a>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/pages/menu-card.blade.php ENDPATH**/ ?>