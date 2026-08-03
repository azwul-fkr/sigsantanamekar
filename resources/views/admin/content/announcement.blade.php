<x-layouts.dashboard>
    <x-slot:title>Pengumuman - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">CMS — Konten Website</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Pengumuman Resmi</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">campaign</span> Buat Pengumuman
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        annToEdit: null,
        annToView: null,
        annToDelete: null
    }"
    @open-edit-modal.window="annToEdit = $event.detail"
    @open-detail-modal.window="annToView = $event.detail"
    @open-delete-modal.window="annToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Judul</th>
                        <th class="py-4 px-6">Isi Singkat</th>
                        <th class="py-4 px-6">Prioritas</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Tanggal Dibuat</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($announcements as $a)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-primary max-w-xs truncate">{{ $a->title }}</td>
                            <td class="py-4 px-6 text-gray-500 max-w-xs truncate">{{ Str::limit($a->content, 60) }}</td>
                            <td class="py-4 px-6">
                                @if($a->priority === 'high')
                                    <span class="px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-150 rounded text-[9px] font-bold uppercase">High</span>
                                @elseif($a->priority === 'medium')
                                    <span class="px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-150 rounded text-[9px] font-bold uppercase">Medium</span>
                                @else
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-150 rounded text-[9px] font-bold uppercase">Low</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($a->status === 'published')
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-green-50 text-primary border border-green-200 rounded-lg">Published</span>
                                @else
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-gray-100 text-gray-400 border border-gray-250 rounded-lg">Draft</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-mono text-gray-500 text-[10px]">{{ \Carbon\Carbon::parse($a->created_at)->translatedFormat('d M Y') }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($a) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Detail</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($a) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($a) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-medium">Belum ada pengumuman terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($announcements->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $announcements->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Buat Pengumuman Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.content.announcement.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Pengumuman</label>
                        <input type="text" name="title" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Prioritas</label>
                            <select name="priority" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="low">Low (Biru)</option>
                                <option value="medium" selected>Medium (Kuning)</option>
                                <option value="high">High (Merah)</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                            <select name="status" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Isi Pengumuman</label>
                        <textarea name="content" rows="5" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="annToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="annToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Pengumuman</h3>
                    <button @click="annToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="annToEdit ? `/admin/content/announcement/${annToEdit.id}` : '#'" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Pengumuman</label>
                        <input type="text" name="title" required :value="annToEdit ? annToEdit.title : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Prioritas</label>
                            <select name="priority" :value="annToEdit ? annToEdit.priority : 'medium'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="low">Low (Biru)</option>
                                <option value="medium">Medium (Kuning)</option>
                                <option value="high">High (Merah)</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                            <select name="status" :value="annToEdit ? annToEdit.status : 'published'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Isi Pengumuman</label>
                        <textarea name="content" rows="5" required :value="annToEdit ? annToEdit.content : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="annToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL ── --}}
        <div x-show="annToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="annToView = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Detail Pengumuman</h3>
                    <button @click="annToView = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="space-y-3 text-xs font-semibold text-text-app">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Judul Pengumuman</span>
                        <p class="text-gray-700 text-sm mt-0.5 font-bold text-primary" x-text="annToView ? annToView.title : ''"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Prioritas</span>
                            <p class="mt-0.5">
                                <span class="px-2 py-0.5 text-[9px] font-bold rounded uppercase"
                                      :class="annToView && annToView.priority === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-150' : (annToView && annToView.priority === 'medium' ? 'bg-amber-50 text-amber-700 border border-amber-150' : 'bg-blue-50 text-blue-700 border border-blue-150')"
                                      x-text="annToView ? annToView.priority : ''"></span>
                            </p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Status</span>
                            <p class="mt-0.5">
                                <span class="px-2 py-0.5 text-[9px] font-bold rounded uppercase"
                                      :class="annToView && annToView.status === 'published' ? 'bg-green-50 text-primary border border-green-200' : 'bg-gray-100 text-gray-400 border border-gray-200'"
                                      x-text="annToView ? annToView.status : ''"></span>
                            </p>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Isi Pengumuman</span>
                        <p class="text-gray-600 leading-relaxed mt-0.5 whitespace-pre-line" x-text="annToView ? annToView.content : ''"></p>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="annToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="annToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="annToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Pengumuman?</h3>
                    <p class="text-xs text-gray-500 mt-1">Tindakan ini permanen dan akan menghapus pengumuman dari database.</p>
                </div>
                <form method="POST" :action="annToDelete ? `/admin/content/announcement/${annToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="annToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
