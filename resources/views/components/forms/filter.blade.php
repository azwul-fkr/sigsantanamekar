@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <div>
        <button 
            @click="open = !open" 
            type="button" 
            class="inline-flex w-full justify-between items-center gap-x-1.5 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-text-app shadow-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition"
        >
            <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
            {{ $label ?? 'Filter' }}
            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
        </button>
    </div>

    <div 
        x-show="open" 
        @click.outside="open = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black/5 focus:outline-none p-3 space-y-2"
        style="display: none;"
    >
        @foreach($options as $val => $text)
            @php
                $isSelected = request($name, $selected) == $val;
            @endphp
            <a 
                href="{{ request()->fullUrlWithQuery([$name => $val]) }}" 
                class="flex items-center justify-between px-3 py-2 text-sm rounded-lg transition {{ $isSelected ? 'bg-green-50 text-primary font-semibold' : 'text-gray-700 hover:bg-gray-50' }}"
            >
                {{ $text }}
                @if($isSelected)
                    <i data-lucide="check" class="w-4 h-4 text-primary"></i>
                @endif
            </a>
        @endforeach
        
        @if(request()->has($name))
            <div class="border-t border-gray-100 pt-2 text-center">
                <a href="{{ request()->fullUrlWithQuery([$name => null]) }}" class="text-xs text-danger-app hover:underline font-semibold flex items-center justify-center gap-1">
                    <i data-lucide="trash-2" class="w-3 h-3"></i> Clear Filter
                </a>
            </div>
        @endif
    </div>
</div>
