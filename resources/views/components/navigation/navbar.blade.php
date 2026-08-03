<nav x-data="{ open: false, isScrolled: false }" 
     @scroll.window="isScrolled = (window.pageYOffset > 50)"
     :class="isScrolled ? 'bg-white/98 shadow-[0_1px_12px_rgba(0,0,0,0.06)] border-b border-gray-100/80 py-3.5' : 'bg-white/90 backdrop-blur-md py-5 border-b border-transparent'"
     class="fixed top-0 left-0 right-0 z-40 transition-all duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-10">
            <div class="flex-shrink-0 flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="flex items-center gap-1.5">
                        <img src="{{ $_settings['logo_kabupaten'] ?? asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" class="w-8 h-8 object-contain transition-transform group-hover:scale-105 duration-300" alt="Logo Pemkab Tasikmalaya">
                        <img src="{{ $_settings['logo_bsi'] ?? asset('storage/logo/BSI-Explore2026.png') }}" class="w-13 h-13 object-contain transition-transform group-hover:scale-105 duration-300" alt="Logo BSI Explore 2026">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading font-extrabold text-sm tracking-tight text-text-app group-hover:text-primary transition-colors duration-300 leading-none">{{ $_settings['site_name'] ?? 'ExploreSantanaMekar' }}</span>
                        <span class="text-[8px] text-gray-400 font-bold tracking-wider uppercase leading-none mt-1">{{ $_settings['site_tagline'] ?? 'Desa Wisata SantanaMekar' }}</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center space-x-0.5">
                @php
                    $links = [
                        'Beranda'           => route('home'),
                        'Profil Desa'       => route('profile-desa'),
                        'Statistik'         => route('statistics.index'),
                        'Destinasi Wisata'  => route('destinasi'),
                        'Peta Interaktif'   => route('gis'),
                        'Berita'            => route('news'),
                        'Galeri'            => route('gallery'),
                    ];
                @endphp
                @foreach($links as $label => $url)
                    <a href="{{ $url }}"
                       class="px-3 py-2 text-sm font-semibold rounded-lg transition-all duration-300
                              {{ request()->url() === $url 
                                 ? 'text-primary navbar-link-active' 
                                 : 'text-text-app hover:text-primary hover:bg-gray-50/80' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Right Buttons -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-interactive inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-xl shadow-xs transition cursor-pointer">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-interactive inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-text-app hover:bg-black rounded-xl shadow-xs transition cursor-pointer">
                        <i data-lucide="log-in" class="w-5 h-5 mr-2"></i> Login
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button @click="open = !open" type="button" class="text-gray-500 hover:text-text-app focus:outline-none transition p-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <i x-show="!open" data-lucide="menu" class="w-6 h-6"></i>
                    <i x-show="open" data-lucide="x" class="w-6 h-6" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
         class="md:hidden bg-white/98 backdrop-blur-md border-b border-gray-100 shadow-lg"
         style="display: none;"
    >
        <div class="px-3 pt-3 pb-4 space-y-1">
            @foreach($links ?? [] as $label => $url)
                <a href="{{ $url }}" class="block px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-300
                    {{ request()->url() === $url 
                       ? 'text-primary navbar-link-active' 
                       : 'text-text-app hover:bg-gray-50 hover:text-primary hover:translate-x-1' }}">
                    {{ $label }}
                </a>
            @endforeach
            <div class="border-t border-gray-100 pt-4 px-3 flex flex-col gap-2 mt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-interactive w-full text-center px-4 py-2.5 text-sm font-semibold text-white bg-primary rounded-xl transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-interactive w-full text-center px-4 py-2.5 text-sm font-semibold text-white bg-text-app rounded-xl transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Spacer to prevent content overlapping (since navbar is fixed) -->
<div class="h-20"></div>
