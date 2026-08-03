@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
])

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-text-app mb-1.5 flex items-center gap-0.5">
            {{ $label }}
            @if($required)
                <span class="text-danger-app">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        <input 
            type="{{ $type }}" 
            name="{{ $name }}" 
            id="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge(['class' => 'w-full px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-sm text-text-app placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary disabled:bg-gray-50 disabled:text-gray-400 transition']) }}
        >
    </div>

    @error($name)
        <p class="mt-1 text-xs text-danger-app font-medium">{{ $message }}</p>
    @enderror
</div>
