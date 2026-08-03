<x-layouts.public>
    <x-slot:title>Eksplorasi Peta Interaktif (GIS) - ExploreSantanaMekar</x-slot:title>

    <!-- Leaflet & Marker Cluster CDNs -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
    
    <!-- Google Material Symbols CDN -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

    <style>
        /* Custom Leaflet Controls */
        .leaflet-bar {
            border: 1px solid rgba(0, 0, 0, 0.1) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            border-radius: 12px !important;
            overflow: hidden;
        }
        .leaflet-bar a {
            background-color: #ffffff !important;
            color: #263238 !important;
            border-bottom: 1px solid #f3f4f6 !important;
            transition: all 0.2s ease;
        }
        .leaflet-bar a:hover {
            background-color: #f9fafb !important;
            color: #2E7D32 !important;
        }
        .leaflet-control-zoom-in {
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }
        .leaflet-control-zoom-out {
            border-bottom-left-radius: 12px !important;
            border-bottom-right-radius: 12px !important;
            border-bottom: none !important;
        }
        
        /* Modern Popup Customization */
        .leaflet-popup-content-wrapper {
            padding: 0 !important;
            overflow: hidden;
            border-radius: 20px !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .leaflet-popup-content {
            margin: 0 !important;
            width: 300px !important;
            font-family: 'Inter', sans-serif !important;
        }
        .leaflet-popup-tip {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
        }

        /* Marker Pulse Animations */
        .marker-pulse {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .marker-inner {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid white;
        }
        .pulse-ring {
            position: absolute;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            animation: pulse 2s infinite;
            opacity: 0.4;
        }
        @keyframes pulse {
            0% { transform: scale(0.6); opacity: 0.8; }
            100% { transform: scale(1.6); opacity: 0; }
        }

        /* Custom Cluster Colors */
        .custom-cluster {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(46, 125, 50, 0.85);
            border: 3px solid #ffffff;
            color: #ffffff;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            font-size: 14px;
        }
        /* Style for close popup button */
        .leaflet-popup-close-button {
            color: #9CA3AF !important;
            font-size: 20px !important;
            font-weight: bold !important;
            padding: 8px 12px 0 0 !important;
            width: 32px !important;
            height: 32px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s ease-in-out !important;
            background-color: transparent !important;
            border: none !important;
            outline: none !important;
        }
        .leaflet-popup-close-button:hover,
        .leaflet-popup-close-button:focus,
        .leaflet-popup-close-button:active {
            color: #D84315 !important;
            text-shadow: 0 0 2px rgba(216, 67, 21, 0.1) !important;
            outline: none !important;
        }
    </style>

    <div x-data="gisApp()" x-init="initMap()" class="relative w-full h-[calc(100vh-72px)] bg-gray-50 flex flex-col lg:flex-row overflow-hidden">
        
        <!-- Floating Control Panel (Left Sidebar) -->
        <div class="z-[1000] lg:absolute lg:top-4 lg:left-4 w-full lg:w-[380px] max-h-[45vh] lg:max-h-[calc(100vh-104px)] bg-white/95 backdrop-blur-md lg:rounded-3xl border-b lg:border border-gray-150 shadow-lg lg:shadow-xl flex flex-col overflow-hidden transition-all duration-300">
            <!-- Header & Search -->
            <div class="p-5 border-b border-gray-100 flex flex-col space-y-4">
                <div>
                    <h1 class="font-heading text-xl font-extrabold text-text-app">Peta Interaktif GIS</h1>
                    <p class="text-xs text-gray-400 mt-0.5">Navigasi destinasi wisata dan fasilitas Desa Santanamekar secara dinamis.</p>
                </div>
                
                <!-- Search Input -->
                <div class="relative">
                    <input type="text" 
                           x-model="searchQuery" 
                           x-on:input="filterMarkers()"
                           placeholder="Cari lokasi..." 
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    <div class="absolute left-3.5 top-3.5 top-3 text-gray-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                </div>

                <!-- Tampilkan di Peta (Checkboxes) -->
                <div class="flex flex-col space-y-2 pt-1 border-t border-gray-50">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Filter Kategori</label>
                    <div class="flex flex-col gap-1.5 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer text-text-app">
                            <input type="checkbox" x-model="showDestinasi" x-on:change="filterMarkers()" class="rounded text-primary focus:ring-primary/20">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-emerald-600 text-sm">travel_explore</span> Wisata Curug</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-text-app">
                            <input type="checkbox" x-model="showKantorDesa" x-on:change="filterMarkers()" class="rounded text-primary focus:ring-primary/20">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-blue-800 text-sm">account_balance</span> Kantor Desa</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-text-app">
                            <input type="checkbox" x-model="showTempatIbadah" x-on:change="filterMarkers()" class="rounded text-primary focus:ring-primary/20">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-orange-600 text-sm">mosque</span> Tempat Ibadah</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-text-app">
                            <input type="checkbox" x-model="showSekolah" x-on:change="filterMarkers()" class="rounded text-primary focus:ring-primary/20">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-violet-700 text-sm">school</span> Sekolah Dasar</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-text-app">
                            <input type="checkbox" x-model="showKesehatan" x-on:change="filterMarkers()" class="rounded text-primary focus:ring-primary/20">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-red-600 text-sm">local_hospital</span> Fasilitas Kesehatan</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Matching Locations List -->
            <div class="flex-grow overflow-y-auto divide-y divide-gray-50">
                <template x-if="filteredList.length === 0">
                    <div class="p-8 text-center text-gray-400 text-xs">
                        <i data-lucide="map-pin" class="w-8 h-8 mx-auto mb-2 text-gray-300"></i>
                        Lokasi tidak ditemukan.
                    </div>
                </template>
                <template x-for="item in filteredList" :key="item.unique_key">
                    <div x-on:click="focusLocation(item)" 
                         class="p-4 flex gap-3 hover:bg-gray-50 cursor-pointer transition-all border-l-4 border-transparent hover:border-primary">
                        
                        <!-- Icon/Type badge -->
                        <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-150 flex items-center justify-center flex-shrink-0 shadow-3xs"
                             :class="getIconColorClass(item)">
                            <span class="material-symbols-outlined text-white text-base" x-text="item.icon_name"></span>
                        </div>
                        
                        <!-- Texts -->
                        <div class="flex-grow min-w-0 flex flex-col justify-between">
                            <div>
                                <h3 class="font-heading font-extrabold text-sm text-text-app truncate" x-text="item.name"></h3>
                                <div class="flex items-center gap-1.5 text-[10px] text-gray-400 font-semibold uppercase tracking-wider mt-0.5">
                                    <span x-text="item.category_label"></span>
                                    <span>&bull;</span>
                                    <span x-text="item.hamlet || 'Desa Santanamekar'"></span>
                                </div>
                            </div>
                            
                            <!-- Capacity Badges for Tourism only -->
                            <div class="flex items-center gap-1.5 mt-1" x-show="item.is_tourism">
                                <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-md" 
                                      :class="getOperationalClass(item.operational_status)" 
                                      x-text="getOperationalLabel(item.operational_status)"></span>
                                      
                                <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-md" 
                                      :class="item.capacity_status?.badge_class">
                                    <span class="inline-block w-1 h-1 rounded-full mr-0.5" :class="item.capacity_status?.dot_color"></span>
                                    <span x-text="item.capacity_status?.label"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Map Container -->
        <div id="map" class="flex-grow w-full h-full z-10"></div>

        <!-- Floating Legend & Controls (Bottom Right) -->
        <div class="absolute bottom-4 right-4 z-[1000] flex flex-col gap-2.5 items-end" x-data="{ isLegendOpen: window.innerWidth > 768 }">
            <!-- Custom Locate Me, Fullscreen & Legend Buttons -->
            <div class="flex flex-col bg-white rounded-xl shadow-md border border-gray-150 p-1 space-y-1">
                <!-- Locate Me Button -->
                <button x-on:click="locateMe()" 
                        title="Temukan Saya"
                        class="p-2.5 text-text-app hover:text-primary hover:bg-gray-50 rounded-lg transition-all focus:outline-none">
                    <i data-lucide="locate" class="w-4 h-4"></i>
                </button>
                <!-- Fullscreen Button -->
                <button x-on:click="toggleFullscreen()" 
                        title="Layar Penuh"
                        class="p-2.5 text-text-app hover:text-primary hover:bg-gray-50 rounded-lg transition-all focus:outline-none">
                    <i data-lucide="maximize" class="w-4 h-4"></i>
                </button>
                <!-- Legend Toggle Button -->
                <button x-on:click="isLegendOpen = !isLegendOpen" 
                        title="Legenda Peta"
                        class="p-2.5 hover:bg-gray-50 rounded-lg transition-all focus:outline-none"
                        :class="isLegendOpen ? 'text-primary' : 'text-text-app'">
                    <i data-lucide="map" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Capacity Legend -->
            <div x-show="isLegendOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                 class="bg-white/95 backdrop-blur-md rounded-2xl border border-gray-150 p-4 shadow-md w-[220px] text-xs space-y-2.5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-1.5 mb-1">
                    <h4 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider">Legenda Peta</h4>
                    <button x-on:click="isLegendOpen = false" class="text-gray-450 hover:text-gray-650 lg:hidden focus:outline-none" title="Tutup Legenda">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-600 text-base">travel_explore</span>
                        <span class="font-medium text-text-app">Destinasi Wisata Curug</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-800 text-base">account_balance</span>
                        <span class="font-medium text-text-app">Kantor Desa</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-orange-600 text-base">mosque</span>
                        <span class="font-medium text-text-app">Tempat Ibadah</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-violet-700 text-base">school</span>
                        <span class="font-medium text-text-app">Sekolah Dasar</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-red-600 text-base">local_hospital</span>
                        <span class="font-medium text-text-app">Fasilitas Kesehatan</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Map Script -->
    <script>
        function gisApp() {
            return {
                map: null,
                markerCluster: null,
                searchQuery: '',
                showDestinasi: true,
                showKantorDesa: true,
                showTempatIbadah: true,
                showSekolah: true,
                showKesehatan: true,
                
                destinations: @json($destinations),
                facilities: @json($facilities),
                mapSettings: @json($mapSettings),
                mapLayers: @json($mapLayers),
                combinedList: [],
                filteredList: [],
                markersMap: {},
                userLocationMarker: null,
                userLocationCircle: null,

                initMap() {
                    const defaultCenter = [
                        parseFloat(this.mapSettings.center_lat),
                        parseFloat(this.mapSettings.center_lng)
                    ];
                    const defaultZoom = parseInt(this.mapSettings.zoom);

                    this.map = L.map('map', {
                        center: defaultCenter,
                        zoom: defaultZoom,
                        zoomControl: false,
                        attributionControl: false
                    });

                    // Add clean Voyager CartoDB tiles
                    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                        maxZoom: 20
                    }).addTo(this.map);

                    // Add default Leaflet Zoom Control to Top Right
                    L.control.zoom({
                        position: 'topright'
                    }).addTo(this.map);

                    // Initialize Marker Cluster Group
                    this.markerCluster = L.markerClusterGroup({
                        maxClusterRadius: 35,
                        iconCreateFunction: function(cluster) {
                            return L.divIcon({
                                html: '<div>' + cluster.getChildCount() + '</div>',
                                className: 'custom-cluster',
                                iconSize: L.point(40, 40)
                            });
                        }
                    });
                    this.map.addLayer(this.markerCluster);

                    // Build unified map marker dataset
                    this.buildCombinedList();

                    // Initial populate
                    this.filteredList = [...this.combinedList];
                    this.renderMarkers();

                    // Render Batas Wilayah & Jalur Wisata layers
                    this.renderMapLayers();
                    
                    // Trigger Lucide Icons load inside Alpine
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                    });
                },

                renderMapLayers() {
                    this.mapLayers.forEach(layer => {
                        if (layer.geojson_data) {
                            try {
                                const geoJson = JSON.parse(layer.geojson_data);
                                L.geoJSON(geoJson, {
                                    style: {
                                        color: layer.color_code || (layer.layer_type === 'polygon' ? '#1E3A8A' : '#2E7D32'),
                                        weight: layer.layer_type === 'polygon' ? 1.5 : 3,
                                        opacity: 0.8,
                                        fillColor: layer.color_code || '#1E3A8A',
                                        fillOpacity: layer.layer_type === 'polygon' ? 0.15 : 0
                                    }
                                }).bindPopup(`
                                    <div class="p-3 text-xs font-semibold text-text-app">
                                        <h4 class="font-heading font-extrabold text-sm text-primary mb-1">${layer.layer_name}</h4>
                                        <p class="text-gray-500 font-medium leading-relaxed">${layer.description || '-'}</p>
                                    </div>
                                `).addTo(this.map);
                            } catch (e) {
                                console.error('Failed to parse GeoJSON for layer: ' + layer.layer_name, e);
                            }
                        }
                    });
                },

                buildCombinedList() {
                    const list = [];

                    // 1. Process Destinations (Waterfalls)
                    this.destinations.forEach(item => {
                        let imageUrl = '/images/destination-placeholder.jpg';
                        if (item.cover_image && (item.cover_image.startsWith('http://') || item.cover_image.startsWith('https://'))) {
                            imageUrl = item.cover_image;
                        } else if (item.cover_image) {
                            imageUrl = '/storage/' + item.cover_image;
                        } else if (item.featured_image) {
                            imageUrl = item.featured_image;
                        }

                        list.push({
                            id: item.id,
                            unique_key: 'dest_' + item.id,
                            name: item.destination_name,
                            is_tourism: true,
                            category_type: 'wisata',
                            category_label: item.category || 'Wisata Alam',
                            icon_name: 'travel_explore',
                            latitude: parseFloat(item.latitude),
                            longitude: parseFloat(item.longitude),
                            address: item.address,
                            image_url: imageUrl,
                            description: item.short_description || item.description,
                            hamlet: item.hamlet,
                            operational_status: item.operational_status,
                            capacity_status: item.capacity_status,
                            capacity_limit: item.capacity_limit,
                            slug: item.slug
                        });
                    });

                    // 2. Process Facilities (Office, Worship, School, Health)
                    this.facilities.forEach(item => {
                        let categoryType = 'umum';
                        let iconName = 'location_on';
                        const catName = item.facility_category ? item.facility_category.category_name : '';
                        
                        if (catName === 'Kantor Desa') {
                            categoryType = 'office';
                            iconName = 'account_balance';
                        } else if (catName === 'Tempat Ibadah') {
                            categoryType = 'worship';
                            iconName = 'mosque';
                        } else if (catName === 'Sekolah Dasar') {
                            categoryType = 'school';
                            iconName = 'school';
                        } else if (catName === 'Layanan Kesehatan') {
                            categoryType = 'health';
                            iconName = 'local_hospital';
                        }

                        let imageUrl = item.image || '/images/facility-placeholder.jpg';

                        list.push({
                            id: item.id,
                            unique_key: 'fac_' + item.id,
                            name: item.facility_name,
                            is_tourism: false,
                            category_type: categoryType,
                            category_label: catName || 'Fasilitas Desa',
                            icon_name: iconName,
                            latitude: parseFloat(item.latitude),
                            longitude: parseFloat(item.longitude),
                            address: item.address,
                            image_url: imageUrl,
                            description: item.description,
                            hamlet: null,
                            operational_status: null,
                            capacity_status: null
                        });
                    });

                    this.combinedList = list;
                },

                renderMarkers() {
                    // Clear existing layers from cluster
                    this.markerCluster.clearLayers();
                    this.markersMap = {};

                    this.filteredList.forEach(item => {
                        if (!item.latitude || !item.longitude) return;

                        // Create Icon HTML based on category
                        let markerHtml = '';
                        if (item.is_tourism) {
                            let markerColor = '#10B981'; // emerald/hijau
                            if (item.operational_status === 'closed') {
                                markerColor = '#6B7280'; // gray
                            } else if (item.capacity_status?.percentage >= 100) {
                                markerColor = '#F43F5E'; // rose
                            } else if (item.capacity_status?.percentage >= 81) {
                                markerColor = '#F97316'; // orange
                            } else if (item.capacity_status?.percentage >= 51) {
                                markerColor = '#F59E0B'; // amber
                            }
                            markerHtml = `
                                <div class="marker-pulse" style="background-color: ${markerColor}; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 50%;">
                                    <div class="pulse-ring" style="background-color: ${markerColor}; border: 1px solid ${markerColor};"></div>
                                    <span class="material-symbols-outlined text-white text-[16px] relative z-10" style="display: block;">travel_explore</span>
                                </div>
                            `;
                        } else {
                            // Non-wisata static marker with colors
                            let markerColor = '#1E3A8A'; // Blue for office
                            if (item.category_type === 'worship') markerColor = '#EA580C'; // Orange
                            if (item.category_type === 'school') markerColor = '#6D28D9'; // Purple
                            if (item.category_type === 'health') markerColor = '#DC2626'; // Red

                            markerHtml = `
                                <div class="marker-pulse" style="background-color: ${markerColor}; border: 2px solid white; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 50%;">
                                    <span class="material-symbols-outlined text-white text-[16px]" style="display: block;">${item.icon_name}</span>
                                </div>
                            `;
                        }

                        const customIcon = L.divIcon({
                            className: 'custom-div-icon',
                            html: markerHtml,
                            iconSize: [32, 32],
                            iconAnchor: [16, 16],
                            popupAnchor: [0, -16]
                        });

                        // Dynamic Popup Content
                        let popupContent = '';
                        if (item.is_tourism) {
                            const detailUrl = `/destinasi/${item.slug}`;
                            const registerUrl = `/visit/${item.slug}`;
                            
                            let registerButton = '';
                            if (item.operational_status !== 'closed' && item.capacity_status?.percentage < 100) {
                                registerButton = `
                                    <a href="${registerUrl}" class="flex-grow inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-white bg-primary hover:bg-[#1B5E20] focus:outline-none focus:ring-2 focus:ring-primary/20 active:bg-[#1B5E20] rounded-xl shadow-sm transition duration-200">
                                        Daftar Kunjungan
                                    </a>
                                `;
                            } else {
                                registerButton = `
                                    <button disabled class="flex-grow inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed border border-gray-200">
                                        Registrasi Ditutup
                                    </button>
                                `;
                            }

                            popupContent = `
                                <div class="flex flex-col w-full text-left">
                                    <div class="relative h-36 bg-gray-100 overflow-hidden">
                                        <img src="${item.image_url}" alt="${item.name}" class="w-full h-full object-cover">
                                        <span class="absolute top-3 left-3 px-2 py-0.5 text-[9px] font-bold text-white bg-black/60 backdrop-blur-xs rounded-md uppercase tracking-wider">
                                            ${item.category_label}
                                        </span>
                                    </div>
                                    <div class="p-4 flex flex-col space-y-2.5">
                                        <div>
                                            <h3 class="font-heading font-extrabold text-sm text-text-app">${item.name}</h3>
                                            <p class="text-[10px] text-gray-400 mt-0.5 leading-relaxed truncate">${item.address || 'Desa Santanamekar'}</p>
                                        </div>
                                        
                                        <div class="flex flex-wrap gap-1.5 py-0.5">
                                            <span class="px-2 py-0.5 text-[9px] font-bold rounded-md ${this.getOperationalClass(item.operational_status)}">
                                                ${this.getOperationalLabel(item.operational_status)}
                                            </span>
                                            <span class="px-2 py-0.5 text-[9px] font-bold rounded-md ${item.capacity_status?.badge_class}">
                                                Kapasitas: ${item.capacity_status?.label}
                                            </span>
                                        </div>

                                        <div class="flex justify-between items-center text-[10px] text-gray-500 py-1.5 border-t border-b border-gray-100">
                                            <span>Pengunjung Hari Ini</span>
                                            <span class="font-bold text-text-app">${item.capacity_status?.count} / ${item.capacity_limit || '-'}</span>
                                        </div>

                                        <div class="flex gap-2 pt-1">
                                            <a href="${detailUrl}" class="flex-grow inline-flex items-center justify-center px-3 py-2.5 text-xs font-bold text-primary bg-white border border-primary hover:bg-primary/5 focus:outline-none focus:ring-2 focus:ring-primary/20 active:bg-primary/10 rounded-xl transition duration-200">
                                                Lihat Detail
                                            </a>
                                            ${registerButton}
                                        </div>
                                    </div>
                                </div>
                            `;
                        } else if (item.category_type === 'school') {
                            // SCHOOL POPUP
                            const gmapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}`;
                            let detailsHtml = '';
                            if (item.description) {
                                const descParagraphs = item.description.split('\n');
                                descParagraphs.forEach(p => {
                                    if (p.trim().startsWith('**')) {
                                        detailsHtml += `<p class="text-[10px] text-gray-500 mt-1">${p.replace(/\*\*/g, '')}</p>`;
                                    } else {
                                        detailsHtml += `<p class="text-[11px] text-gray-600 leading-relaxed mt-1.5">${p}</p>`;
                                    }
                                });
                            }

                            popupContent = `
                                <div class="flex flex-col w-full text-left">
                                    <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-violet-700 text-xl">school</span>
                                        <div>
                                            <h3 class="font-heading font-extrabold text-sm text-text-app leading-tight">${item.name}</h3>
                                            <span class="text-[9px] font-bold text-primary uppercase tracking-wider">${item.category_label}</span>
                                        </div>
                                    </div>
                                    <div class="p-4 flex flex-col space-y-3">
                                        <div>
                                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Alamat</span>
                                            <p class="text-[10px] text-gray-500 mt-0.5 leading-relaxed">${item.address || '-'}</p>
                                        </div>

                                        <div>
                                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Koordinat</span>
                                            <p class="text-[10px] font-mono text-gray-500 mt-0.5">${item.latitude.toFixed(6)}, ${item.longitude.toFixed(6)}</p>
                                        </div>

                                        ${detailsHtml ? `
                                            <div>
                                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Detail Sekolah</span>
                                                ${detailsHtml}
                                            </div>
                                        ` : ''}

                                        <div class="pt-2">
                                            <a href="${gmapsUrl}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 text-xs font-bold text-white bg-[#1A365D] hover:bg-[#0F1E36] focus:outline-none focus:ring-2 focus:ring-blue-800/20 active:bg-[#0A1424] rounded-xl shadow-sm transition duration-200">
                                                <span class="material-symbols-outlined text-[16px]">map</span>
                                                <span>Lihat Lokasi</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        } else {
                            // Office, Worship, and Health General Popups
                            const gmapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}`;
                            let detailsHtml = '';
                            if (item.description) {
                                const descParagraphs = item.description.split('\n');
                                descParagraphs.forEach(p => {
                                    if (p.trim().startsWith('**')) {
                                        detailsHtml += `<p class="text-[10px] text-gray-500 mt-1">${p.replace(/\*\*/g, '')}</p>`;
                                    } else {
                                        detailsHtml += `<p class="text-[11px] text-gray-600 leading-relaxed mt-1.5">${p}</p>`;
                                    }
                                });
                            }

                            popupContent = `
                                <div class="flex flex-col w-full text-left">
                                    <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-base" style="color: ${item.category_type === 'office' ? '#1E3A8A' : (item.category_type === 'worship' ? '#EA580C' : '#DC2626')}">${item.icon_name}</span>
                                        <div>
                                            <h3 class="font-heading font-extrabold text-sm text-text-app leading-tight">${item.name}</h3>
                                            <span class="text-[9px] font-bold text-primary uppercase tracking-wider">${item.category_label}</span>
                                        </div>
                                    </div>
                                    <div class="p-4 flex flex-col space-y-3">
                                        <div>
                                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Alamat</span>
                                            <p class="text-[10px] text-gray-500 mt-0.5 leading-relaxed">${item.address || '-'}</p>
                                        </div>

                                        ${detailsHtml ? `
                                            <div>
                                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Informasi Layanan</span>
                                                ${detailsHtml}
                                            </div>
                                        ` : ''}

                                        <div class="pt-2">
                                            <a href="${gmapsUrl}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 text-xs font-bold text-white bg-[#1A365D] hover:bg-[#0F1E36] focus:outline-none focus:ring-2 focus:ring-blue-800/20 active:bg-[#0A1424] rounded-xl shadow-sm transition duration-200">
                                                <span class="material-symbols-outlined text-[16px]">map</span>
                                                <span>Google Maps</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }

                        const marker = L.marker([item.latitude, item.longitude], { icon: customIcon })
                            .bindPopup(popupContent);

                        this.markerCluster.addLayer(marker);
                        this.markersMap[item.unique_key] = marker;
                    });
                },

                filterMarkers() {
                    const query = this.searchQuery.toLowerCase().trim();
                    
                    this.filteredList = this.combinedList.filter(item => {
                        const matchSearch = !query || item.name.toLowerCase().includes(query) || 
                                            (item.description && item.description.toLowerCase().includes(query));
                        
                        let matchCategory = false;
                        if (item.category_type === 'wisata' && this.showDestinasi) matchCategory = true;
                        if (item.category_type === 'office' && this.showKantorDesa) matchCategory = true;
                        if (item.category_type === 'worship' && this.showTempatIbadah) matchCategory = true;
                        if (item.category_type === 'school' && this.showSekolah) matchCategory = true;
                        if (item.category_type === 'health' && this.showKesehatan) matchCategory = true;

                        return matchSearch && matchCategory;
                    });

                    this.renderMarkers();
                },

                focusLocation(item) {
                    const marker = this.markersMap[item.unique_key];
                    if (marker) {
                        this.map.closePopup();
                        this.map.setView([item.latitude, item.longitude], 16);
                        
                        setTimeout(() => {
                            marker.openPopup();
                        }, 300);
                    }
                },

                locateMe() {
                    if (!navigator.geolocation) {
                        alert('Browser Anda tidak mendukung layanan lokasi (Geolocation).');
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;

                            if (this.userLocationMarker) this.map.removeLayer(this.userLocationMarker);
                            if (this.userLocationCircle) this.map.removeLayer(this.userLocationCircle);

                            const userIcon = L.divIcon({
                                className: 'user-location-marker',
                                html: `
                                    <div class="marker-pulse" style="background-color: #3B82F6; width: 24px; height: 24px;">
                                        <div class="pulse-ring" style="background-color: #3B82F6; border: 1px solid #3B82F6; width: 24px; height: 24px;"></div>
                                        <div class="marker-inner" style="width: 10px; height: 10px;"></div>
                                    </div>
                                `,
                                iconSize: [24, 24],
                                iconAnchor: [12, 12]
                            });

                            this.userLocationMarker = L.marker([lat, lng], { icon: userIcon }).addTo(this.map)
                                .bindPopup("<span class='text-xs font-bold text-text-app p-1 block'>Lokasi Anda Sekarang</span>")
                                .openPopup();

                            this.userLocationCircle = L.circle([lat, lng], {
                                radius: position.coords.accuracy,
                                color: '#3B82F6',
                                fillColor: '#3B82F6',
                                fillOpacity: 0.15,
                                weight: 1.5
                            }).addTo(this.map);

                            this.map.setView([lat, lng], 15);
                        },
                        (error) => {
                            alert('Gagal mendeteksi lokasi Anda. Pastikan izin akses lokasi telah diaktifkan.');
                        },
                        { enableHighAccuracy: true, timeout: 5000 }
                    );
                },

                toggleFullscreen() {
                    const container = document.getElementById('map').parentElement;
                    if (!document.fullscreenElement) {
                        container.requestFullscreen().catch(err => {
                            alert(`Gagal mengaktifkan mode layar penuh: ${err.message}`);
                        });
                    } else {
                        document.exitFullscreen();
                    }
                },

                getOperationalClass(status) {
                    const classes = {
                        'open': 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                        'limited_access': 'bg-yellow-50 text-yellow-700 border border-yellow-200',
                        'maintenance': 'bg-orange-50 text-orange-700 border border-orange-200',
                        'weather_warning': 'bg-red-50 text-red-700 border border-red-200',
                        'closed': 'bg-gray-100 text-gray-700 border border-gray-200'
                    };
                    return classes[status] || 'bg-gray-50 text-gray-700 border border-gray-200';
                },

                getOperationalLabel(status) {
                    const labels = {
                        'open': 'Buka',
                        'limited_access': 'Terbatas',
                        'maintenance': 'Pemeliharaan',
                        'weather_warning': 'Cuaca Buruk',
                        'closed': 'Tutup'
                    };
                    return labels[status] || status;
                },

                getIconColorClass(item) {
                    if (item.is_tourism) return 'bg-emerald-600';
                    if (item.category_type === 'office') return 'bg-blue-800';
                    if (item.category_type === 'worship') return 'bg-orange-600';
                    if (item.category_type === 'school') return 'bg-violet-700';
                    if (item.category_type === 'health') return 'bg-red-600';
                    return 'bg-gray-500';
                }
            };
        }
    </script>
</x-layouts.public>
