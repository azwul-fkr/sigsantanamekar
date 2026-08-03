@props([
    'title' => null,
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xs']) }}>
    @if($title || isset($header))
        <div class="border-b border-gray-150 px-6 py-4 flex items-center justify-between">
            @if($title)
                <h3 class="font-heading text-base font-bold text-text-app leading-tight">{{ $title }}</h3>
            @endif
            @isset($header)
                <div class="flex items-center gap-2">
                    {{ $header }}
                </div>
            @endisset
        </div>
    @endif

    <div class="px-6 py-5">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-gray-150 bg-gray-50 px-6 py-4 flex items-center justify-between rounded-b-2xl">
            {{ $footer }}
        </div>
    @endisset
</div>
