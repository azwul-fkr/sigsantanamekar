<x-layouts.dashboard>
    <x-slot:title>Laporan Administrator - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Pusat Analitik & Laporan Global</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Laporan Sistem Administrator</h1>
            </div>
            <div class="flex items-center gap-2">
                <button @click="$dispatch('open-filter-modal')" class="px-4 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                    <span class="material-symbols-rounded text-sm">tune</span> Filter Laporan
                </button>
                <button @click="$dispatch('open-export-modal')" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                    <span class="material-symbols-rounded text-sm">download</span> Ekspor Laporan
                </button>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6" x-data="{ openFilter: false, openExport: false }">
        {{-- Periode Filter Badge Banner --}}
        <div class="bg-emerald-50/70 border border-emerald-150 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3 text-emerald-900 font-semibold">
                <span class="material-symbols-rounded text-primary text-xl">date_range</span>
                <span>Periode Laporan: <strong>{{ \Carbon\Carbon::parse($startDateStr)->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse($endDateStr)->translatedFormat('d M Y') }}</strong></span>
                @if($module !== 'all')
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-primary uppercase">Modul: {{ $module }}</span>
                @endif
            </div>
            <a href="{{ route('admin.reports') }}" class="text-xs text-primary hover:underline font-bold flex items-center gap-1">
                <span class="material-symbols-rounded text-sm">restart_alt</span> Reset Filter
            </a>
        </div>

        {{-- Top Analytics Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Pendaftaran</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-sm">assignment</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app">{{ number_format($totalRegistrations) }}</h3>
                    <p class="text-[10px] text-gray-500 font-semibold mt-1">{{ number_format($totalCheckIn) }} Check-in | {{ number_format($totalCanceled) }} Batal</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Wisatawan</span>
                    <div class="w-8 h-8 rounded-xl bg-green-50 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-sm">groups</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app">{{ number_format($totalVisitors) }}</h3>
                    <p class="text-[10px] text-gray-500 font-semibold mt-1">Wisatawan Terverifikasi (Check-in)</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Konten Website</span>
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-sm">newspaper</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app">{{ number_format($totalContent) }}</h3>
                    <p class="text-[10px] text-gray-500 font-semibold mt-1">{{ $newsCount }} Berita | {{ $galleryCount }} Foto Galeri | {{ $eventCount }} Agenda</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pengguna Sistem</span>
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-sm">manage_accounts</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app">{{ number_format($totalUsers) }}</h3>
                    <p class="text-[10px] text-gray-500 font-semibold mt-1">{{ $adminCount }} Admin | {{ $officerCount }} Petugas Wisata</p>
                </div>
            </div>
        </div>

        {{-- Secondary Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase">
                    <span class="material-symbols-rounded text-primary text-base">landscape</span> Destinasi Wisata
                </div>
                <div class="flex justify-between items-end pt-2">
                    <div>
                        <span class="text-xl font-bold text-text-app">{{ $totalDestinations }}</span>
                        <span class="text-xs text-gray-500 font-medium"> ({{ $activeDestinations }} Aktif)</span>
                    </div>
                    <span class="text-xs font-bold text-primary">Top: {{ $topDestination }}</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase">
                    <span class="material-symbols-rounded text-blue-600 text-base">map</span> GIS & Peta Desa
                </div>
                <div class="flex justify-between items-end pt-2 text-xs">
                    <div>
                        <span class="text-xl font-bold text-text-app">{{ $totalMapLayers }}</span>
                        <span class="text-xs text-gray-500 font-medium"> Layer Peta</span>
                    </div>
                    <span class="text-gray-500 font-medium">{{ $boundaryPolygonsCount }} Batas | {{ $trekkingPathsCount }} Jalur</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase">
                    <span class="material-symbols-rounded text-purple-600 text-base">campaign</span> Komunikasi & CMS
                </div>
                <div class="flex justify-between items-end pt-2 text-xs text-gray-600 font-semibold">
                    <span>{{ $bannerCount }} Banner</span>
                    <span>{{ $announcementCount }} Pengumuman</span>
                    <span>{{ $faqCount }} FAQ</span>
                </div>
            </div>
        </div>

        {{-- ApexChart Chart Card --}}
        <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Tren Pendaftaran & Kunjungan Wisatawan</h3>
                    <p class="text-xs text-gray-400">Grafik perbandingan pendaftaran vs wisatawan terverifikasi pada periode terpilih.</p>
                </div>
            </div>
            <div id="adminReportChart" class="w-full h-72"></div>
        </div>

        {{-- Activity Logs & Export History Table --}}
        <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden space-y-4">
            <div class="px-6 pt-6 pb-2 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Riwayat Ekspor & Aktivitas Laporan</h3>
                    <p class="text-xs text-gray-400">Log pengunduhan laporan PDF dan Excel oleh Administrator dan Petugas.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                            <th class="py-3 px-6">Waktu Ekspor</th>
                            <th class="py-3 px-6">Pengguna (Role)</th>
                            <th class="py-3 px-6">Format File</th>
                            <th class="py-3 px-6">Periode Filter</th>
                            <th class="py-3 px-6">Filter Tambahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                        @forelse($exportLogs as $log)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 px-6 font-mono text-[11px] text-gray-500">
                                    {{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="font-bold text-primary">{{ $log->user?->name ?? 'Sistem Admin' }}</span>
                                    <span class="text-[10px] text-gray-400 font-mono block">@ {{ $log->user?->username ?? 'admin' }}</span>
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="px-2 py-1 rounded-lg text-[9px] font-bold uppercase {{ $log->format === 'pdf' ? 'bg-red-50 text-red-600 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ strtoupper($log->format) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-gray-600 font-mono text-[11px]">
                                    {{ $log->period }}
                                </td>
                                <td class="py-3.5 px-6 text-gray-500 text-[11px]">
                                    @if(is_array($log->filters))
                                        @foreach($log->filters as $k => $v)
                                            <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-[10px] font-semibold text-gray-600 mr-1">{{ ucfirst($k) }}: {{ $v }}</span>
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400 font-medium">Belum ada riwayat aktivitas ekspor laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── FILTER MODAL ── --}}
        <div x-show="openFilter" @open-filter-modal.window="openFilter = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="openFilter = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Filter Laporan Sistem</h3>
                    <button @click="openFilter = false" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="GET" action="{{ route('admin.reports') }}" class="space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-3 text-left">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ $startDateStr }}" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ $endDateStr }}" required class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app" />
                        </div>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Filter Modul</label>
                        <select name="module" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="all" {{ $module === 'all' ? 'selected' : '' }}>Semua Modul Sistem</option>
                            <option value="visitor" {{ $module === 'visitor' ? 'selected' : '' }}>Registrasi & Pengunjung</option>
                            <option value="destination" {{ $module === 'destination' ? 'selected' : '' }}>Destinasi Wisata</option>
                            <option value="content" {{ $module === 'content' ? 'selected' : '' }}>Konten & Informasi CMS</option>
                            <option value="user" {{ $module === 'user' ? 'selected' : '' }}>Manajemen Pengguna</option>
                            <option value="gis" {{ $module === 'gis' ? 'selected' : '' }}>Sistem Informasi Geografis (GIS)</option>
                        </select>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Destinasi Spesifik</label>
                        <select name="destination_id" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="">Semua Destinasi Wisata</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}" {{ $destinationId == $dest->id ? 'selected' : '' }}>{{ $dest->destination_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1 text-left">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Pengguna / Officer</label>
                        <select name="user_id" class="w-full px-3 py-2 bg-gray-50 border border-gray-250 rounded-xl text-xs font-semibold focus:outline-none text-text-app">
                            <option value="">Semua Pengguna</option>
                            @foreach($users as $usr)
                                <option value="{{ $usr->id }}" {{ $userId == $usr->id ? 'selected' : '' }}>{{ $usr->name }} ({{ ucfirst($usr->role->value) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" @click="openFilter = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── EXPORT MODAL ── --}}
        <div x-show="openExport" @open-export-modal.window="openExport = true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="openExport = false" class="bg-white rounded-3xl w-full max-w-md p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Ekspor Laporan Administrator</h3>
                    <button @click="openExport = false" class="text-gray-400 hover:text-gray-600 cursor-pointer"><span class="material-symbols-rounded">close</span></button>
                </div>
                <form method="POST" action="{{ route('admin.reports.export') }}" class="space-y-4 text-xs">
                    @csrf
                    <input type="hidden" name="start_date" value="{{ $startDateStr }}" />
                    <input type="hidden" name="end_date" value="{{ $endDateStr }}" />
                    <input type="hidden" name="module" value="{{ $module }}" />
                    <input type="hidden" name="destination_id" value="{{ $destinationId }}" />
                    <input type="hidden" name="user_id" value="{{ $userId }}" />

                    <p class="text-xs text-gray-500">Pilih format berkas untuk mengunduh rekapitulasi laporan periode <strong>{{ $startDateStr }} s/d {{ $endDateStr }}</strong>.</p>

                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-2xl cursor-pointer hover:border-red-500 hover:bg-red-50/30 transition text-center group">
                            <input type="radio" name="format" value="pdf" checked class="sr-only" />
                            <span class="material-symbols-rounded text-3xl text-red-600 mb-1">picture_as_pdf</span>
                            <span class="font-bold text-text-app group-hover:text-red-700">Format PDF</span>
                            <span class="text-[10px] text-gray-400 mt-0.5">Siap Cetak / Dokumen</span>
                        </label>
                        <label class="flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-2xl cursor-pointer hover:border-emerald-500 hover:bg-emerald-50/30 transition text-center group">
                            <input type="radio" name="format" value="excel" class="sr-only" />
                            <span class="material-symbols-rounded text-3xl text-emerald-600 mb-1">table_view</span>
                            <span class="font-bold text-text-app group-hover:text-emerald-700">Format Excel</span>
                            <span class="text-[10px] text-gray-400 mt-0.5">.xlsx Spreadsheet</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" @click="openExport = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">Unduh Berkas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ApexCharts CDN & Chart Initialization Script --}}
    <script src="https://cdn.jsdelivr.net/ajax/libs/apexcharts/3.41.0/apexcharts.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartOptions = {
                chart: {
                    type: 'area',
                    height: 280,
                    toolbar: { show: false },
                    fontFamily: 'Inter, sans-serif'
                },
                colors: ['#2E7D32', '#00ACC1'],
                series: [
                    {
                        name: 'Pendaftaran Masuk',
                        data: @js($chartRegCounts)
                    },
                    {
                        name: 'Wisatawan Check-in',
                        data: @js($chartVisitorCounts)
                    }
                ],
                xaxis: {
                    categories: @js($chartCategories),
                    labels: { style: { colors: '#64748b', fontSize: '11px' } }
                },
                yaxis: {
                    labels: { style: { colors: '#64748b', fontSize: '11px' } }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                fill: {
                    type: 'gradient',
                    gradient: { opacityFrom: 0.3, opacityTo: 0.05 }
                },
                tooltip: { theme: 'light' }
            };

            const chart = new ApexCharts(document.querySelector("#adminReportChart"), chartOptions);
            chart.render();
        });
    </script>
</x-layouts.dashboard>
