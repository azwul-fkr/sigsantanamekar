@props([
    'name',
    'label' => null,
    'checked' => false,
])

<div class="flex items-center mb-4" x-data="{ open: {{ $checked ? 'true' : 'false' }} }">
    <button 
        type="button" 
        @click="open = !open" 
        :class="open ? 'bg-primary' : 'bg-gray-200'" 
        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
        role="switch" 
        aria-checked="false"
    >
        <span 
            aria-hidden="true" 
            :class="open ? 'translate-x-5' : 'translate-x-0'" 
            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
        ></span>
    </button>
    <input type="hidden" name="{{ $name }}" :value="open ? 1 : 0">
    
    @if($label)
        <span class="ml-3 text-sm font-semibold text-text-app">
            {{ $label }}
        </span>
    @endif
</div>
