@props([
    'type' => 'text', // text, card, table
    'rows' => 1,
])

<div {{ $attributes->merge(['class' => 'animate-pulse']) }}>
    @if($type === 'text')
        <div class="space-y-2.5">
            @for($i = 0; $i < $rows; $i++)
                <div class="h-4 bg-gray-200 rounded-md @if($i === $rows - 1 && $rows > 1) w-2/3 @else w-full @endif"></div>
            @endfor
        </div>
    @elseif($type === 'card')
        <div class="border border-gray-200 rounded-2xl bg-white p-5 space-y-4">
            <div class="h-48 bg-gray-200 rounded-xl w-full"></div>
            <div class="space-y-2">
                <div class="h-5 bg-gray-200 rounded-md w-3/4"></div>
                <div class="h-4 bg-gray-200 rounded-md w-1/2"></div>
            </div>
            <div class="h-8 bg-gray-200 rounded-xl w-1/3"></div>
        </div>
    @elseif($type === 'table')
        <div class="space-y-4 border border-gray-200 rounded-2xl bg-white p-5">
            <div class="h-6 bg-gray-200 rounded-md w-1/4"></div>
            <div class="space-y-3">
                @for($i = 0; $i < $rows; $i++)
                    <div class="flex gap-4">
                        <div class="h-5 bg-gray-200 rounded-md flex-1"></div>
                        <div class="h-5 bg-gray-200 rounded-md flex-1"></div>
                        <div class="h-5 bg-gray-200 rounded-md flex-1"></div>
                    </div>
                @endfor
            </div>
        </div>
    @endif
</div>
