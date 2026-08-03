<x-layouts.public>
    <x-slot:title>Galeri Keindahan Desa - ExploreSantanaMekar</x-slot:title>

    <div x-data="galleryLightbox()" class="py-16 bg-background-app min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Hero Title -->
            <div class="text-left mb-10 animate-on-scroll">
                <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-text-app">Galeri Desa Wisata</h1>
                <p class="text-sm text-gray-500 mt-2 max-w-2xl leading-relaxed">
                    Dokumentasi visual keindahan alam, kekayaan tradisi budaya, dan ragam aktivitas seru di Desa Santanamekar.
                </p>
            </div>

            <!-- Categories Horizontal Filter Scroll -->
            <div class="flex flex-wrap items-center gap-2 mb-8 animate-on-scroll">
                <a href="{{ route('gallery') }}" 
                   class="px-4 py-2 text-xs font-bold rounded-full transition-all border {{ !$selectedCategory ? 'bg-primary text-white border-primary shadow-xs' : 'bg-white text-gray-500 border-gray-150 hover:bg-gray-50' }}">
                    Semua Foto
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('gallery', ['category' => $cat]) }}" 
                       class="px-4 py-2 text-xs font-bold rounded-full transition-all border {{ $selectedCategory === $cat ? 'bg-primary text-white border-primary shadow-xs' : 'bg-white text-gray-500 border-gray-150 hover:bg-gray-50' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Photos Grid -->
            @if($galleries->isEmpty())
                <div class="bg-white rounded-3xl border border-gray-150 shadow-2xs p-12 text-center text-gray-500">
                    <i data-lucide="image" class="w-12 h-12 mx-auto mb-4 text-gray-300"></i>
                    <h3 class="font-heading font-extrabold text-lg text-text-app mb-1">Galeri Masih Kosong</h3>
                    <p class="text-xs text-gray-400">Tidak ada dokumentasi foto untuk kategori ini.</p>
                </div>
            @else
                <!-- Masonry-like Grid Layout -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($galleries as $item)
                        @php
                            $imageUrl = $item->image_path;
                            $formattedDate = $item->published_at ? $item->published_at->format('d F Y') : $item->created_at->format('d F Y');
                        @endphp
                        <div x-on:click="openModal('{{ $imageUrl }}', '{{ addslashes($item->title) }}', '{{ addslashes($item->description) }}', '{{ addslashes($item->location) }}', '{{ $formattedDate }}')"
                             class="bg-white rounded-3xl border border-gray-150 shadow-2xs overflow-hidden flex flex-col justify-between group cursor-pointer card-hover">
                            <div>
                                <!-- Image Wrapper -->
                                <div class="relative overflow-hidden bg-gray-100 aspect-4/3">
                                    <img src="{{ $imageUrl }}" 
                                         alt="{{ $item->title }}" 
                                         class="w-full h-full object-cover img-zoom" 
                                         loading="lazy">
                                    
                                    <!-- Hover Overlay -->
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md border border-white/25 flex items-center justify-center text-white transform scale-90 group-hover:scale-100 transition-transform duration-300">
                                            <i data-lucide="zoom-in" class="w-5 h-5"></i>
                                        </div>
                                    </div>

                                    <!-- Category Badge -->
                                    <span class="absolute top-4 left-4 px-2 py-0.5 text-[8px] font-bold text-white bg-black/60 backdrop-blur-xs rounded-md uppercase tracking-wider">
                                        {{ $item->category }}
                                    </span>
                                </div>

                                <!-- Body details -->
                                <div class="p-5 text-left space-y-2">
                                    <h3 class="font-heading font-extrabold text-sm text-text-app line-clamp-1 group-hover:text-primary transition">
                                        {{ $item->title }}
                                    </h3>
                                    
                                    <!-- Meta location & Date -->
                                    <div class="flex items-center justify-between text-[10px] text-gray-400 font-semibold uppercase tracking-wider">
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-primary"></i> 
                                            {{ $item->location ?? 'Desa Santanamekar' }}
                                        </span>
                                        <span>
                                            {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pt-10">
                    <x-ui.pagination :paginator="$galleries" />
                </div>
            @endif

        </div>

        <!-- Premium Alpine.js Lightbox Modal -->
        <div x-show="isOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/90 backdrop-blur-md"
             x-cloak>
            
            <!-- Close Area -->
            <div x-on:click="closeModal()" class="absolute inset-0 cursor-zoom-out"></div>

            <!-- Content Card -->
            <div x-show="isOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative max-w-5xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl flex flex-col md:flex-row max-h-[85vh] md:max-h-[75vh]">
                
                <!-- Close Button -->
                <button x-on:click="closeModal()" 
                        class="absolute top-4 right-4 z-50 p-2 text-gray-500 hover:text-text-app bg-white/80 hover:bg-white backdrop-blur-xs rounded-full shadow-xs transition cursor-pointer focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <!-- Left Column: Image -->
                <div class="w-full md:w-2/3 bg-gray-950 flex items-center justify-center overflow-hidden h-[40vh] md:h-auto">
                    <img :src="modalImage" 
                         :alt="modalTitle" 
                         class="w-full h-full object-contain max-h-full">
                </div>

                <!-- Right Column: Details Info -->
                <div class="w-full md:w-1/3 p-6 sm:p-8 flex flex-col justify-between text-left overflow-y-auto bg-white border-l border-gray-100">
                    <div class="space-y-4">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 text-[9px] font-bold text-primary bg-primary/10 border border-primary/20 rounded-md uppercase tracking-wider">
                            Dokumentasi Wisata
                        </span>
                        
                        <h2 class="font-heading font-extrabold text-lg sm:text-xl text-text-app leading-tight" x-text="modalTitle"></h2>
                        
                        <p class="text-xs text-gray-500 leading-relaxed" x-text="modalDescription || 'Tidak ada deskripsi tambahan.'"></p>
                    </div>

                    <div class="pt-6 border-t border-gray-100 space-y-3">
                        <div class="flex items-center justify-between text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <span>Lokasi</span>
                            <span class="text-text-app font-bold" x-text="modalLocation"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <span>Tanggal</span>
                            <span class="text-text-app font-bold" x-text="modalDate"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Lightbox Script -->
    <script>
        function galleryLightbox() {
            return {
                isOpen: false,
                modalImage: '',
                modalTitle: '',
                modalDescription: '',
                modalLocation: '',
                modalDate: '',

                openModal(img, title, desc, loc, date) {
                    this.modalImage = img;
                    this.modalTitle = title;
                    this.modalDescription = desc;
                    this.modalLocation = loc;
                    this.modalDate = date;
                    this.isOpen = true;
                    
                    // Trigger Lucide Icons load inside Modal
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                    });
                },

                closeModal() {
                    this.isOpen = false;
                }
            };
        }
    </script>
</x-layouts.public>
