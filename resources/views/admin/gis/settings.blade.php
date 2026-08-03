<x-layouts.dashboard>
    <x-slot:title>Pengaturan GIS - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">GIS — Desa Wisata</p>
            <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Pengaturan GIS</h1>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs p-6 max-w-lg text-left">
        <h2 class="font-heading font-extrabold text-sm text-text-app mb-6 pb-3 border-b border-gray-100">Konfigurasi Peta Interaktif</h2>
        
        <form method="POST" action="{{ route('admin.gis.settings.update') }}" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Latitude Default Center</label>
                    <input type="number" step="any" name="center_lat" required value="{{ $settings['center_lat'] }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Longitude Default Center</label>
                    <input type="number" step="any" name="center_lng" required value="{{ $settings['center_lng'] }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase">Default Zoom Level</label>
                <input type="number" name="zoom" required min="1" max="20" value="{{ $settings['zoom'] }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                <span class="text-[9px] text-gray-400 block mt-1">Nilai berkisar antara 1 (paling jauh) dan 20 (paling dekat).</span>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase">Gaya Tampilan Marker</label>
                <select name="style" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                    <option value="standard" {{ $settings['style'] === 'standard' ? 'selected' : '' }}>Standard Pulse Marker</option>
                    <option value="flat" {{ $settings['style'] === 'flat' ? 'selected' : '' }}>Flat Solid Pin</option>
                    <option value="creative" {{ $settings['style'] === 'creative' ? 'selected' : '' }}>Creative Custom Silhouette</option>
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase">Pengaturan Layout Popup</label>
                <select name="popup" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app">
                    <option value="standard" {{ $settings['popup'] === 'standard' ? 'selected' : '' }}>Standard Detail Popup (Rekomendasi)</option>
                    <option value="compact" {{ $settings['popup'] === 'compact' ? 'selected' : '' }}>Compact Simple Information</option>
                    <option value="extended" {{ $settings['popup'] === 'extended' ? 'selected' : '' }}>Extended Large Card</option>
                </select>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
