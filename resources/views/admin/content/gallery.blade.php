<x-layouts.dashboard>
    <x-slot:title>Kelola Galeri - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">CMS — Konten Website</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Galeri Foto Desa Wisata</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">add_photo_alternate</span> Unggah Foto
            </button>
        </div>
    </x-slot:header>

    <div class="space-y-6" x-data="{ 
        photoToEdit: null,
        photoToDelete: null
    }"
    @open-edit-modal.window="photoToEdit = $event.detail"
    @open-delete-modal.window="photoToDelete = $event.detail"
    >
        {{-- Responsive Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($galleries as $g)
                <div class="bg-white rounded-2xl border border-gray-150 overflow-hidden shadow-3xs flex flex-col justify-between hover:shadow-xs transition duration-300">
                    <div class="relative aspect-video bg-gray-50 overflow-hidden">
                        <img src="{{ $g->image_path }}" class="w-full h-full object-cover" />
                        <span class="absolute top-2 left-2 px-2 py-0.5 bg-black/60 text-white rounded text-[9px] font-bold uppercase tracking-wider">{{ $g->category }}</span>
                    </div>
                    <div class="p-4 space-y-2 flex-grow flex flex-col justify-between">
                        <div class="space-y-1">
                            <h4 class="font-bold text-xs text-text-app line-clamp-1">{{ $g->title }}</h4>
                            <p class="text-[10px] text-gray-400 font-semibold line-clamp-2 leading-relaxed">{{ $g->description ?? 'Tidak ada deskripsi.' }}</p>
                        </div>
                        <div class="border-t border-gray-100 pt-3 mt-3 flex justify-between items-center text-[10px] font-semibold text-gray-500">
                            <span class="flex items-center gap-1"><span class="material-symbols-rounded text-xs">map</span> {{ Str::limit($g->location ?? '-', 12) }}</span>
                            <div class="inline-flex items-center rounded-lg bg-gray-100/85 p-0.5 border border-gray-150 shadow-3xs">
                                <button @click="$dispatch('open-edit-modal', {{ json_encode($g) }})" class="flex items-center justify-center w-7 h-7 rounded bg-transparent text-gray-500 hover:bg-white hover:text-amber-600 transition" title="Edit">
                                    <span class="material-symbols-rounded text-[16px]">edit</span>
                                </button>
                                <button @click="$dispatch('open-delete-modal', {{ json_encode($g) }})" class="flex items-center justify-center w-7 h-7 rounded bg-transparent text-gray-500 hover:bg-white hover:text-red-650 transition" title="Hapus">
                                    <span class="material-symbols-rounded text-[16px]">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 text-center text-gray-400 font-medium border border-gray-150 rounded-3xl">Belum ada foto galeri terdaftar.</div>
            @endforelse
        </div>

        @if($galleries->hasPages())
            <div class="bg-white rounded-3xl border border-gray-150 p-6 shadow-3xs">
                {{ $galleries->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Unggah Foto Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.content.gallery.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Foto</label>
                        <input type="text" name="title" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Kategori Foto</label>
                            <select name="category" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="Alam">Alam</option>
                                <option value="Budaya">Budaya</option>
                                <option value="Aktivitas">Aktivitas</option>
                                <option value="Kuliner">Kuliner</option>
                                <option value="Fasilitas">Fasilitas</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Lokasi / Destinasi Relasi</label>
                            <select name="location" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="">Pilih Destinasi (Opsional)</option>
                                @foreach($destinations as $d)
                                    <option value="{{ $d->destination_name }}">{{ $d->destination_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                        <select name="status" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="review">Review</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Keterangan / Deskripsi Singkat</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Pilih File Foto</label>
                        <input type="file" name="image" required accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Unggah</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="photoToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="photoToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Foto Galeri</h3>
                    <button @click="photoToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="photoToEdit ? `/admin/content/gallery/${photoToEdit.id}` : '#'" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Foto</label>
                        <input type="text" name="title" required :value="photoToEdit ? photoToEdit.title : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Kategori Foto</label>
                            <select name="category" required :value="photoToEdit ? photoToEdit.category : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="Alam">Alam</option>
                                <option value="Budaya">Budaya</option>
                                <option value="Aktivitas">Aktivitas</option>
                                <option value="Kuliner">Kuliner</option>
                                <option value="Fasilitas">Fasilitas</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Lokasi / Destinasi Relasi</label>
                            <select name="location" :value="photoToEdit ? photoToEdit.location : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="">Pilih Destinasi (Opsional)</option>
                                @foreach($destinations as $d)
                                    <option value="{{ $d->destination_name }}">{{ $d->destination_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                        <select name="status" :value="photoToEdit ? photoToEdit.status : 'published'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="review">Review</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Keterangan / Deskripsi Singkat</label>
                        <textarea name="description" rows="3" :value="photoToEdit ? photoToEdit.description : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ganti File Foto</label>
                        <input type="file" name="image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                        <template x-if="!preview && photoToEdit">
                            <img :src="photoToEdit.image_path" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="photoToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="photoToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="photoToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Foto Galeri?</h3>
                    <p class="text-xs text-gray-500 mt-1">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <form method="POST" :action="photoToDelete ? `/admin/content/gallery/${photoToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="photoToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
