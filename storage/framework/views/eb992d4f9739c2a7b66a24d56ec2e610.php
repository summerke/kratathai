<?php
    use App\Support\Money;
    $cart = app(\App\Services\Cart::class);
    $cartCount = $cart->count();
    $today = collect($settings->openingHours()->rows())->firstWhere('is_today', true);
?>
<div>
    <section class="container-shop pt-4 sm:pt-6">
        <div class="relative isolate overflow-hidden rounded-[2rem] bg-ink px-6 py-12 text-cream sm:px-12 sm:py-16">
            
            <div class="pointer-events-none absolute -right-24 -top-24 -z-10 size-80 rounded-full border-[28px] border-accent/80 sm:size-[26rem]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 right-24 -z-10 hidden size-56 rounded-full bg-basil/70 sm:block" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-40 top-16 -z-10 hidden size-10 rounded-full bg-cream/90 lg:block" aria-hidden="true"></div>

            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-accent-soft/80"><?php echo e(__('Pickup & delivery')); ?></p>
            <h1 class="mt-4 max-w-3xl text-5xl leading-[0.95] font-bold sm:text-7xl"><?php echo e($settings->shopName()); ?></h1>
            <p class="mt-5 max-w-xl text-lg text-cream/80"><?php echo e($settings->get('shop_tagline') ?? __('Order online for pickup or delivery.')); ?></p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#menu" class="btn-primary"><?php echo e(__('View the menu')); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($today): ?>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-cream/20 px-5 text-sm">
                        <span class="size-2 rounded-full bg-basil ring-4 ring-basil/30" aria-hidden="true"></span>
                        <?php echo e(__('Today')); ?> <span class="font-semibold tabular-nums"><?php echo e($today['hours']); ?></span>
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <div id="menu" class="container-shop grid scroll-mt-20 gap-10 py-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="relative mb-6">
                <label for="menu-search" class="sr-only"><?php echo e(__('Search the menu')); ?></label>
                <svg class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-subtle" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input id="menu-search" type="search" maxlength="100" wire:model.live.debounce.300ms="search" placeholder="<?php echo e(__('Search the menu, e.g. kroket or vegan')); ?>" autocomplete="off" class="input min-h-13 rounded-full pl-12 shadow-sm">
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isEmpty()): ?>
                <div class="card grid place-items-center px-6 py-20 text-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSearching): ?>
                        <h2 class="text-xl font-semibold"><?php echo e(__('Nothing found for ":search"', ['search' => $search])); ?></h2>
                        <button type="button" wire:click="$set('search', '')" class="btn-secondary mt-5"><?php echo e(__('Show the whole menu')); ?></button>
                    <?php else: ?>
                        <h2 class="text-xl font-semibold"><?php echo e(__('The menu is being prepared')); ?></h2>
                        <p class="mt-1 text-subtle"><?php echo e(__('Come back a little later.')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php else: ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($promotionDishes->isNotEmpty()): ?>
                    <section id="acties" class="scroll-mt-32 pb-10" aria-labelledby="promotions-heading">
                        <h2 id="promotions-heading" class="text-3xl font-bold text-accent"><?php echo e(__('Promotions')); ?></h2>
                        <p class="mt-1 text-subtle">
                            <?php echo e($promotionItems->map->promotion->unique('id')->map(fn ($promotion) => $promotion->name.' · '.$promotion->periodLabel())->join(' — ')); ?>

                        </p>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2" role="list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $promotionDishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'promotion-'.e($dish->id).''; ?>wire:key="promotion-<?php echo e($dish->id); ?>">
                                    <?php if (isset($component)) { $__componentOriginalba29049e8ddbd56c846fdac09610c430 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalba29049e8ddbd56c846fdac09610c430 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.dish-card','data' => ['dish' => $dish,'isFavorite' => in_array($dish->id, $favoriteIds, true),'promotion' => $promotionItems->get($dish->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.dish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dish' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dish),'is-favorite' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(in_array($dish->id, $favoriteIds, true)),'promotion' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($promotionItems->get($dish->id))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalba29049e8ddbd56c846fdac09610c430)): ?>
<?php $attributes = $__attributesOriginalba29049e8ddbd56c846fdac09610c430; ?>
<?php unset($__attributesOriginalba29049e8ddbd56c846fdac09610c430); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalba29049e8ddbd56c846fdac09610c430)): ?>
<?php $component = $__componentOriginalba29049e8ddbd56c846fdac09610c430; ?>
<?php unset($__componentOriginalba29049e8ddbd56c846fdac09610c430); ?>
<?php endif; ?>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($favorites->isNotEmpty()): ?>
                    <section id="favorieten" class="scroll-mt-32 pb-10" aria-labelledby="favorites-heading">
                        <h2 id="favorites-heading" class="flex items-center gap-2 text-3xl font-bold">
                            <svg class="size-7 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" /></svg>
                            <?php echo e(__('Your favourites')); ?>

                        </h2>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2" role="list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'favorite-'.e($dish->id).''; ?>wire:key="favorite-<?php echo e($dish->id); ?>">
                                    <?php if (isset($component)) { $__componentOriginalba29049e8ddbd56c846fdac09610c430 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalba29049e8ddbd56c846fdac09610c430 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.dish-card','data' => ['dish' => $dish,'isFavorite' => true,'promotion' => $promotionItems->get($dish->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.dish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dish' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dish),'is-favorite' => true,'promotion' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($promotionItems->get($dish->id))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalba29049e8ddbd56c846fdac09610c430)): ?>
<?php $attributes = $__attributesOriginalba29049e8ddbd56c846fdac09610c430; ?>
<?php unset($__attributesOriginalba29049e8ddbd56c846fdac09610c430); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalba29049e8ddbd56c846fdac09610c430)): ?>
<?php $component = $__componentOriginalba29049e8ddbd56c846fdac09610c430; ?>
<?php unset($__componentOriginalba29049e8ddbd56c846fdac09610c430); ?>
<?php endif; ?>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <nav class="sticky top-16 z-30 -mx-4 mb-8 overflow-x-auto bg-cream/95 px-4 py-3 backdrop-blur sm:mx-0 sm:px-0" aria-label="<?php echo e(__('Categories')); ?>">
                    <ul class="flex gap-2 whitespace-nowrap">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li><a href="#<?php echo e($category->slug); ?>" class="inline-block rounded-full bg-white px-5 py-2.5 text-sm font-semibold shadow-sm ring-1 ring-line transition hover:bg-ink hover:text-cream hover:ring-ink"><?php echo e($category->name); ?></a></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </nav>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <section id="<?php echo e($category->slug); ?>" class="scroll-mt-32 pb-10" aria-labelledby="category-<?php echo e($category->id); ?>" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'category-'.e($category->id).''; ?>wire:key="category-<?php echo e($category->id); ?>">
                        <div class="flex flex-wrap items-baseline gap-x-3">
                            <h2 id="category-<?php echo e($category->id); ?>" class="text-3xl font-bold"><?php echo e($category->name); ?></h2>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->hasDaypart()): ?>
                                <span class="text-sm text-subtle"><?php echo e(__('Served :from – :until', ['from' => $category->available_from, 'until' => $category->available_until])); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->description): ?>
                            <p class="mt-1 text-subtle"><?php echo e($category->description); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <ul class="mt-5 grid gap-3 sm:grid-cols-2" role="list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category->dishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'dish-'.e($category->id).'-'.e($dish->id).''; ?>wire:key="dish-<?php echo e($category->id); ?>-<?php echo e($dish->id); ?>">
                                    <?php if (isset($component)) { $__componentOriginalba29049e8ddbd56c846fdac09610c430 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalba29049e8ddbd56c846fdac09610c430 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.dish-card','data' => ['dish' => $dish,'isFavorite' => in_array($dish->id, $favoriteIds, true),'promotion' => $promotionItems->get($dish->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.dish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dish' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dish),'is-favorite' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(in_array($dish->id, $favoriteIds, true)),'promotion' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($promotionItems->get($dish->id))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalba29049e8ddbd56c846fdac09610c430)): ?>
<?php $attributes = $__attributesOriginalba29049e8ddbd56c846fdac09610c430; ?>
<?php unset($__attributesOriginalba29049e8ddbd56c846fdac09610c430); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalba29049e8ddbd56c846fdac09610c430)): ?>
<?php $component = $__componentOriginalba29049e8ddbd56c846fdac09610c430; ?>
<?php unset($__componentOriginalba29049e8ddbd56c846fdac09610c430); ?>
<?php endif; ?>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </section>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <aside class="hidden lg:col-span-4 lg:block">
            <div class="sticky top-24 space-y-4">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('fulfilment-chooser', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2003215016-0', $__key);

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

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2003215016-1', $__key);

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
        </aside>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cartCount > 0): ?>
        <div class="sticky bottom-0 z-30 border-t border-line bg-white/95 p-3 backdrop-blur lg:hidden">
            <a href="<?php echo e(route('cart')); ?>" wire:navigate class="btn-primary w-full justify-between">
                <span><?php echo e(trans_choice('View order (:count dish)|View order (:count dishes)', $cartCount)); ?></span>
                <span class="tabular-nums"><?php echo e(Money::format($cart->subtotal())); ?></span>
            </a>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish = $this->dish): ?>
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-black/40 sm:items-center sm:p-6" x-data x-on:keydown.escape.window="$wire.closeDish()" role="dialog" aria-modal="true" aria-labelledby="dish-title">
            <div class="absolute inset-0" wire:click="closeDish" aria-hidden="true"></div>
            <form wire:submit="addToCart" class="relative flex max-h-[92dvh] w-full max-w-lg flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl" x-trap.noscroll="true">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->imageUrl()): ?>
                    <img src="<?php echo e($dish->imageUrl()); ?>" alt="" class="aspect-[16/9] w-full object-cover">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="overflow-y-auto p-6">
                    <div class="flex items-start justify-between gap-4">
                        <h2 id="dish-title" class="text-2xl font-semibold"><?php echo e($dish->name); ?></h2>
                        <button type="button" wire:click="closeDish" class="-m-2 grid size-10 shrink-0 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="<?php echo e(__('Close')); ?>">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($promotion = $this->promotionItem): ?>
                        <p class="mt-2 flex flex-wrap items-baseline gap-x-2 rounded-xl bg-accent-soft px-3 py-2 text-sm">
                            <span class="font-bold text-accent tabular-nums"><?php echo e(Money::format($promotion->price)); ?></span>
                            <span class="text-subtle line-through decoration-1 tabular-nums"><span class="sr-only"><?php echo e(__('was')); ?></span><?php echo e(Money::format($dish->price)); ?></span>
                            <span class="font-medium"><?php echo e(__(':promotion, until :date', ['promotion' => $promotion->promotion->name, 'date' => $promotion->promotion->ends_on->translatedFormat('j F')])); ?></span>
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->labels->isNotEmpty()): ?>
                        <div class="mt-2 flex flex-wrap gap-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dish->labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.dish-label','data' => ['label' => $label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.dish-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($label)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4)): ?>
<?php $attributes = $__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4; ?>
<?php unset($__attributesOriginal58a83a2571cd5b95a12eb6a83ac2f7c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4)): ?>
<?php $component = $__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4; ?>
<?php unset($__componentOriginal58a83a2571cd5b95a12eb6a83ac2f7c4); ?>
<?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->description): ?>
                        <p class="mt-3 text-ink-soft"><?php echo e($dish->description); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mt-3 text-sm text-subtle" aria-live="polite">
                        <span class="font-medium text-ink"><?php echo e(__('Allergens')); ?>:</span>
                        <?php echo e($this->dishAllergens->isEmpty() ? __('none') : $this->dishAllergens->map->getLabel()->join(', ')); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->optionGroups->isNotEmpty()): ?>
                            <span class="block text-xs"><?php echo e(__('Including your choices below.')); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->isSoldOutToday()): ?>
                        <p class="mt-3 rounded-xl bg-red-50 px-4 py-3 text-sm text-danger"><?php echo e(__('Sold out today. You can still order it for another day.')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dish->optionGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <fieldset class="mt-6" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'group-'.e($group->id).''; ?>wire:key="group-<?php echo e($group->id); ?>">
                            <legend class="flex w-full items-baseline justify-between gap-3">
                                <span class="font-semibold"><?php echo e($group->name); ?></span>
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['text-xs', 'font-semibold text-accent' => $group->isRequired(), 'text-subtle' => ! $group->isRequired()]); ?>"><?php echo e($group->choiceHint()); ?></span>
                            </legend>
                            <div class="mt-2 divide-y divide-line rounded-2xl border border-line">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $group->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <label class="flex cursor-pointer items-center gap-3 px-4 py-3" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'option-'.e($option->id).''; ?>wire:key="option-<?php echo e($option->id); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($group->max_choices === 1): ?>
                                            <input type="radio" wire:model.live="selection.<?php echo e($group->id); ?>" value="<?php echo e($option->id); ?>" class="size-4 accent-ink">
                                        <?php else: ?>
                                            <input type="checkbox" wire:model.live="selection.<?php echo e($group->id); ?>" value="<?php echo e($option->id); ?>" class="size-4 rounded accent-ink">
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <span class="flex-1">
                                            <?php echo e($option->name); ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($option->allergens?->isNotEmpty()): ?>
                                                <span class="block text-xs text-subtle"><?php echo e(__('Contains :allergens', ['allergens' => mb_strtolower($option->allergens->map->getLabel()->join(', '))])); ?></span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($option->price > 0): ?>
                                            <span class="text-sm text-subtle tabular-nums">+ <?php echo e(Money::format($option->price)); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </fieldset>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->ingredients->isNotEmpty()): ?>
                        <fieldset class="mt-6">
                            <legend class="flex w-full items-baseline justify-between gap-3">
                                <span class="font-semibold"><?php echo e(__('Leave out')); ?></span>
                                <span class="text-xs text-subtle"><?php echo e(__('Tick what to leave out')); ?></span>
                            </legend>
                            <div class="mt-2 divide-y divide-line rounded-2xl border border-line">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dish->ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <label class="flex cursor-pointer items-center gap-3 px-4 py-3" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'ingredient-'.e($ingredient->id).''; ?>wire:key="ingredient-<?php echo e($ingredient->id); ?>">
                                        <input type="checkbox" wire:model.live="without" value="<?php echo e($ingredient->id); ?>" class="size-4 rounded accent-ink">
                                        <span class="flex-1"><?php echo e($ingredient->removalText()); ?></span>
                                    </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </fieldset>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->allows_note): ?>
                        <div class="mt-6">
                            <label for="note" class="label"><?php echo e(__('Note for the kitchen')); ?> <span class="font-normal text-subtle">(<?php echo e(__('optional')); ?>)</span></label>
                            <input id="note" type="text" wire:model="note" maxlength="200" placeholder="<?php echo e(__('e.g. no onion')); ?>" class="input">
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['selection'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-danger" role="alert"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="flex items-center gap-3 border-t border-line p-4">
                    <div class="flex items-center rounded-full border border-line">
                        <button type="button" wire:click="$set('quantity', <?php echo e(max(1, $quantity - 1)); ?>)" class="grid size-11 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="<?php echo e(__('Decrease quantity')); ?>">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" /></svg>
                        </button>
                        <span class="w-8 text-center font-medium tabular-nums"><?php echo e($quantity); ?></span>
                        <button type="button" wire:click="$set('quantity', <?php echo e(min(20, $quantity + 1)); ?>)" class="grid size-11 cursor-pointer place-items-center rounded-full hover:bg-muted" aria-label="<?php echo e(__('Increase quantity')); ?>">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
                        </button>
                    </div>
                    <button type="submit" class="btn-primary flex-1 justify-between" wire:loading.attr="disabled" wire:target="addToCart">
                        <span><?php echo e(__('Add')); ?></span>
                        <span class="tabular-nums"><?php echo e(Money::format($this->dishTotal)); ?></span>
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/menu-page.blade.php ENDPATH**/ ?>