<x-layouts.public>
    <x-slot:title>Registrasi Kunjungan - ExploreSantanaMekar</x-slot:title>

    @php
        $registration = session('success_registration');
        if ($registration && is_array($registration)) {
            $registration = (object) $registration;
        }
        
        $imageMap = [
            'curug-santana-waterfall' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=1200',
            'sawah-terasering-panetean' => 'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=1200',
            'perkampungan-budaya-cikahuripan' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=1200',
            'batu-blek-adventure-park' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=1200',
            'puncak-cikuray-view' => 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=1200',
            'curug-panetean' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=1200'
        ];
        $imageUrl = $destination->featured_image ?? $imageMap[$destination->slug] ?? 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=1200';
    @endphp

    @if($registration)
        <!-- ================================================================
             TAMPILAN 2: KONFIRMASI PENDAFTARAN SUKSES
             ================================================================ -->
        <div class="py-20 bg-background-app min-h-[80vh] flex items-center justify-center">
            <div class="max-w-xl w-full mx-4 bg-white rounded-3xl border border-gray-150 shadow-sm p-8 text-center space-y-6 animate-on-scroll" data-animation="scale-up">
                <!-- Checkmark Animation Header -->
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-50 text-primary border border-green-200">
                    <i data-lucide="check" class="w-8 h-8"></i>
                </div>

                <div class="space-y-2">
                    <h1 class="font-heading text-2xl font-extrabold text-text-app">Pendaftaran Kunjungan Berhasil!</h1>
                    <p class="text-sm text-gray-500 leading-relaxed max-w-sm mx-auto">
                        Simpan QR Code di bawah untuk ditunjukkan kepada petugas saat kedatangan di gerbang masuk wisata.
                    </p>
                </div>

                <!-- Registration Detail Card -->
                <div class="bg-gray-50 border border-gray-150 rounded-2xl p-5 text-left space-y-3.5 text-sm">
                    <div class="flex justify-between items-center pb-2 border-b border-gray-200/80">
                        <span class="text-gray-400 font-semibold uppercase tracking-wider text-[10px]">Nomor Registrasi</span>
                        <span class="font-heading font-extrabold text-primary text-base">{{ $registration->registration_no ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-medium">Destinasi</span>
                        <span class="font-bold text-text-app">{{ $destination->destination_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-medium">Nama Pengunjung</span>
                        <span class="font-bold text-text-app">{{ $registration->visitor_name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-medium">Tanggal Kunjungan</span>
                        <span class="font-bold text-text-app">
                            @if(isset($registration->visit_date))
                                {{ \Illuminate\Support\Carbon::parse($registration->visit_date)->format('d F Y') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-medium">Jumlah Pengunjung</span>
                        <span class="font-bold text-text-app">{{ $registration->number_of_people ?? 1 }} Orang</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-gray-200/80">
                        <span class="text-gray-500 font-medium">Status</span>
                        <span class="px-2.5 py-0.5 text-xs font-bold bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-md">
                            Menunggu Kedatangan
                        </span>
                    </div>
                </div>

                <!-- QR Code Rendering Section -->
                <div class="py-4 bg-white border border-gray-150 rounded-2xl flex flex-col items-center justify-center space-y-4">
                    <img id="qr-code-img" 
                         src="{{ (!empty($registration->qr_code)) ? asset('storage/' . $registration->qr_code) : 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode(url('/officer/registrations/' . ($registration->id ?? ''))) }}" 
                         alt="Verifikasi QR Code" 
                         class="w-44 h-44 object-contain border-4 border-gray-50 rounded-xl shadow-2xs">
                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">QR Code Verifikasi Petugas</span>
                </div>

                <!-- Button Actions -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button onclick="downloadQR('{{ $registration->registration_no ?? 'REG' }}')" class="btn-interactive w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-xl shadow-xs transition cursor-pointer">
                        <i data-lucide="download" class="w-4 h-4"></i> Unduh QR Code
                    </button>
                    <a href="{{ route('home') }}" class="btn-interactive w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold text-text-app bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        <script>
            function downloadQR(regNo) {
                const qrImg = document.getElementById('qr-code-img');
                if (!qrImg) return;
                
                const url = qrImg.src;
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
        </script>
    @else
        <!-- ================================================================
             TAMPILAN 1: FORM PENDAFTARAN PENGUNJUNG
             ================================================================ -->
        <div class="py-16 bg-background-app min-h-screen">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Back Link Button -->
                <div class="mb-6 text-left">
                    <a href="{{ route('destinasi.show', $destination->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline group">
                        <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i> Kembali ke Rincian Destinasi
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Kolom Kiri: Form Input (8 cols) -->
                    <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-150 shadow-2xs p-6 sm:p-8 text-left space-y-6 animate-on-scroll">
                        <div>
                            <h1 class="font-heading text-2xl font-extrabold text-text-app">Daftar Kunjungan</h1>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                                Harap isi data diri Anda secara lengkap dan benar sesuai dengan kartu identitas resmi Anda (KTP/Passport).
                            </p>
                        </div>

                        <form action="{{ route('visitor.store', $destination->slug) }}" method="POST" class="space-y-4">
                            @csrf

                            <!-- Nama Lengkap -->
                            <x-forms.input 
                                name="visitor_name" 
                                label="Nama Lengkap" 
                                required="true" 
                                placeholder="Masukkan nama lengkap Anda sesuai KTP" 
                            />

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- WhatsApp -->
                                <x-forms.input 
                                    name="visitor_phone" 
                                    label="Nomor WhatsApp" 
                                    required="true" 
                                    placeholder="Contoh: 081234567890" 
                                />

                                <!-- Email -->
                                <x-forms.input 
                                    name="visitor_email" 
                                    type="email" 
                                    label="Email (Opsional)" 
                                    placeholder="contoh@domain.com" 
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Jenis Kelamin -->
                                <x-forms.select 
                                    name="gender" 
                                    label="Jenis Kelamin" 
                                    required="true" 
                                    :options="['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']" 
                                />

                                <!-- Asal Daerah -->
                                <x-forms.input 
                                    name="origin" 
                                    label="Asal Daerah (Kota/Kabupaten)" 
                                    required="true" 
                                    placeholder="Contoh: Bandung, Tasikmalaya, dll" 
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Tanggal Kunjungan -->
                                <x-forms.input 
                                    name="visit_date" 
                                    type="date" 
                                    label="Tanggal Kunjungan" 
                                    required="true" 
                                    min="{{ now()->format('Y-m-d') }}"
                                />

                                <!-- Jumlah Pengunjung -->
                                <x-forms.input 
                                    name="number_of_people" 
                                    type="number" 
                                    label="Jumlah Pengunjung" 
                                    required="true" 
                                    min="1" 
                                    value="1" 
                                />
                            </div>

                            <!-- Catatan tambahan -->
                            <x-forms.textarea 
                                name="notes" 
                                label="Catatan Tambahan (Opsional)" 
                                placeholder="Contoh: rombongan 5 orang dewasa, 2 anak-anak" 
                            />

                            <!-- Submit Button -->
                            <div class="pt-4 border-t border-gray-100">
                                <x-ui.button type="submit" variant="primary" size="lg" class="w-full justify-center">
                                    Kirim Pendaftaran <i data-lucide="send" class="w-4 h-4 ml-1"></i>
                                </x-ui.button>
                            </div>
                        </form>
                    </div>

                    <!-- Kolom Kanan: Detail Ringkasan Destinasi (4 cols) -->
                    <div class="lg:col-span-4 bg-white rounded-3xl border border-gray-150 shadow-2xs overflow-hidden text-left animate-on-scroll" data-delay="100">
                        <div class="h-44 bg-gray-100 overflow-hidden relative">
                            <img src="{{ $imageUrl }}" alt="{{ $destination->destination_name }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <span class="absolute bottom-4 left-4 text-white font-heading font-extrabold text-lg leading-tight">{{ $destination->destination_name }}</span>
                        </div>
                        <div class="p-6 space-y-4 text-sm">
                            <div class="space-y-1">
                                <span class="text-gray-400 font-semibold uppercase tracking-wider text-[10px]">Tiket Masuk</span>
                                <div class="text-xl font-extrabold text-primary">
                                    @if($destination->ticket_price > 0)
                                        Rp {{ number_format($destination->ticket_price, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </div>
                            </div>
                            <div class="border-t border-gray-100 pt-4 space-y-2">
                                <div class="flex items-center gap-2 text-gray-500">
                                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                                    <span>{{ $destination->hamlet }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-500">
                                    <i data-lucide="clock" class="w-4 h-4"></i>
                                    <span>{{ $destination->opening_hours ?? 'Setiap Hari' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-layouts.public>
