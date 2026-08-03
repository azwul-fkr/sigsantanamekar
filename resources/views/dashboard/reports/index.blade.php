<x-layouts.dashboard>
    <x-slot:title>Laporan Petugas - ExploreSantanaMekar</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Operational Analytics</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Laporan Petugas</h1>
            </div>
            <div class="flex gap-2">
                <button type="button" @click="openFilterModal = true" 
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition shadow-3xs cursor-pointer">
                    <span class="material-symbols-rounded text-base">filter_alt</span>
                    Filter Laporan
                </button>
                <button type="button" @click="openExportModal = true" 
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                    <span class="material-symbols-rounded text-base">download</span>
                    Ekspor Laporan
                </button>
            </div>
        </div>
    </x-slot:header>

    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" defer></script>

    {{-- Global Toast Container --}}
    <div x-data="{ toasts: [] }" 
         @toast.window="toasts.push({ id: Date.now(), message: $event.detail.message, type: $event.detail.type }); setTimeout(() => toasts = toasts.filter(t => t.id !== toasts[0]?.id), 4000)"
         class="fixed bottom-5 right-5 z-[3000] space-y-2 max-w-sm pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="p-4 rounded-xl shadow-lg border text-xs font-semibold flex items-center gap-3 bg-white pointer-events-auto text-text-app"
                 :class="toast.type === 'success' ? 'border-emerald-100 text-emerald-800' : 'border-rose-100 text-rose-800'">
                 <span class="material-symbols-rounded" :class="toast.type === 'success' ? 'text-emerald-500' : 'text-rose-500'" x-text="toast.type === 'success' ? 'check_circle' : 'error'"></span>
                 <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    {{-- Inject Session Messages --}}
    @if(session('success'))
        <div x-init="$nextTick(() => { $dispatch('toast', { message: '{{ session('success') }}', type: 'success' }) })"></div>
    @endif
    @if(session('error'))
        <div x-init="$nextTick(() => { $dispatch('toast', { message: '{{ session('error') }}', type: 'error' }) })"></div>
    @endif

    <div x-data="{ 
            openFilterModal: false, 
            openExportModal: false,
            startDate: '{{ $startDateStr }}',
            endDate: '{{ $endDateStr }}',
            destinationId: '{{ $destinationId }}',
            status: '{{ $status }}'
         }" 
         class="space-y-6">

        {{-- Active Filter Tags Indicator Banner --}}
        @if(request()->anyFilled(['start_date', 'end_date', 'destination_id', 'status']))
            <div class="bg-green-50/60 border border-green-100 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 text-xs font-semibold">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="material-symbols-rounded text-base text-primary">info</span>
                    <span class="text-gray-500">Filter Aktif:</span>
                    <span class="px-2.5 py-1 bg-white border border-green-200 rounded-lg text-primary text-[10px] uppercase font-bold">
                        {{ \Carbon\Carbon::parse($startDateStr)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDateStr)->format('d M Y') }}
                    </span>
                    @if($destinationId)
                        <span class="px-2.5 py-1 bg-white border border-green-200 rounded-lg text-primary text-[10px] uppercase font-bold">
                            {{ $destinations->firstWhere('id', $destinationId)?->destination_name }}
                        </span>
                    @endif
                    @if($status)
                        <span class="px-2.5 py-1 bg-white border border-green-200 rounded-lg text-primary text-[10px] uppercase font-bold">
                            Status: {{ $status === 'approved' ? 'Check-in' : ($status === 'pending' ? 'Menunggu' : ($status === 'rejected' ? 'Batal' : 'Expired')) }}
                        </span>
                    @endif
                </div>
                <a href="{{ route('officer.reports') }}" class="text-[10px] font-bold text-gray-500 hover:text-primary transition flex items-center gap-1">
                    <span class="material-symbols-rounded text-sm">restart_alt</span>
                    Reset Filter
                </a>
            </div>
        @endif

        {{-- ── 1. Statistik Grid ── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            {{-- Total Registrasi --}}
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Registrasi</span>
                    <div class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-primary text-xl">description</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">{{ $totalRegistrations }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Pengajuan formulir registrasi</p>
                </div>
            </div>

            {{-- Total Check-in --}}
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Check-in</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-emerald-600 text-xl">check_circle</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">{{ $totalCheckIn }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Registrasi terverifikasi & masuk</p>
                </div>
            </div>

            {{-- Total Pembatalan --}}
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Batal</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-rose-600 text-xl">cancel</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">{{ $totalCanceled }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Registrasi dibatalkan/ditolak</p>
                </div>
            </div>

            {{-- Total Pengunjung --}}
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Pengunjung</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-blue-600 text-xl">group</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">{{ $totalVisitors }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Orang yang telah check-in</p>
                </div>
            </div>
        </div>

        {{-- ── 2. Crowded vs Sparse Destinations Card ── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 text-xl">
                    🔥
                </div>
                <div class="min-w-0">
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi Terpopuler</span>
                    <h4 class="font-heading font-extrabold text-sm text-text-app truncate mt-0.5" title="{{ $topDestination }}">{{ $topDestination }}</h4>
                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Berdasarkan total tiket check-in periode ini</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 text-xl">
                    🍃
                </div>
                <div class="min-w-0">
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi Paling Sepi</span>
                    <h4 class="font-heading font-extrabold text-sm text-text-app truncate mt-0.5" title="{{ $leastDestination }}">{{ $leastDestination }}</h4>
                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Kunjungan paling minimum</p>
                </div>
            </div>
        </div>

        {{-- ── 3. Charts Area ── --}}
        <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
            <div>
                <h3 class="font-heading font-extrabold text-xs text-text-app">Tren Registrasi vs Check-in Pengunjung</h3>
                <p class="text-[10px] text-gray-400 font-medium mt-0.5">Komparasi jumlah formulir terkirim dengan realisasi check-in pengunjung</p>
            </div>
            <div id="analytics-report-chart" class="min-h-[280px]"></div>
        </div>

        {{-- ── 4. Riwayat Export Panel ── --}}
        <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
            <div>
                <h3 class="font-heading font-extrabold text-sm text-text-app">Riwayat Ekspor Laporan</h3>
                <p class="text-[11px] text-gray-500 mt-1">Daftar log unduhan laporan operasional yang dilakukan oleh petugas wisata.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 font-bold uppercase tracking-wider text-[10px] bg-gray-50/50">
                            <th class="py-3 pl-5">Tanggal Export</th>
                            <th class="py-3">Format File</th>
                            <th class="py-3">Periode</th>
                            <th class="py-3">Filter Terpasang</th>
                            <th class="py-3 pr-5">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 font-medium text-gray-650">
                        @forelse($exportLogs as $log)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 pl-5 text-gray-700 font-bold">
                                    {{ $log->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2 py-0.5 text-[9px] font-extrabold rounded-md uppercase tracking-wider border
                                        {{ $log->format === 'pdf' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                                        {{ strtoupper($log->format) }}
                                    </span>
                                </td>
                                <td class="py-3.5 text-gray-650">{{ $log->period }}</td>
                                <td class="py-3.5 text-gray-500 text-[10px]">
                                    Dst: {{ $log->filters['destination'] ?? 'Semua' }} &bull; St: {{ $log->filters['status'] ?? 'Semua' }}
                                </td>
                                <td class="py-3.5 pr-5 text-gray-600 font-semibold">{{ $log->user->name ?? 'Sistem' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-400 text-xs">Belum ada riwayat ekspor laporan kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── 5. Filter Modal ── --}}
        <div x-show="openFilterModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
             style="display: none;">
             
            <div @click.away="openFilterModal = false" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-gray-100 flex flex-col space-y-4">
                
                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-rounded text-primary">filter_list</span>
                        <h3 class="font-heading font-extrabold text-base text-text-app">Filter Laporan</h3>
                    </div>
                    <button @click="openFilterModal = false" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center cursor-pointer">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <form method="GET" action="{{ route('officer.reports') }}" class="space-y-4 text-xs font-semibold">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Mulai</label>
                            <input type="date" name="start_date" required x-model="startDate"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Selesai</label>
                            <input type="date" name="end_date" required x-model="endDate"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi</label>
                        <select name="destination_id" x-model="destinationId"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                            <option value="">Semua Destinasi</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}">{{ $dest->destination_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Status</label>
                        <select name="status" x-model="status"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                            <option value="">Semua Status</option>
                            <option value="pending">Menunggu</option>
                            <option value="approved">Check-in</option>
                            <option value="rejected">Dibatalkan</option>
                            <option value="expired">Kedaluwarsa</option>
                        </select>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="openFilterModal = false" 
                                class="px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── 6. Export Modal ── --}}
        <div x-show="openExportModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs" 
             style="display: none;">
             
            <div @click.away="openExportModal = false" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-gray-100 flex flex-col space-y-4">
                
                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-green-50 border border-green-100 flex items-center justify-center">
                            <span class="material-symbols-rounded text-primary text-base">download</span>
                        </div>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-text-app">Ekspor Laporan</h3>
                            <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Mengekspor data ke file</p>
                        </div>
                    </div>
                    <button @click="openExportModal = false" class="text-gray-400 hover:text-gray-600 transition focus:outline-none flex items-center justify-center cursor-pointer">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('officer.reports.export') }}" class="space-y-4 text-xs font-semibold">
                    @csrf

                    <!-- Format Pilihan -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Format Laporan</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="border border-gray-200 rounded-xl p-3 flex items-center gap-2.5 cursor-pointer hover:bg-gray-50/50 transition">
                                <input type="radio" name="format" value="pdf" checked class="text-primary focus:ring-primary/20" />
                                <div>
                                    <span class="font-bold text-xs text-text-app block">PDF Document</span>
                                    <span class="text-[9px] text-gray-400 block mt-0.5">Format Cetak Resmi</span>
                                </div>
                            </label>
                            <label class="border border-gray-200 rounded-xl p-3 flex items-center gap-2.5 cursor-pointer hover:bg-gray-50/50 transition">
                                <input type="radio" name="format" value="excel" class="text-primary focus:ring-primary/20" />
                                <div>
                                    <span class="font-bold text-xs text-text-app block">Excel Spreadsheet</span>
                                    <span class="text-[9px] text-gray-400 block mt-0.5">Data Spreadsheet</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Hidden Inputs mapping active values in filters -->
                    <input type="hidden" name="start_date" :value="startDate" />
                    <input type="hidden" name="end_date" :value="endDate" />
                    <input type="hidden" name="destination_id" :value="destinationId" />
                    <input type="hidden" name="status" :value="status" />

                    <p class="text-[10px] text-gray-400 leading-relaxed font-semibold">
                        Laporan akan diekspor sesuai dengan kriteria filter yang sedang aktif di halaman ini.
                    </p>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="openExportModal = false" 
                                class="px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                            Unduh Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Script rendering ApexCharts -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                chart: {
                    type: 'area',
                    height: 280,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.3,
                        opacityTo: 0.05,
                        stops: [0, 90, 100]
                    }
                },
                colors: ['#2E7D32', '#00ACC1'],
                series: [
                    {
                        name: 'Registrasi Masuk',
                        data: @json($chartRegCounts)
                    },
                    {
                        name: 'Pengunjung Check-in',
                        data: @json($chartCheckinCounts)
                    }
                ],
                xaxis: {
                    categories: @json($chartCategories),
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: '#9CA3AF',
                            fontSize: '9px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9CA3AF',
                            fontSize: '9px',
                            fontWeight: 600
                        }
                    }
                },
                grid: {
                    borderColor: '#F3F4F6',
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function (val) { return val + " data" }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    fontSize: '11px',
                    fontWeight: 600,
                    labels: { colors: '#263238' },
                    markers: { radius: 12 }
                }
            };

            // Delayed rendering to ensure libraries loaded and containers sized
            setTimeout(function() {
                var chart = new ApexCharts(document.querySelector("#analytics-report-chart"), options);
                chart.render();
            }, 300);
        });
    </script>
</x-layouts.dashboard>
