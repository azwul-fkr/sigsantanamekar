@props([
    'name',
    'label' => null,
    'checked' => false,
    'value' => '1',
])

<div class="flex items-center mb-4">
    <input 
        type="checkbox" 
        name="{{ $name }}" 
        id="{{ $name }}"
        value="{{ $value }}"
        {{ old($name, $checked) ? 'checked' : '' }}
        {{ $attributes->merge(['class' => 'w-4 h-4 text-primary border-gray-300 rounded-sm focus:ring-primary focus:ring-2 cursor-pointer']) }}
    >
    @if($label)
        <label for="{{ $name }}" class="ml-2 text-sm font-semibold text-text-app cursor-pointer">
            {{ $label }}
        </label>
    @endif

    @error($name)
        <p class="mt-1 text-xs text-danger-app font-medium">{{ $message }}</p>
    @enderror
</div>
