@props([
    'placeholder' => 'Cari data...',
    'name' => 'search',
    'value' => null,
])

<form method="GET" class="relative flex-grow">
    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
        <i data-lucide="search" class="w-4 h-4"></i>
    </div>
    <input 
        type="text" 
        name="{{ $name }}" 
        value="{{ request($name, $value) }}"
        placeholder="{{ $placeholder }}"
        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-xl text-sm text-text-app placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition"
    >
</form>
