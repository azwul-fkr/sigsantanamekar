@props([
    'title',
    'id', // ApexCharts container ID
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-xs']) }}>
    <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
        <h3 class="font-heading text-base font-bold text-text-app leading-tight">{{ $title }}</h3>
        
        @isset($actions)
            <div class="flex items-center gap-2">
                {{ $actions }}
            </div>
        @else
            <!-- Default Time Filter Mock -->
            <div class="flex rounded-lg bg-gray-100 p-0.5" x-data="{ currentRange: 'daily' }">
                <button 
                    @click="currentRange = 'daily'" 
                    :class="currentRange === 'daily' ? 'bg-white shadow-xs text-text-app' : 'text-gray-500 hover:text-text-app'" 
                    class="rounded-md px-3 py-1 text-xs font-semibold cursor-pointer"
                >Daily</button>
                <button 
                    @click="currentRange = 'weekly'" 
                    :class="currentRange === 'weekly' ? 'bg-white shadow-xs text-text-app' : 'text-gray-500 hover:text-text-app'" 
                    class="rounded-md px-3 py-1 text-xs font-semibold cursor-pointer"
                >Weekly</button>
                <button 
                    @click="currentRange = 'monthly'" 
                    :class="currentRange === 'monthly' ? 'bg-white shadow-xs text-text-app' : 'text-gray-500 hover:text-text-app'" 
                    class="rounded-md px-3 py-1 text-xs font-semibold cursor-pointer"
                >Monthly</button>
            </div>
        @endisset
    </div>

    <!-- Chart Container -->
    <div class="relative w-full h-80 min-h-[320px] flex items-center justify-center bg-gray-50 rounded-xl" id="{{ $id }}">
        <!-- If script is not loaded, show placeholder -->
        <span class="text-xs text-gray-400">Loading Chart...</span>
        {{ $slot }}
    </div>
</div>
