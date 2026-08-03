<x-layouts.dashboard>
    <x-slot:title>Officer Dashboard - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Welcome back, {{ auth()->user()->name }}!</h1>
            </div>
            <!-- Live Weather & Destination Status Card -->
            <div class="flex items-center gap-3 bg-white p-3.5 rounded-2xl border border-gray-150 shadow-3xs">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    ⛅
                </div>
                <div>
                    <h4 class="font-heading font-bold text-xs text-text-app">Santana Mekar Village</h4>
                    <p class="text-[10px] text-gray-400">24°C &bull; Mostly Sunny</p>
                </div>
            </div>
        </div>
    </x-slot:header>

    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Global Alpine Toast Container -->
    <div x-data="{ toasts: [] }" 
         @toast.window="toasts.push({ id: Date.now(), message: $event.detail.message, type: $event.detail.type }); setTimeout(() => toasts = toasts.filter(t => t.id !== toasts[0]?.id), 4000)"
         class="fixed bottom-5 right-5 z-[3000] space-y-2 max-w-sm">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="p-4 rounded-xl shadow-lg border text-xs font-semibold flex items-center gap-3 bg-white text-text-app"
                 :class="toast.type === 'success' ? 'border-emerald-100 text-emerald-800' : 'border-rose-100 text-rose-800'">
                 <span class="material-symbols-rounded" :class="toast.type === 'success' ? 'text-emerald-500' : 'text-rose-500'" x-text="toast.type === 'success' ? 'check_circle' : 'error'"></span>
                 <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    <!-- Inject Session Messages to Toast System -->
    @if(session('success'))
        <div x-init="$nextTick(() => { $dispatch('toast', { message: '{{ session('success') }}', type: 'success' }) })"></div>
    @endif
    @if(session('error'))
        <div x-init="$nextTick(() => { $dispatch('toast', { message: '{{ session('error') }}', type: 'error' }) })"></div>
    @endif

    <!-- Main Container -->
    <div x-data="{ openModal: false, openExportModal: false, selectedReg: null }" class="space-y-6">

        <!-- Top Statistics Grid (Tinggi Card Konsisten) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Today's Visitors -->
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Today's Visitors</span>
                    <div class="w-8 h-8 rounded-lg bg-green-50 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-primary text-xl">group</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">
                        {{ $stats['checkins_today'] + $stats['waiting_today'] }}
                    </h3>
                    <div class="flex items-center gap-1 mt-2">
                        <span class="text-[9px] font-bold text-emerald-700">
                            +12%
                        </span>
                        <span class="text-[9px] text-gray-400">from yesterday</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Pending Validation -->
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pending Validation</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-rose-600 text-xl">gpp_maybe</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">
                        {{ $stats['waiting_today'] }}
                    </h3>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="text-[8px] font-bold bg-rose-100 text-rose-700 px-1.5 py-0.5 rounded-md uppercase tracking-wider">
                            URGENT
                        </span>
                        <span class="text-[9px] text-gray-400">Estimated wait: 12 min</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Validated Today -->
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Validated Today</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-rounded text-blue-600 text-xl">task_alt</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">
                        {{ $stats['checkins_today'] }}
                    </h3>
                    <div class="flex items-center gap-1 mt-2">
                        <span class="text-[9px] font-bold text-blue-700">
                            87% rate
                        </span>
                        <span class="text-[9px] text-gray-400">capacity buffer safe</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Rejected -->
            <div class="bg-white p-5 rounded-2xl border border-gray-150 shadow-3xs flex flex-col justify-between h-32">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Rejected</span>
                    <div class="w-8 h-8 rounded-lg bg-gray-50 text-gray-400 flex items-center justify-center">
                        <span class="material-symbols-rounded text-gray-400 text-xl">cancel</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-heading text-2xl font-extrabold text-text-app leading-none">
                        {{ $stats['rejected_today'] }}
                    </h3>
                    <div class="flex items-center gap-1 mt-2">
                        <span class="text-[9px] font-bold text-rose-600">
                            -2%
                        </span>
                        <span class="text-[9px] text-gray-400">from yesterday</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Column Layout (Left: 2/3, Right: 1/3) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- Left Panel (2/3 Width) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Fast-Track Validation Banner -->
                <div class="relative bg-gradient-to-r from-[#11241a] to-[#1E4632] rounded-3xl p-8 text-white overflow-hidden shadow-sm flex items-center justify-between h-56">
                    <div class="z-10 max-w-sm space-y-4">
                        <span class="material-symbols-rounded text-green-300 text-3xl">qr_code_scanner</span>
                        <h2 class="font-heading text-xl font-bold leading-tight">Fast-Track Validation</h2>
                        <p class="text-xs text-gray-300 leading-relaxed">
                            Instantly verify visitor tickets and permits using our secure QR verification system.
                        </p>
                        <a href="{{ route('officer.scan') }}" class="inline-flex items-center justify-center bg-white hover:bg-gray-100 text-text-app font-bold text-xs py-2.5 px-5 rounded-xl shadow-md transition active:scale-[0.98] cursor-pointer">
                            Open Scanner
                        </a>
                    </div>
                    <!-- Right-aligned smartphone placeholder graphic -->
                    <div class="absolute right-6 bottom-0 top-0 hidden md:flex items-center justify-end w-1/2">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&q=80&w=300" 
                             class="h-44 w-auto rounded-3xl border-4 border-white/10 rotate-[-12deg] shadow-lg opacity-40 translate-x-8 object-cover" 
                             alt="QR Scanner mockup">
                    </div>
                </div>

                <!-- Weekly Trends & Activity Timeline Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Weekly Trends Widget -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-3">
                        <h3 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider">Weekly Trends</h3>
                        <div id="weekly-trends-chart" class="min-h-[220px]"></div>
                    </div>

                    <!-- Activity Timeline Widget -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
                        <h3 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider">Activity Timeline</h3>
                        
                        <div class="space-y-4">
                            @foreach($recent_registrations->take(3) as $reg)
                                <div class="flex gap-3 text-xs">
                                    <div class="flex flex-col items-center">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center shadow-3xs text-[10px] font-bold
                                            {{ $reg->status === 'approved' ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : ($reg->status === 'pending' ? 'bg-blue-50 text-blue-600 border border-blue-200' : 'bg-rose-50 text-rose-600 border border-rose-200') }}">
                                            @if($reg->status === 'approved')
                                                ✓
                                            @elseif($reg->status === 'pending')
                                                ?
                                            @else
                                                ✗
                                            @endif
                                        </span>
                                        <div class="w-0.5 flex-grow bg-gray-100 my-1"></div>
                                    </div>
                                    <div class="flex-grow">
                                        @if($reg->status === 'approved')
                                            <h4 class="font-bold text-text-app text-[11px] leading-tight">Successful Scan: Ticket #{{ substr($reg->id, 0, 4) }}</h4>
                                            <p class="text-[9px] text-gray-400 mt-0.5">Approved &bull; {{ $reg->created_at->diffForHumans() }}</p>
                                        @elseif($reg->status === 'pending')
                                            <h4 class="font-bold text-text-app text-[11px] leading-tight">New Pre-Registration</h4>
                                            <p class="text-[9px] text-gray-400 mt-0.5">{{ $reg->visitor_name }} &bull; {{ $reg->created_at->diffForHumans() }}</p>
                                        @else
                                            <h4 class="font-bold text-text-app text-[11px] leading-tight">Validation Rejected</h4>
                                            <p class="text-[9px] text-gray-400 mt-0.5">Rejected &bull; {{ $reg->created_at->diffForHumans() }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            
                            <a href="{{ route('officer.visitors') }}" class="w-full block text-center py-2 border border-gray-150 hover:bg-gray-50 transition font-bold text-[9px] text-gray-500 rounded-xl cursor-pointer">
                                Load More Activity
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Pending Validation List (Tabel) -->
                <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-heading font-extrabold text-sm text-text-app">Pending Validation</h3>
                        <a href="{{ route('officer.validation') }}" class="text-[11px] font-bold text-primary hover:underline">View All</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-gray-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="pb-3 pl-2">Visitor Name</th>
                                    <th class="pb-3">Destination</th>
                                    <th class="pb-3">Visit Date</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3 text-right pr-2">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 font-medium">
                                @forelse($recent_registrations->where('status', 'pending') as $reg)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="py-3.5 pl-2">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-7 h-7 rounded-lg bg-green-50 border border-green-100 text-primary font-bold text-[10px] flex items-center justify-center">
                                                    {{ substr($reg->visitor_name, 0, 2) }}
                                                </span>
                                                <span class="font-bold text-text-app">{{ $reg->visitor_name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 text-gray-600">{{ $reg->tourismDestination->destination_name }}</td>
                                        <td class="py-3.5 text-gray-500 font-semibold">{{ \Carbon\Carbon::parse($reg->visit_date)->toDateString() }}</td>
                                        <td class="py-3.5">
                                            <span class="px-2 py-0.5 text-[9px] font-extrabold rounded-md uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                                Reviewing
                                            </span>
                                        </td>
                                        <td class="py-3.5 text-right pr-2">
                                            <button x-on:click="selectedReg = {{ json_encode($reg) }}; openModal = true"
                                                    class="inline-flex items-center justify-center p-1.5 text-gray-450 hover:text-primary hover:bg-gray-55 rounded-xl border border-gray-100 shadow-3xs transition focus:outline-none cursor-pointer">
                                                <span class="material-symbols-rounded text-[18px]">check</span>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-gray-400 text-xs">No pending validations for today.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Panel (1/3 Width) -->
            <div class="space-y-6">

                <!-- Dedicated System Warning Notifications Area -->
                @if(count($notifications) > 0)
                    <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs space-y-3">
                        <h3 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider block">System Alerts</h3>
                        <div class="space-y-2">
                            @foreach($notifications as $notif)
                                <div class="flex items-start gap-2.5 p-3 rounded-xl border text-[11px] leading-relaxed {{ $notif['type'] === 'danger' ? 'bg-rose-50 border-rose-100 text-rose-800' : 'bg-amber-50 border-amber-100 text-amber-800' }}">
                                    <span class="material-symbols-rounded text-[16px] mt-0.5">
                                        {{ $notif['type'] === 'danger' ? 'error' : 'warning' }}
                                    </span>
                                    <div class="flex-grow">
                                        {!! $notif['message'] !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Reporting Hub Card -->
                <div class="bg-white p-6 rounded-3xl border border-gray-150 shadow-3xs space-y-4">
                    <div>
                        <h3 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider">Reporting Hub</h3>
                        <p class="text-[11px] text-gray-500 mt-1">Unduh laporan operasional kunjungan desa wisata.</p>
                    </div>

                    <div class="space-y-2.5">
                        <button type="button" @click="openExportModal = true" class="w-full flex items-center justify-between p-3.5 bg-gray-50 hover:bg-gray-100 rounded-2xl transition border border-gray-150/50 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-rose-600 bg-rose-50 p-2 rounded-xl">picture_as_pdf</span>
                                <div class="text-left">
                                    <h4 class="font-heading font-bold text-xs text-text-app">Unduh Laporan PDF</h4>
                                    <p class="text-[9px] text-gray-400 mt-0.5">Format laporan PDF resmi Kabupaten</p>
                                </div>
                            </div>
                            <span class="material-symbols-rounded text-gray-400">download</span>
                        </button>

                        <button type="button" @click="openExportModal = true" class="w-full flex items-center justify-between p-3.5 bg-gray-50 hover:bg-gray-100 rounded-2xl transition border border-gray-150/50 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-emerald-600 bg-emerald-50 p-2 rounded-xl">description</span>
                                <div class="text-left">
                                    <h4 class="font-heading font-bold text-xs text-text-app">Ekspor Laporan Excel</h4>
                                    <p class="text-[9px] text-gray-400 mt-0.5 font-semibold">Spreadsheet data kunjungan lengkap</p>
                                </div>
                            </div>
                            <span class="material-symbols-rounded text-gray-400">download</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Alpine.js Detail Modal -->
        <div x-show="openModal" 
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs" 
             style="display: none;"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
             
            <div @click.away="openModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-gray-100 flex flex-col space-y-4 max-h-[85vh] overflow-y-auto">
                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                    <h3 class="font-heading font-extrabold text-base text-text-app">Rincian Registrasi</h3>
                    <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="space-y-4 text-xs" x-show="selectedReg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">No. Registrasi</span>
                            <p class="font-mono text-sm font-bold text-gray-600 mt-0.5" x-text="selectedReg?.registration_no"></p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Status</span>
                            <span class="inline-block px-2 py-0.5 text-[9px] font-bold rounded-md uppercase tracking-wider mt-1"
                                  :class="selectedReg?.status === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                                           (selectedReg?.status === 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 
                                           (selectedReg?.status === 'rejected' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-gray-100 text-gray-700 border border-gray-200'))"
                                  x-text="selectedReg?.status === 'approved' ? 'Disetujui' : (selectedReg?.status === 'pending' ? 'Menunggu' : (selectedReg?.status === 'rejected' ? 'Ditolak' : 'Kedaluwarsa'))">
                            </span>
                        </div>
                    </div>

                    <div class="border-t border-gray-50 pt-3">
                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Nama Pengunjung</span>
                        <p class="font-bold text-text-app mt-0.5" x-text="selectedReg?.visitor_name"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-3">
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Telepon</span>
                            <p class="font-semibold text-gray-600 mt-0.5" x-text="selectedReg?.visitor_phone"></p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Email</span>
                            <p class="font-semibold text-gray-600 mt-0.5 truncate" x-text="selectedReg?.visitor_email || '-'"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-3">
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Kunjungan</span>
                            <p class="font-semibold text-gray-600 mt-0.5" x-text="selectedReg?.visit_date"></p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Jumlah Rombongan</span>
                            <p class="font-bold text-text-app mt-0.5" x-text="selectedReg?.number_of_people + ' orang'"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-3">
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Asal Daerah</span>
                            <p class="font-semibold text-gray-600 mt-0.5" x-text="selectedReg?.origin"></p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Gender</span>
                            <p class="font-semibold text-gray-600 mt-0.5" x-text="selectedReg?.gender"></p>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-end">
                    <button @click="openModal = false" class="px-4 py-2 text-xs font-bold text-white bg-primary hover:bg-[#1B5E20] rounded-xl shadow-xs transition duration-200 cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Alpine.js Export Report Modal -->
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
                            <h3 class="font-heading font-extrabold text-base text-text-app">Unduh Laporan</h3>
                            <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Desa Wisata Santanamekar</p>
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

                    <!-- Periode Tanggal -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Mulai</label>
                            <input type="date" name="start_date" required value="{{ now()->subDays(30)->toDateString() }}" 
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Selesai</label>
                            <input type="date" name="end_date" required value="{{ now()->toDateString() }}" 
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                        </div>
                    </div>

                    <!-- Destinasi Wisata -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi</label>
                        <select name="destination_id" 
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                            <option value="">Semua Destinasi</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}">{{ $dest->destination_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Tiket -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Status</label>
                        <select name="status" 
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                            <option value="">Semua Status</option>
                            <option value="pending">Menunggu</option>
                            <option value="approved">Check-in</option>
                            <option value="rejected">Dibatalkan</option>
                            <option value="expired">Kedaluwarsa</option>
                        </select>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="openExportModal = false" 
                                class="px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                            Generate & Unduh
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- ApexCharts rendering script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var barOptions = {
                chart: {
                    type: 'bar',
                    height: 220,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '55%',
                    }
                },
                dataLabels: { enabled: false },
                colors: ['#2E7D32'],
                series: [{
                    name: 'Visitors',
                    data: @json($chart['series'][0]['data'])
                }],
                xaxis: {
                    categories: @json($chart['categories']),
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
                yaxis: { show: false },
                grid: { show: false },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function (val) { return val + " visitors" }
                    }
                }
            };

            var barChart = new ApexCharts(document.querySelector("#weekly-trends-chart"), barOptions);
            barChart.render();
        });
    </script>
</x-layouts.dashboard>
