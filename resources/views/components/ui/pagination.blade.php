@props(['paginator'])

@php
    // Compute URL window elements from paginator (fixes "Undefined variable $elements")
    $window = \Illuminate\Pagination\UrlWindow::make($paginator);
    $elements = array_filter([
        $window['first'],
        is_array($window['slider']) ? '...' : null,
        $window['slider'],
        is_array($window['last']) ? '...' : null,
        $window['last'],
    ]);
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between pt-4">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-400 cursor-not-allowed">
                    &larr; Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-text-app hover:bg-gray-50 transition">
                    &larr; Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-text-app hover:bg-gray-50 transition">
                    Berikutnya &rarr;
                </a>
            @else
                <span class="relative ml-3 inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-400 cursor-not-allowed">
                    Berikutnya &rarr;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium">
                    Menampilkan
                    @if ($paginator->firstItem())
                        <span class="font-bold text-text-app">{{ $paginator->firstItem() }}</span>
                        sampai
                        <span class="font-bold text-text-app">{{ $paginator->lastItem() }}</span>
                    @else
                        <span class="font-bold text-text-app">{{ $paginator->count() }}</span>
                    @endif
                    dari
                    <span class="font-bold text-text-app">{{ $paginator->total() }}</span>
                    data
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex rounded-xl shadow-xs -space-x-px">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" class="relative inline-flex items-center rounded-l-xl border border-gray-200 bg-white px-3 py-2 text-gray-300 cursor-not-allowed">
                            <span class="material-symbols-rounded text-base">chevron_left</span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center rounded-l-xl border border-gray-200 bg-white px-3 py-2 text-gray-400 hover:bg-gray-50 hover:text-primary transition" aria-label="{{ __('pagination.previous') }}">
                            <span class="material-symbols-rounded text-base">chevron_left</span>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="relative inline-flex items-center border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-400 cursor-default">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="relative z-10 inline-flex items-center border border-primary bg-primary px-4 py-2 text-xs font-bold text-white cursor-default">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-primary transition" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center rounded-r-xl border border-gray-200 bg-white px-3 py-2 text-gray-400 hover:bg-gray-50 hover:text-primary transition" aria-label="{{ __('pagination.next') }}">
                            <span class="material-symbols-rounded text-base">chevron_right</span>
                        </a>
                    @else
                        <span aria-disabled="true" class="relative inline-flex items-center rounded-r-xl border border-gray-200 bg-white px-3 py-2 text-gray-300 cursor-not-allowed">
                            <span class="material-symbols-rounded text-base">chevron_right</span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
