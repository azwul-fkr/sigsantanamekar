<x-layouts.public>
    <x-slot:title>Profil Desa - ExploreSantanaMekar</x-slot:title>

    <!-- 1. BANNER HALAMAN -->
    <div class="relative bg-gradient-to-b from-[#11241a] to-emerald-950 text-white py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-15">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&q=80&w=1600" alt="Santanamekar Banner" class="w-full h-full object-cover" loading="eager">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="animate-on-scroll inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-green-300 border border-white/10 backdrop-blur-xs uppercase tracking-wider" data-delay="0">
                Profil Desa
            </span>
            <h1 class="animate-on-scroll font-heading text-4xl sm:text-5xl font-extrabold text-white tracking-tight" data-delay="100">
                Mengenal Desa Wisata Santanamekar
            </h1>
            <p class="animate-on-scroll text-gray-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed" data-delay="200">
                Menyusuri keindahan alam, kearifan budaya lokal, dan tata pamong pemerintahan desa cerdas yang ramah lingkungan.
            </p>
        </div>
    </div>

    <!-- 2. SAMBUTAN KEPALA DESA & SEJARAH DESA -->
    <div class="py-20 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <!-- Kepala Desa Card -->
                <div class="animate-on-scroll lg:col-span-4 bg-green-50 rounded-3xl p-6 border border-green-200 shadow-xs text-center space-y-4" data-animation="slide-left">
                    <div class="relative w-40 h-40 mx-auto rounded-2xl overflow-hidden bg-gray-200 border-4 border-white shadow-sm">
                        <img src="{{ $village->village_head_photo ? $village->village_head_photo : asset('storage/logo/pak kades santanamekar.png') }}" alt="Kepala Desa" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div>
                        <h3 class="font-heading text-lg font-bold text-text-app leading-snug">
                            {{ $village->village_head ?? 'H. Ahmad Sopyan, S.IP' }}
                        </h3>
                        <p class="text-xs font-bold text-primary uppercase tracking-wider mt-1">Kepala Desa Santanamekar</p>
                    </div>
                    <div class="border-t border-green-150 pt-4 text-xs text-gray-600 leading-relaxed italic text-left relative">
                        <i data-lucide="quote" class="w-8 h-8 text-green-200 absolute -top-1 -left-2 opacity-50 z-0"></i>
                        <span class="relative z-10">
                            "Selamat datang di portal informasi resmi Desa Santanamekar. Kami bangga mempersembahkan perpaduan pesona wisata alam pedesaan Tasikmalaya yang ditunjang dengan pengelolaan digital yang transparan dan akuntabel."
                        </span>
                    </div>
                </div>

                <!-- Sejarah Desa -->
                <div class="animate-on-scroll lg:col-span-8 space-y-6 text-left" data-animation="slide-right" data-delay="100">
                    <span class="text-xs font-bold text-primary uppercase tracking-widest">Sejarah Desa</span>
                    <h2 class="font-heading text-3xl font-extrabold text-text-app">Jejak Langkah & Asal-Usul</h2>
                    <div class="text-gray-650 text-sm leading-relaxed space-y-4 text-justify">
                        <p>
                            {{ $village->description ?? 'Desa Santanamekar didirikan berdasarkan semangat pelestarian nilai budaya leluhur berpadu dengan keindahan bentang alam pegunungan di Kecamatan Cisayong. Dari masa ke masa, desa ini bertransformasi menjadi kawasan agraris yang subur dan kini berkembang sebagai desa percontohan pariwisata berkelanjutan.' }}
                        </p>
                        <p>
                            Dengan topografi perbukitan dan iklim yang sejuk, Santanamekar dianugerahi aliran sungai yang jernih dan beberapa air terjun (curug) yang menawan. Konsep cerdas (Smart Tourism) diimplementasikan guna mendongkrak perekonomian warga lokal tanpa merusak kelestarian ekosistem alam yang menjadi tumpuan utama keindahan desa kami.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. VISI & MISI -->
    <div class="py-20 bg-background-app border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Misi List -->
                <div class="animate-on-scroll lg:col-span-7 space-y-6 text-left order-last lg:order-first" data-animation="slide-left">
                    <span class="text-xs font-bold text-primary uppercase tracking-widest">Misi Pembangunan</span>
                    <h2 class="font-heading text-3xl font-extrabold text-text-app">Pilar Kerja & Aksi Nyata</h2>
                    
                    <div class="space-y-4">
                        @if(!empty($village->mission) && is_array($village->mission))
                            @foreach($village->mission as $idx => $misi)
                                <div class="flex gap-4 items-start bg-white p-5 rounded-2xl border border-gray-150 shadow-2xs card-hover">
                                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0 font-bold">{{ $idx + 1 }}</div>
                                    <div>
                                        <h4 class="font-heading text-sm font-bold text-text-app">{{ $misi['title'] ?? '' }}</h4>
                                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                            {{ $misi['desc'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Misi 1 -->
                            <div class="flex gap-4 items-start bg-white p-5 rounded-2xl border border-gray-150 shadow-2xs card-hover">
                                <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0 font-bold">1</div>
                                <div>
                                    <h4 class="font-heading text-sm font-bold text-text-app">Pelestarian Lingkungan Hidup</h4>
                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                        Memastikan seluruh program pariwisata dan pembangunan desa selalu berorientasi pada pelestarian alam dan konservasi hutan pegunungan.
                                    </p>
                                </div>
                            </div>
                            <!-- Misi 2 -->
                            <div class="flex gap-4 items-start bg-white p-5 rounded-2xl border border-gray-150 shadow-2xs">
                                <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0 font-bold">2</div>
                                <div>
                                    <h4 class="font-heading text-sm font-bold text-text-app">Ekonomi Kreatif Berkelanjutan</h4>
                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                        Memberdayakan pengrajin bambu, petani lokal, dan pelaku UMKM kuliner melalui pendampingan digital dan akses pasar langsung.
                                    </p>
                                </div>
                            </div>
                            <!-- Misi 3 -->
                            <div class="flex gap-4 items-start bg-white p-5 rounded-2xl border border-gray-150 shadow-2xs">
                                <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0 font-bold">3</div>
                                <div>
                                    <h4 class="font-heading text-sm font-bold text-text-app">Pemerintahan Berbasis Teknologi (GIS)</h4>
                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                        Menggunakan sistem informasi geografis untuk mempermudah tata kelola tata ruang, layanan publik, dan peta pariwisata interaktif.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Visi Card -->
                <div class="animate-on-scroll lg:col-span-5 text-left space-y-6" data-animation="slide-right" data-delay="100">
                    <span class="text-xs font-bold text-primary uppercase tracking-widest">Visi Desa</span>
                    <h2 class="font-heading text-3xl font-extrabold text-text-app">Arah & Cita-Cita</h2>
                    <div class="bg-gradient-to-br from-[#11241a] to-emerald-950 text-white rounded-3xl p-8 shadow-sm relative overflow-hidden">
                        <i data-lucide="quote" class="w-32 h-32 text-white/5 absolute -top-6 -right-6 z-0"></i>
                        <h3 class="font-heading text-2xl font-extrabold mb-4 relative z-10 text-green-300">Visi Utama</h3>
                        <p class="text-base font-semibold leading-relaxed relative z-10 animate-on-scroll">
                            "{{ $village->vision ?? 'Menjadi desa wisata berbasis GIS yang mandiri, asri, dan berkebudayaan dengan mengedepankan pariwisata berkelanjutan.' }}"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. INFORMASI UMUM DESA (STATISTIK) -->
    <div class="py-16 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-3 mb-12">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Statistik Profil</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Desa Dalam Angka</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Stat 1: Luas -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-6 border border-gray-150 text-left flex items-start gap-4 stat-card" data-delay="0">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="map" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 font-semibold block">Luas Wilayah</span>
                        <div class="text-3xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['area_km2'] }}" data-decimals="2" data-suffix=" Ha">0</span></div>
                        <p class="text-xs text-gray-400 mt-2">Termasuk kawasan pertanian, pemukiman, dan hutan lindung.</p>
                    </div>
                </div>

                <!-- Stat 2: Penduduk -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-6 border border-gray-150 text-left flex items-start gap-4 stat-card" data-delay="100">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 font-semibold block">Jumlah Penduduk</span>
                        <div class="text-3xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['population'] }}" data-suffix=" Jiwa">0</span></div>
                        <p class="text-xs text-gray-400 mt-2">Masyarakat aktif yang bersinergi membangun desa.</p>
                    </div>
                </div>

                <!-- Stat 3: Dusun -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-6 border border-gray-150 text-left flex items-start gap-4 stat-card" data-delay="200">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="home" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 font-semibold block">Jumlah Dusun</span>
                        <div class="text-3xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['hamlets_count'] }}" data-suffix=" Dusun">0</span></div>
                        <p class="text-xs text-gray-400 mt-2">Terbagi secara administratif untuk efisiensi pelayanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. INFORMASI DUSUN -->
    <div class="py-20 bg-background-app border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-left space-y-3 mb-10">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Informasi Dusun</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Wilayah Administratif Desa</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($hamlets as $hamlet)
                    <div class="animate-on-scroll bg-white rounded-3xl p-6 border border-gray-150 shadow-2xs flex flex-col justify-between text-left card-hover" data-delay="{{ $loop->index * 100 }}">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <h3 class="font-heading text-lg font-bold text-text-app">{{ $hamlet->hamlet_name }}</h3>
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-green-50 text-primary border border-green-150 uppercase tracking-wider">
                                    Dusun
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 leading-relaxed">
                                {{ $hamlet->description }}
                            </p>
                        </div>
                        <div class="border-t border-gray-100 pt-4 mt-6 grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-gray-400 font-semibold">Kepala Dusun</span>
                                <div class="font-bold text-text-app mt-0.5">{{ $hamlet->head_name }}</div>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 font-semibold">Populasi / Luas</span>
                                <div class="font-bold text-text-app mt-0.5">{{ number_format($hamlet->population) }} Jiwa / {{ number_format($hamlet->area_km2, 2) }} Ha</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 6. FASILITAS UMUM -->
    <div class="py-20 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-3 mb-12">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Sarana & Prasarana</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Fasilitas Umum Terintegrasi</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($facilities as $cat)
                    <div class="animate-on-scroll bg-background-app rounded-3xl p-6 border border-gray-150 text-left flex flex-col justify-between h-full card-hover" data-delay="{{ $loop->index * 100 }}">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="{{ $cat->icon ?? 'building' }}" class="w-5 h-5"></i>
                                </div>
                                <h3 class="font-heading text-base font-bold text-text-app leading-tight">{{ $cat->category_name }}</h3>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">
                                {{ $cat->description }}
                            </p>
                        </div>
                        
                        <!-- List of facilities under category -->
                        <div class="border-t border-gray-200/50 pt-4 mt-6">
                            <h4 class="text-[10px] font-bold text-gray-450 uppercase tracking-widest mb-2">Daftar Sarana</h4>
                            <ul class="space-y-2">
                                @foreach($cat->villageFacilities as $fac)
                                    <li class="flex items-start gap-2 text-xs text-text-app">
                                        <i data-lucide="check-circle" class="w-4 h-4 text-primary flex-shrink-0 mt-0.5"></i>
                                        <div>
                                            <div class="font-semibold">{{ $fac->facility_name }}</div>
                                            @if($fac->address)
                                                <div class="text-[10px] text-gray-400 mt-0.5">{{ $fac->address }}</div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 7. KONTAK DESA & CALL TO ACTION -->
    <div class="py-20 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Kontak Desa Details -->
                <div class="lg:col-span-5 space-y-6 text-left">
                    <span class="text-xs font-bold text-primary uppercase tracking-widest">Hubungi Kami</span>
                    <h2 class="font-heading text-3xl font-extrabold text-text-app">Kantor & Kontak Resmi</h2>
                    <p class="text-gray-650 text-sm leading-relaxed">
                        Silakan hubungi perwakilan pengelola desa atau sekretariat BUMDes untuk pertanyaan umum, kemitraan UMKM, maupun kunjungan rombongan studi banding.
                    </p>

                    <div class="space-y-4 text-sm text-text-app font-semibold">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0"><i data-lucide="map-pin" class="w-4 h-4"></i></span>
                            Jl. Raya Santanamekar No. 1, Cisayong, Tasikmalaya
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0"><i data-lucide="phone" class="w-4 h-4"></i></span>
                            0812-3456-7890
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center flex-shrink-0"><i data-lucide="mail" class="w-4 h-4"></i></span>
                            pemdes@santanamekar.desa.id
                        </div>
                    </div>
                </div>

                <!-- Call to Action Banner -->
                <div class="lg:col-span-7">
                    <div class="bg-[#11241a] text-white rounded-3xl p-8 sm:p-10 shadow-sm relative overflow-hidden text-left space-y-6">
                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-green-300 via-transparent to-transparent"></div>
                        <div class="relative z-10 space-y-4">
                            <h3 class="font-heading text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                                Jelajahi Informasi Geografis & Wisata Kami
                            </h3>
                            <p class="text-gray-300 text-xs sm:text-sm leading-relaxed max-w-lg">
                                Cari tahu lokasi tepat fasilitas umum di peta digital, atau telusuri langsung berbagai destinasi air terjun indah dan area kemah di Desa Wisata Santanamekar.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-4 relative z-10 pt-2">
                            <x-ui.button variant="secondary" size="lg" onclick="window.location.href='/gis'" class="cursor-pointer">
                                Lihat Peta Interaktif <i data-lucide="map" class="w-4 h-4 ml-1"></i>
                            </x-ui.button>
                            <x-ui.button variant="outline" size="lg" class="text-green-300 hover:text-white border-green-300/30 hover:border-green-300 bg-transparent hover:bg-white/5 cursor-pointer" onclick="window.location.href='/destinasi'">
                                Jelajahi Wisata <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
