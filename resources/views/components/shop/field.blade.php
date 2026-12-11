@props(['label', 'name', 'type' => 'text', 'autocomplete' => null, 'optional' => false])
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="label">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-subtle">({{ __('optional') }})</span>
        @endif
    </label>
    <input id="{{ $name }}" type="{{ $type }}" wire:model.blur="{{ $name }}"
           @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
           {{ $attributes->except('class')->class(['input', 'border-danger' => $errors->has($name)]) }}>
    @error($name)
        <p id="{{ $name }}-error" class="field-error">{{ $message }}</p>
    @enderror
</div>
