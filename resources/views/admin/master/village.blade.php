<x-layouts.dashboard>
    <x-slot:title>Data Desa - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Master Data — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Profil Desa Santanamekar</h1>
            </div>
        </div>
    </x-slot:header>

    <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-6">
        <form method="POST" action="{{ route('admin.master.village.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Desa --}}
                <div class="space-y-1.5">
                    <label for="village_name" class="text-xs font-bold text-gray-700 block">Nama Desa</label>
                    <input type="text" id="village_name" name="village_name" value="{{ old('village_name', $village->village_name) }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                    @error('village_name') <p class="text-[10px] text-red-600 font-semibold">{{ $message }}</p> @enderror
                </div>

                {{-- Kepala Desa & Foto Kepala Desa --}}
                <div class="space-y-4 md:col-span-2 bg-gray-50/50 p-4 rounded-2xl border border-gray-150">
                    <h3 class="font-heading font-extrabold text-xs text-text-app uppercase tracking-wider">Kepala Desa & Foto Resmi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="village_head" class="text-xs font-bold text-gray-700 block">Nama Kepala Desa</label>
                            <input type="text" id="village_head" name="village_head" value="{{ old('village_head', $village->village_head) }}" placeholder="e.g. Drs. H. Ahmad Sanusi" class="w-full px-4 py-2.5 bg-white border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                            @error('village_head') <p class="text-[10px] text-red-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1.5" x-data="{ preview: null, deletePhoto: false }">
                            <label for="village_head_photo" class="text-xs font-bold text-gray-700 block">Foto Kepala Desa (Resmi)</label>
                            <div class="flex items-center gap-3">
                                @if($village->village_head_photo)
                                    <div class="relative group shrink-0" x-show="!deletePhoto">
                                        <img src="{{ $village->village_head_photo }}" alt="Foto Kepala Desa" class="w-12 h-14 object-cover rounded-xl border border-gray-200 shadow-3xs" />
                                        <button type="button" @click="deletePhoto = true" class="absolute -top-1 -right-1 w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition cursor-pointer" title="Hapus Foto">
                                            <span class="material-symbols-rounded text-xs">close</span>
                                        </button>
                                    </div>
                                @endif
                                <input type="hidden" name="delete_village_head_photo" :value="deletePhoto ? '1' : '0'" />
                                <input type="file" id="village_head_photo" name="village_head_photo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); deletePhoto = false; }" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50 cursor-pointer" />
                            </div>
                            <template x-if="preview && !deletePhoto">
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="text-[10px] text-gray-400 font-semibold">Pratinjau:</span>
                                    <img :src="preview" class="w-12 h-14 object-cover rounded-xl border border-gray-200 shadow-3xs" />
                                </div>
                            </template>
                            @error('village_head_photo') <p class="text-[10px] text-red-600 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Kecamatan --}}
                <div class="space-y-1.5">
                    <label for="district" class="text-xs font-bold text-gray-700 block">Kecamatan</label>
                    <input type="text" id="district" name="district" value="{{ old('district', $village->district) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Kabupaten --}}
                <div class="space-y-1.5">
                    <label for="regency" class="text-xs font-bold text-gray-700 block">Kabupaten</label>
                    <input type="text" id="regency" name="regency" value="{{ old('regency', $village->regency) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Provinsi --}}
                <div class="space-y-1.5">
                    <label for="province" class="text-xs font-bold text-gray-700 block">Provinsi</label>
                    <input type="text" id="province" name="province" value="{{ old('province', $village->province) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Kode Pos --}}
                <div class="space-y-1.5">
                    <label for="postal_code" class="text-xs font-bold text-gray-700 block">Kode Pos</label>
                    <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $village->postal_code) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Luas Wilayah --}}
                <div class="space-y-1.5">
                    <label for="area_km2" class="text-xs font-bold text-gray-700 block">Luas Wilayah (km²)</label>
                    <input type="number" step="0.01" id="area_km2" name="area_km2" value="{{ old('area_km2', $village->area_km2) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Foto Profil Utama Desa --}}
                <div class="space-y-1.5" x-data="{ preview: null }">
                    <label for="featured_image" class="text-xs font-bold text-gray-700 block">Foto Utama Profil Desa</label>
                    <div class="flex items-center gap-4">
                        @if($village->featured_image)
                            <img src="{{ $village->featured_image }}" alt="Foto Utama" class="w-16 h-12 object-cover rounded-lg border border-gray-200" />
                        @endif
                        <input type="file" id="featured_image" name="featured_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result }; reader.readAsDataURL(file); }" class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-green-50 file:text-primary hover:file:bg-green-100/50" />
                    </div>
                    <template x-if="preview">
                        <div class="mt-2">
                            <span class="text-[10px] text-gray-400 font-semibold block mb-1">Pratinjau Foto Baru:</span>
                            <img :src="preview" class="w-32 h-20 object-cover rounded-xl border border-gray-200" />
                        </div>
                    </template>
                </div>

                {{-- Alamat --}}
                <div class="space-y-1.5 md:col-span-2">
                    <label for="address" class="text-xs font-bold text-gray-700 block">Alamat Kantor Desa</label>
                    <textarea id="address" name="address" rows="3" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app">{{ old('address', $village->address) }}</textarea>
                </div>
            </div>

            <hr class="border-gray-150">

            {{-- Deskripsi, Visi, Misi --}}
            <div class="space-y-6">
                <div class="space-y-1.5">
                    <label for="description" class="text-xs font-bold text-gray-700 block">Deskripsi / Sejarah Singkat Desa</label>
                    <textarea id="description" name="description" rows="5" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app">{{ old('description', $village->description) }}</textarea>
                </div>

                <div class="space-y-1.5">
                    <label for="vision" class="text-xs font-bold text-gray-700 block">Visi Desa</label>
                    <textarea id="vision" name="vision" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app">{{ old('vision', $village->vision) }}</textarea>
                </div>

                {{-- Misi Desa (Dynamic Fields) --}}
                <div class="space-y-3" x-data="{ 
                    missions: {{ json_encode($village->mission ?: [['title' => '', 'desc' => '']]) }},
                    addMission() { this.missions.push({ title: '', desc: '' }) },
                    removeMission(idx) { this.missions.splice(idx, 1) }
                }">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold text-gray-700">Misi Desa</label>
                        <button type="button" @click="addMission()" class="px-2.5 py-1 text-[10px] bg-green-50 text-primary border border-green-200 rounded-lg font-bold flex items-center gap-1 hover:bg-green-100/50 transition">
                            <span class="material-symbols-rounded text-xs">add</span> Tambah Misi
                        </button>
                    </div>

                    <template x-for="(mission, index) in missions" :key="index">
                        <div class="p-4 bg-gray-50/50 border border-gray-150 rounded-2xl space-y-3 relative">
                            <button type="button" @click="removeMission(index)" class="absolute top-3 right-3 text-red-500 hover:text-red-700">
                                <span class="material-symbols-rounded text-base">delete</span>
                            </button>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="md:col-span-1 space-y-1">
                                    <span class="text-[10px] font-bold text-gray-400 block uppercase" x-text="'Misi #' + (index + 1) + ' Judul' "></span>
                                    <input type="text" name="mission_titles[]" x-model="mission.title" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                                </div>
                                <div class="md:col-span-2 space-y-1">
                                    <span class="text-[10px] font-bold text-gray-400 block uppercase">Penjelasan / Deskripsi Misi</span>
                                    <input type="text" name="mission_descs[]" x-model="mission.desc" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <span class="material-symbols-rounded text-sm">save</span> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
