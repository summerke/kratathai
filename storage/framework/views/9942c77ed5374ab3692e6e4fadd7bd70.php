<?php if (isset($component)) { $__componentOriginal2abc955d80c75109405e3ce09afbb9fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2abc955d80c75109405e3ce09afbb9fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.auth-card','data' => ['title' => __('Forgot your password?'),'intro' => __('Enter your email address and we will send you a link to choose a new password.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Forgot your password?')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Enter your email address and we will send you a link to choose a new password.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sent): ?>
        <p class="rounded-xl bg-[#e6efdc] px-4 py-3 text-sm text-basil" role="status"><?php echo e(__('If there is an account with this email address, you will receive an email in a few minutes.')); ?></p>
    <?php else: ?>
        <form wire:submit="sendLink" class="space-y-5" novalidate>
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
            <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled"><?php echo e(__('Send link')); ?></button>
        </form>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <p class="mt-6 text-center text-sm">
        <a href="<?php echo e(route('login')); ?>" wire:navigate class="text-subtle underline underline-offset-2 hover:text-ink"><?php echo e(__('Back to log in')); ?></a>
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
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/account/forgot-password.blade.php ENDPATH**/ ?>