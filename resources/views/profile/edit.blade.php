<x-layouts.dashboard>
    <x-slot:title>Profil Saya - ExploreSantanaMekar</x-slot:title>

    <x-slot:header>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">User Account</p>
            <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Profil Saya</h1>
        </div>
    </x-slot:header>

    <div x-data="{ 
            openEditModal: false, 
            openPasswordModal: false,
            name: '{{ old('name', $user->name) }}',
            email: '{{ old('email', $user->email) }}',
            phone: '{{ old('phone', $user->phone) }}',
            nik: '{{ old('nik', $user->nik) }}',
            jabatan: '{{ old('jabatan', $user->jabatan) }}'
         }" 
         class="max-w-3xl mx-auto space-y-6">

        {{-- Profile Display Card --}}
        <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden">
            
            {{-- Decorative Header Background --}}
            <div class="h-32 bg-gradient-to-r from-[#2E7D32] to-[#43A047] relative"></div>

            {{-- Profile Card Body --}}
            <div class="px-6 pb-6 relative">
                
                {{-- Dynamic Profile Picture Overlay --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between -mt-16 mb-6 gap-4">
                    <div class="flex flex-col sm:flex-row items-center sm:items-end gap-4 text-center sm:text-left">
                        <div class="w-28 h-28 rounded-3xl bg-white p-1.5 shadow-md flex-shrink-0">
                            @if($user->avatar)
                                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full rounded-2xl object-cover border border-gray-200" />
                            @else
                                <div class="w-full h-full rounded-2xl bg-green-50 border border-green-100 flex items-center justify-center font-heading text-4xl font-extrabold text-primary">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <div class="pb-1">
                            <h2 class="font-heading text-xl font-extrabold text-text-app">{{ $user->name }}</h2>
                            <p class="text-xs text-gray-400 font-semibold mt-0.5">{{ $user->email }}</p>
                        </div>
                    </div>

                    {{-- Badges --}}
                    <div class="flex flex-wrap gap-2 justify-center sm:justify-end">
                        <span class="px-3 py-1.5 text-[10px] font-extrabold rounded-xl uppercase tracking-wider bg-green-50 border border-green-200 text-primary">
                            {{ $user->role === \App\Enums\UserRole::ADMINISTRATOR ? 'Administrator' : 'Tourism Officer' }}
                        </span>
                        <span class="px-3 py-1.5 text-[10px] font-extrabold rounded-xl uppercase tracking-wider
                            {{ $user->is_active ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-rose-50 border border-rose-200 text-rose-700' }}">
                            {{ $user->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </div>
                </div>

                {{-- Account Details Grid --}}
                <div class="border-t border-gray-100 pt-6 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs font-semibold">
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Nama Lengkap</span>
                            <p class="text-text-app mt-1 text-sm font-bold">{{ $user->name }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Nomor NIK</span>
                            <p class="text-gray-750 mt-1 text-sm font-bold font-mono">{{ $user->nik ?? 'Belum Ditambahkan' }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Email Resmi</span>
                            <p class="text-gray-700 mt-1 text-sm font-bold">{{ $user->email }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Nomor WhatsApp</span>
                            <p class="text-gray-700 mt-1 text-sm font-bold font-mono">{{ $user->phone ?? 'Belum Ditambahkan' }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Jabatan Dinas / Posisi</span>
                            <p class="text-gray-700 mt-1 text-sm font-bold">{{ $user->jabatan ?? 'Staf Desa / Petugas Lapangan' }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Role Akses</span>
                            <p class="text-gray-700 mt-1 text-sm font-bold">
                                {{ $user->role === \App\Enums\UserRole::ADMINISTRATOR ? 'Sistem Administrator' : 'Petugas Wisata (Tourism Officer)' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Terakhir Login</span>
                            <p class="text-gray-650 mt-1 text-sm font-semibold font-mono">
                                {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->translatedFormat('d M Y, H:i') : 'Baru saja' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Terdaftar Sejak</span>
                            <p class="text-gray-650 mt-1 text-sm font-semibold font-mono">
                                {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Actions Footer --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-100 justify-end">
                        <button @click="openPasswordModal = true" 
                                class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 text-xs font-bold text-primary bg-green-50 border border-green-200 rounded-xl hover:bg-green-100 transition shadow-3xs cursor-pointer">
                                <span class="material-symbols-rounded text-base">lock_open</span>
                            Ganti Password
                        </button>
                        <button @click="openEditModal = true" 
                                class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 text-xs font-bold text-white bg-primary hover:bg-primary-dark rounded-xl shadow-3xs transition cursor-pointer">
                                <span class="material-symbols-rounded text-base">edit_square</span>
                            Ubah Profil Saya
                        </button>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── 1. Ubah Profil Modal ── --}}
        <div x-show="openEditModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
             style="display: none;">
             
            <div @click.away="openEditModal = false" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-gray-100 flex flex-col space-y-4 max-h-[90vh] overflow-y-auto">
                
                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-rounded text-primary">person</span>
                        <h3 class="font-heading font-extrabold text-sm text-text-app">Ubah Data Profil</h3>
                    </div>
                    <button @click="openEditModal = false" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center cursor-pointer">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4 text-xs" x-data="{ avatarPreview: null, deleteAvatar: false }">
                    @csrf
                    @method('patch')

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Foto Profil (Laravel Storage)</label>
                        <div class="flex items-center gap-3">
                            @if($user->avatar)
                                <div class="relative shrink-0" x-show="!deleteAvatar">
                                    <img src="{{ $user->avatar }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-3xs" />
                                    <button type="button" @click="deleteAvatar = true" class="absolute -top-1 -right-1 w-4 h-4 bg-red-600 text-white rounded-full flex items-center justify-center cursor-pointer">
                                        <span class="material-symbols-rounded text-[10px]">close</span>
                                    </button>
                                </div>
                            @endif
                            <input type="hidden" name="delete_avatar" :value="deleteAvatar ? '1' : '0'" />
                            <input type="file" name="avatar" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { avatarPreview = e.target.result }; reader.readAsDataURL(file); deleteAvatar = false; }" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        </div>
                        <template x-if="avatarPreview && !deleteAvatar">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau Foto Baru:</span>
                                <img :src="avatarPreview" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-3xs" />
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Nama Lengkap</label>
                        <input type="text" name="name" x-model="name" required 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Nomor NIK</label>
                        <input type="text" name="nik" x-model="nik" placeholder="16 digit NIK" 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold font-mono" />
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Email</label>
                        <input type="email" name="email" x-model="email" required 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Nomor WhatsApp</label>
                        <input type="text" name="phone" x-model="phone" placeholder="Contoh: 08123456789" 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold font-mono" />
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Jabatan</label>
                        <input type="text" name="jabatan" x-model="jabatan" placeholder="Staf IT / Kepala Seksi" 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="openEditModal = false" 
                                class="px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── 2. Ganti Password Modal ── --}}
        <div x-show="openPasswordModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
             style="display: none;">
             
            <div @click.away="openPasswordModal = false" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-gray-100 flex flex-col space-y-4">
                
                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-rounded text-primary">lock</span>
                        <h3 class="font-heading font-extrabold text-sm text-text-app">Ganti Password Akun</h3>
                    </div>
                    <button @click="openPasswordModal = false" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center cursor-pointer">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 text-xs">
                    @csrf
                    @method('patch')

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" required 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Kata Sandi Baru</label>
                        <input type="password" name="new_password" required 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>

                    <div class="space-y-1.5 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="new_password_confirmation" required 
                               class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="openPasswordModal = false" 
                                class="px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                            Ubah Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
