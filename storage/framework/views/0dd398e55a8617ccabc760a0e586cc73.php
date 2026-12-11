<?php if (isset($component)) { $__componentOriginal2abc955d80c75109405e3ce09afbb9fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2abc955d80c75109405e3ce09afbb9fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.auth-card','data' => ['title' => __('Log in'),'intro' => __('See your orders and order your favourites faster.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Log in')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('See your orders and order your favourites faster.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <form wire:submit="login" class="space-y-5" novalidate>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Password'),'name' => 'password','type' => 'password','autocomplete' => 'current-password']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Password')),'name' => 'password','type' => 'password','autocomplete' => 'current-password']); ?>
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
        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" wire:model="remember" class="size-4 rounded accent-ink">
                <?php echo e(__('Remember me')); ?>

            </label>
            <a href="<?php echo e(route('password.request')); ?>" wire:navigate class="text-subtle underline underline-offset-2 hover:text-ink"><?php echo e(__('Forgot your password?')); ?></a>
        </div>
        <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled"><?php echo e(__('Log in')); ?></button>
    </form>
    <p class="mt-6 text-center text-sm text-subtle">
        <?php echo e(__('No account yet?')); ?>

        <a href="<?php echo e(route('register')); ?>" wire:navigate class="font-semibold text-ink underline underline-offset-2"><?php echo e(__('Create an account')); ?></a>
    </p>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2abc955d80c75109405e3ce09afbb9fb)): ?>
<?php $attributes = $__attributesOriginal2abc955d80c75109405e3ce09afbb9fb; ?>
<?php unset($__attributesOriginal2abc955d80c75109405e3ce09afbb9fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2abc955d80c75109405e3ce09afbb9fb)): ?>
<?php $component = $__componentOriginal2abc955d80c75109405e3ce09afbb9fb; ?>
<?php unset($__componentOriginal2abc955d80c75109405e3ce09afbb9fb); ?>
<?php endif; ?>
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/account/login.blade.php ENDPATH**/ ?>