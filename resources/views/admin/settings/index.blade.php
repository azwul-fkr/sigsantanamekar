<x-layouts.dashboard>
    <x-slot:title>Pengaturan Sistem - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Konfigurasi Aplikasi & Portal Internal</p>
            <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Pengaturan Sistem</h1>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs p-6" 
         x-data="{ 
            activeTab: new URLSearchParams(window.location.search).get('tab') || 'umum', 
            logoPreview: null,
            logoKabPreview: null,
            logoBsiPreview: null,
            faviconPreview: null,
            openConfirmModal: false,
            confirmTitle: '',
            confirmMessage: '',
            submitForm() {
                this.$refs.settingsForm.submit();
            }
         }">
        
        {{-- Navigation Submenus (13 Categories) --}}
        <div class="flex gap-1.5 border-b border-gray-200 pb-3 mb-6 overflow-x-auto text-xs">
            <button type="button" @click="activeTab = 'umum'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'umum' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">home</span> Umum
            </button>
            <button type="button" @click="activeTab = 'branding'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'branding' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">palette</span> Branding
            </button>
            <button type="button" @click="activeTab = 'registrasi'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'registrasi' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">how_to_reg</span> Registrasi
            </button>
            <button type="button" @click="activeTab = 'qr-scanner'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'qr-scanner' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">qr_code_scanner</span> QR Scanner
            </button>
            <button type="button" @click="activeTab = 'email'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'email' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">mail</span> Email
            </button>
            <button type="button" @click="activeTab = 'google-maps'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'google-maps' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">map</span> Google Maps
            </button>
            <button type="button" @click="activeTab = 'storage'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'storage' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">hard_drive</span> Storage
            </button>
            <button type="button" @click="activeTab = 'backup'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'backup' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">cloud_download</span> Backup
            </button>
            <button type="button" @click="activeTab = 'maintenance-mode'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'maintenance-mode' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">build</span> Maintenance Mode
            </button>
            <button type="button" @click="activeTab = 'seo'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'seo' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">search</span> SEO
            </button>
            <button type="button" @click="activeTab = 'footer-kontak'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'footer-kontak' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">contact_phone</span> Footer & Kontak
            </button>
            <button type="button" @click="activeTab = 'sosial-media'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'sosial-media' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">share</span> Sosial Media
            </button>
            <button type="button" @click="activeTab = 'zona-waktu'" class="px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0" :class="activeTab === 'zona-waktu' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                <span class="material-symbols-rounded text-sm">schedule</span> Zona Waktu & Bahasa
            </button>
        </div>

        {{-- Configuration Form --}}
        <form x-ref="settingsForm" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- 1. UMUM --}}
            <div x-show="activeTab === 'umum'" class="space-y-5 text-left">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nama Website / Portal</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] }}" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Copyright Footer</label>
                        <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Deskripsi Singkat</label>
                    <textarea name="site_description" rows="3" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">{{ $settings['site_description'] }}</textarea>
                </div>
            </div>

            {{-- 2. BRANDING --}}
            <div x-show="activeTab === 'branding'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nama Instansi</label>
                        <input type="text" name="site_institution" value="{{ $settings['site_institution'] }}" placeholder="Pemerintah Desa Santanamekar" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nama Sistem</label>
                        <input type="text" name="site_system_name" value="{{ $settings['site_system_name'] }}" placeholder="Smart Tourism GIS Portal" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tagline Aplikasi</label>
                        <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] }}" placeholder="Desa Wisata SantanaMekar" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block tracking-wider">Logo Pemerintah Kabupaten</label>
                        <div class="flex items-center gap-4">
                            @if($settings['logo_kabupaten'])
                                <img src="{{ $settings['logo_kabupaten'] }}" class="w-12 h-12 object-contain border border-gray-200 bg-gray-50 p-1.5 rounded-xl shadow-3xs" />
                            @endif
                            <input type="file" name="logo_kabupaten" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { logoKabPreview = e.target.result }; reader.readAsDataURL(file); }" class="text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        </div>
                        <template x-if="logoKabPreview">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau Baru:</span>
                                <img :src="logoKabPreview" class="w-12 h-12 object-contain border border-gray-200 bg-gray-50 p-1.5 rounded-xl shadow-3xs" />
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block tracking-wider">Logo BSI Explore</label>
                        <div class="flex items-center gap-4">
                            @if($settings['logo_bsi'])
                                <img src="{{ $settings['logo_bsi'] }}" class="w-12 h-12 object-contain border border-gray-200 bg-gray-50 p-1.5 rounded-xl shadow-3xs" />
                            @endif
                            <input type="file" name="logo_bsi" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { logoBsiPreview = e.target.result }; reader.readAsDataURL(file); }" class="text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        </div>
                        <template x-if="logoBsiPreview">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau Baru:</span>
                                <img :src="logoBsiPreview" class="w-12 h-12 object-contain border border-gray-200 bg-gray-50 p-1.5 rounded-xl shadow-3xs" />
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block tracking-wider">Favicon (.ico/.png)</label>
                        <div class="flex items-center gap-4">
                            @if($settings['favicon'])
                                <img src="{{ $settings['favicon'] }}" class="w-8 h-8 object-contain border border-gray-200 bg-gray-50 p-1 rounded-lg shadow-3xs" />
                            @endif
                            <input type="file" name="favicon" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { faviconPreview = e.target.result }; reader.readAsDataURL(file); }" class="text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        </div>
                        <template x-if="faviconPreview">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau Baru:</span>
                                <img :src="faviconPreview" class="w-8 h-8 object-contain border border-gray-200 bg-gray-50 p-1 rounded-lg shadow-3xs" />
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block tracking-wider">Logo Utama Web / App</label>
                        <div class="flex items-center gap-4">
                            @if($settings['site_logo'])
                                <img src="{{ $settings['site_logo'] }}" class="w-12 h-12 object-contain border border-gray-200 bg-gray-50 p-1.5 rounded-xl shadow-3xs" />
                            @endif
                            <input type="file" name="site_logo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { logoPreview = e.target.result }; reader.readAsDataURL(file); }" class="text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        </div>
                        <template x-if="logoPreview">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau Baru:</span>
                                <img :src="logoPreview" class="w-12 h-12 object-contain border border-gray-200 bg-gray-50 p-1.5 rounded-xl shadow-3xs" />
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- 3. REGISTRASI --}}
            <div x-show="activeTab === 'registrasi'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pendaftaran Wisatawan</label>
                        <select name="visitor_registration_enabled" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="1" {{ $settings['visitor_registration_enabled'] == '1' ? 'selected' : '' }}>Aktif (Buka)</option>
                            <option value="0" {{ $settings['visitor_registration_enabled'] == '0' ? 'selected' : '' }}>Tutup (Pemeliharaan)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Validasi Petugas</label>
                        <select name="visitor_require_validation" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="1" {{ $settings['visitor_require_validation'] == '1' ? 'selected' : '' }}>Ya (Wajib Check-in Petugas)</option>
                            <option value="0" {{ $settings['visitor_require_validation'] == '0' ? 'selected' : '' }}>Tidak (Auto-Approved)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- 4. QR SCANNER --}}
            <div x-show="activeTab === 'qr-scanner'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kamera Default</label>
                        <select name="qr_default_camera" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="environment" {{ $settings['qr_default_camera'] === 'environment' ? 'selected' : '' }}>Kamera Belakang (Environment)</option>
                            <option value="user" {{ $settings['qr_default_camera'] === 'user' ? 'selected' : '' }}>Kamera Depan (User/Selfie)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Aktifkan Auto Scan</label>
                        <select name="qr_auto_scan" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="1" {{ $settings['qr_auto_scan'] == '1' ? 'selected' : '' }}>Aktif (Otomatis)</option>
                            <option value="0" {{ $settings['qr_auto_scan'] == '0' ? 'selected' : '' }}>Nonaktif (Manual Click)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Durasi Timeout Scan (Detik)</label>
                        <input type="number" name="qr_scan_timeout" value="{{ $settings['qr_scan_timeout'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Aktifkan Hardware Scanner Eksternal</label>
                        <select name="qr_external_scanner_enabled" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="1" {{ $settings['qr_external_scanner_enabled'] == '1' ? 'selected' : '' }}>Ya (Dukungan HID Keyboard/USB Scanner)</option>
                            <option value="0" {{ $settings['qr_external_scanner_enabled'] == '0' ? 'selected' : '' }}>Tidak (Hanya Kamera)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Prefix Scanner (Opsional)</label>
                        <input type="text" name="qr_scanner_prefix" value="{{ $settings['qr_scanner_prefix'] }}" placeholder="Contoh: STN-" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Suffix Scanner (Opsional)</label>
                        <input type="text" name="qr_scanner_suffix" value="{{ $settings['qr_scanner_suffix'] }}" placeholder="Contoh: \n" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Delay Redirect Scan (ms)</label>
                        <input type="number" name="qr_scan_delay" value="{{ $settings['qr_scan_delay'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                </div>
            </div>

            {{-- 5. EMAIL --}}
            <div x-show="activeTab === 'email'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">SMTP Host</label>
                        <input type="text" name="email_smtp_host" value="{{ $settings['email_smtp_host'] }}" placeholder="smtp.gmail.com" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">SMTP Port</label>
                        <input type="text" name="email_smtp_port" value="{{ $settings['email_smtp_port'] }}" placeholder="587" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">SMTP Username</label>
                        <input type="text" name="email_smtp_username" value="{{ $settings['email_smtp_username'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">SMTP Password</label>
                        <input type="password" name="email_smtp_password" value="{{ $settings['email_smtp_password'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nama Pengirim Email</label>
                        <input type="text" name="email_sender_name" value="{{ $settings['email_sender_name'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Alamat Email Pengirim</label>
                        <input type="email" name="email_sender_address" value="{{ $settings['email_sender_address'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                </div>
            </div>

            {{-- 6. GOOGLE MAPS --}}
            <div x-show="activeTab === 'google-maps'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Latitude Default</label>
                        <input type="text" name="map_default_lat" value="{{ $settings['map_default_lat'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Longitude Default</label>
                        <input type="text" name="map_default_lng" value="{{ $settings['map_default_lng'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tingkat Zoom (1-20)</label>
                        <input type="number" name="map_default_zoom" value="{{ $settings['map_default_zoom'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                </div>
            </div>

            {{-- 7. STORAGE (Actual System Properties) --}}
            <div x-show="activeTab === 'storage'" class="space-y-5 text-left" style="display: none;">
                <div class="space-y-4 max-w-xl">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Driver Media Storage</label>
                        <select name="storage_driver" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="local" {{ $settings['storage_driver'] === 'local' ? 'selected' : '' }}>Local (Public Storage Disk)</option>
                            <option value="s3" {{ $settings['storage_driver'] === 's3' ? 'selected' : '' }}>Amazon S3 Storage Driver</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-gray-150 pt-4 text-xs font-semibold">
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Driver Aktif</span>
                            <p class="text-text-app mt-0.5 font-bold font-mono">{{ $storageInfo['driver'] }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Status Symlink (Public Storage)</span>
                            <p class="text-text-app mt-0.5 font-bold font-mono text-emerald-600">{{ $storageInfo['is_linked'] }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Upload Path</span>
                            <p class="text-gray-500 mt-0.5 font-mono text-[10px] truncate" title="{{ $storageInfo['upload_path'] }}">{{ $storageInfo['upload_path'] }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Public Path</span>
                            <p class="text-gray-500 mt-0.5 font-mono text-[10px] truncate" title="{{ $storageInfo['public_path'] }}">{{ $storageInfo['public_path'] }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Storage Permission Status</span>
                            <p class="text-text-app mt-0.5 font-bold font-mono">{{ $storageInfo['is_writable'] }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Sisa Ruang Bebas (Disk Space)</span>
                            <p class="text-text-app mt-0.5 font-bold font-mono text-primary">{{ $storageInfo['free_space'] }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-[9px] font-bold text-gray-400 uppercase block tracking-wider">Storage Base URL</span>
                            <p class="text-gray-500 mt-0.5 font-mono text-[10px]">{{ $storageInfo['storage_url'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 8. BACKUP --}}
            <div x-show="activeTab === 'backup'" class="space-y-5 text-left" style="display: none;">
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-3">
                    <h4 class="font-bold text-xs text-text-app">Pencadangan Data & Cadangkan Database</h4>
                    <p class="text-xs text-gray-500">Amankan data pendaftaran, berita, dan konfigurasi GIS secara berkala.</p>
                    <button type="button" @click="$dispatch('toast', { message: 'Proses pencadangan database telah dijadwalkan.', type: 'info' })" class="px-4 py-2 bg-primary text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                        <span class="material-symbols-rounded text-sm">cloud_sync</span> Mulai Cadangkan Sekarang
                    </button>
                </div>
            </div>

            {{-- 9. MAINTENANCE MODE --}}
            <div x-show="activeTab === 'maintenance-mode'" class="space-y-5 text-left" style="display: none;">
                <div class="space-y-1 max-w-md">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status Pemeliharaan Sistem</label>
                    <select name="maintenance_mode" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                        <option value="0" {{ $settings['maintenance_mode'] == '0' ? 'selected' : '' }}>Nonaktif (Sistem Live & Normal)</option>
                        <option value="1" {{ $settings['maintenance_mode'] == '1' ? 'selected' : '' }}>Aktif (Mode Pemeliharaan Publik)</option>
                    </select>
                </div>
            </div>

            {{-- 10. SEO --}}
            <div x-show="activeTab === 'seo'" class="space-y-5 text-left" style="display: none;">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kata Kunci Utama (Keywords)</label>
                    <input type="text" name="site_keywords" value="{{ $settings['site_keywords'] }}" placeholder="Santanamekar, Desa Wisata, Tasikmalaya..." class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Deskripsi Meta SEO</label>
                    <textarea name="site_description" rows="3" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">{{ $settings['site_description'] }}</textarea>
                </div>
            </div>

            {{-- 11. FOOTER & KONTAK --}}
            <div x-show="activeTab === 'footer-kontak'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Email Resmi</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nomor WhatsApp Resmi</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Alamat Kantor Desa / Wisata</label>
                    <textarea name="contact_address" rows="3" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">{{ $settings['contact_address'] }}</textarea>
                </div>
            </div>

            {{-- 12. SOSIAL MEDIA --}}
            <div x-show="activeTab === 'sosial-media'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Facebook Page</label>
                        <input type="text" name="social_facebook" value="{{ $settings['social_facebook'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Instagram URL</label>
                        <input type="text" name="social_instagram" value="{{ $settings['social_instagram'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Twitter / X URL</label>
                        <input type="text" name="social_twitter" value="{{ $settings['social_twitter'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">YouTube Channel</label>
                        <input type="text" name="social_youtube" value="{{ $settings['social_youtube'] }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                </div>
            </div>

            {{-- 13. ZONA WAKTU & BAHASA --}}
            <div x-show="activeTab === 'zona-waktu'" class="space-y-5 text-left" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Zona Waktu Sistem</label>
                        <select name="timezone" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="Asia/Jakarta" {{ $settings['timezone'] === 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                            <option value="Asia/Makassar" {{ $settings['timezone'] === 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                            <option value="Asia/Jayapura" {{ $settings['timezone'] === 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                            <option value="UTC" {{ $settings['timezone'] === 'UTC' ? 'selected' : '' }}>UTC</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Bahasa Default</label>
                        <select name="locale" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="id" {{ $settings['locale'] === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
                            <option value="en" {{ $settings['locale'] === 'en' ? 'selected' : '' }}>English (US)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Form Submit Action Footer --}}
            <div class="pt-4 border-t border-gray-150 flex justify-end">
                <button type="button" @click="openConfirmModal = true; confirmTitle = 'Simpan Pengaturan'; confirmMessage = 'Apakah Anda yakin ingin menyimpan perubahan konfigurasi ini?'" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                    <span class="material-symbols-rounded text-sm">save</span> Simpan Perubahan
                </button>
            </div>
        </form>

        {{-- Modal Confirmation Dialog --}}
        <div x-show="openConfirmModal" class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs" style="display: none;">
            <div @click.outside="openConfirmModal = false" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-green-50 text-primary flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">help_outline</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app" x-text="confirmTitle"></h3>
                    <p class="text-xs text-gray-500 mt-1" x-text="confirmMessage"></p>
                </div>
                <div class="flex justify-center gap-2 pt-2">
                    <button type="button" @click="openConfirmModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                    <button type="button" @click="submitForm()" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
