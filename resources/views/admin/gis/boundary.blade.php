<x-layouts.dashboard>
    <x-slot:title>Batas Wilayah - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">GIS — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Batas Wilayah</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                <span class="material-symbols-rounded text-sm">add</span> Tambah Batas Wilayah
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        boundaryToEdit: null,
        boundaryToDelete: null
    }"
    @open-edit-modal.window="boundaryToEdit = $event.detail"
    @open-delete-modal.window="boundaryToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Nama Wilayah / Batas</th>
                        <th class="py-4 px-6">Warna Polygon</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($boundaries as $b)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-primary">{{ $b->layer_name }}</td>
                            <td class="py-4 px-6 font-mono text-[10px]">
                                <span class="inline-block w-3.5 h-3.5 rounded-full border border-gray-300 mr-2 align-middle" style="background-color: {{ $b->color_code ?? '#1E3A8A' }}"></span>
                                {{ $b->color_code ?? '#1E3A8A' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold {{ $b->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($b) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group cursor-pointer" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($b) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group cursor-pointer" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-400 font-medium">
                                <div class="flex flex-col items-center justify-center p-6 space-y-2">
                                    <span class="material-symbols-rounded text-3xl text-gray-300">map</span>
                                    <span>Batas wilayah belum tersedia. Silakan unggah koordinat GeoJSON polygon.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($boundaries->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $boundaries->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Batas Wilayah</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.gis.boundary.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="layer_type" value="polygon" />
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Wilayah / Dusun</label>
                        <input type="text" name="layer_name" required placeholder="Batas Administrasi Desa" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Warna Area (HEX Code)</label>
                        <input type="text" name="color_code" placeholder="#1E3A8A" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Data GeoJSON (Polygon)</label>
                        <textarea name="geojson_data" rows="5" placeholder='{ "type": "Feature", "geometry": { "type": "Polygon", "coordinates": [...] } }' class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app"></textarea>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi</label>
                        <textarea name="description" rows="2" placeholder="Batas administrasi sebelah utara..." class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app"></textarea>
                    </div>
                    <div class="flex items-center gap-2 pt-1 text-left">
                        <input type="checkbox" name="is_active" value="1" checked id="is_active_create" class="rounded text-primary focus:ring-primary/20" />
                        <label for="is_active_create" class="text-xs font-bold text-text-app cursor-pointer">Aktifkan Batas Wilayah</label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="boundaryToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="boundaryToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Batas Wilayah</h3>
                    <button @click="boundaryToEdit = null" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="boundaryToEdit ? `/admin/gis/boundary/${boundaryToEdit.id}` : '#'" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="layer_type" value="polygon" />
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Wilayah / Dusun</label>
                        <input type="text" name="layer_name" required :value="boundaryToEdit ? boundaryToEdit.layer_name : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Warna Area (HEX Code)</label>
                        <input type="text" name="color_code" :value="boundaryToEdit ? boundaryToEdit.color_code : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Data GeoJSON (Polygon)</label>
                        <textarea name="geojson_data" rows="5" x-text="boundaryToEdit ? boundaryToEdit.geojson_data : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app"></textarea>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi</label>
                        <textarea name="description" rows="2" x-text="boundaryToEdit ? boundaryToEdit.description : ''" class="w-full px-3 py-2 bg-gray-250 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="flex items-center gap-2 pt-1 text-left">
                        <input type="checkbox" name="is_active" value="1" :checked="boundaryToEdit && boundaryToEdit.is_active" id="is_active_edit" class="rounded text-primary focus:ring-primary/20" />
                        <label for="is_active_edit" class="text-xs font-bold text-text-app cursor-pointer">Aktifkan Batas Wilayah</label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="boundaryToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── HAPUS CONFIRMATION ── --}}
        <div x-show="boundaryToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="boundaryToDelete = null" class="bg-white rounded-3xl w-full max-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-650 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded">delete_forever</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Batas Wilayah?</h3>
                    <p class="text-xs text-gray-400 mt-1 leading-relaxed">Tindakan ini tidak dapat dibatalkan. Batas wilayah ini akan terhapus secara permanen.</p>
                </div>
                <form method="POST" :action="boundaryToDelete ? `/admin/gis/boundary/${boundaryToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2 pt-2">
                        <button type="button" @click="boundaryToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-650 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
