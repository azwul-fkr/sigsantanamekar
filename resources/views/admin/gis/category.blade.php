<x-layouts.dashboard>
    <x-slot:title>Kategori Marker - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">GIS — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Kategori Marker</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                <span class="material-symbols-rounded text-sm">add</span> Tambah Kategori
            </button>
        </div>
    </x-slot:header>

    @if($errors->has('category_delete'))
        <div class="mb-4 p-4 bg-red-50 border border-red-150 rounded-2xl text-red-650 text-xs font-bold">
            {{ $errors->first('category_delete') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        catToEdit: null,
        catToDelete: null
    }"
    @open-edit-modal.window="catToEdit = $event.detail"
    @open-delete-modal.window="catToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Icon</th>
                        <th class="py-4 px-6">Nama Kategori</th>
                        <th class="py-4 px-6">Deskripsi</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($categories as $c)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                <span class="material-symbols-rounded text-lg text-primary">{{ $c->icon ?? 'location_on' }}</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-primary">{{ $c->category_name }}</td>
                            <td class="py-4 px-6 text-gray-500 font-medium max-w-sm truncate">{{ $c->description ?? '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($c) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group cursor-pointer" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($c) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group cursor-pointer" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-400 font-medium">Belum ada data kategori marker.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $categories->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Kategori Marker</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.gis.category.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Kategori</label>
                        <input type="text" name="category_name" required placeholder="Kantor Desa" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Ikon Marker (Material Symbol)</label>
                        <input type="text" name="icon" required placeholder="account_balance" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                        <span class="text-[9px] text-gray-400 block mt-1">Gunakan nama ikon dari Google Material Symbols (e.g. mosque, school, local_hospital).</span>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi</label>
                        <textarea name="description" rows="3" placeholder="Kategori marker untuk fasilitas..." class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="catToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="catToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Kategori Marker</h3>
                    <button @click="catToEdit = null" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="catToEdit ? `/admin/gis/category/${catToEdit.id}` : '#'" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Kategori</label>
                        <input type="text" name="category_name" required :value="catToEdit ? catToEdit.category_name : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Ikon Marker (Material Symbol)</label>
                        <input type="text" name="icon" required :value="catToEdit ? catToEdit.icon : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi</label>
                        <textarea name="description" rows="3" x-text="catToEdit ? catToEdit.description : ''" class="w-full px-3 py-2 bg-gray-250 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="catToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── HAPUS CONFIRMATION ── --}}
        <div x-show="catToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="catToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-650 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded">delete_forever</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Kategori Marker?</h3>
                    <p class="text-xs text-gray-400 mt-1 leading-relaxed">Tindakan ini tidak dapat dibatalkan. Kategori Marker yang tidak memiliki marker tertaut akan terhapus permanen.</p>
                </div>
                <form method="POST" :action="catToDelete ? `/admin/gis/category/${catToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2 pt-2">
                        <button type="button" @click="catToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-650 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
