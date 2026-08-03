<x-layouts.dashboard>
    <x-slot:title>Admin Dashboard - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">{{ now()->translatedFormat('l, d F Y') }} — Village governance dashboard is active.</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Good Morning, {{ auth()->user()->name }}!</h1>
            </div>
            <!-- Live Status -->
            <div class="flex items-center gap-3 bg-white p-3.5 rounded-2xl border border-gray-150 shadow-3xs">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
                <div>
                    <h4 class="font-heading font-bold text-xs text-text-app">Desa Santanamekar</h4>
                    <p class="text-[9px] text-gray-400 font-semibold uppercase">Smart Tourism Portal</p>
                </div>
            </div>
        </div>
    </x-slot:header>

    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" defer></script>

    {{-- Global Alert Banner if page rendered via Placeholder Route --}}
    @if(isset($message))
        <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-2xl text-xs font-semibold flex items-center gap-2 mb-6">
            <span class="material-symbols-rounded text-amber-500 text-lg">warning</span>
            <span>{{ $message }}</span>
        </div>
    @endif

    <div class="space-y-6">

        {{-- ── 1. Metrik Grid Global (Statistik Desa & Aplikasi) ── --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
            
            {{-- Total Registrasi --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Registrasi</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ number_format($totalRegistrations) }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Formulir terdaftar</p>
                </div>
            </div>

            {{-- Total Pengunjung --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Pengunjung</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ number_format($totalVisitors) }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Pengunjung check-in</p>
                </div>
            </div>

            {{-- Total Penduduk --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Penduduk</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ number_format($totalPopulation) }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Jiwa terdata</p>
                </div>
            </div>

            {{-- Total Kepala Keluarga --}}
            @if($totalKK)
                <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Kepala Keluarga</span>
                    <div>
                        <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ number_format($totalKK) }}</h3>
                        <p class="text-[9px] text-gray-400 mt-2 font-medium">KK terdaftar</p>
                    </div>
                </div>
            @endif

            {{-- Total Dusun --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Dusun</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalHamlets }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Wilayah dusun</p>
                </div>
            </div>

            {{-- Total RT --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total RT</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalRT }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Rukun Tetangga</p>
                </div>
            </div>

            {{-- Total RW --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total RW</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalRW }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Rukun Warga</p>
                </div>
            </div>

            {{-- Total Destinasi --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Destinasi Wisata</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalDestinations }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Wisata terdaftar</p>
                </div>
            </div>

            {{-- Total Sarana Prasarana --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Sarana & Prasarana</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalFacilities }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Fasilitas umum</p>
                </div>
            </div>

            {{-- Total Berita --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Berita</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalNews }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Artikel warta</p>
                </div>
            </div>

            {{-- Total Galeri --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Galeri</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalGalleries }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Foto dokumentasi</p>
                </div>
            </div>

            {{-- Total Pengguna --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-28">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Pengguna Sistem</span>
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-text-app leading-none">{{ $totalUsers }}</h3>
                    <p class="text-[9px] text-gray-400 mt-2 font-medium">Akun terdaftar</p>
                </div>
            </div>
        </div>

        {{-- ── 2. Grafik Tren Lalu Lintas Pengunjung (ApexCharts) ── --}}
        <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
            <div>
                <h3 class="font-heading font-extrabold text-xs text-text-app">Tren Kunjungan & Pendaftaran Pengunjung</h3>
                <p class="text-[10px] text-gray-400 font-medium mt-0.5">Analisis pendaftaran formulir dan jumlah check-in pengunjung 12 hari terakhir</p>
            </div>
            <div id="admin-traffic-chart" class="min-h-[280px]"></div>
        </div>

        {{-- ── 3. Dusun & Sarana Prasarana (Statistik Desa Riil) ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Panel Informasi Dusun --}}
            <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4 lg:col-span-1">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Dusun Desa Santanamekar</h3>
                    <p class="text-[11px] text-gray-400 mt-1">Daftar Dusun/Kampung resmi yang terdaftar di database.</p>
                </div>

                <div class="divide-y divide-gray-50 max-h-[300px] overflow-y-auto pr-1">
                    @forelse($hamlets as $hamlet)
                        <div class="py-3 flex items-center justify-between text-xs font-semibold">
                            <div>
                                <h4 class="font-bold text-gray-700">{{ $hamlet->hamlet_name }}</h4>
                                <p class="text-[9px] text-gray-400 mt-0.5">Kepala: {{ $hamlet->head_name ?? '-' }}</p>
                            </div>
                            <span class="px-2.5 py-1 bg-green-50/50 text-primary border border-green-100 rounded-lg text-[9px] font-bold">
                                {{ number_format($hamlet->population) }} Jiwa
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 py-6 text-center">Belum ada data dusun terdaftar.</p>
                    @endforelse
                </div>
            </div>

            {{-- Panel Sarana & Prasarana --}}
            <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4 lg:col-span-2">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Sarana & Prasarana Desa (GIS Kategori)</h3>
                    <p class="text-[11px] text-gray-400 mt-1">Statistik kuantitas sarana, prasarana, dan fasilitas umum sesuai data pemetaan GIS.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Kategori dinamis dari database --}}
                    @foreach($facilityCategories as $cat)
                        <div class="p-4 bg-gray-50 border border-gray-100 rounded-2xl flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-green-50 border border-green-100 text-primary flex items-center justify-center">
                                    <span class="material-symbols-rounded text-lg">domain</span>
                                </div>
                                <div>
                                    <h4 class="font-heading font-bold text-xs text-gray-700">{{ $cat->category_name }}</h4>
                                    <p class="text-[9px] text-gray-400 font-semibold uppercase">Fasilitas GIS</p>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-text-app">{{ $cat->village_facilities_count }} unit</span>
                        </div>
                    @endforeach

                    {{-- Tambahkan Destinasi Wisata sebagai Kategori Khusus --}}
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center justify-center">
                                <span class="material-symbols-rounded text-lg">explore</span>
                            </div>
                            <div>
                                <h4 class="font-heading font-bold text-xs text-gray-700">Destinasi Wisata</h4>
                                <p class="text-[9px] text-gray-400 font-semibold uppercase">Wisata Alam & Budaya</p>
                            </div>
                        </div>
                        <span class="text-sm font-extrabold text-text-app">{{ $totalDestinations }} unit</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── 4. Aktivitas Sistem Terbaru & Destinasi Terpopuler ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Destinasi Terpopuler --}}
            <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Destinasi Terpopuler</h3>
                    <p class="text-[11px] text-gray-400 mt-1">Daftar tempat wisata dengan kunjungan tertinggi saat ini.</p>
                </div>

                <div class="space-y-4 py-2">
                    @forelse($topDestinations as $idx => $dest)
                        <div class="space-y-1">
                            <div class="flex justify-between items-center text-xs font-semibold">
                                <span class="text-text-app font-bold">{{ $idx + 1 }}. {{ $dest->destination_name }}</span>
                                <span class="text-gray-500 font-bold">{{ number_format($dest->total_people) }} tiket</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-primary h-full rounded-full" style="width: {{ min(100, max(10, ($dest->total_people / max(1, $topDestinations->first()->total_people)) * 100)) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 py-4 text-center">Belum ada data kunjungan yang tercatat.</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Activity Feed --}}
            <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4 lg:col-span-2">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Aktivitas Sistem Terbaru</h3>
                    <p class="text-[11px] text-gray-400 mt-1">Log rekam jejak aktivitas operasional desa dan sistem terupdate.</p>
                </div>

                <div class="flow-root my-2">
                    <ul role="list" class="-mb-8">
                        @forelse($activities as $actIdx => $act)
                            <li>
                                <div class="relative pb-8">
                                    @if($actIdx < count($activities) - 1)
                                        <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-100" aria-hidden="true"></span>
                                    @endif
                                    <div class="relative flex space-x-3 text-xs font-semibold text-text-app">
                                        <div>
                                            <span class="h-8 w-8 rounded-xl flex items-center justify-center ring-4 ring-white {{ $act['color'] }}">
                                                <span class="material-symbols-rounded text-sm">{{ $act['icon'] }}</span>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0 pt-1.5 flex justify-between gap-4">
                                            <div>
                                                <p class="font-bold text-gray-700">{{ $act['label'] }}</p>
                                                <p class="text-[10px] text-gray-500 mt-0.5 font-medium leading-relaxed">{{ $act['desc'] }}</p>
                                            </div>
                                            <div class="text-right text-[10px] text-gray-400 font-bold flex-shrink-0">
                                                {{ $act['time']->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <p class="text-xs text-gray-400 py-12 text-center">Belum ada catatan aktivitas sistem terdeteksi.</p>
                        @endforelse
                    </ul>
                </div>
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

            // Delayed rendering to ensure container size computed correctly
            setTimeout(function() {
                var chart = new ApexCharts(document.querySelector("#admin-traffic-chart"), options);
                chart.render();
            }, 300);
        });
    </script>
</x-layouts.dashboard>
