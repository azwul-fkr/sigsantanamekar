<x-layouts.public>
    <x-slot:title>Beranda - ExploreSantanaMekar</x-slot:title>

    <!-- PENGUMUMAN RESMI BAR — data CMS, berjalan halus tanpa marquee -->
    <div id="pengumuman-home" class="bg-amber-50 border-b border-amber-200 py-3 text-amber-800 text-xs font-semibold overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 flex items-center gap-3">
            <span class="px-2 py-0.5 bg-rose-600 text-white font-bold rounded text-[9px] uppercase tracking-wider animate-pulse flex-shrink-0">PENGUMUMAN</span>
            <div class="running-announcement flex-grow" aria-label="Pengumuman resmi desa">
                @if($announcements->count() > 0)
                    <div class="running-announcement__track">
                        @for($loopIndex = 0; $loopIndex < 2; $loopIndex++)
                            <div class="running-announcement__group" aria-hidden="{{ $loopIndex === 1 ? 'true' : 'false' }}">
                                @foreach($announcements as $ann)
                                    <a href="{{ route('announcements.show', $ann) }}" class="running-announcement__item">
                                        <span class="text-amber-600">•</span>
                                        <strong class="text-text-app">{{ $ann->title }}:</strong>
                                        <span>{{ Str::limit($ann->content, 110) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                @else
                    <span class="text-amber-700 italic">Tidak ada pengumuman saat ini.</span>
                @endif
            </div>
        </div>
    </div>

    <!-- 1. HERO / BANNER CAROUSEL -->
    @if($banners->count() > 0)
        <div class="relative bg-[#11241a] text-white overflow-hidden h-[500px] md:h-[600px]" x-data="{ 
            activeSlide: 0,
            slidesCount: {{ $banners->count() }},
            next() { this.activeSlide = (this.activeSlide + 1) % this.slidesCount },
            prev() { this.activeSlide = (this.activeSlide - 1 + this.slidesCount) % this.slidesCount },
            init() { setInterval(() => this.next(), 6000) }
        }">
            <!-- Slides Container -->
            <div class="relative w-full h-full">
                @foreach($banners as $index => $banner)
                    <div x-show="activeSlide === {{ $index }}" 
                         x-transition:enter="transition ease-out duration-700"
                         x-transition:enter-start="opacity-0 translate-x-full"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-700"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 -translate-x-full"
                         class="absolute inset-0 w-full h-full flex items-center justify-start bg-cover bg-center"
                         style="background-image: linear-gradient(rgba(17, 36, 26, 0.75), rgba(17, 36, 26, 0.75)), url('{{ $banner->image_path }}'); display: none;">
                        
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                            <div class="max-w-3xl space-y-6 text-left">
                                <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-white">
                                    {{ $banner->title }}
                                </h1>
                                @if($banner->subtitle)
                                    <p class="text-gray-300 text-base sm:text-lg max-w-xl leading-relaxed">
                                        {{ $banner->subtitle }}
                                    </p>
                                @endif
                                @if($banner->cta_text)
                                    <div class="pt-2">
                                        <x-ui.button variant="secondary" size="lg" onclick="window.location.href='{{ $banner->cta_link ?? '#' }}'" class="cursor-pointer">
                                            {{ $banner->cta_text }} <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                                        </x-ui.button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Controls -->
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition border border-white/10 z-10 cursor-pointer">
                <span class="material-symbols-rounded text-sm">chevron_left</span>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition border border-white/10 z-10 cursor-pointer">
                <span class="material-symbols-rounded text-sm">chevron_right</span>
            </button>

            <!-- Dots -->
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                @foreach($banners as $index => $banner)
                    <button @click="activeSlide = {{ $index }}" class="w-2.5 h-2.5 rounded-full transition cursor-pointer" :class="activeSlide === {{ $index }} ? 'bg-white scale-125' : 'bg-white/40'"></button>
                @endforeach
            </div>
        </div>
    @else
        <!-- Static Hero Section (fallback saat banner kosong) -->
        <div class="relative bg-gradient-to-b from-[#11241a] to-emerald-950 text-white overflow-hidden py-24 md:py-32">
            <!-- Background Overlay Image -->
            <div class="absolute inset-0 opacity-20">
                <img src="{{ $hero['background'] }}" alt="Latar Belakang" class="w-full h-full object-cover" loading="eager">
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <!-- Kiri: Teks Utama -->
                    <div class="lg:col-span-7 space-y-6 text-left">
                        <span class="animate-on-scroll inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-white/10 text-green-300 border border-white/10 backdrop-blur-xs uppercase tracking-wider" data-delay="0">
                            Portal Resmi Desa
                        </span>
                        <h1 class="animate-on-scroll font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-white" data-delay="100">
                            {{ $hero['title'] }}
                        </h1>
                        <p class="animate-on-scroll text-gray-300 text-base sm:text-lg max-w-xl leading-relaxed" data-delay="200">
                            {{ $hero['description'] }}
                        </p>
                        @if($hero['cta_text'])
                            <div class="animate-on-scroll flex flex-wrap gap-4 pt-2" data-delay="300">
                                <x-ui.button variant="secondary" size="lg" onclick="window.location.href='{{ $hero['cta_link'] }}'" class="cursor-pointer">
                                    {{ $hero['cta_text'] }} <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                                </x-ui.button>
                                <x-ui.button variant="outline" size="lg" class="text-green-300 hover:text-white border-green-300/30 hover:border-green-300 bg-transparent hover:bg-white/5 cursor-pointer" onclick="window.location.href='{{ route('profile-desa') }}'">
                                    Pelajari Tentang Desa
                                </x-ui.button>
                            </div>
                        @endif
                    </div>

                    <!-- Kanan: Grid KPI -->
                    <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                        <!-- Kartu 1: Destinasi -->
                        <div class="animate-on-scroll bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-left card-hover" data-delay="200" data-animation="scale-up">
                            <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-green-300 mb-3">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-300">Destinasi</span>
                            <div class="text-2xl font-extrabold mt-1">
                                <span class="count-up" data-target="{{ $stats['destinations_count'] }}">0</span>
                            </div>
                        </div>
                        <!-- Kartu 2: Luas Wilayah -->
                        <div class="animate-on-scroll bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-left card-hover" data-delay="300" data-animation="scale-up">
                            <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-green-300 mb-3">
                                <i data-lucide="layers" class="w-5 h-5"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-300">Luas Wilayah</span>
                            <div class="text-2xl font-extrabold mt-1">
                                @if($stats['total_area'] > 0)
                                    <span class="count-up" data-target="{{ $stats['total_area'] }}" data-suffix=" Ha">0</span>
                                @else
                                    <span class="text-white/50 text-base">— Ha</span>
                                @endif
                            </div>
                        </div>
                        <!-- Kartu 3: Penduduk -->
                        <div class="animate-on-scroll bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-left card-hover" data-delay="400" data-animation="scale-up">
                            <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-green-300 mb-3">
                                <i data-lucide="users" class="w-5 h-5"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-300">Jumlah Penduduk</span>
                            <div class="text-2xl font-extrabold mt-1">
                                @if($stats['population'] > 0)
                                    <span class="count-up" data-target="{{ $stats['population'] }}">0</span>
                                @else
                                    <span class="text-white/50 text-base">—</span>
                                @endif
                            </div>
                        </div>
                        <!-- Kartu 4: Wisatawan Tahunan -->
                        <div class="animate-on-scroll bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-left card-hover" data-delay="500" data-animation="scale-up">
                            <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-green-300 mb-3">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-300">Wisatawan Tahunan</span>
                            <div class="text-2xl font-extrabold mt-1">{{ $stats['annual_visitors'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 2. STATISTIK SINGKAT -->
    <div class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Dusun -->
                <div class="animate-on-scroll flex items-start gap-4 p-5 rounded-2xl hover:bg-gray-50 transition duration-300 stat-card" data-delay="0">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="home" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-text-app">
                            @if($stats['hamlets_count'] > 0)
                                <span class="count-up" data-target="{{ $stats['hamlets_count'] }}">0</span> Dusun
                            @else
                                <span class="text-gray-400">— Dusun</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                            Wilayah desa terbagi menjadi dusun administratif yang dikelola secara terstruktur.
                        </p>
                    </div>
                </div>
                <!-- Penduduk -->
                <div class="animate-on-scroll flex items-start gap-4 p-5 rounded-2xl hover:bg-gray-50 transition duration-300 stat-card" data-delay="100">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-text-app">
                            @if($stats['population'] > 0)
                                <span class="count-up" data-target="{{ $stats['population'] }}">0</span> Penduduk
                            @else
                                <span class="text-gray-400">— Penduduk</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                            Masyarakat aktif yang berpartisipasi dalam pembangunan desa wisata ramah lingkungan.
                        </p>
                    </div>
                </div>
                <!-- Wisatawan Tahunan -->
                <div class="animate-on-scroll flex items-start gap-4 p-5 rounded-2xl hover:bg-gray-50 transition duration-300 stat-card" data-delay="200">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="trending-up" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-text-app">{{ $stats['annual_visitors'] }} Wisatawan</div>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                            Pengunjung tahunan yang menikmati pesona alam dan keunikan budaya lokal desa.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Banner Info Hijau -->
            <div class="animate-on-scroll mt-12 grid grid-cols-1 lg:grid-cols-12 rounded-2xl overflow-hidden border border-green-200" data-delay="100">
                <div class="lg:col-span-4 bg-primary text-white p-8 flex flex-col justify-center items-start">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 mb-4">
                        <i data-lucide="shield" class="w-5 h-5"></i>
                    </div>
                    <div class="text-3xl font-extrabold">{{ number_format($stats['facility_categories_count']) }} Kategori</div>
                    <p class="text-green-100 text-sm mt-1">Fasilitas Publik Terintegrasi</p>
                </div>
                <div class="lg:col-span-8 bg-green-50 p-8 flex flex-col justify-center text-left">
                    <h4 class="font-heading text-lg font-bold text-text-app mb-2">Ekonomi Berbasis Pariwisata</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Pariwisata berkelanjutan langsung berdampak positif bagi perekonomian warga desa melalui pasar produk kerajinan lokal dan pelestarian kebudayaan leluhur.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. DESTINASI WISATA UNGGULAN -->
    <div class="py-20 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="animate-on-scroll flex justify-between items-end mb-10 text-left">
                <div>
                    <span class="text-xs font-bold text-primary uppercase tracking-widest">Rekomendasi Tempat</span>
                    <h2 class="font-heading text-3xl font-extrabold text-text-app mt-2">Destinasi Tak Terlupakan</h2>
                </div>
                <a href="{{ route('destinasi') }}" class="inline-flex items-center text-sm font-semibold text-primary hover:text-primary-hover transition gap-1 cursor-pointer group">
                    Lihat Semua Destinasi <i data-lucide="chevron-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            @if($destinations->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($destinations as $dest)
                        @php
                            // Gunakan featured_image dari DB, fallback ke placeholder
                            $destImg = (is_string($dest->featured_image) && $dest->featured_image)
                                ? (str_starts_with($dest->featured_image, 'http') ? $dest->featured_image : asset(ltrim($dest->featured_image, '/')))
                                : 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=600';
                            $capStatus = isset($dest->capacity_status) && is_array($dest->capacity_status) ? $dest->capacity_status : null;
                        @endphp
                        <div class="animate-on-scroll group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xs card-hover flex flex-col h-full text-left" data-delay="{{ $loop->index * 100 }}">
                            <div class="relative h-56 overflow-hidden bg-gray-100">
                                <img src="{{ $destImg }}" alt="{{ $dest->destination_name }}" class="w-full h-full object-cover img-zoom" loading="lazy">
                                <span class="absolute top-4 right-4 inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-white/90 text-primary backdrop-blur-xs border border-white/25">
                                    @if(($dest->ticket_price ?? 0) > 0)
                                        Rp {{ number_format($dest->ticket_price) }}
                                    @else
                                        Gratis
                                    @endif
                                </span>
                                @if($capStatus)
                                    <div class="absolute bottom-4 right-4">
                                        <span class="px-2.5 py-1 text-[10px] font-bold border rounded-lg shadow-xs backdrop-blur-xs {{ $capStatus['badge_class'] }}">
                                            <span class="inline-block w-1.5 h-1.5 rounded-full mr-1 {{ $capStatus['dot_color'] }}"></span>
                                            Kapasitas: {{ $capStatus['label'] }} ({{ $capStatus['percentage'] }}%)
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <div class="space-y-3">
                                    <h3 class="font-heading text-lg font-bold text-text-app group-hover:text-primary transition leading-tight">
                                        {{ $dest->destination_name }}
                                    </h3>
                                    <p class="text-gray-500 text-sm leading-relaxed line-clamp-3">
                                        {{ $dest->short_description }}
                                    </p>
                                </div>
                                <div class="border-t border-gray-100 pt-4 mt-6 flex items-center justify-between text-xs text-gray-500">
                                    <span class="flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-gray-400"></i> {{ Str::limit($dest->address, 20) }}</span>
                                    <a href="{{ route('destinasi.show', $dest->slug) }}" class="inline-flex items-center text-primary font-bold hover:underline gap-0.5 cursor-pointer group/link">
                                        Lihat Detail <i data-lucide="chevron-right" class="w-3 h-3 group-hover/link:translate-x-0.5 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State: Destinasi Wisata -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @for($i = 0; $i < 3; $i++)
                        <div class="animate-on-scroll overflow-hidden rounded-2xl border border-dashed border-gray-200 bg-white flex flex-col h-full text-left" data-delay="{{ $i * 100 }}">
                            <div class="h-56 bg-gray-50 flex items-center justify-center">
                                <div class="text-center text-gray-300 space-y-2">
                                    <i data-lucide="mountain" class="w-10 h-10 mx-auto"></i>
                                    <p class="text-xs font-semibold">Belum ada destinasi</p>
                                </div>
                            </div>
                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <div class="space-y-3">
                                    <div class="h-4 bg-gray-100 rounded-lg w-3/4"></div>
                                    <div class="h-3 bg-gray-100 rounded-lg w-full"></div>
                                    <div class="h-3 bg-gray-100 rounded-lg w-4/5"></div>
                                </div>
                                <div class="border-t border-gray-100 pt-4 mt-6 flex items-center justify-between">
                                    <div class="h-3 bg-gray-100 rounded-lg w-1/2"></div>
                                    <div class="h-3 bg-gray-100 rounded-lg w-1/4"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="text-center mt-8">
                    <p class="text-sm text-gray-400 italic">Destinasi wisata akan segera hadir. Pantau terus!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- 3.5 AGENDA & EVENT — Selalu tampil, empty state jika kosong -->
    <div class="py-20 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="animate-on-scroll text-left mb-12">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Aktivitas Desa</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app mt-2">Agenda &amp; Kegiatan Mendatang</h2>
            </div>

            @if($agendas->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($agendas as $agenda)
                        <div class="animate-on-scroll bg-gray-50/50 border border-gray-150 rounded-2xl p-6 flex flex-col justify-between hover:shadow-xs transition duration-300 text-left" data-delay="{{ $loop->index * 100 }}">
                            <div class="space-y-4">
                                @if($agenda->poster_path)
                                    <div class="h-44 w-full rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                        <img src="{{ $agenda->poster_path }}" class="w-full h-full object-cover" />
                                    </div>
                                @endif
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 bg-green-50 text-primary border border-green-150 rounded-md font-bold text-[9px] uppercase tracking-wider">
                                        {{ \Carbon\Carbon::parse($agenda->event_date)->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="text-[10px] text-gray-500 font-mono"><i data-lucide="clock" class="w-3.5 h-3.5 inline mr-1 text-gray-400"></i>{{ $agenda->event_time }}</span>
                                </div>
                                <h3 class="font-heading text-base font-extrabold text-text-app leading-snug">{{ $agenda->event_name }}</h3>
                                <p class="text-gray-500 text-xs leading-relaxed line-clamp-3">{{ $agenda->description }}</p>
                            </div>
                            <div class="border-t border-gray-100 pt-4 mt-6 flex justify-between items-center text-xs text-gray-500 font-semibold">
                                <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-gray-400"></i>{{ Str::limit($agenda->location, 20) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State: Agenda -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @for($i = 0; $i < 3; $i++)
                        <div class="animate-on-scroll bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl p-6 flex flex-col items-center justify-center min-h-[220px] text-center" data-delay="{{ $i * 100 }}">
                            <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-primary mb-3">
                                <i data-lucide="calendar-x" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-semibold text-gray-400">Belum ada agenda</p>
                            <p class="text-xs text-gray-300 mt-1">Pantau terus untuk info event terbaru</p>
                        </div>
                    @endfor
                </div>
            @endif
        </div>
    </div>

    <!-- 4. PRATINJAU PETA INTERAKTIF -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Kiri: Detail -->
                <div class="lg:col-span-5 space-y-6 text-left">
                    <span class="animate-on-scroll text-xs font-bold text-primary uppercase tracking-widest" data-animation="slide-left">Peta Digital Cerdas</span>
                    <h2 class="animate-on-scroll font-heading text-3xl font-extrabold text-text-app" data-animation="slide-left" data-delay="100">GIS Desa Terintegrasi</h2>
                    <p class="animate-on-scroll text-gray-600 text-sm leading-relaxed" data-animation="slide-left" data-delay="200">
                        Temukan setiap destinasi wisata, fasilitas publik, dan batas administratif desa melalui peta interaktif resmi kami. Didesain untuk memberikan navigasi yang akurat bagi para pengunjung.
                    </p>
                    
                    <ul class="space-y-4">
                        <li class="animate-on-scroll flex items-center gap-3 text-sm text-text-app font-semibold" data-animation="slide-left" data-delay="250">
                            <span class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0"><i data-lucide="map-pin" class="w-4 h-4"></i></span>
                            {{ $stats['destinations_count'] > 0 ? $stats['destinations_count'] . '+' : '—' }} Titik Atribusi Wisata
                        </li>
                        <li class="animate-on-scroll flex items-center gap-3 text-sm text-text-app font-semibold" data-animation="slide-left" data-delay="300">
                            <span class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0"><i data-lucide="navigation" class="w-4 h-4"></i></span>
                            Jalur Pedestrian &amp; Fasilitas Kesehatan
                        </li>
                        <li class="animate-on-scroll flex items-center gap-3 text-sm text-text-app font-semibold" data-animation="slide-left" data-delay="350">
                            <span class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0"><i data-lucide="activity" class="w-4 h-4"></i></span>
                            Jalur Trekking &amp; Hiking
                        </li>
                    </ul>

                    <div class="animate-on-scroll pt-2" data-animation="slide-left" data-delay="400">
                        <x-ui.button variant="primary" size="lg" onclick="window.location.href='{{ route('gis') }}'" class="cursor-pointer">
                            Buka Peta Interaktif <i data-lucide="map" class="w-4 h-4 ml-1"></i>
                        </x-ui.button>
                    </div>
                </div>

                <!-- Kanan: Pratinjau Peta -->
                <div class="lg:col-span-7 relative animate-on-scroll" data-animation="slide-right" data-delay="200">
                    <div class="bg-green-50 border border-green-200 rounded-3xl p-4 shadow-sm overflow-hidden h-96">
                        @php
                            $villageLat = $village?->latitude ?? -7.3217;
                            $villageLng = $village?->longitude ?? 108.1401;
                            $bbox_minLng = $villageLng - 0.02;
                            $bbox_minLat = $villageLat - 0.02;
                            $bbox_maxLng = $villageLng + 0.02;
                            $bbox_maxLat = $villageLat + 0.02;
                        @endphp
                        <iframe src="https://www.openstreetmap.org/export/embed.html?bbox={{ $bbox_minLng }},{{ $bbox_minLat }},{{ $bbox_maxLng }},{{ $bbox_maxLat }}&layer=mapnik&marker={{ $villageLat }},{{ $villageLng }}" class="w-full h-full rounded-2xl border-0" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. PROFIL DESA SINGKAT -->
    <div class="py-20 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Kiri: Kolase Gambar -->
                <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="animate-on-scroll overflow-hidden rounded-2xl" data-animation="slide-left" data-delay="0">
                            @if($village?->featured_image && is_string($village->featured_image))
                                <img src="{{ str_starts_with($village->featured_image, 'http') ? $village->featured_image : asset(ltrim($village->featured_image, '/')) }}" alt="{{ $village->village_name ?? 'Santanamekar' }}" class="rounded-2xl w-full h-64 object-cover hover:scale-105 transition duration-500" loading="lazy">
                            @else
                                <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&q=80&w=400" alt="Pemandangan Alam 1" class="rounded-2xl w-full h-64 object-cover hover:scale-105 transition duration-500" loading="lazy">
                            @endif
                        </div>
                        {{-- <div class="animate-on-scroll flex justify-center" data-animation="scale-up" data-delay="200">
                            <div class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center font-heading font-extrabold text-lg shadow-md">
                                {{ $village ? strtoupper(substr($village->village_name, 0, 3)) : 'ESM' }}
                            </div>
                        </div> --}}
                    </div>
                    <div class="pt-10">
                        <div class="animate-on-scroll overflow-hidden rounded-2xl" data-animation="slide-left" data-delay="100">
                            <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=400" alt="Pemandangan Alam 2" class="rounded-2xl w-full h-80 object-cover hover:scale-105 transition duration-500" loading="lazy">
                        </div>
                    </div>
                </div>

                <!-- Kanan: Detail Profil -->
                <div class="lg:col-span-6 space-y-6 text-left">
                    <span class="animate-on-scroll text-xs font-bold text-primary uppercase tracking-widest" data-animation="slide-right">Warisan Budaya Kami</span>
                    <h2 class="animate-on-scroll font-heading text-3xl font-extrabold text-text-app" data-animation="slide-right" data-delay="100">
                        Tentang Desa {{ $village?->village_name ?? 'Santanamekar' }}
                    </h2>
                    <p class="animate-on-scroll text-gray-600 text-sm leading-relaxed" data-animation="slide-right" data-delay="200">
                        {{ $village?->description ?? 'Desa Santanamekar terletak di wilayah pegunungan yang asri, menawarkan kombinasi keindahan alam yang memukau dan kekayaan budaya Sunda yang masih terjaga keasliannya.' }}
                    </p>
                    
                    <div class="animate-on-scroll bg-white border border-gray-150 rounded-2xl p-6 relative card-hover" data-animation="slide-right" data-delay="300">
                        <div class="absolute -top-3 -left-3 w-8 h-8 bg-green-50 text-primary rounded-full flex items-center justify-center"><i data-lucide="quote" class="w-4 h-4"></i></div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Visi Desa</h4>
                        <p class="text-sm font-semibold text-text-app leading-relaxed mt-1">
                            "{{ $village?->vision ?? 'Menjadi desa wisata berbasis GIS yang mandiri, asri, dan berkebudayaan dengan mengedepankan pariwisata berkelanjutan.' }}"
                        </p>
                    </div>

                    @if($village?->mission && is_array($village->mission) && count($village->mission) > 0)
                        <div class="animate-on-scroll space-y-3 pt-2 text-sm text-text-app" data-animation="slide-right" data-delay="400">
                            @foreach(array_slice($village->mission, 0, 2) as $misi)
                                @if(is_string($misi) || is_numeric($misi))
                                    <div class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary flex-shrink-0"></i> {{ (string) $misi }}</div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="animate-on-scroll space-y-3 pt-2 text-sm text-text-app" data-animation="slide-right" data-delay="400">
                            <div class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i> Melindungi mata pencaharian warga melalui wisata berkelanjutan.</div>
                            <div class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i> Memberdayakan pengrajin lokal melalui platform digital.</div>
                        </div>
                    @endif

                    <div class="animate-on-scroll" data-animation="slide-right" data-delay="500">
                        <x-ui.button variant="outline" size="lg" onclick="window.location.href='{{ route('profile-desa') }}'" class="cursor-pointer">
                            Pelajari Profil Desa
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 6. BERITA TERKINI — Selalu tampil, empty state jika kosong -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="animate-on-scroll flex justify-between items-end mb-10 text-left">
                <div>
                    <span class="text-xs font-bold text-primary uppercase tracking-widest">Berita &amp; Pembaruan</span>
                    <h2 class="font-heading text-3xl font-extrabold text-text-app mt-2">Berita &amp; Informasi Desa</h2>
                </div>
                <a href="{{ route('news') }}" class="inline-flex items-center text-sm font-semibold text-primary hover:text-primary-hover transition gap-1 cursor-pointer group">
                    Lihat Semua Berita <i data-lucide="chevron-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            @if($news->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($news as $item)
                        <div class="animate-on-scroll flex flex-col h-full bg-white border border-gray-150 rounded-2xl overflow-hidden card-hover text-left" data-delay="{{ $loop->index * 100 }}">
                            <div class="h-48 overflow-hidden bg-gray-100">
                                @if($item->featured_image && is_string($item->featured_image))
                                    <img src="{{ str_starts_with($item->featured_image, 'http') ? $item->featured_image : asset(ltrim($item->featured_image, '/')) }}" alt="{{ $item->title }}" class="w-full h-full object-cover img-zoom" loading="lazy">
                                @else
                                    <div class="w-full h-full bg-green-50 flex items-center justify-center">
                                        <i data-lucide="newspaper" class="w-12 h-12 text-green-200"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <div class="space-y-3">
                                    <span class="text-[11px] font-bold text-primary uppercase tracking-wider">{{ $item->published_at?->format('d M Y') ?? now()->format('d M Y') }}</span>
                                    <h3 class="font-heading text-base font-bold text-text-app leading-snug line-clamp-2 hover:text-primary transition">
                                        <a href="/berita/{{ $item->slug }}">{{ $item->title }}</a>
                                    </h3>
                                    <p class="text-gray-500 text-xs leading-relaxed line-clamp-3">
                                        {{ $item->excerpt }}
                                    </p>
                                </div>
                                <div class="pt-4 border-t border-gray-100 mt-6 flex justify-between items-center text-xs">
                                    <span class="text-gray-400 font-semibold">Berita Desa</span>
                                    <a href="/berita/{{ $item->slug }}" class="text-primary font-bold hover:underline flex items-center gap-0.5 cursor-pointer group/link">
                                        Baca Selengkapnya <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover/link:translate-x-0.5 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State: Berita -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @for($i = 0; $i < 3; $i++)
                        <div class="animate-on-scroll flex flex-col h-full bg-white border border-dashed border-gray-200 rounded-2xl overflow-hidden" data-delay="{{ $i * 100 }}">
                            <div class="h-48 bg-gray-50 flex items-center justify-center">
                                <div class="text-center text-gray-300 space-y-2">
                                    <i data-lucide="newspaper" class="w-10 h-10 mx-auto"></i>
                                    <p class="text-xs font-semibold">Belum ada berita</p>
                                </div>
                            </div>
                            <div class="p-6 flex-grow">
                                <div class="space-y-3">
                                    <div class="h-3 bg-gray-100 rounded-lg w-1/3"></div>
                                    <div class="h-4 bg-gray-100 rounded-lg w-4/5"></div>
                                    <div class="h-3 bg-gray-100 rounded-lg w-full"></div>
                                    <div class="h-3 bg-gray-100 rounded-lg w-3/4"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="text-center mt-8">
                    <p class="text-sm text-gray-400 italic">Berita terbaru akan segera hadir. Pantau terus perkembangan Desa Santanamekar!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- 7. GALERI DESA — Selalu tampil, empty state jika kosong -->
    <div class="py-20 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="animate-on-scroll text-center space-y-4 mb-12">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Galeri Desa</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Momen Kehidupan Desa</h2>
            </div>

            <!-- Grid Galeri -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @if($photos->count() > 0)
                    @foreach($photos as $i => $photo)
                        @php
                            $photoImg = (is_string($photo->image_path) && $photo->image_path)
                                ? (str_starts_with($photo->image_path, 'http') ? $photo->image_path : asset(ltrim($photo->image_path, '/')))
                                : 'https://images.unsplash.com/photo-1501854140801-50d01698950b?auto=format&fit=crop&q=80&w=400';
                        @endphp
                        <div class="animate-on-scroll relative overflow-hidden rounded-2xl group aspect-square bg-gray-100 border border-gray-200" data-delay="{{ $loop->index * 75 }}">
                            <img src="{{ $photoImg }}" alt="{{ $photo->title ?? '' }}" class="w-full h-full object-cover img-zoom" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 p-4 flex flex-col justify-end text-left text-white">
                                <h4 class="gallery-caption font-heading text-xs font-bold text-white">{{ $photo->title }}</h4>
                                <p class="gallery-caption text-[10px] text-gray-300 mt-1 line-clamp-2 leading-relaxed" style="transition-delay: 50ms;">{{ $photo->description }}</p>
                            </div>
                        </div>
                    @endforeach
                    @if($photos->count() < 8)
                        @for($i = $photos->count(); $i < 8; $i++)
                            <div class="animate-on-scroll relative overflow-hidden rounded-2xl aspect-square bg-gray-50 border border-dashed border-gray-200 flex items-center justify-center" data-delay="{{ $i * 75 }}">
                                <div class="text-center text-gray-200">
                                    <i data-lucide="image" class="w-8 h-8 mx-auto"></i>
                                </div>
                            </div>
                        @endfor
                    @endif
                @else
                    <!-- Empty State: Galeri — pertahankan grid 8 item -->
                    @for($i = 0; $i < 8; $i++)
                        <div class="animate-on-scroll relative overflow-hidden rounded-2xl aspect-square bg-gray-50 border border-dashed border-gray-200 flex items-center justify-center" data-delay="{{ $i * 75 }}">
                            <div class="text-center text-gray-200 space-y-1">
                                <i data-lucide="image" class="w-8 h-8 mx-auto"></i>
                                @if($i === 3)
                                    <p class="text-xs font-semibold text-gray-300">Foto belum tersedia</p>
                                @endif
                            </div>
                        </div>
                    @endfor
                @endif
            </div>

            <div class="animate-on-scroll text-center mt-10" data-delay="200">
                <x-ui.button variant="outline" size="lg" onclick="window.location.href='{{ route('gallery') }}'" class="cursor-pointer">
                    Lihat Galeri Lengkap <i data-lucide="image" class="w-4 h-4 ml-1"></i>
                </x-ui.button>
            </div>
        </div>
    </div>

    <!-- 7.5 TESTIMONI PENGUNJUNG — Selalu tampil, empty state jika kosong -->
    <div class="py-20 bg-white border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
            <div class="animate-on-scroll space-y-4">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Ulasan Pengunjung</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Apa Kata Mereka Tentang Kami</h2>
            </div>

            @if($testimonials->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($testimonials as $test)
                        <div class="animate-on-scroll bg-gray-50/50 border border-gray-150 p-6 rounded-2xl flex flex-col justify-between text-left relative card-hover" data-delay="{{ $loop->index * 100 }}">
                            <div class="space-y-4">
                                <div class="flex items-center gap-1 text-amber-500">
                                    @for($i = 0; $i < $test->rating; $i++)
                                        <span class="material-symbols-rounded text-sm">star</span>
                                    @endfor
                                </div>
                                <p class="text-gray-600 text-xs italic leading-relaxed">"{{ $test->testimonial }}"</p>
                            </div>
                            <div class="flex items-center gap-3 pt-6 border-t border-gray-100 mt-6">
                                @if($test->photo_path && is_string($test->photo_path))
                                    <img src="{{ str_starts_with($test->photo_path, 'http') ? $test->photo_path : asset(ltrim($test->photo_path, '/')) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200" />
                                @else
                                    <div class="w-10 h-10 rounded-full bg-green-50 text-primary border border-green-150 flex items-center justify-center font-bold text-xs">{{ strtoupper(substr((string)($test->name ?? 'UN'), 0, 2)) }}</div>
                                @endif
                                <div>
                                    <h4 class="text-xs font-bold text-text-app">{{ $test->name }}</h4>
                                    @if($test->destination)
                                        <p class="text-[10px] text-gray-400 font-semibold">{{ $test->destination }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State: Testimoni -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @for($i = 0; $i < 3; $i++)
                        <div class="animate-on-scroll bg-gray-50/50 border border-dashed border-gray-200 p-6 rounded-2xl flex flex-col items-center justify-center min-h-[200px] text-center" data-delay="{{ $i * 100 }}">
                            <div class="flex items-center gap-1 text-gray-200 mb-3">
                                @for($s = 0; $s < 5; $s++)<span class="material-symbols-rounded text-sm">star</span>@endfor
                            </div>
                            <p class="text-sm font-semibold text-gray-400">Belum ada ulasan</p>
                            <p class="text-xs text-gray-300 mt-1">Jadilah yang pertama berbagi pengalaman!</p>
                        </div>
                    @endfor
                </div>
            @endif
        </div>
    </div>

    <!-- 7.8 FAQ ACCORDION — Selalu tampil, empty state jika kosong -->
    <div class="py-20 bg-background-app border-t border-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
            <div class="animate-on-scroll space-y-4">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Pusat Informasi</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Pertanyaan yang Sering Diajukan (FAQ)</h2>
            </div>

            @if($faqs->count() > 0)
                <div class="space-y-4 text-left" x-data="{ activeFaq: null }">
                    @foreach($faqs as $index => $faq)
                        <div class="bg-white border border-gray-150 rounded-2xl overflow-hidden shadow-3xs">
                            <button @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}" class="w-full px-6 py-4 flex justify-between items-center text-xs font-bold text-text-app focus:outline-none hover:bg-gray-50 transition cursor-pointer">
                                <span>{{ $faq->question }}</span>
                                <span class="material-symbols-rounded text-gray-400 transition-transform duration-200" :class="activeFaq === {{ $index }} ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="activeFaq === {{ $index }}" x-collapse class="px-6 pb-4 pt-1 text-xs text-gray-500 font-medium leading-relaxed whitespace-pre-line border-t border-gray-100/50">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State: FAQ -->
                <div class="space-y-4 text-left">
                    @for($i = 0; $i < 3; $i++)
                        <div class="animate-on-scroll bg-white border border-dashed border-gray-200 rounded-2xl overflow-hidden" data-delay="{{ $i * 100 }}">
                            <div class="px-6 py-4 flex justify-between items-center">
                                <div class="h-4 bg-gray-100 rounded-lg w-3/4"></div>
                                <span class="material-symbols-rounded text-gray-200">expand_more</span>
                            </div>
                        </div>
                    @endfor
                    <p class="text-sm text-gray-400 italic text-center pt-4">FAQ akan segera diperbarui oleh Administrator.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- 8. AJAKAN BERTINDAK (CTA) — Dari Database -->
    <div class="py-20 bg-[#11241a] text-white text-center relative overflow-hidden border-t border-[#1b3427]">
        <!-- Background Overlay Image -->
        <div class="absolute inset-0 opacity-10">
            <img src="{{ $hero['background'] }}" alt="Latar Belakang" class="w-full h-full object-cover" loading="lazy">
        </div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-6">
            <h2 class="animate-on-scroll font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-white" data-animation="scale-up">
                {{ $cta['title'] }}
            </h2>
            <p class="animate-on-scroll text-gray-300 text-sm sm:text-base max-w-xl mx-auto leading-relaxed" data-delay="100">
                {{ $cta['description'] }}
            </p>
            <div class="animate-on-scroll flex justify-center gap-4 pt-2" data-delay="200">
                <x-ui.button variant="secondary" size="lg" onclick="window.location.href='{{ $cta['primary_link'] }}'" class="cursor-pointer">
                    {{ $cta['primary_text'] }}
                </x-ui.button>
                <x-ui.button variant="outline" size="lg" class="text-white hover:text-text-app border-white/20 hover:bg-white bg-transparent cursor-pointer" onclick="window.location.href='{{ $cta['secondary_link'] }}'">
                    {{ $cta['secondary_text'] }}
                </x-ui.button>
            </div>
        </div>
    </div>
</x-layouts.public>
