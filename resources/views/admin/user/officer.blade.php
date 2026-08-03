<x-layouts.dashboard>
    <x-slot:title>Manajemen Petugas - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Manajemen Pengguna — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Petugas Wisata Desa</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                <span class="material-symbols-rounded text-sm">person_add</span> Tambah Petugas
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        officerToEdit: null,
        officerToView: null,
        officerToDelete: null,
        officerToResetPass: null
    }"
    @open-edit-modal.window="officerToEdit = $event.detail"
    @open-detail-modal.window="officerToView = $event.detail"
    @open-delete-modal.window="officerToDelete = $event.detail"
    @open-reset-pass-modal.window="officerToResetPass = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Foto</th>
                        <th class="py-4 px-6">Nama & Username</th>
                        <th class="py-4 px-6">Email & WhatsApp</th>
                        <th class="py-4 px-6">Jabatan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Terakhir Login</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($officers as $officer)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                @if($officer->avatar)
                                    <img src="{{ $officer->avatar }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-3xs" />
                                @else
                                    <div class="w-10 h-10 rounded-full bg-blue-50 border border-blue-200 text-blue-600 font-bold flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($officer->name, 0, 2)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-bold text-primary text-xs">{{ $officer->name }}</p>
                                <p class="text-[10px] text-gray-400 font-mono mt-0.5">@ {{ $officer->username }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <p class="text-text-app text-xs">{{ $officer->email }}</p>
                                <p class="text-[10px] text-gray-500 font-mono mt-0.5">{{ $officer->phone ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <p class="text-text-app text-xs font-bold">{{ $officer->jabatan ?? 'Petugas Wisata' }}</p>
                                <p class="text-[10px] text-gray-450 font-mono mt-0.5">NIK: {{ $officer->nik ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[9px] font-bold {{ $officer->is_active ? 'bg-green-50 text-primary border border-green-200' : 'bg-gray-100 text-gray-500 border border-gray-250' }}">
                                    {{ $officer->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-[10px] text-gray-500">
                                {{ $officer->last_login_at ? \Carbon\Carbon::parse($officer->last_login_at)->translatedFormat('d M Y H:i') : 'Belum pernah' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($officer) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group cursor-pointer" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($officer) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group cursor-pointer" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                    </button>
                                    <button @click="$dispatch('open-reset-pass-modal', {{ json_encode($officer) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-blue-600 hover:shadow-3xs transition relative group cursor-pointer" title="Reset Password">
                                        <span class="material-symbols-rounded text-[18px]">lock_reset</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($officer) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-650 hover:shadow-3xs transition relative group cursor-pointer" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 font-medium">Belum ada akun Petugas terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($officers->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $officers->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false, preview: null }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-lg p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Petugas Wisata Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.user.officer.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left font-semibold">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Lengkap</label>
                            <input type="text" name="name" required placeholder="Ahmad Sopyan" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Nomor NIK</label>
                            <input type="text" name="nik" placeholder="16 digit NIK" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Username</label>
                            <input type="text" name="username" required placeholder="officer_ahmad" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Jabatan / Posisi</label>
                            <input type="text" name="jabatan" placeholder="Petugas Lapangan / Loket" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Alamat Email</label>
                            <input type="email" name="email" required placeholder="officer@santanamekar.desa.id" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Nomor WhatsApp</label>
                            <input type="text" name="phone" placeholder="081234567891" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Password</label>
                            <input type="password" name="password" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Foto Profil (Laravel Storage)</label>
                        <input type="file" name="avatar" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        <template x-if="preview">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau Foto:</span>
                                <img :src="preview" class="w-12 h-12 rounded-full object-cover border border-gray-200 shadow-3xs" />
                            </div>
                        </template>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Akun</label>
                        <select name="is_active" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Simpan Petugas</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="officerToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="officerToEdit = null" class="bg-white rounded-3xl w-full max-w-lg p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto" x-data="{ preview: null, deleteAvatar: false }">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Petugas Wisata</h3>
                    <button @click="officerToEdit = null" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="`/admin/user/officer/${officerToEdit?.id}`" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left font-semibold">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Lengkap</label>
                            <input type="text" name="name" :value="officerToEdit?.name" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Nomor NIK</label>
                            <input type="text" name="nik" :value="officerToEdit?.nik" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Username</label>
                            <input type="text" name="username" :value="officerToEdit?.username" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Jabatan / Posisi</label>
                            <input type="text" name="jabatan" :value="officerToEdit?.jabatan" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Alamat Email</label>
                            <input type="email" name="email" :value="officerToEdit?.email" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Nomor WhatsApp</label>
                            <input type="text" name="phone" :value="officerToEdit?.phone" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app font-mono" />
                        </div>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ganti Foto Profil</label>
                        <div class="flex items-center gap-3">
                            <template x-if="officerToEdit?.avatar && !deleteAvatar">
                                <div class="relative shrink-0">
                                    <img :src="officerToEdit?.avatar" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-3xs" />
                                    <button type="button" @click="deleteAvatar = true" class="absolute -top-1 -right-1 w-4 h-4 bg-red-600 text-white rounded-full flex items-center justify-center cursor-pointer">
                                        <span class="material-symbols-rounded text-[10px]">close</span>
                                    </button>
                                </div>
                            </template>
                            <input type="hidden" name="delete_avatar" :value="deleteAvatar ? '1' : '0'" />
                            <input type="file" name="avatar" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); deleteAvatar = false; }" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                        </div>
                        <template x-if="preview && !deleteAvatar">
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-semibold">Pratinjau:</span>
                                <img :src="preview" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-3xs" />
                            </div>
                        </template>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Akun</label>
                        <select name="is_active" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="1" :selected="officerToEdit?.is_active">Aktif</option>
                            <option value="0" :selected="!officerToEdit?.is_active">Nonaktif</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" @click="officerToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── RESET PASSWORD MODAL ── --}}
        <div x-show="officerToResetPass !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="officerToResetPass = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Reset Password Petugas</h3>
                    <button @click="officerToResetPass = null" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="`/admin/user/reset-password/${officerToResetPass?.id}`" class="space-y-4 text-left font-semibold">
                    @csrf
                    <p class="text-xs text-gray-500 font-medium">Atur ulang password untuk akun petugas <strong class="text-primary" x-text="officerToResetPass?.name"></strong>.</p>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Password Baru</label>
                        <input type="password" name="password" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" @click="officerToResetPass = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL ── --}}
        <div x-show="officerToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="officerToView = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Detail Petugas Wisata</h3>
                    <button @click="officerToView = null" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="flex items-center gap-4 py-2 text-left">
                    <template x-if="officerToView?.avatar">
                        <img :src="officerToView?.avatar" class="w-16 h-16 rounded-full object-cover border-2 border-primary shadow-2xs" />
                    </template>
                    <template x-if="!officerToView?.avatar">
                        <div class="w-16 h-16 rounded-full bg-blue-50 border-2 border-blue-500 text-blue-600 font-extrabold flex items-center justify-center text-lg shadow-2xs" x-text="officerToView?.name ? officerToView?.name.substring(0,2).toUpperCase() : 'OFF'"></div>
                    </template>
                    <div>
                        <h4 class="font-bold text-sm text-text-app" x-text="officerToView?.name"></h4>
                        <p class="text-xs text-gray-500 font-mono" x-text="'@' + officerToView?.username"></p>
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[9px] font-bold" :class="officerToView?.is_active ? 'bg-green-50 text-primary border border-green-200' : 'bg-gray-100 text-gray-500'" x-text="officerToView?.is_active ? 'Aktif' : 'Nonaktif'"></span>
                    </div>
                </div>
                <div class="space-y-2 border-t border-gray-100 pt-3 text-xs text-left">
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">Nomor NIK:</span> <span class="font-bold font-mono text-text-app" x-text="officerToView?.nik || '-'"></span></div>
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">Email:</span> <span class="font-semibold text-text-app" x-text="officerToView?.email"></span></div>
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">WhatsApp:</span> <span class="font-semibold text-text-app" x-text="officerToView?.phone || '-'"></span></div>
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">Jabatan:</span> <span class="font-semibold text-text-app" x-text="officerToView?.jabatan || 'Petugas Wisata'"></span></div>
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">Role:</span> <span class="font-bold text-blue-600">Petugas Wisata</span></div>
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">Terdaftar Pada:</span> <span class="font-semibold text-gray-650" x-text="officerToView?.created_at ? new Date(officerToView?.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-'"></span></div>
                    <div class="flex justify-between"><span class="text-gray-400 font-bold">Login Terakhir:</span> <span class="font-semibold text-gray-650" x-text="officerToView?.last_login_at ? new Date(officerToView?.last_login_at).toLocaleString('id-ID') : 'Belum pernah'"></span></div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="officerToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION MODAL ── --}}
        <div x-show="officerToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="officerToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Petugas Wisata?</h3>
                    <p class="text-xs text-gray-500 mt-1">Apakah Anda yakin ingin menghapus akun <strong x-text="officerToDelete?.name"></strong>?</p>
                </div>
                <form method="POST" :action="`/admin/user/officer/${officerToDelete?.id}`" class="flex justify-center gap-2 pt-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="officerToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
