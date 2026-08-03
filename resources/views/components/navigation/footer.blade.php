<footer class="bg-[#11241a] text-gray-300 py-16 mt-16 border-t border-[#1b3427] relative divider-glow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Kolom 1: Tentang -->
            <div class="space-y-4 animate-on-scroll" data-delay="0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="flex items-center gap-1.5">
                        <img src="{{ $_settings['logo_kabupaten'] ?? asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" class="w-8 h-8 object-contain transition-transform group-hover:scale-105 duration-300" alt="Logo Pemkab Tasikmalaya">
                        <img src="{{ $_settings['logo_bsi'] ?? asset('storage/logo/BSI-Explore2026.png') }}" class="w-13 h-13 object-contain transition-transform group-hover:scale-105 duration-300" alt="Logo BSI Explore 2026">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading font-extrabold text-sm tracking-tight text-white leading-none">{{ $_settings['site_name'] ?? 'ExploreSantanaMekar' }}</span>
                        <span class="text-[8px] text-gray-400 font-bold tracking-wider uppercase leading-none mt-1">{{ $_settings['site_tagline'] ?? 'Desa Wisata SantanaMekar' }}</span>
                    </div>
                </a>
                <p class="text-sm text-gray-400 leading-relaxed">
                    {{ $_settings['site_description'] ?? ($_village?->description ? \Illuminate\Support\Str::limit($_village->description, 120) : 'Sistem Informasi Desa dan Wisata Smart Tourism Desa Santanamekar.') }}
                </p>
                @php
                    $socialLinks = [
                        'facebook'  => $_settings['social_facebook'] ?? '#',
                        'instagram' => $_settings['social_instagram'] ?? '#',
                        'twitter'   => $_settings['social_twitter'] ?? '#',
                        'youtube'   => $_settings['social_youtube'] ?? null,
                    ];
                @endphp
                <div class="flex space-x-3 pt-2">
                    {{-- Facebook --}}
                    <a href="{{ $socialLinks['facebook'] ?? '#' }}" class="social-icon w-9 h-9 rounded-xl bg-[#1a3427] hover:bg-primary flex items-center justify-center text-white transition-colors duration-300" aria-label="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"/></svg>
                    </a>
                    {{-- Instagram --}}
                    <a href="{{ $socialLinks['instagram'] ?? '#' }}" class="social-icon w-9 h-9 rounded-xl bg-[#1a3427] hover:bg-primary flex items-center justify-center text-white transition-colors duration-300" aria-label="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd"/></svg>
                    </a>
                    {{-- Twitter / X --}}
                    <a href="{{ $socialLinks['twitter'] ?? '#' }}" class="social-icon w-9 h-9 rounded-xl bg-[#1a3427] hover:bg-primary flex items-center justify-center text-white transition-colors duration-300" aria-label="Twitter / X">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    {{-- YouTube (hanya tampil jika ada URL) --}}
                    @if($socialLinks['youtube'])
                    <a href="{{ $socialLinks['youtube'] }}" class="social-icon w-9 h-9 rounded-xl bg-[#1a3427] hover:bg-primary flex items-center justify-center text-white transition-colors duration-300" aria-label="YouTube">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z" clip-rule="evenodd"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Kolom 2: Navigasi Cepat -->
            <div class="animate-on-scroll" data-delay="100">
                <h4 class="font-heading text-sm font-bold text-white uppercase tracking-wider mb-5">Navigasi Cepat</h4>
                <ul class="space-y-3.5 text-sm">
                    <li><a href="{{ route('profile-desa') }}" class="link-hover-slide inline-block hover:text-primary">Profil Desa</a></li>
                    <li><a href="{{ route('statistics.index') }}" class="link-hover-slide inline-block hover:text-primary">Statistik Desa</a></li>
                    <li><a href="{{ route('destinasi') }}" class="link-hover-slide inline-block hover:text-primary">Destinasi Wisata</a></li>
                    <li><a href="{{ route('gis') }}" class="link-hover-slide inline-block hover:text-primary">Peta GIS Interaktif</a></li>
                    <li><a href="{{ route('news') }}" class="link-hover-slide inline-block hover:text-primary">Berita &amp; Informasi</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Legalitas -->
            <div class="animate-on-scroll" data-delay="200">
                <h4 class="font-heading text-sm font-bold text-white uppercase tracking-wider mb-5">Legalitas</h4>
                <ul class="space-y-3.5 text-sm">
                    <li><a href="#" class="link-hover-slide inline-block hover:text-primary">Kebijakan Privasi</a></li>
                    <li><a href="#" class="link-hover-slide inline-block hover:text-primary">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="link-hover-slide inline-block hover:text-primary">Peta Situs</a></li>
                    <li><a href="{{ route('login') }}" class="link-hover-slide inline-block hover:text-primary">Portal Petugas</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Hubungi Kami -->
            <div class="space-y-4 text-sm text-gray-400 animate-on-scroll" data-delay="300">
                <h4 class="font-heading text-sm font-bold text-white uppercase tracking-wider mb-1">Hubungi Kami</h4>
                @php
                    $contactEmail = $_settings['contact_email'] ?? 'info@santanamekar.desa.id';
                    $contactPhone = $_settings['contact_phone'] ?? '+62 811-2345-6789';
                @endphp
                <div class="flex items-start gap-2.5 group">
                    <i data-lucide="mail" class="w-4 h-4 text-primary mt-0.5 group-hover:scale-110 transition-transform"></i>
                    <span>{{ $contactEmail }}</span>
                </div>
                <div class="flex items-start gap-2.5 group">
                    <i data-lucide="phone" class="w-4 h-4 text-primary mt-0.5 group-hover:scale-110 transition-transform"></i>
                    <span>{{ $contactPhone }}</span>
                </div>
                <div class="flex items-start gap-2.5 group">
                    <i data-lucide="map-pin" class="w-4 h-4 text-primary mt-0.5 group-hover:scale-110 transition-transform flex-shrink-0"></i>
                    <span>
                        @if($_village?->address)
                            {{ $_village->address }}, Kec. {{ $_village->district ?? 'Cisayong' }}, Kab. {{ $_village->regency ?? 'Tasikmalaya' }}, {{ $_village->province ?? 'Jawa Barat' }} {{ $_village->postal_code ?? '46153' }}
                        @else
                            {{ $_settings['contact_address'] ?? 'Jl. Raya Santanamekar No. 1, Desa Santanamekar, Kec. Cisayong, Kab. Tasikmalaya 46153' }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="border-t border-[#1b3427] mt-12 pt-6 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
            <p>{{ $_settings['footer_copyright'] ?? ('© ' . date('Y') . ' Pemerintah Desa ' . ($_village?->village_name ?? 'Santanamekar') . '. Hak Cipta Dilindungi.') }}</p>
            <p class="mt-2 md:mt-0">Dikembangkan dengan dedikasi untuk Santanamekar Smart Tourism</p>
        </div>
    </div>
</footer>

