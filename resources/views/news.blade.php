<x-layouts.public>
    <x-slot:title>Berita & Kegiatan Desa - ExploreSantanaMekar</x-slot:title>

    <div class="py-16 bg-background-app min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Title -->
            <div class="text-left mb-12 animate-on-scroll">
                <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-text-app">Berita & Kegiatan Desa</h1>
                <p class="text-sm text-gray-500 mt-2 max-w-2xl leading-relaxed">
                    Ikuti kabar terbaru, pengumuman resmi, agenda budaya, dan perkembangan pembangunan di Desa Wisata Santanamekar.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Kolom Kiri: Daftar Berita (8 cols) -->
                <div class="lg:col-span-8 flex flex-col space-y-6">
                    
                    @if($news->isEmpty())
                        <div class="bg-white rounded-3xl border border-gray-150 shadow-2xs p-12 text-center text-gray-500">
                            <i data-lucide="newspaper" class="w-12 h-12 mx-auto mb-4 text-gray-300"></i>
                            <h3 class="font-heading font-extrabold text-lg text-text-app mb-1">Tidak Ada Berita</h3>
                            <p class="text-xs text-gray-400">Tidak ada artikel berita yang cocok dengan kueri pencarian Anda.</p>
                        </div>
                    @else
                        <!-- Berita Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($news as $item)
                                <article class="bg-white rounded-3xl border border-gray-150 shadow-2xs overflow-hidden flex flex-col justify-between group card-hover">
                                    <div>
                                        <!-- Thumbnail -->
                                        <div class="relative h-48 bg-gray-100 overflow-hidden">
                                            <img src="{{ $item->featured_image ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=800' }}" 
                                                 alt="{{ $item->title }}" 
                                                 class="w-full h-full object-cover img-zoom" 
                                                 loading="lazy">
                                            
                                            <!-- Date Overlay Badge -->
                                            <span class="absolute bottom-4 left-4 px-2.5 py-1 text-[10px] font-bold text-white bg-black/60 backdrop-blur-xs rounded-lg border border-white/10">
                                                {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                            </span>
                                        </div>

                                        <!-- Body -->
                                        <div class="p-6 text-left">
                                            <h2 class="font-heading font-extrabold text-base text-text-app line-clamp-2 leading-snug group-hover:text-primary transition">
                                                <a href="{{ route('news.show', $item->slug) }}">
                                                    {{ $item->title }}
                                                </a>
                                            </h2>
                                            <p class="text-xs text-gray-500 mt-2 line-clamp-3 leading-relaxed">
                                                {{ $item->excerpt }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Footer / Action -->
                                    <div class="p-6 pt-0 border-t border-gray-50 flex items-center justify-between text-[11px] text-gray-400">
                                        <span class="font-semibold flex items-center gap-1">
                                            <i data-lucide="user" class="w-3.5 h-3.5"></i> 
                                            {{ $item->createdBy->name ?? 'Admin Desa' }}
                                        </span>
                                        
                                        <a href="{{ route('news.show', $item->slug) }}" class="inline-flex items-center gap-1 font-bold text-primary hover:underline">
                                            Baca Selengkapnya <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="pt-6">
                            <x-ui.pagination :paginator="$news" />
                        </div>
                    @endif

                </div>

                <!-- Kolom Kanan: Sidebar (4 cols) -->
                <aside class="lg:col-span-4 flex flex-col space-y-6">
                    
                    <!-- Search Widget -->
                    <div class="bg-white rounded-3xl border border-gray-150 shadow-2xs p-6 text-left">
                        <h3 class="font-heading font-extrabold text-sm text-text-app mb-4">Cari Berita</h3>
                        <form action="{{ route('news') }}" method="GET" class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="{{ $search ?? '' }}"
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
        </div>
    </div>
</x-layouts.public>
