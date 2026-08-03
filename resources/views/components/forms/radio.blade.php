@props([
    'name',
    'value',
    'label' => null,
    'checked' => false,
])

<div class="flex items-center mb-4">
    <input 
        type="radio" 
        name="{{ $name }}" 
        id="{{ $name }}_{{ $value }}"
        value="{{ $value }}"
        {{ old($name) == $value || ($checked && !old($name)) ? 'checked' : '' }}
        {{ $attributes->merge(['class' => 'w-4 h-4 text-primary border-gray-300 focus:ring-primary focus:ring-2 cursor-pointer']) }}
    >
    @if($label)
        <label for="{{ $name }}_{{ $value }}" class="ml-2 text-sm font-semibold text-text-app cursor-pointer">
            {{ $label }}
        </label>
    @endif
</div>
