<x-layouts.dashboard>
    <x-slot:title>Hero Section - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">CMS — Konten Website</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Hero Section Homepage</h1>
            </div>
        </div>
    </x-slot:header>

    <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-6">
        <div>
            <h3 class="font-heading font-extrabold text-sm text-text-app">Konfigurasi Banner Hero Statis</h3>
            <p class="text-[11px] text-gray-400 mt-1">Hero section akan ditampilkan di Homepage jika tidak ada banner homepage yang diset aktif.</p>
        </div>

        <form method="POST" action="{{ route('admin.content.hero.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Hero --}}
                <div class="space-y-1.5 md:col-span-2">
                    <label for="title" class="text-xs font-bold text-gray-700 block">Judul Utama Hero</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $title) }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                    @error('title') <p class="text-[10px] text-red-600 font-semibold">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi Hero --}}
                <div class="space-y-1.5 md:col-span-2">
                    <label for="description" class="text-xs font-bold text-gray-700 block">Penjelasan / Deskripsi Hero</label>
                    <textarea id="description" name="description" rows="4" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app">{{ old('description', $desc) }}</textarea>
                    @error('description') <p class="text-[10px] text-red-600 font-semibold">{{ $message }}</p> @enderror
                </div>

                {{-- CTA Text --}}
                <div class="space-y-1.5">
                    <label for="cta_text" class="text-xs font-bold text-gray-700 block">Teks Tombol CTA</label>
                    <input type="text" id="cta_text" name="cta_text" value="{{ old('cta_text', $cta_text) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- CTA Link --}}
                <div class="space-y-1.5">
                    <label for="cta_link" class="text-xs font-bold text-gray-700 block">Link Tujuan CTA</label>
                    <input type="text" id="cta_link" name="cta_link" value="{{ old('cta_link', $cta_link) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Background Image --}}
                <div class="space-y-1.5 md:col-span-2" x-data="{ preview: null }">
                    <label for="background" class="text-xs font-bold text-gray-700 block">Ganti Foto Background</label>
                    <input type="file" id="background" name="background" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition" />
                    
                    <div class="mt-3">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase mb-1">Pratinjau Background</span>
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-48 object-cover rounded-2xl border border-gray-200" />
                        </template>
                        <template x-if="!preview && '{{ $bg }}'">
                            <img src="{{ $bg }}" class="w-full h-48 object-cover rounded-2xl border border-gray-200" />
                        </template>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <span class="material-symbols-rounded text-sm">save</span> Simpan Perubahan Hero
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
