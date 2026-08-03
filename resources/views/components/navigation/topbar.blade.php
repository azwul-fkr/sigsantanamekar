<header class="sticky top-0 z-20 flex h-20 shrink-0 items-center gap-x-4 border-b border-gray-150 bg-white/95 backdrop-blur-md px-4 shadow-xs sm:gap-x-6 sm:px-6 lg:px-8">
    <!-- Sidebar Toggle (Mobile) -->
    <button @click="sidebarOpen = true" type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden cursor-pointer flex items-center justify-center">
        <span class="material-symbols-rounded">menu</span>
    </button>

    <!-- Separator for mobile layout -->
    <div class="h-6 w-px bg-gray-200 lg:hidden" aria-hidden="true"></div>

    <!-- Main Content Area -->
    <div class="flex flex-1 items-center justify-between gap-4 self-stretch">
        
        <!-- Left: Date & Search (Shifted to Left, expanded space) -->
        <div class="flex items-center gap-4 flex-grow">
            <!-- Date Pill -->
            <span class="text-[10px] text-gray-500 font-bold bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-150 shadow-3xs flex items-center gap-1.5 flex-shrink-0">
                <span class="material-symbols-rounded text-sm text-gray-400">calendar_today</span>
                {{ now()->translatedFormat('d M Y') }}
            </span>
            
            <!-- Search bar -->
            <div class="relative w-full max-w-md hidden sm:block">
                <span class="material-symbols-rounded absolute left-3 top-2.5 text-gray-400 text-[18px]">search</span>
                <input type="text" placeholder="Search visitors, tickets..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
            </div>
        </div>
        
        <!-- Right: Profile, Actions -->
        <div class="flex items-center gap-4">
            <!-- Profile Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button 
                    @click="open = !open" 
                    type="button" 
                    class="-m-1.5 flex items-center p-1.5 cursor-pointer focus:outline-none" 
                    id="user-menu-button" 
                    aria-expanded="false" 
                    aria-haspopup="true"
                >
                    <span class="sr-only">Open user menu</span>
                    <!-- User Avatar (Initial letter) -->
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 border border-green-200 font-bold text-primary shadow-3xs text-sm">
                        {{ substr(auth()->user()?->name ?? 'A', 0, 1) }}
                    </span>
                    <span class="hidden lg:flex lg:items-center">
                        <span class="ml-2.5 text-xs font-bold text-text-app" aria-hidden="true">
                            {{ auth()->user()?->name ?? 'Admin Sarah' }}
                        </span>
                        <span class="material-symbols-rounded text-gray-400 text-base ml-1">expand_more</span>
                    </span>
                </button>

                <!-- Dropdown menu -->
                <div 
                    x-show="open" 
                    @click.outside="open = false"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95"
                    class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-2xl bg-white p-1.5 shadow-lg border border-gray-150 focus:outline-none" 
                    role="menu" 
                    aria-orientation="vertical" 
                    aria-labelledby="user-menu-button" 
                    tabindex="-1"
                    style="display: none;"
                >
                    <span class="block px-3 py-2 text-[9px] font-bold text-gray-400 uppercase tracking-wider">
                        Role: {{ auth()->user()?->role?->value ?? 'Administrator' }}
                    </span>
                    <hr class="border-gray-100 my-1">
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 rounded-lg transition" role="menuitem" tabindex="-1" id="user-menu-item-0">Profil Saya</a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-left block px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg transition cursor-pointer" role="menuitem" tabindex="-1" id="user-menu-item-1">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</header>
