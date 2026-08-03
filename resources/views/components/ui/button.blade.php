@props([
    'variant' => 'primary', // primary, secondary, outline, danger, text
    'size' => 'md',       // sm, md, lg
    'type' => 'button',
])

@php
    $baseStyles = 'btn-interactive inline-flex items-center justify-center font-heading font-semibold rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';
    
    $variants = [
        'primary' => 'bg-primary hover:bg-primary-hover text-white focus:ring-primary shadow-xs hover:shadow-md',
        'secondary' => 'bg-secondary hover:bg-green-700 text-white focus:ring-secondary shadow-xs hover:shadow-md',
        'outline' => 'border border-gray-300 bg-white text-text-app hover:bg-gray-50 focus:ring-primary hover:border-gray-400',
        'danger' => 'bg-danger-app hover:bg-red-700 text-white focus:ring-danger-app shadow-xs hover:shadow-md',
        'text' => 'text-primary hover:text-primary-hover bg-transparent focus:ring-primary',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs gap-1.5',
        'md' => 'px-4 py-2.5 text-sm gap-2',
        'lg' => 'px-6 py-3.5 text-base gap-2.5',
    ];

    $classes = $baseStyles . ' ' . $variants[$variant] . ' ' . $sizes[$size];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
