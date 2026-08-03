<x-layouts.dashboard>
    <x-slot:title>Data Destinasi Wisata - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Master Data — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Daftar Destinasi Wisata</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">add</span> Tambah Destinasi
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        destToEdit: null,
        destToView: null,
        destToDelete: null,
        destGalleryToManage: null
    }"
    @open-edit-modal.window="destToEdit = $event.detail"
    @open-detail-modal.window="destToView = $event.detail"
    @open-delete-modal.window="destToDelete = $event.detail"
    @open-gallery-modal.window="destGalleryToManage = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Nama Destinasi</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6">Lokasi (Dusun)</th>
                        <th class="py-4 px-6">Status Publikasi</th>
                        <th class="py-4 px-6">Status Operasional</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($destinations as $d)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-primary">{{ $d->destination_name }}</td>
                            <td class="py-4 px-6">{{ $d->category }}</td>
                            <td class="py-4 px-6">{{ $d->hamletRelation?->hamlet_name ?? '-' }}</td>
                            <td class="py-4 px-6">
                                @if($d->status->value === 'published')
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-green-50 text-primary border border-green-200 rounded-lg">Published</span>
                                @else
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-gray-100 text-gray-500 border border-gray-200 rounded-lg">{{ ucfirst($d->status->value) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($d->operational_status->value === 'open')
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-250 rounded-lg">Buka</span>
                                @elseif($d->operational_status->value === 'maintenance')
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-250 rounded-lg">Pemeliharaan</span>
                                @else
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-250 rounded-lg">Tutup</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($d) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Detail</span>
                                    </button>
                                    <button @click="$dispatch('open-gallery-modal', {{ json_encode($d->load('destinationGalleries')) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Kelola Galeri">
                                        <span class="material-symbols-rounded text-[18px]">photo_library</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Kelola Galeri</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($d) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($d) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-medium">Belum ada destinasi wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($destinations->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $destinations->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-lg p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Destinasi Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.master.destination.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Destinasi</label>
                        <input type="text" name="destination_name" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Kategori Wisata</label>
                            <select name="category" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Dusun Relasi</label>
                            <select name="hamlet_id" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                                @foreach($hamlets as $h)
                                    <option value="{{ $h->id }}">{{ $h->hamlet_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Harga Tiket Masuk (Rp)</label>
                            <input type="number" name="ticket_price" required min="0" value="10000" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Kapasitas Maksimal harian</label>
                            <input type="number" name="capacity_limit" required min="1" value="100" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Latitude</label>
                            <input type="number" step="any" name="latitude" placeholder="-7.25" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Longitude</label>
                            <input type="number" step="any" name="longitude" placeholder="108.12" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Status Publikasi</label>
                            <select name="status" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="review">Review</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Status Operasional</label>
                            <select name="operational_status" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="open">Buka</option>
                                <option value="closed">Tutup</option>
                                <option value="maintenance">Pemeliharaan</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Alamat Destinasi</label>
                        <input type="text" name="address" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Jam Operasional</label>
                        <input type="text" name="opening_hours" value="08.00 - 17.00 WIB" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi Singkat</label>
                        <input type="text" name="short_description" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi Lengkap</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>

                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Foto Destinasi Utama (Thumbnail)</label>
                        <input type="file" name="featured_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-24 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>

                    {{-- Fasilitas Checkbox --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Fasilitas Tersedia</label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($availableFacilities as $facility)
                                <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility }}" class="rounded text-primary focus:ring-primary/20 border-gray-250 w-4 h-4">
                                    <span>{{ ucfirst(str_replace('_', ' ', $facility)) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="destToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="destToEdit = null" class="bg-white rounded-3xl w-full max-w-lg p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Destinasi Wisata</h3>
                    <button @click="destToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="destToEdit ? `/admin/master/destination/${destToEdit.id}` : '#'" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Destinasi</label>
                        <input type="text" name="destination_name" required :value="destToEdit ? destToEdit.destination_name : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Kategori Wisata</label>
                            <select name="category" required :value="destToEdit ? destToEdit.category : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Dusun Relasi</label>
                            <select name="hamlet_id" required :value="destToEdit ? destToEdit.hamlet_id : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                                @foreach($hamlets as $h)
                                    <option value="{{ $h->id }}">{{ $h->hamlet_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Harga Tiket Masuk (Rp)</label>
                            <input type="number" name="ticket_price" required min="0" :value="destToEdit ? destToEdit.ticket_price : 0" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Kapasitas Maksimal harian</label>
                            <input type="number" name="capacity_limit" required min="1" :value="destToEdit ? destToEdit.capacity_limit : 100" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Latitude</label>
                            <input type="number" step="any" name="latitude" :value="destToEdit ? destToEdit.latitude : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Longitude</label>
                            <input type="number" step="any" name="longitude" :value="destToEdit ? destToEdit.longitude : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Status Publikasi</label>
                            <select name="status" :value="destToEdit ? destToEdit.status : 'published'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="review">Review</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Status Operasional</label>
                            <select name="operational_status" :value="destToEdit ? destToEdit.operational_status : 'open'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="open">Buka</option>
                                <option value="closed">Tutup</option>
                                <option value="maintenance">Pemeliharaan</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Alamat Destinasi</label>
                        <input type="text" name="address" :value="destToEdit ? destToEdit.address : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Jam Operasional</label>
                        <input type="text" name="opening_hours" :value="destToEdit ? destToEdit.opening_hours : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi Singkat</label>
                        <input type="text" name="short_description" :value="destToEdit ? destToEdit.short_description : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi Lengkap</label>
                        <textarea name="description" rows="3" :value="destToEdit ? destToEdit.description : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>

                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ganti Foto Destinasi Utama (Thumbnail)</label>
                        <template x-if="!preview && destToEdit && destToEdit.featured_image">
                            <div class="mb-2">
                                <img :src="destToEdit.featured_image" class="w-24 h-16 object-cover rounded-xl border border-gray-200" />
                            </div>
                        </template>
                        <input type="file" name="featured_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50" />
                        <template x-if="preview">
                            <div class="mt-2">
                                <span class="text-[10px] text-gray-400 font-semibold block mb-1">Pratinjau Foto Baru:</span>
                                <img :src="preview" class="w-24 h-16 object-cover rounded-xl border border-gray-200" />
                            </div>
                        </template>
                    </div>

                    {{-- Fasilitas Checkbox --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Fasilitas Tersedia</label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($availableFacilities as $facility)
                                <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility }}" :checked="destToEdit && destToEdit.facilities && destToEdit.facilities.includes('{{ $facility }}')" class="rounded text-primary focus:ring-primary/20 border-gray-250 w-4 h-4">
                                    <span>{{ ucfirst(str_replace('_', ' ', $facility)) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="destToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL ── --}}
        <div x-show="destToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="destToView = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Detail Destinasi</h3>
                    <button @click="destToView = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="space-y-3 text-xs font-semibold text-text-app">
                    <template x-if="destToView && destToView.featured_image">
                        <div class="mb-2">
                            <img :src="destToView.featured_image" class="w-full h-40 object-cover rounded-2xl border border-gray-200 shadow-3xs" />
                        </div>
                    </template>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Nama Destinasi</span>
                        <p class="text-gray-700 text-sm mt-0.5 font-bold text-primary" x-text="destToView ? destToView.destination_name : ''"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Kategori</span>
                            <p class="text-gray-700 mt-0.5" x-text="destToView ? destToView.category : '-'"></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Relasi Dusun</span>
                            <p class="text-gray-700 mt-0.5" x-text="destToView && destToView.hamlet_relation ? destToView.hamlet_relation.hamlet_name : '-'"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Tiket Masuk</span>
                            <p class="text-gray-700 mt-0.5 font-bold text-emerald-700" x-text="destToView ? 'Rp ' + Number(destToView.ticket_price).toLocaleString() : '-'"></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Kapasitas Harian</span>
                            <p class="text-gray-700 mt-0.5" x-text="destToView ? destToView.capacity_limit + ' orang' : '-'"></p>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Jam Operasional</span>
                        <p class="text-gray-700 mt-0.5" x-text="destToView ? destToView.opening_hours : '-'"></p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Fasilitas</span>
                        <div class="flex flex-wrap gap-1.5 mt-1">
                            <template x-if="destToView && destToView.facilities">
                                <template x-for="fac in destToView.facilities">
                                    <span class="px-2 py-0.5 bg-green-50 text-primary border border-green-150 rounded text-[9px] font-bold uppercase" x-text="fac.replace('_', ' ')"></span>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="destToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── MANAGE GALLERY MODAL ── --}}
        <div x-show="destGalleryToManage !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="destGalleryToManage = null" class="bg-white rounded-3xl w-full max-w-2xl p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-text-app">Kelola Galeri Destinasi</h3>
                        <p class="text-[11px] text-gray-500 font-semibold" x-text="destGalleryToManage ? destGalleryToManage.destination_name : ''"></p>
                    </div>
                    <button @click="destGalleryToManage = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>

                {{-- Upload Form --}}
                <form method="POST" :action="destGalleryToManage ? `/admin/master/destination/${destGalleryToManage.id}/gallery` : '#'" enctype="multipart/form-data" class="p-4 bg-gray-50/50 border border-gray-150 rounded-2xl space-y-3">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-700 uppercase block">Tambah Foto Galeri Baru (Dapat Pilih Banyak)</label>
                        <input type="file" name="images[]" multiple accept="image/*" required class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50" />
                        <span class="text-[9px] text-gray-400 block mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB per gambar.</span>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-3.5 py-1.5 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-bold transition flex items-center gap-1">
                            <span class="material-symbols-rounded text-sm">cloud_upload</span> Unggah Foto
                        </button>
                    </div>
                </form>

                <hr class="border-gray-150" />

                {{-- Photo Grid --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-gray-400 uppercase block">Foto Galeri Saat Ini</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <template x-if="destGalleryToManage && destGalleryToManage.destination_galleries && destGalleryToManage.destination_galleries.length === 0">
                            <p class="col-span-full py-8 text-center text-gray-400 font-semibold text-xs">Belum ada foto galeri.</p>
                        </template>
                        <template x-if="destGalleryToManage">
                            <template x-for="img in destGalleryToManage.destination_galleries" :key="img.id">
                                <div class="relative rounded-xl overflow-hidden border border-gray-150 bg-gray-50 aspect-video flex flex-col justify-between group">
                                    <img :src="img.image_path" class="w-full h-full object-cover" />
                                    
                                    {{-- Badges / Overlay Actions --}}
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-2">
                                        <div class="flex justify-end gap-1">
                                            {{-- Delete Button --}}
                                            <form method="POST" :action="`/admin/master/destination/gallery/${img.id}`" @submit.prevent="if (confirm('Hapus foto ini?')) $el.submit()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-6 h-6 rounded bg-red-600 text-white flex items-center justify-center hover:bg-red-700 transition" title="Hapus">
                                                    <span class="material-symbols-rounded text-sm">delete</span>
                                                </button>
                                            </form>
                                        </div>

                                        <div class="flex justify-center">
                                            {{-- Make Thumbnail Button --}}
                                            <form method="POST" :action="`/admin/master/destination/${destGalleryToManage.id}/gallery/${img.id}/featured`">
                                                @csrf
                                                <button type="submit" class="px-2 py-0.5 rounded text-[8px] font-bold transition"
                                                    :class="destGalleryToManage.featured_image === img.image_path ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'">
                                                    <span x-text="destGalleryToManage.featured_image === img.image_path ? 'Thumbnail Utama' : 'Set Jadi Thumbnail'"></span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- Tiny indicator badge if it is thumbnail --}}
                                    <div x-show="destGalleryToManage.featured_image === img.image_path" class="absolute bottom-2 left-2 px-1.5 py-0.5 bg-emerald-600/90 text-white text-[8px] font-bold rounded">
                                        Thumbnail
                                    </div>
                                </div>
                            </template>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="destToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="destToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Destinasi Wisata?</h3>
                    <p class="text-xs text-gray-500 mt-1">Seluruh data riwayat tiket check-in destinasi ini akan tetap diarsipkan, namun tidak dapat diakses langsung.</p>
                </div>
                <form method="POST" :action="destToDelete ? `/admin/master/destination/${destToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="destToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
