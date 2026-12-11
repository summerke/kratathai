<?php if (isset($component)) { $__componentOriginal2abc955d80c75109405e3ce09afbb9fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2abc955d80c75109405e3ce09afbb9fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.auth-card','data' => ['title' => __('Choose a new password')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Choose a new password'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <form wire:submit="resetPassword" class="space-y-5" novalidate>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('New password'),'name' => 'password','type' => 'password','autocomplete' => 'new-password']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('New password')),'name' => 'password','type' => 'password','autocomplete' => 'new-password']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.field','data' => ['label' => __('Repeat password'),'name' => 'password_confirmation','type' => 'password','autocomplete' => 'new-password']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Repeat password')),'name' => 'password_confirmation','type' => 'password','autocomplete' => 'new-password']); ?>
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
        <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled"><?php echo e(__('Save password')); ?></button>
    </form>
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
<?php /**PATH /Users/robinwelten/Dev/Sites/Kratathai/resources/views/livewire/account/reset-password.blade.php ENDPATH**/ ?>