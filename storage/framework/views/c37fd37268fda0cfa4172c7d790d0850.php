<?php use App\Support\Money; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['description' => __('Krata Thai: authentic Thai food in the heart of Deurne. Reserve a table, view the menu card or order online for pickup.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Krata Thai: authentic Thai food in the heart of Deurne. Reserve a table, view the menu card or order online for pickup.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    
    <section class="relative isolate overflow-hidden bg-ink text-cream" aria-labelledby="hero-heading">
        <div class="pattern-lattice absolute inset-0 -z-10 opacity-70" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-gradient-to-t from-ink to-transparent" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-40 top-1/2 -z-10 size-[36rem] -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgb(231_39_45/0.45),transparent_65%)]" aria-hidden="true"></div>

        <div class="container-shop grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-12 lg:py-28">
            <div class="lg:col-span-7">
                <p class="font-script text-3xl text-gold sm:text-4xl"><?php echo e(__('Sawasdee kha!')); ?></p>
                <h1 id="hero-heading" class="mt-3 text-5xl leading-[1.02] font-bold sm:text-6xl lg:text-7xl"><?php echo e(__('Thai food in the heart of Deurne')); ?></h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-cream/80"><?php echo e(__('Johan and Wanida welcome you. Authentic recipes, ingredients from specialist suppliers and an open kitchen where you watch Wanida cook.')); ?></p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="<?php echo e(route('menu')); ?>" wire:navigate class="btn-primary min-h-12 px-7 text-base">
                        <?php echo e(__('Order online')); ?>

                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->reservationsEnabled()): ?>
                        <a href="<?php echo e(route('reservations.create')); ?>" wire:navigate class="btn min-h-12 border border-gold/60 px-7 text-base text-cream hover:border-gold hover:bg-gold/10"><?php echo e(__('Reserve a table')); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mt-6">
                    <?php if (isset($component)) { $__componentOriginal5aa506f61f06a76328709081edc35abe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5aa506f61f06a76328709081edc35abe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.opening-status','data' => ['inverted' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.opening-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inverted' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5aa506f61f06a76328709081edc35abe)): ?>
<?php $attributes = $__attributesOriginal5aa506f61f06a76328709081edc35abe; ?>
<?php unset($__attributesOriginal5aa506f61f06a76328709081edc35abe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5aa506f61f06a76328709081edc35abe)): ?>
<?php $component = $__componentOriginal5aa506f61f06a76328709081edc35abe; ?>
<?php unset($__componentOriginal5aa506f61f06a76328709081edc35abe); ?>
<?php endif; ?>
                </div>
            </div>

            <div class="relative lg:col-span-5" aria-hidden="true">
                <?php $photos = $featuredDishes->filter(fn ($dish) => $dish->imageUrl())->take(3)->values(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photos->count() >= 3): ?>
                    <div class="relative mx-auto grid max-w-md grid-cols-2 gap-4">
                        <img src="<?php echo e($photos[0]->imageUrl()); ?>" alt="" class="col-span-2 aspect-[4/3] w-full rounded-[1.75rem] object-cover shadow-2xl ring-1 ring-gold/30" fetchpriority="high">
                        <img src="<?php echo e($photos[1]->imageUrl()); ?>" alt="" loading="lazy" class="aspect-square w-full rounded-[1.5rem] object-cover shadow-xl ring-1 ring-gold/30">
                        <img src="<?php echo e($photos[2]->imageUrl()); ?>" alt="" loading="lazy" class="aspect-square w-full translate-y-6 rounded-[1.5rem] object-cover shadow-xl ring-1 ring-gold/30">
                    </div>
                <?php else: ?>
                    <div class="mx-auto grid aspect-square max-w-sm place-items-center rounded-full border-[18px] border-brand-red/80 bg-ink-soft/40 shadow-2xl">
                        <?php if (isset($component)) { $__componentOriginalcea4c5ee3b90d05de2dee57227f83341 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcea4c5ee3b90d05de2dee57227f83341 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.logo','data' => ['shopName' => $settings->shopName(),'inverted' => true,'class' => 'scale-[2.2]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['shop-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($settings->shopName()),'inverted' => true,'class' => 'scale-[2.2]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcea4c5ee3b90d05de2dee57227f83341)): ?>
<?php $attributes = $__attributesOriginalcea4c5ee3b90d05de2dee57227f83341; ?>
<?php unset($__attributesOriginalcea4c5ee3b90d05de2dee57227f83341); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcea4c5ee3b90d05de2dee57227f83341)): ?>
<?php $component = $__componentOriginalcea4c5ee3b90d05de2dee57227f83341; ?>
<?php unset($__componentOriginalcea4c5ee3b90d05de2dee57227f83341); ?>
<?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="container-shop -mt-10 relative z-10" aria-label="<?php echo e(__('Quick links')); ?>">
        <ul class="grid gap-4 md:grid-cols-3" role="list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                ['route' => 'menu', 'title' => __('Order & pickup'), 'text' => __('Order your dishes online; they are ready in about 30 minutes.'), 'cta' => __('Order online'), 'icon' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z'],
                ['route' => 'reservations.create', 'title' => __('Reserve your table'), 'text' => __('Make sure you and your company have a place at the table.'), 'cta' => __('Reserve a table'), 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
                ['route' => 'menu-card', 'title' => __('View the menu card'), 'text' => __('Our extensive Thai menu card, from saté to curry and dessert.'), 'cta' => __('To the menu card'), 'icon' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li>
                    <a href="<?php echo e(route($card['route'])); ?>" wire:navigate class="card group flex h-full flex-col p-6 transition duration-300 ease-out-soft hover:-translate-y-1 hover:shadow-xl sm:p-7">
                        <span class="grid size-12 place-items-center rounded-2xl bg-accent-soft text-accent transition group-hover:bg-accent group-hover:text-white" aria-hidden="true">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($card['icon']); ?>" /></svg>
                        </span>
                        <span class="mt-5 font-display text-xl font-bold"><?php echo e($card['title']); ?></span>
                        <span class="mt-2 text-subtle"><?php echo e($card['text']); ?></span>
                        <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-bold text-accent">
                            <?php echo e($card['cta']); ?>

                            <svg class="size-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </a>
                </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ul>
    </section>

    
    <section class="container-shop grid items-center gap-12 py-20 sm:py-24 lg:grid-cols-2" aria-labelledby="about-heading">
        <div>
            <?php if (isset($component)) { $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.section-heading','data' => ['eyebrow' => __('A Thai pan'),'title' => __('A piece of Thailand in Deurne'),'id' => 'about-heading']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('A Thai pan')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('A piece of Thailand in Deurne')),'id' => 'about-heading']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $attributes = $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $component = $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
            <div class="mt-6 space-y-4 text-lg leading-relaxed text-ink-soft">
                <p><?php echo e(__('Krata Thai means "Thai pan". With an extensive Thai menu we bring a piece of Thailand to Deurne: eat with us, or pick up your streetfood and dishes.')); ?></p>
                <p><?php echo e(__('Original preparation methods and ingredients from specialist suppliers give you the authentic Thai taste. And thanks to our open kitchen you look straight through a large arched window at Wanida, who cooks with years of experience.')); ?></p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?php echo e(route('menu-card')); ?>" wire:navigate class="btn-secondary"><?php echo e(__('View the menu card')); ?></a>
                <a href="<?php echo e(route('catering')); ?>" wire:navigate class="btn-ghost"><?php echo e(__('Catering & parties')); ?></a>
            </div>
        </div>
        <dl class="grid grid-cols-2 gap-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                ['value' => __('Open'), 'label' => __('kitchen: watch Wanida at work')],
                ['value' => '±30 min', 'label' => __('until your pickup order is ready')],
                ['value' => '60+', 'label' => __('dishes and drinks on the menu card')],
                ['value' => __('Fresh'), 'label' => __('ingredients from specialist suppliers')],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['rounded-(--radius-card) p-6', 'bg-ink text-cream' => $loop->index === 0 || $loop->index === 3, 'bg-gold-soft' => $loop->index === 1 || $loop->index === 2]); ?>">
                    <dt class="sr-only"><?php echo e($fact['label']); ?></dt>
                    <dd>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['block font-display text-3xl font-bold', 'text-gold' => $loop->index === 0 || $loop->index === 3, 'text-accent' => $loop->index === 1 || $loop->index === 2]); ?>"><?php echo e($fact['value']); ?></span>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-1 block text-sm', 'text-cream/75' => $loop->index === 0 || $loop->index === 3, 'text-ink-soft' => $loop->index === 1 || $loop->index === 2]); ?>"><?php echo e($fact['label']); ?></span>
                    </dd>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </dl>
    </section>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featuredDishes->isNotEmpty()): ?>
        <section class="bg-muted/60 py-20 sm:py-24" aria-labelledby="featured-heading">
            <div class="container-shop">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <?php if (isset($component)) { $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.section-heading','data' => ['eyebrow' => __('Straight from the wok'),'title' => __('Order for pickup'),'id' => 'featured-heading']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Straight from the wok')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Order for pickup')),'id' => 'featured-heading']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <?php echo e(__('A taste of our order menu. Pick your time, pay with iDEAL and pick it up hot.')); ?>

                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $attributes = $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $component = $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
                    <a href="<?php echo e(route('menu')); ?>" wire:navigate class="btn-primary"><?php echo e(__('All dishes')); ?></a>
                </div>
                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" role="list">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredDishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li>
                            <a href="<?php echo e(route('menu')); ?>" wire:navigate class="card group flex h-full flex-col overflow-hidden transition duration-300 ease-out-soft hover:-translate-y-0.5 hover:shadow-lg">
                                <span class="relative block aspect-[16/10] overflow-hidden bg-muted">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->imageUrl()): ?>
                                        <img src="<?php echo e($dish->imageUrl()); ?>" alt="" loading="lazy" class="size-full object-cover transition duration-500 ease-out-soft group-hover:scale-105">
                                    <?php else: ?>
                                        <span class="pattern-lattice grid size-full place-items-center bg-ink font-script text-5xl text-gold" aria-hidden="true"><?php echo e(mb_substr($dish->name, 0, 1)); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                                <span class="flex flex-1 flex-col p-5">
                                    <span class="flex items-start justify-between gap-3">
                                        <span class="font-display text-lg font-bold"><?php echo e($dish->name); ?></span>
                                        <span class="font-bold tabular-nums text-accent"><?php echo e(Money::format($dish->price)); ?></span>
                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->description): ?>
                                        <span class="mt-1 line-clamp-2 text-sm text-subtle"><?php echo e($dish->description); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            </a>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section class="container-shop py-20 sm:py-24" aria-labelledby="experience-heading">
        <div class="relative isolate overflow-hidden rounded-[2rem] bg-ink px-6 py-14 text-cream sm:px-12 lg:px-16">
            <div class="pattern-lattice absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <?php if (isset($component)) { $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.section-heading','data' => ['eyebrow' => __('Together at the table'),'title' => __('Japanese BBQ, Thai hotpot and parties'),'id' => 'experience-heading','inverted' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Together at the table')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Japanese BBQ, Thai hotpot and parties')),'id' => 'experience-heading','inverted' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                    <?php echo e(__('Grill at your table or share a bubbling Thai hotpot. Celebrating a birthday, wedding or anniversary? We gladly cater for you, here or at your place.')); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $attributes = $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $component = $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="<?php echo e(route('catering')); ?>" wire:navigate class="btn-primary"><?php echo e(__('Catering & parties')); ?></a>
                    <a href="<?php echo e(route('reservations.create')); ?>" wire:navigate class="btn border border-gold/60 text-cream hover:bg-gold/10"><?php echo e(__('Reserve a table')); ?></a>
                </div>
            </div>
        </div>
    </section>

    
    <section class="container-shop grid gap-10 pb-4 lg:grid-cols-3" aria-labelledby="visit-heading">
        <div class="lg:col-span-1">
            <?php if (isset($component)) { $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.section-heading','data' => ['eyebrow' => __('Welcome'),'title' => __('Visit us'),'id' => 'visit-heading']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Welcome')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Visit us')),'id' => 'visit-heading']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $attributes = $__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__attributesOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea)): ?>
<?php $component = $__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea; ?>
<?php unset($__componentOriginal5a4eab7115bd46fbb4b76a892042f3ea); ?>
<?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($address = $settings->get('address')): ?>
                <p class="mt-5 whitespace-pre-line text-lg"><?php echo e($address); ?></p>
                <a href="https://www.google.com/maps/search/?api=1&query=<?php echo e(urlencode($settings->shopName().' '.str_replace("\n", ' ', $address))); ?>" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1.5 font-semibold text-accent underline-offset-4 hover:underline">
                    <?php echo e(__('Plan your route')); ?>

                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                    <span class="sr-only">(<?php echo e(__('opens in a new tab')); ?>)</span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($phone = $settings->get('contact_phone')): ?>
                <p class="mt-5"><a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="text-lg font-semibold hover:text-accent"><?php echo e($phone); ?></a></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="card p-6 sm:p-8 lg:col-span-2">
            <h3 class="text-xl font-bold"><?php echo e(__('Opening hours')); ?></h3>
            <dl class="mt-4 divide-y divide-line">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $settings->openingHours()->rows(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex justify-between gap-4 py-2.5', 'font-bold text-accent' => $row['is_today']]); ?>">
                        <dt class="capitalize"><?php echo e($row['label']); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['is_today']): ?> <span class="ml-1 rounded-full bg-accent-soft px-2 py-0.5 text-xs"><?php echo e(__('today')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></dt>
                        <dd class="tabular-nums"><?php echo e($row['hours']); ?></dd>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </dl>
        </div>
    </section>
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
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/pages/home.blade.php ENDPATH**/ ?>