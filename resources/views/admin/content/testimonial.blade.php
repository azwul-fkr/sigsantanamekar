<x-layouts.dashboard>
    <x-slot:title>Testimoni Pengunjung - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">CMS — Konten Website</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Testimoni Pengunjung</h1>
            </div>
            <button @click="$dispatch('open-create-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">rate_review</span> Tambah Testimoni
            </button>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        testToEdit: null,
        testToView: null,
        testToDelete: null
    }"
    @open-edit-modal.window="testToEdit = $event.detail"
    @open-detail-modal.window="testToView = $event.detail"
    @open-delete-modal.window="testToDelete = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Foto</th>
                        <th class="py-4 px-6">Nama Pengunjung</th>
                        <th class="py-4 px-6">Destinasi</th>
                        <th class="py-4 px-6">Rating</th>
                        <th class="py-4 px-6">Isi Ulasan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($testimonials as $t)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                @if($t->photo_path)
                                    <img src="{{ $t->photo_path }}" class="w-10 h-10 rounded-full object-cover border border-gray-200" />
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xs">{{ strtoupper(substr($t->name, 0, 2)) }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-bold text-primary">{{ $t->name }}</td>
                            <td class="py-4 px-6">{{ $t->destination ?? '-' }}</td>
                            <td class="py-4 px-6">
                                <span class="text-amber-500 font-bold text-sm">
                                    {{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-gray-500 max-w-xs truncate">{{ $t->testimonial }}</td>
                            <td class="py-4 px-6">
                                @if($t->status === 'published')
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-green-50 text-primary border border-green-200 rounded-lg">Published</span>
                                @else
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-gray-100 text-gray-400 border border-gray-250 rounded-lg">Draft</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-0.5 border border-gray-150">
                                    <button @click="$dispatch('open-detail-modal', {{ json_encode($t) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-primary hover:shadow-3xs transition relative group" title="Detail">
                                        <span class="material-symbols-rounded text-[18px]">visibility</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Detail</span>
                                    </button>
                                    <button @click="$dispatch('open-edit-modal', {{ json_encode($t) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-amber-600 hover:shadow-3xs transition relative group" title="Edit">
                                        <span class="material-symbols-rounded text-[18px]">edit</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Edit</span>
                                    </button>
                                    <button @click="$dispatch('open-delete-modal', {{ json_encode($t) }})" class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-white hover:text-red-600 hover:shadow-3xs transition relative group" title="Hapus">
                                        <span class="material-symbols-rounded text-[18px]">delete</span>
                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block bg-text-app text-white text-[9px] px-2 py-1 rounded shadow-md whitespace-nowrap z-50">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 font-medium">Belum ada ulasan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $testimonials->links() }}
            </div>
        @endif

        {{-- ── CREATE MODAL ── --}}
        <div x-data="{ open: false }" x-show="open" @open-create-modal.window="open = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="open = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tambah Ulasan Baru</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.content.testimonial.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Nama Pengunjung</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Destinasi Wisata</label>
                            <input type="text" name="destination" placeholder="Curug Blek" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Rating Ulasan (1 - 5 Bintang)</label>
                            <select name="rating" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="5" selected>★★★★★ (5)</option>
                                <option value="4">★★★★☆ (4)</option>
                                <option value="3">★★★☆☆ (3)</option>
                                <option value="2">★★☆☆☆ (2)</option>
                                <option value="1">★☆☆☆☆ (1)</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                        <select name="status" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ulasan / Testimoni</label>
                        <textarea name="testimonial" rows="4" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app"></textarea>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Foto Profil Pengunjung</label>
                        <input type="file" name="photo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-10 h-10 rounded-full object-cover mt-2 border border-gray-200" />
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
        <div x-show="testToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="testToEdit = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Edit Testimoni</h3>
                    <button @click="testToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" :action="testToEdit ? `/admin/content/testimonial/${testToEdit.id}` : '#'" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Nama Pengunjung</label>
                        <input type="text" name="name" required :value="testToEdit ? testToEdit.name : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Destinasi Wisata</label>
                            <input type="text" name="destination" :value="testToEdit ? testToEdit.destination : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase block">Rating</label>
                            <select name="rating" :value="testToEdit ? testToEdit.rating : 5" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                                <option value="5">★★★★★ (5)</option>
                                <option value="4">★★★★☆ (4)</option>
                                <option value="3">★★★☆☆ (3)</option>
                                <option value="2">★★☆☆☆ (2)</option>
                                <option value="1">★☆☆☆☆ (1)</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Status Publikasi</label>
                        <select name="status" :value="testToEdit ? testToEdit.status : 'published'" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ulasan / Testimoni</label>
                        <textarea name="testimonial" rows="4" required :value="testToEdit ? testToEdit.testimonial : ''" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none text-text-app"></textarea>
                    </div>
                    <div class="space-y-1" x-data="{ preview: null }">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block">Ganti Foto Profil</label>
                        <input type="file" name="photo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                        <template x-if="preview">
                            <img :src="preview" class="w-10 h-10 rounded-full object-cover mt-2 border border-gray-200" />
                        </template>
                        <template x-if="!preview && testToEdit && testToEdit.photo_path">
                            <img :src="testToEdit.photo_path" class="w-10 h-10 rounded-full object-cover mt-2 border border-gray-200" />
                        </template>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="testToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── DETAIL MODAL ── --}}
        <div x-show="testToView !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="testToView = null" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Detail Ulasan</h3>
                    <button @click="testToView = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="space-y-3 text-xs font-semibold text-text-app">
                    <div class="flex items-center gap-3">
                        <template x-if="testToView && testToView.photo_path">
                            <img :src="testToView ? testToView.photo_path : ''" class="w-12 h-12 rounded-full object-cover border border-gray-200" />
                        </template>
                        <template x-if="testToView && !testToView.photo_path">
                            <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center font-bold text-gray-500" x-text="testToView ? testToView.name.substring(0,2).toUpperCase() : ''"></div>
                        </template>
                        <div>
                            <h4 class="text-gray-700 text-sm font-bold text-primary" x-text="testToView ? testToView.name : ''"></h4>
                            <p class="text-gray-400 font-semibold" x-text="testToView && testToView.destination ? 'Destinasi: ' + testToView.destination : '-'"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Rating</span>
                            <p class="text-amber-500 font-bold text-sm mt-0.5" x-text="testToView ? '★'.repeat(testToView.rating) + '☆'.repeat(5 - testToView.rating) : ''"></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block uppercase">Status</span>
                            <p class="mt-0.5">
                                <span class="px-2 py-0.5 text-[9px] font-bold rounded uppercase"
                                      :class="testToView && testToView.status === 'published' ? 'bg-green-50 text-primary border border-green-200' : 'bg-gray-100 text-gray-400 border border-gray-200'"
                                      x-text="testToView ? testToView.status : ''"></span>
                            </p>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Ulasan Testimoni</span>
                        <p class="text-gray-600 leading-relaxed mt-0.5 whitespace-pre-line" x-text="testToView ? testToView.testimonial : ''"></p>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="button" @click="testToView = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Tutup</button>
                </div>
            </div>
        </div>

        {{-- ── DELETE CONFIRMATION ── --}}
        <div x-show="testToDelete !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="testToDelete = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <span class="material-symbols-rounded text-2xl">warning</span>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Hapus Testimoni?</h3>
                    <p class="text-xs text-gray-500 mt-1">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <form method="POST" :action="testToDelete ? `/admin/content/testimonial/${testToDelete.id}` : '#'">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-2">
                        <button type="button" @click="testToDelete = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
