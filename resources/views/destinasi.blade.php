<x-layouts.public>
    <x-slot:title>Destinasi Wisata - ExploreSantanaMekar</x-slot:title>

    <!-- 1. HERO BANNER -->
    <div class="relative bg-gradient-to-b from-[#11241a] to-emerald-950 text-white py-16 overflow-hidden">
        <div class="absolute inset-0 opacity-15">
            <img src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=1600" alt="Tourism Banner" class="w-full h-full object-cover">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="animate-on-scroll inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-green-300 border border-white/10 backdrop-blur-xs uppercase tracking-wider" data-delay="0">
                Eksplorasi Keindahan
            </span>
            <h1 class="animate-on-scroll font-heading text-4xl sm:text-5xl font-extrabold text-white tracking-tight" data-delay="100">
                Destinasi Wisata Santanamekar
            </h1>
            <p class="animate-on-scroll text-gray-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed" data-delay="200">
                Jelajahi surga tersembunyi dengan ragam petualangan alam liar, keindahan terasering hijau, dan tradisi seni budaya Sunda yang memukau.
            </p>
        </div>
    </div>

    <!-- 2. SEARCH & FILTER SECTION -->
    <div class="py-8 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <!-- Search & Filters -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 flex-grow max-w-3xl">
                    <!-- Search Bar Component -->
                    <x-forms.search-bar placeholder="Cari destinasi..." name="search" />

                    <!-- Filter Kategori -->
                    <x-forms.filter name="category" label="Kategori" :options="$categories" />

                    <!-- Filter Dusun -->
                    <x-forms.filter name="hamlet" label="Dusun" :options="$hamlets" />
                </div>

                <!-- Active Filters & Dynamic Stats Summary -->
                <div class="flex flex-col sm:flex-row md:flex-col items-start sm:items-center md:items-end justify-between md:justify-center gap-3 shrink-0">
                    <div class="text-left md:text-right">
                        <p class="text-xs text-gray-500 font-semibold">
                            Menampilkan <span class="text-primary font-bold">{{ $destinations->total() }}</span> dari <span class="font-bold">{{ $total_count }}</span> destinasi
                        </p>
                        @if(!empty($filters['search']) || !empty($filters['category']) || !empty($filters['hamlet']))
                            <div class="mt-1.5 flex flex-wrap md:justify-end gap-2">
                                <a href="{{ route('destinasi') }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-danger-app bg-red-50 hover:bg-red-100 border border-red-150 rounded-lg transition">
                                    <i data-lucide="x" class="w-3 h-3"></i> Hapus Semua Filter
                                </a>
                            </div>
                        @endif
                    </div>
                    
                    <a href="{{ route('visitor.history') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-primary bg-green-50 hover:bg-green-100 border border-primary/20 rounded-xl transition shadow-3xs cursor-pointer">
                        <i data-lucide="history" class="w-3.5 h-3.5"></i>
                        Riwayat Kunjungan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. GRID DESTINASI -->
    <div class="py-16 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($destinations->isEmpty())
                <!-- Empty State -->
                <div class="max-w-md mx-auto text-center py-12 space-y-4">
                    <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-primary mx-auto">
                        <i data-lucide="compass" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-text-app">Destinasi Tidak Ditemukan</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Kami tidak menemukan obyek wisata yang sesuai dengan kata kunci pencarian atau kriteria saringan Anda. Silakan coba kata kunci lain.
                    </p>
                    <a href="{{ route('destinasi') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-primary hover:bg-secondary rounded-xl transition shadow-xs">
                        Reset Pencarian
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($destinations as $dest)
                        @php
                            // Set high-quality Unsplash fallbacks corresponding to destination details
                            $imageMap = [
                                'curug-santana-waterfall' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=800',
                                'sawah-terasering-panetean' => 'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=800',
                                'perkampungan-budaya-cikahuripan' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800',
                                'batu-blek-adventure-park' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=800',
                                'puncak-cikuray-view' => 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=800',
                                'curug-panetean' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=800'
                            ];
                            $imageUrl = $dest->featured_image ?? $imageMap[$dest->slug] ?? 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=800';
                            
                            // Map status color
                            $statusColors = [
                                'open' => 'bg-green-50 text-green-700 border-green-200',
                                'limited_access' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                'maintenance' => 'bg-orange-50 text-orange-700 border-orange-200',
                                'weather_warning' => 'bg-red-50 text-red-700 border-red-200',
                                'closed' => 'bg-gray-100 text-gray-700 border-gray-200'
                            ];
                            
                            $statusLabels = [
                                'open' => 'Buka',
                                'limited_access' => 'Terbatas',
                                'maintenance' => 'Pemeliharaan',
                                'weather_warning' => 'Cuaca Buruk',
                                'closed' => 'Tutup'
                            ];
                        @endphp

                        <!-- Destination Card -->
                        <div class="bg-white rounded-3xl border border-gray-150 shadow-2xs overflow-hidden flex flex-col justify-between group animate-on-scroll card-hover" data-delay="{{ $loop->index * 100 }}">
                            <div>
                                <!-- Image Container -->
                                <div class="relative h-48 overflow-hidden bg-gray-100">
                                    <img src="{{ $imageUrl }}" alt="{{ $dest->destination_name }}" class="w-full h-full object-cover img-zoom" loading="lazy">
                                    <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                        <!-- Category Badge -->
                                        <span class="px-2.5 py-1 text-[10px] font-bold text-white bg-black/60 backdrop-blur-xs rounded-lg border border-white/10 uppercase tracking-wider">
                                            {{ $dest->category }}
                                        </span>
                                        <!-- Hamlet Badge -->
                                        <span class="px-2.5 py-1 text-[10px] font-bold text-green-200 bg-emerald-950/70 backdrop-blur-xs rounded-lg border border-white/10 uppercase tracking-wider">
                                            {{ $dest->hamlet }}
                                        </span>
                                    </div>

                                    <!-- Operational & Capacity Status Badges -->
                                    <div class="absolute top-4 right-4 flex flex-col items-end gap-1.5">
                                        <span class="px-2.5 py-1 text-[10px] font-bold border rounded-lg shadow-xs {{ $statusColors[$dest->operational_status->value] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                            {{ $statusLabels[$dest->operational_status->value] ?? $dest->operational_status->value }}
                                        </span>
                                        @if(isset($dest->capacity_status))
                                            <span class="px-2.5 py-1 text-[10px] font-bold border rounded-lg shadow-xs backdrop-blur-xs {{ $dest->capacity_status['badge_class'] }}">
                                                <span class="inline-block w-1.5 h-1.5 rounded-full mr-1 {{ $dest->capacity_status['dot_color'] }}"></span>
                                                Kapasitas: {{ $dest->capacity_status['label'] }} ({{ $dest->capacity_status['percentage'] }}%)
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Content -->
                                <div class="p-6 text-left space-y-3">
                                    <h3 class="font-heading text-lg font-bold text-text-app group-hover:text-primary transition leading-snug">
                                        {{ $dest->destination_name }}
                                    </h3>
                                    <p class="text-xs text-gray-500 leading-relaxed line-clamp-3">
                                        {{ $dest->short_description }}
                                    </p>
                                </div>
                            </div>

                            <!-- Card Footer -->
                            <div class="border-t border-gray-100 p-6 pt-4 flex items-center justify-between">
                                <div class="text-left">
                                    <span class="text-[10px] text-gray-400 font-semibold block uppercase tracking-wider">Tiket Masuk</span>
                                    <div class="text-sm font-extrabold text-primary">
                                        @if($dest->ticket_price > 0)
                                            Rp {{ number_format($dest->ticket_price, 0, ',', '.') }}
                                        @else
                                            Gratis
                                        @endif
                                    </div>
                                </div>
                                <a href="/destinasi/{{ $dest->slug }}" class="btn-interactive inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold text-white bg-primary hover:bg-secondary rounded-xl transition shadow-2xs cursor-pointer">
                                    Lihat Rincian <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- 4. PAGINATION -->
                <div class="mt-12 flex justify-center">
                    <x-ui.pagination :paginator="$destinations" />
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
