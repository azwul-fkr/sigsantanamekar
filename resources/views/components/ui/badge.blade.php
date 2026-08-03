@props([
    'variant' => 'neutral', // primary, success, warning, danger, info, neutral
])

@php
    $baseStyles = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold';
    
    $variants = [
        'primary' => 'bg-green-50 text-primary border border-green-200',
        'success' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-700 border border-amber-200',
        'danger' => 'bg-red-50 text-red-700 border border-red-200',
        'info' => 'bg-cyan-50 text-cyan-700 border border-cyan-200',
        'neutral' => 'bg-gray-150 text-gray-700 border border-gray-200',
    ];

    $classes = $baseStyles . ' ' . $variants[$variant];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
