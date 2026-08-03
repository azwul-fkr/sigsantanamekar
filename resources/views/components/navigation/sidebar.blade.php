<!-- Mobile Sidebar Drawer Background overlay -->
<div 
    x-show="sidebarOpen" 
    class="relative z-50 lg:hidden" 
    role="dialog" 
    aria-modal="true"
    style="display: none;"
>
    <div 
        x-show="sidebarOpen"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/60"
        @click="sidebarOpen = false"
    ></div>

    <div class="fixed inset-0 flex">
        <div 
            x-show="sidebarOpen"
            x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative mr-16 flex w-full max-w-xs flex-1 transform bg-white transition duration-300 ease-in-out"
        >
            <!-- Close button for drawer -->
            <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                <button @click="sidebarOpen = false" type="button" class="-m-2.5 p-2.5 text-white flex items-center justify-center">
                    <span class="material-symbols-rounded">close</span>
                </button>
            </div>

             <!-- Mobile Sidebar Contents -->
            <div class="flex grow flex-col gap-y-5 overflow-y-auto px-6 pb-4 border-r border-gray-150 h-full">
                <div class="flex h-16 shrink-0 items-center border-b border-gray-100 gap-2">
                    <img src="{{ $_settings['logo_kabupaten'] ?? asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" class="w-8 h-8 object-contain" alt="Logo Pemkab Tasikmalaya">
                    <img src="{{ $_settings['logo_bsi'] ?? asset('storage/logo/BSI-Explore2026.png') }}" class="w-13 h-13 object-contain" alt="Logo BSI Explore 2026">
                    <div>
                        <h2 class="font-heading font-extrabold text-xs text-text-app leading-tight">{{ $_settings['site_name'] ?? 'ExploreSantanaMekar' }}</h2>
                        <span class="text-[9px] text-gray-500 font-bold uppercase">Internal Portal</span>
                    </div>
                </div>
                
                <nav class="flex flex-1 flex-col">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        <li>
                            <ul role="list" class="-mx-2 space-y-1">
                                <x-navigation.sidebar-links />
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Static Floating Sidebar for Desktop -->
<div class="hidden lg:fixed lg:inset-y-0 lg:z-30 lg:flex lg:w-64 lg:flex-col">
    <div class="flex grow flex-col gap-y-5 overflow-y-auto border-r border-gray-150 bg-white px-6 pb-4 h-full shadow-2xs">
        <!-- Logo Header -->
        <div class="flex h-20 shrink-0 items-center border-b border-gray-100 gap-3">
            <img src="{{ $_settings['logo_kabupaten'] ?? asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" class="w-6 h-6 object-contain" alt="Logo Pemkab Tasikmalaya">
            <img src="{{ $_settings['logo_bsi'] ?? asset('storage/logo/BSI-Explore2026.png') }}" class="w-9 h-9 object-contain" alt="Logo BSI Explore 2026">
            <div>
                <h2 class="font-heading font-extrabold text-xs text-text-app leading-tight">{{ $_settings['site_name'] ?? 'ExploreSantanaMekar' }}</h2>
                <span class="text-[8px] text-gray-400 font-bold uppercase tracking-wider block mt-0.5">Internal Portal</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex flex-1 flex-col justify-between">
            <ul role="list" class="flex flex-1 flex-col gap-y-6">
                <li>
                    <ul role="list" class="-mx-2 space-y-1">
                        <x-navigation.sidebar-links />
                    </ul>
                </li>
            </ul>

            <!-- Extra Footer Items (Logout) -->
            <div class="border-t border-gray-150 pt-4 mt-6 flex flex-col space-y-1">
                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full group -mx-2 flex gap-x-3 rounded-xl p-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition cursor-pointer items-center">
                        <span class="material-symbols-rounded text-red-500 group-hover:text-red-700">logout</span>
                        Sign Out
                    </button>
                </form>

                <!-- Profile Badge at the Bottom -->
                <div class="border-t border-gray-100 pt-4 mt-2 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-green-50 border border-green-200 font-semibold text-primary flex items-center justify-center text-sm shadow-3xs">
                        {{ substr(auth()->user()?->name ?? 'O', 0, 1) }}
                    </div>
                    <div class="flex-grow min-w-0">
                        <h4 class="font-heading font-extrabold text-xs text-text-app truncate">{{ auth()->user()?->name ?? 'Officer Ahmad' }}</h4>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mt-0.5">ID: STN-2026-{{ substr(auth()->user()?->id ?? '08', 0, 4) }}</p>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>
