@php
    $user = auth()->user();
    $isAdmin = $user?->role === \App\Enums\UserRole::ADMINISTRATOR;
    $isOfficer = $user?->role === \App\Enums\UserRole::TOURISM_OFFICER;
    
    $links = [];
    
    if ($isAdmin) {
        $links = [
            [
                'label' => 'Dashboard',
                'route' => 'admin.dashboard',
                'icon'  => 'dashboard',
                'url'   => route('admin.dashboard'),
            ],
            [
                'label' => 'Master Data',
                'route' => 'admin.master',
                'icon'  => 'database',
                'url'   => route('admin.master'),
            ],
            [
                'label' => 'Konten Website',
                'route' => 'admin.content',
                'icon'  => 'feed',
                'url'   => route('admin.content'),
            ],
            [
                'label' => 'GIS',
                'route' => 'admin.gis.category',
                'icon'  => 'map',
                'url'   => '#', // We will toggle the dropdown instead of navigating directly
            ],
            [
                'label' => 'Manajemen Pengguna',
                'route' => 'admin.user.administrator',
                'icon'  => 'group',
                'url'   => '#',
            ],
            [
                'label' => 'Laporan',
                'route' => 'admin.reports',
                'icon'  => 'analytics',
                'url'   => route('admin.reports'),
            ],
            [
                'label' => 'Pengaturan',
                'route' => 'admin.settings',
                'icon'  => 'settings',
                'url'   => route('admin.settings'),
            ],
        ];
    } elseif ($isOfficer) {
        $links = [
            [
                'label' => 'Dashboard',
                'route' => 'officer.dashboard',
                'icon'  => 'dashboard',
                'url'   => route('officer.dashboard'),
            ],
            [
                'label' => 'Scan QR',
                'route' => 'officer.scan',
                'icon'  => 'qr_code_scanner',
                'url'   => route('officer.scan'),
            ],
            [
                'label' => 'Validasi Registrasi',
                'route' => 'officer.validation',
                'icon'  => 'badge_check',
                'url'   => route('officer.validation'),
            ],
            [
                'label' => 'Data Pengunjung',
                'route' => 'officer.visitors',
                'icon'  => 'group',
                'url'   => route('officer.visitors'),
            ],
            [
                'label' => 'Riwayat Check-in',
                'route' => 'officer.history',
                'icon'  => 'history',
                'url'   => route('officer.history'),
            ],
            [
                'label' => 'Laporan',
                'route' => 'officer.reports',
                'icon'  => 'analytics',
                'url'   => route('officer.reports'),
            ],
        ];
    }
@endphp

@foreach($links as $link)
    @if($link['label'] === 'Master Data')
        @php
            $isMasterActive = request()->routeIs('admin.master.*') || request()->routeIs('admin.master');
            $masterClasses = $isMasterActive
                ? 'bg-green-50 text-primary'
                : 'text-gray-700 hover:bg-gray-50 hover:text-primary';
        @endphp
        <li x-data="{ open: {{ $isMasterActive ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between {{ $masterClasses }} group rounded-xl p-2.5 text-sm font-semibold transition cursor-pointer">
                <div class="flex items-center gap-x-3">
                    <span class="material-symbols-rounded {{ $isMasterActive ? 'text-primary' : 'text-gray-400 group-hover:text-primary' }}">database</span>
                    <span>Master Data</span>
                </div>
                <span class="material-symbols-rounded transition-transform duration-200 text-gray-400" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <ul x-show="open" x-collapse class="pl-9 mt-1 space-y-1">
                @php
                    $submenus = [
                        ['label' => 'Data Desa', 'route' => 'admin.master.village'],
                        ['label' => 'Data Dusun', 'route' => 'admin.master.hamlet'],
                        ['label' => 'Data RT & RW', 'route' => 'admin.master.rtrw'],
                        ['label' => 'Data Penduduk', 'route' => 'admin.master.resident'],
                        ['label' => 'Data Sarana & Prasarana', 'route' => 'admin.master.facility'],
                        ['label' => 'Data Destinasi Wisata', 'route' => 'admin.master.destination'],
                        ['label' => 'Data Kategori Wisata', 'route' => 'admin.master.category'],
                        ['label' => 'Data Fasilitas Wisata', 'route' => 'admin.master.feature'],
                        ['label' => 'Data Jam Operasional', 'route' => 'admin.master.hours'],
                        ['label' => 'Data Kapasitas Destinasi', 'route' => 'admin.master.capacity'],
                        ['label' => 'Data Pengunjung', 'route' => 'admin.master.visitor'],
                    ];
                @endphp
                @foreach($submenus as $sub)
                    @php
                        $isSubActive = request()->routeIs($sub['route']);
                    @endphp
                    <li>
                        <a href="{{ route($sub['route']) }}" class="block p-2 text-xs rounded-lg font-semibold transition-colors {{ $isSubActive ? 'text-primary bg-green-50/50 font-bold' : 'text-gray-500 hover:text-primary hover:bg-gray-50' }}">
                            {{ $sub['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @elseif($link['label'] === 'Konten Website')
        @php
            $isContentActive = request()->routeIs('admin.content.*') || request()->routeIs('admin.content');
            $contentClasses = $isContentActive
                ? 'bg-green-50 text-primary'
                : 'text-gray-700 hover:bg-gray-50 hover:text-primary';
        @endphp
        <li x-data="{ open: {{ $isContentActive ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between {{ $contentClasses }} group rounded-xl p-2.5 text-sm font-semibold transition cursor-pointer">
                <div class="flex items-center gap-x-3">
                    <span class="material-symbols-rounded {{ $isContentActive ? 'text-primary' : 'text-gray-400 group-hover:text-primary' }}">feed</span>
                    <span>Konten Website</span>
                </div>
                <span class="material-symbols-rounded transition-transform duration-200 text-gray-400" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <ul x-show="open" x-collapse class="pl-9 mt-1 space-y-1">
                @php
                    $contentSubmenus = [
                        ['label' => 'Banner Homepage', 'route' => 'admin.content.banner'],
                        ['label' => 'Hero Section', 'route' => 'admin.content.hero'],
                        ['label' => 'Berita', 'route' => 'admin.content.news'],
                        ['label' => 'Galeri', 'route' => 'admin.content.gallery'],
                        ['label' => 'Agenda & Event', 'route' => 'admin.content.event'],
                        ['label' => 'Pengumuman', 'route' => 'admin.content.announcement'],
                        ['label' => 'FAQ', 'route' => 'admin.content.faq'],
                        ['label' => 'Testimoni Pengunjung', 'route' => 'admin.content.testimonial'],
                    ];
                @endphp
                @foreach($contentSubmenus as $sub)
                    @php
                        $isSubActive = request()->routeIs($sub['route']);
                    @endphp
                    <li>
                        <a href="{{ route($sub['route']) }}" class="block p-2 text-xs rounded-lg font-semibold transition-colors {{ $isSubActive ? 'text-primary bg-green-50/50 font-bold' : 'text-gray-500 hover:text-primary hover:bg-gray-50' }}">
                            {{ $sub['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @elseif($link['label'] === 'GIS')
        @php
            $isGisActive = request()->routeIs('admin.gis.*') || request()->routeIs('admin.gis');
            $gisClasses = $isGisActive
                ? 'bg-green-50 text-primary'
                : 'text-gray-700 hover:bg-gray-50 hover:text-primary';
        @endphp
        <li x-data="{ open: {{ $isGisActive ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between {{ $gisClasses }} group rounded-xl p-2.5 text-sm font-semibold transition cursor-pointer">
                <div class="flex items-center gap-x-3">
                    <span class="material-symbols-rounded {{ $isGisActive ? 'text-primary' : 'text-gray-400 group-hover:text-primary' }}">map</span>
                    <span>GIS</span>
                </div>
                <span class="material-symbols-rounded transition-transform duration-200 text-gray-400" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <ul x-show="open" x-collapse class="pl-9 mt-1 space-y-1">
                @php
                    $gisSubmenus = [
                        ['label' => 'Kategori Marker', 'route' => 'admin.gis.category'],
                        ['label' => 'Layer Peta', 'route' => 'admin.gis.layer'],
                        ['label' => 'Batas Wilayah', 'route' => 'admin.gis.boundary'],
                        ['label' => 'Jalur Wisata', 'route' => 'admin.gis.path'],
                        ['label' => 'Pengaturan GIS', 'route' => 'admin.gis.settings'],
                    ];
                @endphp
                @foreach($gisSubmenus as $sub)
                    @php
                        $isSubActive = request()->routeIs($sub['route']);
                    @endphp
                    <li>
                        <a href="{{ route($sub['route']) }}" class="block p-2 text-xs rounded-lg font-semibold transition-colors {{ $isSubActive ? 'text-primary bg-green-50/50 font-bold' : 'text-gray-500 hover:text-primary hover:bg-gray-50' }}">
                            {{ $sub['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @elseif($link['label'] === 'Manajemen Pengguna')
        @php
            $isUserActive = request()->routeIs('admin.user.*') || request()->routeIs('admin.user');
            $userClasses = $isUserActive
                ? 'bg-green-50 text-primary'
                : 'text-gray-700 hover:bg-gray-50 hover:text-primary';
        @endphp
        <li x-data="{ open: {{ $isUserActive ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between {{ $userClasses }} group rounded-xl p-2.5 text-sm font-semibold transition cursor-pointer">
                <div class="flex items-center gap-x-3">
                    <span class="material-symbols-rounded {{ $isUserActive ? 'text-primary' : 'text-gray-400 group-hover:text-primary' }}">group</span>
                    <span>Manajemen Pengguna</span>
                </div>
                <span class="material-symbols-rounded transition-transform duration-200 text-gray-400" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <ul x-show="open" x-collapse class="pl-9 mt-1 space-y-1">
                @php
                    $userSubmenus = [
                        ['label' => 'Administrator', 'route' => 'admin.user.administrator'],
                        ['label' => 'Petugas', 'route' => 'admin.user.officer'],
                        ['label' => 'Role & Hak Akses', 'route' => 'admin.user.role'],
                    ];
                @endphp
                @foreach($userSubmenus as $sub)
                    @php
                        $isSubActive = request()->routeIs($sub['route']);
                    @endphp
                    <li>
                        <a href="{{ route($sub['route']) }}" class="block p-2 text-xs rounded-lg font-semibold transition-colors {{ $isSubActive ? 'text-primary bg-green-50/50 font-bold' : 'text-gray-500 hover:text-primary hover:bg-gray-50' }}">
                            {{ $sub['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @else
        @php
            $isActive = request()->routeIs($link['route']);
            $classes = $isActive
                ? 'bg-green-50 text-primary group flex gap-x-3 rounded-xl p-2.5 text-sm font-bold transition items-center'
                : 'text-gray-700 hover:bg-gray-50 hover:text-primary group flex gap-x-3 rounded-xl p-2.5 text-sm font-semibold transition items-center';
        @endphp
        <li>
            <a href="{{ $link['url'] }}" class="{{ $classes }}">
                <span class="material-symbols-rounded {{ $isActive ? 'text-primary' : 'text-gray-400 group-hover:text-primary' }}">
                    {{ $link['icon'] }}
                </span>
                {{ $link['label'] }}
            </a>
        </li>
    @endif
@endforeach
