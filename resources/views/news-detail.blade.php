<x-layouts.public>
    <x-slot:title>{{ $newsItem->title }} - ExploreSantanaMekar</x-slot:title>

    <div class="py-16 bg-background-app min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Back Button Link -->
            <div class="mb-6 text-left animate-on-scroll">
                <a href="{{ route('news') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline group">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i> Kembali ke Berita
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Kolom Kiri: Detail Artikel Berita (8 cols) -->
                <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-150 shadow-2xs overflow-hidden p-6 sm:p-8 text-left space-y-6">
                    
                    <!-- Title & Header Info -->
                    <div class="space-y-3.5">
                        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-text-app leading-tight">
                            {{ $newsItem->title }}
                        </h1>
                        
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-400 font-semibold border-b border-gray-100 pb-4">
                            <span class="flex items-center gap-1">
                                <i data-lucide="calendar" class="w-4 h-4 text-primary"></i> 
                                {{ $newsItem->published_at ? $newsItem->published_at->format('d F Y') : $newsItem->created_at->format('d F Y') }}
                            </span>
                            <span class="hidden sm:inline text-gray-200">&bull;</span>
                            <span class="flex items-center gap-1">
                                <i data-lucide="user" class="w-4 h-4 text-primary"></i> 
                                Oleh: {{ $newsItem->createdBy->name ?? 'Admin Desa' }}
                            </span>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    <div class="relative h-64 sm:h-[400px] rounded-2xl bg-gray-100 overflow-hidden shadow-2xs">
                        <img src="{{ $newsItem->featured_image ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=1200' }}" 
                             alt="{{ $newsItem->title }}" 
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Article Content Body -->
                    <div class="prose max-w-none text-sm text-gray-600 leading-relaxed space-y-4 prose-headings:font-heading prose-headings:font-extrabold prose-strong:text-text-app prose-a:text-primary">
                        {!! $newsItem->content !!}
                    </div>

                    <!-- Social Share/Action links -->
                    <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Bagikan Berita</span>
                        <div class="flex gap-2">
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($newsItem->title . ' ' . Request::url()) }}" target="_blank" class="p-2 text-gray-500 hover:text-emerald-500 hover:bg-emerald-50 rounded-lg transition" title="Bagikan ke WhatsApp">
                                <i data-lucide="message-circle" class="w-5 h-5"></i>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(Request::url()) }}" target="_blank" class="p-2 text-gray-500 hover:text-blue-500 hover:bg-blue-50 rounded-lg transition" title="Bagikan ke Facebook">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"/></svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(Request::url()) }}&text={{ urlencode($newsItem->title) }}" target="_blank" class="p-2 text-gray-500 hover:text-sky-500 hover:bg-sky-50 rounded-lg transition" title="Bagikan ke Twitter">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Sidebar (4 cols) -->
                <aside class="lg:col-span-4 flex flex-col space-y-6">
                    <!-- Search Widget -->
                    <div class="bg-white rounded-3xl border border-gray-150 shadow-2xs p-6 text-left">
                        <h3 class="font-heading font-extrabold text-sm text-text-app mb-4">Cari Berita</h3>
                        <form action="{{ route('news') }}" method="GET" class="relative">
                            <input type="text" 
                                   name="search" 
                                   placeholder="Ketik kata kunci..." 
                                   class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                            <button type="submit" class="absolute left-3 top-3 text-gray-400 hover:text-primary transition-colors">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Latest News Widget -->
                    <div class="bg-white rounded-3xl border border-gray-150 shadow-2xs p-6 text-left">
                        <h3 class="font-heading font-extrabold text-sm text-text-app mb-4">Berita Terbaru</h3>
                        <div class="flex flex-col space-y-4">
                            @foreach($latestNews as $latest)
                                <a href="{{ route('news.show', $latest->slug) }}" class="flex gap-3 group">
                                    <img src="{{ $latest->featured_image ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=300' }}" 
                                         alt="{{ $latest->title }}" 
                                         class="w-14 h-14 rounded-xl object-cover bg-gray-100 flex-shrink-0 border border-gray-100 shadow-3xs" 
                                         loading="lazy">
                                    <div class="min-w-0 flex flex-col justify-center">
                                        <h4 class="font-heading font-bold text-xs text-text-app line-clamp-2 leading-snug group-hover:text-primary transition">
                                            {{ $latest->title }}
                                        </h4>
                                        <span class="text-[9px] text-gray-400 mt-1 font-medium">
                                            {{ $latest->published_at ? $latest->published_at->format('d M Y') : $latest->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

            </div>

            <!-- Related News Section (Bottom Area) -->
            @if($relatedNews->isNotEmpty())
                <div class="mt-12 text-left space-y-6">
                    <h2 class="font-heading text-xl font-extrabold text-text-app">Berita Terkait Lainnya</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($relatedNews as $related)
                            <article class="bg-white rounded-3xl border border-gray-150 shadow-2xs overflow-hidden flex flex-col justify-between group card-hover">
                                <div>
                                    <!-- Thumbnail -->
                                    <div class="relative h-44 bg-gray-100 overflow-hidden">
                                        <img src="{{ $related->featured_image ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=800' }}" 
                                             alt="{{ $related->title }}" 
                                             class="w-full h-full object-cover img-zoom" 
                                             loading="lazy">
                                    </div>

                                    <!-- Body -->
                                    <div class="p-5">
                                        <h3 class="font-heading font-extrabold text-sm text-text-app line-clamp-2 leading-snug group-hover:text-primary transition">
                                            <a href="{{ route('news.show', $related->slug) }}">
                                                {{ $related->title }}
                                            </a>
                                        </h3>
                                        <p class="text-[11px] text-gray-400 mt-1.5 font-medium">
                                            {{ $related->published_at ? $related->published_at->format('d M Y') : $related->created_at->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-layouts.public>
