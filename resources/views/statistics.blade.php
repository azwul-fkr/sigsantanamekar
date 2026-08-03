<x-layouts.public>
    <x-slot:title>Statistik Desa - ExploreSantanaMekar</x-slot:title>

    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- 1. BANNER HALAMAN -->
    <div class="relative bg-gradient-to-b from-[#11241a] to-emerald-950 text-white py-16 overflow-hidden">
        <div class="absolute inset-0 opacity-15">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=1600" alt="Statistics Banner" class="w-full h-full object-cover">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="animate-on-scroll inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-green-300 border border-white/10 backdrop-blur-xs uppercase tracking-wider" data-delay="0">
                Analitik Wisata Cerdas
            </span>
            <h1 class="animate-on-scroll font-heading text-4xl sm:text-5xl font-extrabold text-white tracking-tight" data-delay="100">
                Statistik & Analisis Desa
            </h1>
            <p class="animate-on-scroll text-gray-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed" data-delay="200">
                Transparansi informasi data demografi kependudukan, wilayah administratif, dan pemantauan jumlah kunjungan wisatawan Desa Santanamekar.
            </p>
        </div>
    </div>

    <!-- 2. RINGKASAN STATISTIK (KPI CARDS) -->
    <div class="py-16 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-left space-y-3 mb-10">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Metrik Utama</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Ringkasan Statistik Desa</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Penduduk -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="0">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Jumlah Penduduk</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['population'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Jiwa terdaftar</span>
                    </div>
                </div>

                <!-- Kepala Keluarga -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="100">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Kepala Keluarga (KK)</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['kk_count'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Kepala keluarga</span>
                    </div>
                </div>

                <!-- Dusun -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="200">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="home" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Jumlah Dusun</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['hamlets_count'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Wilayah administratif</span>
                    </div>
                </div>

                <!-- Luas Wilayah -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="300">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="map" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Luas Wilayah</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['area_km2'] }}" data-decimals="2">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Hektar (Ha)</span>
                    </div>
                </div>

                <!-- RT -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="400">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Rukun Tetangga (RT)</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['rt_count'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Unit RT aktif</span>
                    </div>
                </div>

                <!-- RW -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="500">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="grid" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Rukun Warga (RW)</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['rw_count'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Pembagian RW</span>
                    </div>
                </div>

                <!-- Destinasi Wisata -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="600">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="compass" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Destinasi Wisata</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['destinations_count'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Obyek wisata terbit</span>
                    </div>
                </div>

                <!-- Pengunjung -->
                <div class="animate-on-scroll bg-background-app rounded-2xl p-5 border border-gray-150 flex items-start gap-4 stat-card" data-delay="700">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i data-lucide="person-standing" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Total Pengunjung</span>
                        <div class="text-2xl font-extrabold text-text-app mt-1"><span class="count-up" data-target="{{ $stats['total_visitors'] }}">0</span></div>
                        <span class="text-[10px] text-gray-400 block mt-1">Wisatawan teregistrasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. VISUALISASI DATA (APEXCHARTS) -->
    <div class="py-20 bg-background-app">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-3 mb-12">
                <span class="text-xs font-bold text-primary uppercase tracking-widest">Dashboard Grafik</span>
                <h2 class="font-heading text-3xl font-extrabold text-text-app">Visualisasi Kunjungan Wisata</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Chart 1: Kunjungan per Destinasi -->
                <div class="animate-on-scroll bg-white rounded-3xl p-6 border border-gray-150 shadow-2xs text-left space-y-6" data-delay="0">
                    <div>
                        <h3 class="font-heading text-base font-bold text-text-app">Kunjungan per Destinasi Wisata</h3>
                        <p class="text-xs text-gray-400 mt-1">Total jumlah kunjungan terakumulasi untuk setiap obyek wisata yang terbit.</p>
                    </div>
                    
                    <div id="destination-chart" class="w-full h-80"></div>
                </div>

                <!-- Chart 2: Pertumbuhan Pengunjung Bulanan -->
                <div class="animate-on-scroll bg-white rounded-3xl p-6 border border-gray-150 shadow-2xs text-left space-y-6" data-delay="100">
                    <div>
                        <h3 class="font-heading text-base font-bold text-text-app">Tren Pertumbuhan Pengunjung</h3>
                        <p class="text-xs text-gray-400 mt-1">Jumlah statistik kunjungan wisatawan bulanan dalam periode 12 bulan terakhir.</p>
                    </div>

                    <div id="growth-chart" class="w-full h-80"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. DISCLAIMER / DATA SOURCE NOTE -->
    <div class="py-10 bg-white border-t border-gray-100">
        <div class="max-w-4xl mx-auto px-4 text-center space-y-3">
            <div class="flex items-center justify-center gap-2 text-primary">
                <i data-lucide="info" class="w-4 h-4"></i>
                <span class="text-xs font-bold uppercase tracking-wider">Sumber Informasi Data</span>
            </div>
            <p class="text-gray-400 text-[10px] leading-relaxed max-w-xl mx-auto">
                Seluruh data demografi (penduduk, wilayah administratf) dan statistik pariwisata diperoleh secara langsung dan dinamis dari database terpadu Desa Santanamekar yang diisi oleh kantor kepala desa dan staf pengelola lapangan (Smart Tourism GIS). Angka Rukun Tetangga (RT) dan Rukun Warga (RW) merujuk pada standar administratif desa terbaru.
            </p>
        </div>
    </div>

    <!-- Script inisialisasi ApexCharts -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Data untuk Chart 1: Kunjungan per Destinasi
            const destRawData = @json($charts['by_destination'] ?? []) || [];
            const destCategories = Array.isArray(destRawData) ? destRawData.map(item => item.destination_name || '') : [];
            const destSeriesData = Array.isArray(destRawData) ? destRawData.map(item => parseInt(item.total_visitors) || 0) : [];

            const destOptions = {
                chart: {
                    type: 'bar',
                    height: 320,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        barHeight: '60%',
                        borderRadius: 6,
                        colors: {
                            backgroundBarColors: ['#F5F5F5'],
                            backgroundBarOpacity: 1,
                        }
                    }
                },
                colors: ['#2E7D32'],
                series: [{
                    name: 'Jumlah Pengunjung',
                    data: destSeriesData
                }],
                xaxis: {
                    categories: destCategories,
                    labels: {
                        style: {
                            colors: '#6B7280',
                            fontSize: '11px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#263238',
                            fontSize: '11px',
                            fontWeight: 500
                        }
                    }
                },
                grid: {
                    borderColor: '#E5E7EB',
                    strokeDashArray: 4,
                    xaxis: {
                        lines: {
                            show: true
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " orang"
                        }
                    }
                }
            };

            const destChart = new ApexCharts(document.querySelector("#destination-chart"), destOptions);
            destChart.render();


            // Data untuk Chart 2: Pertumbuhan Bulanan
            const growthRawData = @json($charts['monthly_growth'] ?? []) || [];
            const growthCategories = Array.isArray(growthRawData) ? growthRawData.map(item => item.month_name || '') : [];
            const growthSeriesData = Array.isArray(growthRawData) ? growthRawData.map(item => parseInt(item.total_visitors) || 0) : [];

            const growthOptions = {
                chart: {
                    type: 'area',
                    height: 320,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#00ACC1'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [0, 90, 100]
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                series: [{
                    name: 'Jumlah Pengunjung',
                    data: growthSeriesData
                }],
                xaxis: {
                    categories: growthCategories,
                    labels: {
                        style: {
                            colors: '#6B7280',
                            fontSize: '11px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#6B7280',
                            fontSize: '11px'
                        }
                    }
                },
                grid: {
                    borderColor: '#E5E7EB',
                    strokeDashArray: 4,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " orang"
                        }
                    }
                }
            };

            const growthChart = new ApexCharts(document.querySelector("#growth-chart"), growthOptions);
            growthChart.render();
        });
    </script>
</x-layouts.public>
