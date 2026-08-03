@props([
    'items' => [], // array of ['label' => '...', 'url' => '...']
])

<nav class="flex" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-primary transition">
                <i data-lucide="home" class="w-4 h-4 mr-2"></i>
                Beranda
            </a>
        </li>
        @foreach($items as $item)
            <li>
                <div class="flex items-center">
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                    @if(isset($item['url']) && !$loop->last)
                        <a href="{{ $item['url'] }}" class="ml-1 md:ml-2 text-sm font-medium text-gray-500 hover:text-primary transition">{{ $item['label'] }}</a>
                    @else
                        <span class="ml-1 md:ml-2 text-sm font-semibold text-text-app" aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</nav>
