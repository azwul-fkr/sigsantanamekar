<x-layouts.public>
    <x-slot:title>Riwayat Kunjungan - ExploreSantanaMekar</x-slot:title>

    <!-- 1. HERO BANNER -->
    <div class="relative bg-gradient-to-b from-[#11241a] to-emerald-950 text-white py-16 overflow-hidden">
        <div class="absolute inset-0 opacity-15">
            <img src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=1600" alt="History Banner" class="w-full h-full object-cover">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="animate-on-scroll inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-green-300 border border-white/10 backdrop-blur-xs uppercase tracking-wider" data-delay="0">
                Pencarian Tiket & Registrasi
            </span>
            <h1 class="animate-on-scroll font-heading text-4xl sm:text-5xl font-extrabold text-white tracking-tight" data-delay="100">
                Riwayat Kunjungan Anda
            </h1>
            <p class="animate-on-scroll text-gray-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed" data-delay="200">
                Lupa menyimpan QR Code atau Nomor Registrasi? Temukan riwayat kunjungan wisata Anda cukup dengan memasukkan nama lengkap terdaftar.
            </p>
        </div>
    </div>

    <!-- 2. SEARCH CONTAINER -->
    <div class="py-12 bg-background-app min-h-[60vh]" x-data="{ 
        activeQr: null,
        activeRegNo: null,
        activeName: null,
        activeDest: null,
        activeDate: null,
        openModal(qrUrl, regNo, name, dest, date) {
            this.activeQr = qrUrl;
            this.activeRegNo = regNo;
            this.activeName = name;
            this.activeDest = dest;
            this.activeDate = date;
        },
        closeModal() {
            this.activeQr = null;
        },
        downloadQR(url, regNo) {
            fetch(url)
                .then(response => response.blob())
                .then(blob => {
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = 'QR_' + regNo + '.png';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                })
                .catch(() => {
                    window.open(url, '_blank');
                });
        }
    }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Search Form Card -->
            <div class="bg-white rounded-3xl border border-gray-150 p-6 sm:p-8 shadow-3xs space-y-6">
                <form method="GET" action="{{ route('visitor.history') }}" class="space-y-4">
                    <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap Pengunjung</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1">
                            <i data-lucide="user" class="absolute left-3 top-3.5 w-4 h-4 text-gray-400"></i>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ $searchName }}" 
                                   placeholder="Masukkan nama lengkap sesuai pendaftaran..." 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold placeholder-gray-400"
                                   autocomplete="off" />
                        </div>
                        <button type="submit" class="btn-interactive px-6 py-3 bg-primary hover:bg-primary-hover text-white font-bold text-sm rounded-xl shadow-xs transition cursor-pointer flex items-center justify-center gap-1.5 shrink-0">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            Cari Registrasi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search Results Section -->
            @if(!empty($searchName))
                @if($registrations->isEmpty())
                    <!-- Empty State -->
                    <div class="bg-white rounded-3xl border border-gray-150 p-12 text-center space-y-4 max-w-lg mx-auto shadow-3xs">
                        <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-500 mx-auto border border-amber-100">
                            <i data-lucide="info" class="w-8 h-8 text-amber-500"></i>
                        </div>
                        <h3 class="font-heading text-lg font-bold text-text-app">Data Registrasi Tidak Ditemukan</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Data registrasi untuk nama "<span class="font-bold text-text-app">{{ $searchName }}</span>" tidak ditemukan. Pastikan nama yang dimasukkan sesuai dengan data saat melakukan pendaftaran.
                        </p>
                        <a href="{{ route('visitor.history') }}" class="btn-interactive inline-flex items-center gap-2 px-4.5 py-2 text-xs font-bold text-text-app bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer">
                            Reset Pencarian
                        </a>
                    </div>
                @else
                    <!-- Results List -->
                    <div class="space-y-4">
                        <h2 class="font-heading text-lg font-bold text-text-app px-1">Ditemukan {{ $registrations->count() }} Data Registrasi</h2>
                        
                        <div class="grid grid-cols-1 gap-4">
                            @foreach($registrations as $reg)
                                @php
                                    $qrUrl = (!empty($reg->qr_code)) 
                                        ? asset('storage/' . $reg->qr_code) 
                                        : 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode(url('/officer/registrations/' . $reg->id));

                                    // Mapping status badges
                                    $statusColors = [
                                        'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-250',
                                        'approved' => 'bg-green-50 text-green-700 border-green-250',
                                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-250',
                                        'expired' => 'bg-gray-100 text-gray-700 border-gray-200'
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Menunggu Validasi',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Dibatalkan',
                                        'expired' => 'Kedaluwarsa'
                                    ];
                                    $statusVal = $reg->status->value ?? 'pending';

                                    // Check-in status
                                    $checkinLabel = ($statusVal === 'approved') ? 'Sudah Check-in' : 'Belum Check-in';
                                    $checkinClass = ($statusVal === 'approved') ? 'bg-emerald-50 text-emerald-700 border-emerald-250' : 'bg-amber-50 text-amber-700 border-amber-250';
                                @endphp

                                <div class="bg-white rounded-3xl border border-gray-150 p-6 shadow-3xs flex flex-col md:flex-row md:items-center justify-between gap-6 hover:border-primary/20 transition-all">
                                    <div class="space-y-3 flex-grow">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 text-[10px] font-bold border rounded-lg {{ $statusColors[$statusVal] ?? 'bg-gray-100 text-gray-700' }}">
                                                Registrasi: {{ $statusLabels[$statusVal] ?? $statusVal }}
                                            </span>
                                            <span class="px-2 py-0.5 text-[10px] font-bold border rounded-lg {{ $checkinClass }}">
                                                Check-in: {{ $checkinLabel }}
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1.5 text-xs text-gray-500">
                                            <div>
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Nama Pengunjung</p>
                                                <p class="font-bold text-text-app text-sm mt-0.5">{{ $reg->visitor_name }}</p>
                                            </div>
                                            <div>
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Nomor Registrasi</p>
                                                <p class="font-mono font-bold text-primary text-sm mt-0.5">{{ $reg->registration_no }}</p>
                                            </div>
                                            <div class="mt-2">
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Destinasi Wisata</p>
                                                <p class="font-semibold text-text-app mt-0.5">{{ $reg->tourismDestination->destination_name ?? '-' }}</p>
                                            </div>
                                            <div class="mt-2">
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Tanggal Kunjungan</p>
                                                <p class="font-semibold text-text-app mt-0.5">{{ $reg->visit_date ? $reg->visit_date->format('d F Y') : '-' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex sm:flex-row md:flex-col gap-2 md:w-44 shrink-0">
                                        <button x-on:click="openModal('{{ $qrUrl }}', '{{ $reg->registration_no }}', '{{ $reg->visitor_name }}', '{{ $reg->tourismDestination->destination_name ?? '-' }}', '{{ $reg->visit_date ? $reg->visit_date->format('d F Y') : '-' }}')" 
                                                class="flex-1 py-2 px-4 bg-white border border-gray-250 hover:bg-gray-50 text-text-app font-bold text-xs rounded-xl shadow-3xs transition cursor-pointer flex items-center justify-center gap-1.5">
                                            <i data-lucide="qr-code" class="w-4 h-4"></i>
                                            Lihat QR Code
                                        </button>
                                        <button x-on:click="downloadQR('{{ $qrUrl }}', '{{ $reg->registration_no }}')" 
                                                class="flex-1 py-2 px-4 bg-primary hover:bg-primary-hover text-white font-bold text-xs rounded-xl shadow-3xs transition cursor-pointer flex items-center justify-center gap-1.5">
                                            <i data-lucide="download" class="w-4 h-4"></i>
                                            Unduh QR
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

        </div>

        <!-- QR Overlay Modal -->
        <div x-show="activeQr" 
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             x-on:keydown.escape.window="closeModal()">
            
            <div class="relative bg-white rounded-3xl border border-gray-150 p-6 sm:p-8 max-w-md w-full shadow-2xl text-center space-y-5"
                 x-on:click.away="closeModal()">
                <!-- Close Button -->
                <button x-on:click="closeModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <div class="space-y-1">
                    <h3 class="font-heading font-extrabold text-lg text-text-app">QR Code Kunjungan</h3>
                    <p class="text-xs text-gray-500" x-text="activeDest"></p>
                </div>

                <!-- QR Frame -->
                <div class="py-4 bg-gray-50 rounded-2xl flex flex-col items-center justify-center border border-gray-150">
                    <img :src="activeQr" alt="QR Verification" class="w-44 h-44 object-contain border-4 border-white rounded-xl shadow-3xs" />
                    <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mt-2.5" x-text="activeRegNo"></span>
                </div>

                <!-- Small Visitor Details -->
                <div class="bg-gray-50 border border-gray-150 rounded-xl p-3 text-left text-xs space-y-1 text-gray-600">
                    <div class="flex justify-between"><span class="font-medium">Nama:</span><span class="font-bold text-text-app" x-text="activeName"></span></div>
                    <div class="flex justify-between"><span class="font-medium">Tanggal:</span><span class="font-bold text-text-app" x-text="activeDate"></span></div>
                </div>

                <!-- Download Action -->
                <button x-on:click="downloadQR(activeQr, activeRegNo)" class="btn-interactive w-full inline-flex items-center justify-center gap-2 py-3 px-5 text-sm font-bold text-white bg-primary hover:bg-primary-hover rounded-xl shadow-xs transition cursor-pointer">
                    <i data-lucide="download" class="w-4 h-4"></i> Unduh QR Code
                </button>
            </div>
        </div>

    </div>
</x-layouts.public>
