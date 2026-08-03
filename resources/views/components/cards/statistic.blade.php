@props([
    'title',
    'value',
    'trend' => null,     // e.g. "+12%" or "-5%"
    'trendType' => 'up', // up, down, steady
    'icon' => 'users',   // Lucide icon name
])

@php
    $trendColors = [
        'up' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'down' => 'bg-red-50 text-red-700 border-red-200',
        'steady' => 'bg-gray-50 text-gray-500 border-gray-200',
    ];
    $trendIcons = [
        'up' => 'arrow-up-right',
        'down' => 'arrow-down-left',
        'steady' => 'minus',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-xs']) }}>
    <div class="flex items-center justify-between">
        <span class="text-sm font-semibold text-gray-500">{{ $title }}</span>
        <div class="w-9 h-9 rounded-xl bg-green-50 text-primary flex items-center justify-center">
            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
        </div>
    </div>
    
    <div class="mt-4 flex items-baseline gap-2">
        <span class="font-heading text-2xl font-extrabold text-text-app">{{ $value }}</span>
        
        @if($trend)
            <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $trendColors[$trendType] }}">
                <i data-lucide="{{ $trendIcons[$trendType] }}" class="w-3 h-3"></i>
                {{ $trend }}
            </span>
        @endif
    </div>
</div>
