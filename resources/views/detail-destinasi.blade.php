<x-layouts.public>
    <x-slot:title>{{ $destination->destination_name }} - ExploreSantanaMekar</x-slot:title>

    <!-- LeafletJS CDN -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @php
        // Set image fallback
        $imageMap = [
            'curug-santana-waterfall' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=1200',
            'sawah-terasering-panetean' => 'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=1200',
            'perkampungan-budaya-cikahuripan' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=1200',
            'batu-blek-adventure-park' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=1200',
            'puncak-cikuray-view' => 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=1200',
            'curug-panetean' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=1200'
        ];
        $imageUrl = $destination->featured_image ?? $imageMap[$destination->slug] ?? 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=1200';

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

        // Breadcrumb Items
        $breadcrumbItems = [
            ['label' => 'Destinasi Wisata', 'url' => route('destinasi')],
            ['label' => $destination->destination_name]
        ];
    @endphp

    <!-- 1. HERO BANNER -->
    <div class="relative h-96 w-full overflow-hidden">
        <img src="{{ $imageUrl }}" alt="{{ $destination->destination_name }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/35"></div>
        
        <!-- Back Button & Breadcrumbs overlay -->
        <div class="absolute top-6 left-0 right-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/95 backdrop-blur-xs px-4 py-3 rounded-2xl inline-block shadow-sm">
                    <x-ui.breadcrumb :items="$breadcrumbItems" />
                </div>
            </div>
        </div>

        <!-- Banner Info Text -->
        <div class="absolute bottom-8 left-0 right-0 z-10 animate-on-scroll">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="px-2.5 py-1 text-[10px] font-bold text-white bg-primary rounded-lg border border-primary/20 uppercase tracking-wider">
                        {{ $destination->category }}
                    </span>
                    <span class="px-2.5 py-1 text-[10px] font-bold text-green-200 bg-emerald-950/80 rounded-lg border border-white/10 uppercase tracking-wider">
                        {{ $destination->hamlet }}
                    </span>
                    <span class="px-2.5 py-1 text-[10px] font-bold border rounded-lg shadow-xs {{ $statusColors[$destination->operational_status->value] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                        {{ $statusLabels[$destination->operational_status->value] ?? $destination->operational_status->value }}
                    </span>
                </div>
                <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight tracking-tight">
                    {{ $destination->destination_name }}
                </h1>
            </div>
        </div>
    </div>

    <!-- 2. DETAILS LAYOUT -->
    <div class="py-16 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- LEFT COLUMN: MAIN CONTENT (8 cols) -->
                <div class="lg:col-span-8 space-y-10 text-left">
                    
                    <!-- Deskripsi Lengkap -->
                    <div class="animate-on-scroll bg-white rounded-3xl p-6 sm:p-8 border border-gray-150 shadow-2xs space-y-4">
                        <h2 class="font-heading text-xl font-bold text-text-app">Deskripsi Lengkap</h2>
                        <div class="text-sm text-gray-650 leading-relaxed text-justify space-y-4">
                            <p class="font-medium text-gray-800 text-base leading-relaxed">
                                {{ $destination->short_description }}
                            </p>
                            <p>
                                {{ $destination->description }}
                            </p>
                        </div>
                    </div>

                    <!-- Galeri Foto -->
                    @if($destination->destinationGalleries->isNotEmpty())
                        <div class="animate-on-scroll bg-white rounded-3xl p-6 sm:p-8 border border-gray-150 shadow-2xs space-y-6">
                            <h2 class="font-heading text-xl font-bold text-text-app">Galeri Foto Destinasi</h2>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4" x-data="{ activeImage: null }">
                                @foreach($destination->destinationGalleries as $gallery)
                                    <div class="relative h-32 rounded-xl overflow-hidden bg-gray-100 group border border-gray-200 cursor-pointer" @click="activeImage = '{{ $gallery->image_path }}'">
                                        <img src="{{ $gallery->image_path }}" alt="{{ $gallery->caption ?? $destination->destination_name }}" class="w-full h-full object-cover img-zoom" loading="lazy">
                                        <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition duration-300">
                                            <i data-lucide="zoom-in" class="w-6 h-6 text-white"></i>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Lightbox Modal -->
                                <template x-if="activeImage">
                                    <div class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4" @click="activeImage = null" @keydown.escape.window="activeImage = null">
                                        <button class="absolute top-4 right-4 text-white hover:text-gray-300 transition cursor-pointer">
                                            <i data-lucide="x" class="w-8 h-8"></i>
                                        </button>
                                        <img :src="activeImage" class="max-w-full max-h-[90vh] rounded-xl object-contain shadow-2xl" @click.stop>
                                    </div>
                                </template>
                            </div>
                        </div>
                    @endif

                    <!-- Fasilitas -->
                    @if(!empty($destination->facilities))
                        <div class="animate-on-scroll bg-white rounded-3xl p-6 sm:p-8 border border-gray-150 shadow-2xs space-y-6">
                            <h2 class="font-heading text-xl font-bold text-text-app">Fasilitas Penunjang Wisata</h2>
                            
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                @foreach($destination->facilities as $facility)
                                    @php
                                        // Mapping icons dynamically for clean aesthetic look
                                        $iconMap = [
                                            'toilet' => 'bath',
                                            'parkir' => 'truck',
                                            'warung_makan' => 'store',
                                            'mushola' => 'home',
                                            'gazebo' => 'tent',
                                            'penjaga_wisata' => 'shield',
                                            'souvenir' => 'shopping-bag',
                                            'pemandu_wisata' => 'user',
                                            'perlengkapan_keselamatan' => 'activity'
                                        ];
                                        $iconName = $iconMap[$facility] ?? 'check-circle';
                                        
                                        $labelMap = [
                                            'toilet' => 'Toilet Umum',
                                            'parkir' => 'Area Parkir',
                                            'warung_makan' => 'Warung Kuliner',
                                            'mushola' => 'Mushola',
                                            'gazebo' => 'Gazebo / Saung',
                                            'penjaga_wisata' => 'Penjaga Wisata',
                                            'souvenir' => 'Pusat Souvenir',
                                            'pemandu_wisata' => 'Pemandu Wisata',
                                            'perlengkapan_keselamatan' => 'Alat Keselamatan'
                                        ];
                                        $facilityLabel = $labelMap[$facility] ?? ucwords(str_replace('_', ' ', $facility));
                                    @endphp
                                    <div class="flex items-center gap-3 p-4 bg-background-app rounded-xl border border-gray-100 card-hover">
                                        <div class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                                            <i data-lucide="{{ $iconName }}" class="w-4 h-4"></i>
                                        </div>
                                        <span class="text-xs font-semibold text-text-app">{{ $facilityLabel }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Lokasi Peta (OpenStreetMap) -->
                    <div class="animate-on-scroll bg-white rounded-3xl p-6 sm:p-8 border border-gray-150 shadow-2xs space-y-6">
                        <div class="flex items-center gap-2">
                            <h2 class="font-heading text-xl font-bold text-text-app">Lokasi Geografis (Peta)</h2>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[9px] font-bold bg-green-50 text-primary border border-green-150 uppercase tracking-wider">
                                WGS84
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Alamat: <span class="font-semibold text-text-app">{{ $destination->address ?? 'Desa Santanamekar, Cisayong, Tasikmalaya' }}</span>
                        </p>
                        
                        <!-- Map container -->
                        <div id="map" class="h-80 w-full rounded-2xl border border-gray-200 shadow-2xs z-0"></div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: SIDEBAR INFO & RELATED (4 cols) -->
                <div class="lg:col-span-4 space-y-8 text-left">
                    
                    <!-- Detail Tiket & Operasional -->
                    <div class="animate-on-scroll bg-emerald-950 text-white rounded-3xl p-6 border border-emerald-900 shadow-xs space-y-6 relative overflow-hidden" data-delay="100" data-animation="slide-right">
                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-green-300 via-transparent to-transparent"></div>
                        
                        <div class="space-y-4 relative z-10">
                            <div>
                                <span class="text-[10px] text-green-300 font-bold uppercase tracking-wider block">Harga Tiket Masuk</span>
                                <div class="text-3xl font-extrabold mt-1 text-white">
                                    @if($destination->ticket_price > 0)
                                        Rp {{ number_format($destination->ticket_price, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </div>
                            </div>

                            <div class="border-t border-white/10 pt-4 space-y-3 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="text-green-300">Jam Operasional</span>
                                    <span class="font-bold text-white">{{ $destination->opening_hours ?? 'Setiap Hari' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-green-300">Batas Kapasitas</span>
                                    <span class="font-bold text-white">{{ number_format($destination->capacity_limit) }} orang/hari</span>
                                </div>
                            </div>
                        </div>

                        <!-- Capacity Status Alert & Button -->
                        @if(isset($destination->capacity_status))
                            <div class="px-4 py-2.5 rounded-xl text-[11px] font-bold flex items-center gap-2 {{ $destination->capacity_status['badge_class'] }} mb-3">
                                <span class="w-1.5 h-1.5 rounded-full {{ $destination->capacity_status['dot_color'] }}"></span>
                                <span>Kapasitas Hari Ini: {{ $destination->capacity_status['label'] }} ({{ $destination->capacity_status['percentage'] }}%)</span>
                            </div>
                            
                            @if($destination->capacity_status['percentage'] >= 100 || $destination->operational_status === \App\Enums\OperationalStatus::CLOSED)
                                <div class="w-full text-center py-3 px-4 bg-red-50 text-red-700 border border-red-200 rounded-xl text-xs font-bold leading-normal mb-3">
                                    @if($destination->operational_status === \App\Enums\OperationalStatus::CLOSED)
                                        <i data-lucide="info" class="w-4 h-4 inline-block mr-1"></i> Destinasi Wisata Sedang Ditutup
                                    @else
                                        <i data-lucide="info" class="w-4 h-4 inline-block mr-1"></i> Kapasitas Kunjungan Hari Ini Telah Penuh!
                                    @endif
                                </div>
                                <button disabled class="w-full inline-flex items-center justify-center gap-2 px-4 py-3.5 text-sm font-bold text-gray-400 bg-gray-100 border border-gray-200 rounded-xl cursor-not-allowed">
                                    <i data-lucide="slash" class="w-4 h-4"></i> Tidak Dapat Mendaftar
                                </button>
                            @else
                                <a href="/visit/{{ $destination->slug }}" class="btn-interactive relative z-10 w-full inline-flex items-center justify-center gap-2 px-4 py-3.5 text-sm font-bold text-text-app bg-white hover:bg-green-50 rounded-xl transition shadow-xs cursor-pointer">
                                    <i data-lucide="ticket" class="w-4 h-4 text-primary"></i> Daftar Kunjungan Wisata
                                </a>
                            @endif
                        @else
                            <a href="/visit/{{ $destination->slug }}" class="btn-interactive relative z-10 w-full inline-flex items-center justify-center gap-2 px-4 py-3.5 text-sm font-bold text-text-app bg-white hover:bg-green-50 rounded-xl transition shadow-xs cursor-pointer">
                                <i data-lucide="ticket" class="w-4 h-4 text-primary"></i> Daftar Kunjungan Wisata
                            </a>
                        @endif
                    </div>

                    <!-- Destinasi Terkait -->
                    @if($related->isNotEmpty())
                        <div class="animate-on-scroll bg-white rounded-3xl p-6 border border-gray-150 shadow-2xs space-y-6" data-delay="200" data-animation="slide-right">
                            <h3 class="font-heading text-base font-bold text-text-app">Destinasi Terkait</h3>
                            
                            <div class="space-y-4">
                                @foreach($related as $rel)
                                    @php
                                        $relImageUrl = $rel->featured_image ?? $imageMap[$rel->slug] ?? 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=300';
                                    @endphp
                                    <a href="/destinasi/{{ $rel->slug }}" class="flex gap-3 group border border-transparent hover:border-gray-100 rounded-xl p-2 hover:bg-gray-50 transition duration-300 card-hover">
                                        <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 shrink-0">
                                            <img src="{{ $relImageUrl }}" alt="{{ $rel->destination_name }}" class="w-full h-full object-cover img-zoom" loading="lazy">
                                        </div>
                                        <div class="flex flex-col justify-center min-w-0">
                                            <h4 class="font-heading text-xs font-bold text-text-app group-hover:text-primary transition truncate leading-snug">
                                                {{ $rel->destination_name }}
                                            </h4>
                                            <div class="text-[10px] text-gray-400 font-semibold mt-1 flex items-center gap-1">
                                                <i data-lucide="map-pin" class="w-3 h-3"></i> {{ $rel->hamlet }}
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Script inisialisasi Peta LeafletJS -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const lat = {{ $destination->latitude ?? -7.3215 }};
            const lng = {{ $destination->longitude ?? 108.1524 }};
            const destName = @json($destination->destination_name);
            const address = @json($destination->address);

            // Inisialisasi peta Leaflet
            const map = L.map('map').setView([lat, lng], 15);

            // Menambahkan tile layer OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Menambahkan marker koordinat destinasi
            L.marker([lat, lng]).addTo(map)
                .bindPopup(`<b>${destName}</b><br><span style="font-size: 11px;">${address}</span>`)
                .openPopup();
        });
    </script>
</x-layouts.public>
