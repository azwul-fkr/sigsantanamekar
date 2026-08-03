@props([
    'variant' => 'info', // success, warning, danger, info
    'title' => null,
    'dismissible' => false,
])

@php
    $baseStyles = 'p-4 rounded-xl border text-sm flex items-start gap-3 relative';
    
    $variants = [
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
        'danger' => 'bg-red-50 border-red-200 text-red-800',
        'info' => 'bg-cyan-50 border-cyan-200 text-cyan-800',
    ];

    $icons = [
        'success' => 'check-circle-2',
        'warning' => 'alert-triangle',
        'danger' => 'alert-circle',
        'info' => 'info',
    ];

    $classes = $baseStyles . ' ' . $variants[$variant];
@endphp

<div x-data="{ show: true }" x-show="show" x-transition {{ $attributes->merge(['class' => $classes]) }}>
    <i data-lucide="{{ $icons[$variant] }}" class="w-5 h-5 flex-shrink-0"></i>
    
    <div class="flex-grow">
        @if($title)
            <h5 class="font-semibold mb-1">{{ $title }}</h5>
        @endif
        <div>{{ $slot }}</div>
    </div>

    @if($dismissible)
        <button @click="show = false" type="button" class="text-gray-400 hover:text-gray-600 transition ml-auto">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    @endif
</div>
