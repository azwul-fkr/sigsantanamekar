<x-layouts.dashboard>
    <x-slot:title>Data Dusun - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Master Data — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Daftar Dusun</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">add</span> Tambah Dusun
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        hamletToEdit: null,
        hamletToView: null,
        hamletToDelete: null
    }"
    @open-edit-modal.window="hamletToEdit = $event.detail"
    @open-detail-modal.window="hamletToView = $event.detail"
    @open-delete-modal.window="hamletToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Nama Dusun</th>
                        <th class="py-4 px-6">Kepala Dusun</th>
                        <th class="py-4 px-6">Luas Wilayah</th>
                        <th class="py-4 px-6">Total Populasi</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($hamlets as $hamlet)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-primary">{{ $hamlet->hamlet_name }}</td>
                            <td class="py-4 px-6">{{ $hamlet->head_name ?? '-' }}</td>
                            <td class="py-4 px-6">{{ $hamlet->area_km2 ? $hamlet->area_km2 . ' km²' : '-' }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 bg-green-50 text-primary border border-green-100 rounded text-[10px] font-bold">
                                    {{ number_format($hamlet->population ?? 0) }} Jiwa
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($hamlet) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Detail</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($hamlet) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($hamlet) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400 font-medium">Belum ada data dusun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($hamlets->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $hamlets->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Dusun Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.master.hamlet.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Dusun</label>
                        <input type="text" name="hamlet_name" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Kepala Dusun</label>
                        <input type="text" name="head_name" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Luas (km²)</label>
                            <input type="number" step="0.01" name="area_km2" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Populasi</label>
                            <input type="number" name="population" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi Dusun</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="hamletToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="hamletToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Dusun</h3>
                    <button @click="hamletToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="hamletToEdit ? `/admin/master/hamlet/${hamletToEdit.id}` : '#'" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Dusun</label>
                        <input type="text" name="hamlet_name" required :value="hamletToEdit ? hamletToEdit.hamlet_name : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Kepala Dusun</label>
                        <input type="text" name="head_name" :value="hamletToEdit ? hamletToEdit.head_name : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Luas (km²)</label>
                            <input type="number" step="0.01" name="area_km2" :value="hamletToEdit ? hamletToEdit.area_km2 : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Populasi</label>
                            <input type="number" name="population" :value="hamletToEdit ? hamletToEdit.population : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Deskripsi Dusun</label>
                        <textarea name="description" rows="3" :value="hamletToEdit ? hamletToEdit.description : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-text-app"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="hamletToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL ── --}}
        <div x-show="hamletToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="hamletToView = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Detail Dusun</h3>
                    <button @click="hamletToView = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="space-y-3 text-xs font-semibold text-text-app">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Nama Dusun</span>
                        <p class="text-gray-700 text-sm mt-0.5" x-text="hamletToView ? hamletToView.hamlet_name : ''"></p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Kepala Dusun</span>
                        <p class="text-gray-700 mt-0.5" x-text="hamletToView && hamletToView.head_name ? hamletToView.head_name : '-'"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Luas Wilayah</span>
                            <p class="text-gray-700 mt-0.5" x-text="hamletToView && hamletToView.area_km2 ? hamletToView.area_km2 + ' km²' : '-'"></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Total Populasi</span>
                            <p class="text-gray-700 mt-0.5" x-text="hamletToView && hamletToView.population ? hamletToView.population + ' Jiwa' : '-'"></p>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Deskripsi Dusun</span>
                        <p class="text-gray-600 leading-relaxed mt-0.5" x-text="hamletToView && hamletToView.description ? hamletToView.description : 'Tidak ada deskripsi.'"></p>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="hamletToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="hamletToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="hamletToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Data Dusun?</h3>
                    <p class="text-xs text-gray-500 mt-1">Langkah ini tidak dapat dibatalkan. Seluruh data RT/RW di dusun ini juga akan terkena dampak.</p>
                </div>
                <form method="POST" :action="hamletToDelete ? `/admin/master/hamlet/${hamletToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="hamletToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
