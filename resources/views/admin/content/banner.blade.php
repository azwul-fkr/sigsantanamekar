<x-layouts.dashboard>
    <x-slot:title>Banner Homepage - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">CMS — Konten Website</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Banner Homepage</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">add</span> Tambah Banner
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        bannerToEdit: null,
        bannerToView: null,
        bannerToDelete: null
    }"
    @open-edit-modal.window="bannerToEdit = $event.detail"
    @open-detail-modal.window="bannerToView = $event.detail"
    @open-delete-modal.window="bannerToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Gambar</th>
                        <th class="py-4 px-6">Judul</th>
                        <th class="py-4 px-6">Subjudul</th>
                        <th class="py-4 px-6">CTA (Text -> Link)</th>
                        <th class="py-4 px-6">Status Aktif</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($banners as $b)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                <img src="{{ $b->image_path }}" class="w-12 h-12 object-cover rounded-xl border border-gray-200" />
                            </td>
                            <td class="py-4 px-6 font-bold text-primary">{{ $b->title }}</td>
                            <td class="py-4 px-6">{{ $b->subtitle ?? '-' }}</td>
                            <td class="py-4 px-6">
                                @if($b->cta_text)
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-700 border border-gray-250 rounded font-mono text-[10px]">
                                        {{ $b->cta_text }} -> {{ Str::limit($b->cta_link, 15) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($b->is_active)
                                    <span class="px-2 py-0.5 bg-green-50 text-primary border border-green-150 rounded text-[10px] font-bold">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-400 border border-gray-200 rounded text-[10px] font-bold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($b) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Detail</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($b) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($b) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-medium">Belum ada banner homepage.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($banners->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $banners->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Banner Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.content.banner.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Banner</label>
                        <input type="text" name="title" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Subjudul / Deskripsi Singkat</label>
                        <input type="text" name="subtitle" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Text CTA</label>
                            <input type="text" name="cta_text" placeholder="Jelajahi" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Link CTA</label>
                            <input type="text" name="cta_link" placeholder="/destinasi" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Gambar Banner</label>
                        <input type="file" name="image" required accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active_create" value="1" checked class="rounded text-primary focus:ring-primary/20 border-gray-250 w-4 h-4" />
                        <label for="is_active_create" class="text-xs font-bold text-gray-700">Aktifkan langsung (Maksimal 5 banner aktif)</label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="bannerToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="bannerToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Banner</h3>
                    <button @click="bannerToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="bannerToEdit ? `/admin/content/banner/${bannerToEdit.id}` : '#'" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Banner</label>
                        <input type="text" name="title" required :value="bannerToEdit ? bannerToEdit.title : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Subjudul / Deskripsi Singkat</label>
                        <input type="text" name="subtitle" :value="bannerToEdit ? bannerToEdit.subtitle : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Text CTA</label>
                            <input type="text" name="cta_text" :value="bannerToEdit ? bannerToEdit.cta_text : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Link CTA</label>
                            <input type="text" name="cta_link" :value="bannerToEdit ? bannerToEdit.cta_link : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ganti Gambar Banner</label>
                        <input type="file" name="image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                        <template x-if="!preview && bannerToEdit">
                            <img :src="bannerToEdit.image_path" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active_edit" value="1" :checked="bannerToEdit && bannerToEdit.is_active" class="rounded text-primary focus:ring-primary/20 border-gray-250 w-4 h-4" />
                        <label for="is_active_edit" class="text-xs font-bold text-gray-700">Aktifkan banner ini (Maksimal 5 banner aktif)</label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="bannerToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL ── --}}
        <div x-show="bannerToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="bannerToView = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Detail Banner</h3>
                    <button @click="bannerToView = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="space-y-3 text-xs font-semibold text-text-app">
                    <div x-show="bannerToView && bannerToView.image_path">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Gambar Banner</span>
                        <img :src="bannerToView ? bannerToView.image_path : ''" class="w-full h-40 object-cover rounded-xl mt-1 border border-gray-200" />
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Judul</span>
                        <p class="text-gray-700 text-sm mt-0.5 font-bold text-primary" x-text="bannerToView ? bannerToView.title : ''"></p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Subjudul</span>
                        <p class="text-gray-700 mt-0.5" x-text="bannerToView && bannerToView.subtitle ? bannerToView.subtitle : '-'"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Text CTA</span>
                            <p class="text-gray-700 mt-0.5" x-text="bannerToView && bannerToView.cta_text ? bannerToView.cta_text : '-'"></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Link CTA</span>
                            <p class="text-gray-700 mt-0.5" x-text="bannerToView && bannerToView.cta_link ? bannerToView.cta_link : '-'"></p>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Status Aktif</span>
                        <p class="mt-0.5">
                            <span class="px-2 py-0.5 text-[9px] font-bold rounded-lg uppercase"
                                  :class="bannerToView && bannerToView.is_active ? 'bg-green-50 text-primary border border-green-200' : 'bg-gray-100 text-gray-400 border border-gray-200'"
                                  x-text="bannerToView && bannerToView.is_active ? 'Aktif' : 'Nonaktif'"></span>
                        </p>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="bannerToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="bannerToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="bannerToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Banner?</h3>
                    <p class="text-xs text-gray-500 mt-1">Tindakan ini permanen dan akan menghapus banner dari sistem.</p>
                </div>
                <form method="POST" :action="bannerToDelete ? `/admin/content/banner/${bannerToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="bannerToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
