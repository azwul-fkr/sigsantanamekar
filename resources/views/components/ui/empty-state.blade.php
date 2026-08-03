@props([
    'title',
    'description' => null,
    'icon' => 'folder-open',
])

<div {{ $attributes->merge(['class' => 'text-center py-12 px-4 border border-dashed border-gray-300 rounded-2xl bg-white']) }}>
    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-green-50 text-primary mb-4">
        <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
    </div>
    <h3 class="font-heading text-base font-semibold text-text-app mb-1">{{ $title }}</h3>
    @if($description)
        <p class="text-sm text-gray-500 max-w-sm mx-auto mb-5">{{ $description }}</p>
    @endif
    
    @isset($action)
        <div class="mt-4">
            {{ $action }}
        </div>
    @endisset
</div>
