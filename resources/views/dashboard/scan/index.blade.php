<x-layouts.dashboard>
    <x-slot:title>Scan QR Code - ExploreSantanaMekar</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Operational Portal — Validasi Pengunjung</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Scan QR Code Wisatawan</h1>
            </div>
            <a href="{{ route('officer.validation') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-gray-500 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition shadow-3xs cursor-pointer">
                <span class="material-symbols-rounded text-base">list_alt</span>
                Validasi Manual
            </a>
        </div>
    </x-slot:header>

    {{-- Load html5-qrcode from CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js" defer></script>

    <div x-data="qrScanner()" x-init="init()" class="space-y-6 max-w-2xl mx-auto">

        @if(($qrSettings['qr_external_scanner_enabled'] ?? '1') === '1')
        {{-- Mode Selector --}}
        <div class="bg-white rounded-2xl border border-gray-150 p-2 flex gap-2 shadow-3xs">
            <button @click="setMode('camera')" 
                    class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                    :class="scanMode === 'camera' ? 'bg-primary text-white shadow-xs' : 'bg-transparent text-gray-600 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-base">videocam</span>
                Mode Kamera (HP / Webcam)
            </button>
            <button @click="setMode('external')" 
                    class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                    :class="scanMode === 'external' ? 'bg-primary text-white shadow-xs' : 'bg-transparent text-gray-600 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-base">barcode_reader</span>
                Mode Scanner Eksternal (USB/Bluetooth)
            </button>
        </div>
        @endif

        {{-- Scanner Card --}}
        <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden">
            
            {{-- Status Header --}}
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                         :class="state === 'scanning' ? 'bg-green-100' : (scanMode === 'external' ? 'bg-blue-50' : 'bg-gray-100')">
                        <span class="material-symbols-rounded text-lg"
                              :class="state === 'scanning' ? 'text-primary' : (scanMode === 'external' ? 'text-blue-600' : 'text-gray-400')"
                              x-text="scanMode === 'external' ? 'barcode_reader' : 'qr_code_scanner'"></span>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-text-app" x-text="statusLabel"></p>
                        <p class="text-[10px] text-gray-400 font-medium mt-0.5" x-text="statusSubLabel"></p>
                    </div>
                </div>
                {{-- Badges --}}
                <div class="flex items-center gap-2">
                    <div x-show="scanMode === 'camera' && state === 'scanning'" class="flex items-center gap-1.5 px-2.5 py-1 bg-green-50 rounded-lg border border-green-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-[10px] font-bold text-green-700 uppercase tracking-wider">LIVE</span>
                    </div>
                    <div x-show="scanMode === 'external'" class="flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 rounded-lg border border-blue-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                        <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider">HID KEYBOARD READY</span>
                    </div>
                </div>
            </div>

            {{-- 1. CAMERA MODE AREA --}}
            <div x-show="scanMode === 'camera'" class="relative bg-gray-950">
                {{-- Scanner Container --}}
                <div id="qr-reader" class="w-full" style="min-height: 320px;"></div>

              {{-- Scanner Overlay (guide frame with smooth continuous laser scanning animation) --}}
            <style>
                @keyframes qrLaserScan {
                    0% { top: 8px; opacity: 0.7; }
                    50% { top: calc(100% - 10px); opacity: 1; }
                    100% { top: 8px; opacity: 0.7; }
                }
                .qr-laser-line {
                    position: absolute;
                    left: 8px;
                    right: 8px;
                    height: 2.5px;
                    background: linear-gradient(90deg, rgba(76,175,80,0.1) 0%, #4CAF50 50%, rgba(76,175,80,0.1) 100%);
                    box-shadow: 0 0 12px #4CAF50, 0 0 4px #81C784;
                    animation: qrLaserScan 2.4s ease-in-out infinite;
                    border-radius: 2px;
                }
            </style>
            <div x-show="state === 'scanning'" class="absolute inset-0 pointer-events-none flex items-center justify-center">
                <div class="relative w-56 h-56 border-2 border-white/20 rounded-2xl overflow-hidden shadow-2xl">
                    <span class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-emerald-400 rounded-tl-lg z-10"></span>
                    <span class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-emerald-400 rounded-tr-lg z-10"></span>
                    <span class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-emerald-400 rounded-bl-lg z-10"></span>
                    <span class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-emerald-400 rounded-br-lg z-10"></span>
                    <div class="qr-laser-line z-10"></div>
                </div>
            </div>

            {{-- Idle / Error State with Retry Button --}}
            <div x-show="state === 'idle' || state === 'error'"
                 class="absolute inset-0 bg-gray-950 flex flex-col items-center justify-center text-center p-8 space-y-4 min-h-[320px]">
                    <span class="material-symbols-rounded text-5xl" 
                          :class="state === 'error' ? 'text-rose-400' : 'text-gray-400'"
                          x-text="state === 'error' ? 'videocam_off' : 'qr_code_scanner'">
                    </span>
                <div class="space-y-1">
                    <p class="font-heading font-extrabold text-sm text-white" x-text="state === 'error' ? 'Izin Kamera Bermasalah' : 'Kamera Belum Aktif'"></p>
                    <p class="text-[11px] text-gray-400 leading-relaxed max-w-xs" x-text="errorMessage || 'Klik Mulai Scan Kamera untuk memindai QR Code pengunjung.'"></p>
                </div>
                <template x-if="state === 'error'">
                    <button @click="startScanner()" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <span class="material-symbols-rounded text-sm">refresh</span> Coba Lagi
                    </button>
                </template>
            </div>

            {{-- Success Overlay --}}
            <div x-show="state === 'success'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute inset-0 bg-emerald-900/95 flex flex-col items-center justify-center text-center p-8 space-y-4 min-h-[320px]">
                <div class="w-20 h-20 rounded-3xl bg-emerald-700/60 flex items-center justify-center shadow-lg">
                    <span class="material-symbols-rounded text-5xl text-white">check_circle</span>
                </div>
                <div class="space-y-1">
                    <p class="font-heading font-extrabold text-sm text-white">QR Berhasil Dibaca!</p>
                    <p class="text-[11px] text-emerald-200 leading-relaxed">Mengarahkan ke Validation Engine...</p>
                </div>
            </div>

            {{-- Loading State --}}
            <div x-show="state === 'loading'"
                 class="absolute inset-0 bg-gray-950/80 flex flex-col items-center justify-center space-y-3">
                <div class="w-10 h-10 rounded-full border-4 border-white/20 border-t-primary animate-spin"></div>
                <p class="text-xs text-white/70 font-semibold">Menyiapkan kamera...</p>
            </div>
        </div>

        {{-- 2. HARDWARE / EXTERNAL SCANNER AREA --}}
        <div x-show="scanMode === 'external'" class="p-8 bg-gray-50 flex flex-col items-center justify-center text-center space-y-5 min-h-[320px]">
            <div class="w-20 h-20 rounded-3xl bg-blue-100 text-blue-600 flex items-center justify-center shadow-3xs">
                <span class="material-symbols-rounded text-5xl">barcode_reader</span>
            </div>
            <div class="space-y-2 max-w-sm">
                <h3 class="font-heading font-extrabold text-sm text-text-app">Mode Hardware Scanner Eksternal</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Arahkan perangkat scanner USB / Bluetooth / HID Keyboard ke QR Code pengunjung. Sistem akan membaca data secara otomatis tanpa memerlukan kamera.
                </p>
            </div>
            <div class="w-full max-w-sm bg-white p-3 border border-gray-200 rounded-2xl shadow-3xs text-left">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-1">Buffer Input Scanner</label>
                <input type="text" 
                       x-model="externalInputBuffer"
                       @keydown.enter.prevent="processExternalScan()"
                       placeholder="Tekan atau scan barcode di sini..."
                       class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                       x-ref="externalInput" autofocus />
            </div>
        </div>

        {{-- Camera Controls --}}
        <div x-show="scanMode === 'camera'" class="p-5 space-y-4">
            {{-- Camera Selector & Switch Camera Button --}}
            <div class="flex items-center gap-3">
                <div class="flex-1 space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pilih Kamera Perangkat</label>
                    <select x-model="selectedCamera" @change="switchCamera()"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                        <template x-for="cam in cameras" :key="cam.id">
                            <option :value="cam.id" x-text="cam.label || ('Kamera (' + cam.id.substring(0,8) + '...)')"></option>
                        </template>
                    </select>
                </div>

                {{-- Switch Camera Button --}}
                <div class="pt-4" x-show="cameras.length > 1">
                    <button type="button" @click="toggleCameraFacing()" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5 cursor-pointer" title="Ganti Kamera">
                        <span class="material-symbols-rounded text-base">flip_camera_ios</span> Switch Camera
                    </button>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button x-show="state !== 'scanning' && state !== 'loading'"
                        @click="startScanner()"
                        :disabled="state === 'success'"
                        class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-5 text-sm font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-2xl shadow-3xs transition disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                    <span class="material-symbols-rounded text-base">play_circle</span>
                    Mulai Scan Kamera
                </button>
                <button x-show="state === 'scanning'"
                        @click="stopScanner()"
                        class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-5 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-2xl transition cursor-pointer">
                    <span class="material-symbols-rounded text-base">stop_circle</span>
                    Hentikan Kamera
                </button>
            </div>
        </div>
    </div>

    {{-- Manual Search Fallback Card --}}
    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs p-5 space-y-3">
        <div class="flex items-center gap-2">
            <span class="material-symbols-rounded text-base text-gray-400">search</span>
            <h3 class="font-heading font-bold text-xs text-text-app">Pencarian Manual Nomor Registrasi</h3>
        </div>
        <p class="text-[11px] text-gray-500 leading-relaxed">
            Masukkan Nomor Registrasi atau Kode Tiket pengunjung secara manual untuk verifikasi data.
        </p>
        <form method="GET" action="{{ route('officer.validation.scan', ':key') }}"
              x-ref="manualForm"
              @submit.prevent="handleManualSearch($refs.manualInput.value)"
              class="flex gap-2">
            <div class="relative flex-1">
                <span class="material-symbols-rounded absolute left-3 top-2.5 text-gray-400 text-[18px]">badge</span>
                <input type="text" x-ref="manualInput"
                       placeholder="Contoh: REG-20260730-ABC123"
                       class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold uppercase placeholder-gray-400"
                       autocomplete="off" />
            </div>
            <button type="submit"
                    class="px-4 py-2 bg-[#2E7D32] hover:bg-green-700 text-white font-bold text-xs rounded-xl shadow-3xs transition cursor-pointer inline-flex items-center gap-1.5">
                <span class="material-symbols-rounded text-sm">search</span>
                Cari
            </button>
        </form>
    </div>

</div>

<script>
    function qrScanner() {
        return {
            scanMode: 'camera', // camera | external
            state: 'idle', // idle | loading | scanning | success | error
            html5QrCode: null,
            cameras: [],
            selectedCamera: null,
            errorMessage: null,
            externalInputBuffer: '',
            scanDelay: {{ $qrSettings['qr_scan_delay'] ?? 800 }},

            get statusLabel() {
                if (this.scanMode === 'external') return 'Siap Membaca Scanner Eksternal';
                const labels = {
                    idle: 'Siap Memindai',
                    loading: 'Menyiapkan Kamera...',
                    scanning: 'Kamera Aktif',
                    success: 'QR Berhasil Dibaca',
                    error: 'Izin Kamera Bermasalah',
                };
                return labels[this.state] || 'Siap Memindai';
            },
            get statusSubLabel() {
                if (this.scanMode === 'external') return 'Gunakan barcode scanner USB/Bluetooth untuk memindai.';
                const subs = {
                    idle: 'Klik "Mulai Scan Kamera" untuk memindai.',
                    loading: 'Mohon tunggu...',
                    scanning: 'Arahkan kamera ke QR Code pengunjung.',
                    success: 'Mengarahkan ke Validation Engine...',
                    error: 'Periksa izin kamera atau gunakan tombol Coba Lagi.',
                };
                return subs[this.state] || '';
            },

            isMobileDevice() {
                return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
                    || (window.innerWidth <= 768 && 'ontouchstart' in window);
            },

            async init() {
                await this.refreshCameras();

                // Auto-start scanner if auto_scan setting enabled
                @if(($qrSettings['qr_auto_scan'] ?? '1') === '1')
                    this.startScanner();
                @endif
            },

            async refreshCameras() {
                try {
                    const devices = await Html5Qrcode.getCameras();
                    this.cameras = devices || [];

                    if (this.cameras.length > 0 && !this.selectedCamera) {
                        const isMobile = this.isMobileDevice();
                        
                        // Mobile -> prioritize rear/environment camera. Desktop -> prioritize primary/internal webcam.
                        const preferred = this.cameras.find(d => {
                            const label = (d.label || '').toLowerCase();
                            if (isMobile) {
                                return label.includes('back') || label.includes('belakang') || label.includes('rear') || label.includes('environment');
                            } else {
                                return label.includes('front') || label.includes('depan') || label.includes('integrated') || label.includes('webcam');
                            }
                        });

                        this.selectedCamera = preferred ? preferred.id : this.cameras[0].id;
                    }
                } catch (e) {
                    // Suppress error until explicitly requested by startScanner
                }
            },

            setMode(mode) {
                this.scanMode = mode;
                if (mode === 'external') {
                    this.stopScanner();
                    this.$nextTick(() => {
                        if (this.$refs.externalInput) this.$refs.externalInput.focus();
                    });
                }
            },

            async startScanner() {
                if (this.scanMode !== 'camera') return;
                this.state = 'loading';
                this.errorMessage = null;

                await this.$nextTick();

                try {
                    if (this.html5QrCode) {
                        await this.html5QrCode.stop().catch(() => {});
                    }
                    this.html5QrCode = new Html5Qrcode('qr-reader');

                    // If no camera pre-selected, query device list first
                    if (!this.selectedCamera || this.cameras.length === 0) {
                        await this.refreshCameras();
                    }

                    const isMobile = this.isMobileDevice();
                    const cameraConfig = this.selectedCamera
                        ? { deviceId: { exact: this.selectedCamera } }
                        : { facingMode: isMobile ? 'environment' : 'user' };

                    await this.html5QrCode.start(
                        cameraConfig,
                        { fps: 15, qrbox: { width: 230, height: 230 } },
                        (decodedText) => this.onScanSuccess(decodedText),
                        (err) => { /* suppress continuous frame noise */ }
                    );

                    // Re-query cameras after permission granted to obtain friendly labels
                    await this.refreshCameras();
                    this.state = 'scanning';
                } catch (err) {
                    this.state = 'error';
                    const errStr = err.toString();
                    if (errStr.includes('Permission denied') || errStr.includes('NotAllowedError')) {
                        this.errorMessage = 'Akses kamera ditolak oleh peramban. Silakan berikan izin kamera pada browser Anda.';
                    } else if (errStr.includes('NotFoundError')) {
                        this.errorMessage = 'Kamera tidak ditemukan pada perangkat ini.';
                    } else {
                        this.errorMessage = 'Gagal mengaktifkan kamera. Silakan periksa perizinan perangkat atau gunakan mode scanner eksternal.';
                    }
                }
            },

            async stopScanner() {
                if (this.html5QrCode) {
                    try {
                        await this.html5QrCode.stop();
                    } catch (e) {}
                    this.html5QrCode = null;
                }
                if (this.state !== 'success') {
                    this.state = 'idle';
                }
            },

            async switchCamera() {
                if (this.state === 'scanning' || this.state === 'loading') {
                    await this.stopScanner();
                    await this.startScanner();
                }
            },

            async toggleCameraFacing() {
                if (this.cameras.length > 1) {
                    const currentIndex = this.cameras.findIndex(c => c.id === this.selectedCamera);
                    const nextIndex = (currentIndex + 1) % this.cameras.length;
                    this.selectedCamera = this.cameras[nextIndex].id;
                    await this.switchCamera();
                }
            },

            onScanSuccess(decodedText) {
                if (this.state === 'success') return; // Prevent duplicate scan processing
                this.state = 'success';
                this.stopScanner();

                let key = decodedText.trim();
                try {
                    const url = new URL(decodedText);
                    const parts = url.pathname.split('/').filter(Boolean);
                    key = parts[parts.length - 1];
                } catch (e) {}

                setTimeout(() => {
                    window.location.href = '{{ url("/officer/validation/scan") }}/' + encodeURIComponent(key);
                }, this.scanDelay);
            },

            processExternalScan() {
                if (!this.externalInputBuffer || !this.externalInputBuffer.trim()) return;
                const key = this.externalInputBuffer.trim();
                this.onScanSuccess(key);
            },

            handleManualSearch(value) {
                if (!value || !value.trim()) return;
                window.location.href = '{{ url("/officer/validation/scan") }}/' + encodeURIComponent(value.trim().toUpperCase());
            },
        };
    }
</script>
</x-layouts.dashboard>
