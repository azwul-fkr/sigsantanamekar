<x-layouts.dashboard>
    <x-slot:title>Kelola Berita - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">CMS — Konten Website</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Berita & Pengumuman</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">add</span> Buat Berita
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        newsToEdit: null,
        newsToView: null,
        newsToDelete: null
    }"
    @open-edit-modal.window="newsToEdit = $event.detail"
    @open-detail-modal.window="newsToView = $event.detail"
    @open-delete-modal.window="newsToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Thumbnail</th>
                        <th class="py-4 px-6">Judul Berita</th>
                        <th class="py-4 px-6">Ringkasan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Tanggal Publish</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($news as $n)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                <img src="{{ $n->featured_image }}" class="w-12 h-12 object-cover rounded-xl border border-gray-200" />
                            </td>
                            <td class="py-4 px-6 font-bold text-primary max-w-xs truncate">{{ $n->title }}</td>
                            <td class="py-4 px-6 text-gray-500 max-w-xs truncate">{{ $n->excerpt }}</td>
                            <td class="py-4 px-6">
                                @if($n->status->value === 'published')
                                    <span class="px-2 py-0.5 bg-green-50 text-primary border border-green-150 rounded text-[10px] font-bold">Published</span>
                                @elseif($n->status->value === 'draft')
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-400 border border-gray-200 rounded text-[10px] font-bold">Draft</span>
                                @else
                                    <span class="px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded text-[10px] font-bold">{{ ucfirst($n->status->value) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-mono text-gray-500 text-[10px]">{{ $n->published_at ? \Carbon\Carbon::parse($n->published_at)->translatedFormat('d M Y H:i') : '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($n) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Detail</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($n) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($n) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-medium">Belum ada berita terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($news->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $news->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-lg p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Buat Berita Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.content.news.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Berita</label>
                        <input type="text" name="title" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ringkasan / Excerpt</label>
                        <input type="text" name="excerpt" required placeholder="Tulis ringkasan singkat maksimal 300 karakter..." class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Isi Konten Berita</label>
                        <textarea name="content" rows="6" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                            <select name="status" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="review">Review</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Tanggal Publish</label>
                            <input type="datetime-local" name="published_at" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Foto Thumbnail</label>
                        <input type="file" name="image" required accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EDIT MODAL ── --}}
        <div x-show="newsToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="newsToEdit = null" class="bg-white rounded-3xl w-full max-w-lg p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Berita</h3>
                    <button @click="newsToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="newsToEdit ? `/admin/content/news/${newsToEdit.id}` : '#'" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Judul Berita</label>
                        <input type="text" name="title" required :value="newsToEdit ? newsToEdit.title : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ringkasan / Excerpt</label>
                        <input type="text" name="excerpt" required :value="newsToEdit ? newsToEdit.excerpt : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Isi Konten Berita</label>
                        <textarea name="content" rows="6" required :value="newsToEdit ? newsToEdit.content : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                            <select name="status" :value="newsToEdit ? newsToEdit.status : 'published'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="review">Review</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Tanggal Publish</label>
                            <input type="datetime-local" name="published_at" :value="newsToEdit && newsToEdit.published_at ? newsToEdit.published_at.slice(0,16) : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ganti Foto Thumbnail</label>
                        <input type="file" name="image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                        <template x-if="!preview && newsToEdit">
                            <img :src="newsToEdit.featured_image" class="w-full h-32 object-cover rounded-xl mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="newsToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL (PREVIEW) ── --}}
        <div x-show="newsToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="newsToView = null" class="bg-white rounded-3xl w-full max-w-xl p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Pratinjau Artikel Berita</h3>
                    <button @click="newsToView = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="space-y-4 text-xs font-semibold text-text-app">
                    <div x-show="newsToView && newsToView.featured_image">
                        <img :src="newsToView ? newsToView.featured_image : ''" class="w-full h-56 object-cover rounded-2xl border border-gray-200 shadow-3xs" />
                    </div>
                    <div>
                        <span class="text-[9px] font-bold text-primary uppercase tracking-widest block" x-text="newsToView && newsToView.published_at ? newsToView.published_at.slice(0,10) : ''"></span>
                        <h2 class="font-heading text-lg font-extrabold text-text-app mt-1 leading-snug" x-text="newsToView ? newsToView.title : ''"></h2>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Ringkasan</span>
                        <p class="text-gray-500 italic leading-relaxed mt-1" x-text="newsToView ? newsToView.excerpt : ''"></p>
                    </div>
                    <hr class="border-gray-150">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase mb-1">Isi Artikel</span>
                        <p class="text-gray-700 leading-relaxed font-medium whitespace-pre-line text-xs" x-text="newsToView ? newsToView.content : ''"></p>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="newsToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="newsToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="newsToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Artikel Berita?</h3>
                    <p class="text-xs text-gray-500 mt-1">Langkah ini permanen dan akan menghapus berita dari database.</p>
                </div>
                <form method="POST" :action="newsToDelete ? `/admin/content/news/${newsToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="newsToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
