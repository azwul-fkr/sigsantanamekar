<x-layouts.dashboard>
    <x-slot:title>Data Penduduk - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Master Data — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Pengelolaan Kependudukan Desa</h1>
            </div>
        </div>
    </x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Left: Global Stats Form --}}
        <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-6 lg:col-span-1">
            <div>
                <h3 class="font-heading font-extrabold text-sm text-text-app">Ringkasan Statistik Desa</h3>
                <p class="text-[11px] text-gray-400 mt-1">Ubah metrik total populasi kependudukan tingkat desa.</p>
            </div>

            <form method="POST" action="{{ route('admin.master.resident.update') }}" class="space-y-4">
                @csrf
                
                {{-- Total Penduduk --}}
                <div class="space-y-1.5">
                    <label for="total_population" class="text-xs font-bold text-gray-700 block">Total Penduduk Desa</label>
                    <input type="number" id="total_population" name="total_population" value="{{ $totalPopulation }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                {{-- Total KK --}}
                <div class="space-y-1.5">
                    <label for="total_kk" class="text-xs font-bold text-gray-700 block">Total Kepala Keluarga</label>
                    <input type="number" id="total_kk" name="total_kk" value="{{ $totalKK }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-250 rounded-xl text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-semibold text-text-app" />
                </div>

                <hr class="border-gray-100">

                <div>
                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-3">Distribusi per Dusun</h4>
                    <div class="space-y-3">
                        @foreach($hamlets as $h)
                            <div class="space-y-1">
                                <label class="text-[11px] font-semibold text-gray-600 block">{{ $h->hamlet_name }} (Jiwa)</label>
                                <input type="number" name="hamlet_population[{{ $h->id }}]" value="{{ $h->population ?? 0 }}" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center justify-center gap-2 mt-4">
                    <span class="material-symbols-rounded text-sm">save</span> Perbarui Statistik
                </button>
            </form>
        </div>

        {{-- Right: Visual Info & Integrity checks --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Dusun Stats Breakdown Card --}}
            <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Breakdown Wilayah Dusun</h3>
                    <p class="text-[11px] text-gray-400 mt-1">Representasi visual persebaran populasi di Desa Santanamekar.</p>
                </div>

                <div class="space-y-4">
                    @php
                        $sumHamletPop = $hamlets->sum('population');
                    @endphp
                    @foreach($hamlets as $h)
                        @php
                            $percentage = $sumHamletPop > 0 ? round(($h->population / $sumHamletPop) * 100, 1) : 0;
                        @endphp
                        <div class="space-y-1">
                            <div class="flex justify-between items-center text-xs font-semibold">
                                <span class="text-text-app font-bold">{{ $h->hamlet_name }}</span>
                                <span class="text-gray-500 font-bold">{{ number_format($h->population) }} Jiwa ({{ $percentage }}%)</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-primary h-full rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach

                    @if($sumHamletPop != $totalPopulation)
                        <div class="mt-4 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl text-[11px] font-semibold flex items-start gap-2">
                            <span class="material-symbols-rounded text-amber-500 text-base mt-0.5">warning</span>
                            <div>
                                <h5 class="font-bold">Selisih Deteksi Populasi</h5>
                                <p class="text-[10px] text-amber-700 mt-0.5 leading-relaxed">
                                    Jumlah kumulatif populasi dusun ({{ number_format($sumHamletPop) }} Jiwa) tidak sama dengan Total Penduduk Desa yang Anda tetapkan ({{ number_format($totalPopulation) }} Jiwa). Silakan selaraskan metrik demi integritas laporan publik desa.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="mt-4 p-4 bg-emerald-50 border border-emerald-250 text-emerald-800 rounded-2xl text-[11px] font-semibold flex items-start gap-2">
                            <span class="material-symbols-rounded text-emerald-500 text-base">check_circle</span>
                            <div>
                                <h5 class="font-bold">Integritas Data Sempurna</h5>
                                <p class="text-[10px] text-emerald-700 mt-0.5">Seluruh distribusi data populasi tingkat dusun sinkron dengan total populasi desa.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</x-layouts.dashboard>
