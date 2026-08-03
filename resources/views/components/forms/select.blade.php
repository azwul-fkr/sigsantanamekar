@props([
    'name',
    'label' => null,
    'options' => [], // array of ['value' => '...', 'label' => '...'] or simple key-value
    'selected' => null,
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
    
    <select 
        name="{{ $name }}" 
        id="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'w-full px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-sm text-text-app focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary disabled:bg-gray-50 disabled:text-gray-400 transition cursor-pointer']) }}
    >
        @if(!$required)
            <option value="">{{ __('Select Option') }}</option>
        @endif
        @foreach($options as $val => $text)
            @php
                $actualValue = is_array($text) ? ($text['value'] ?? $val) : $val;
                $actualLabel = is_array($text) ? ($text['label'] ?? $text) : $text;
                $isSelected = old($name, $selected) == $actualValue;
            @endphp
            <option value="{{ $actualValue }}" {{ $isSelected ? 'selected' : '' }}>
                {{ $actualLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-xs text-danger-app font-medium">{{ $message }}</p>
    @enderror
</div>
