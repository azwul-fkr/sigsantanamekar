<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In - ExploreSantanaMekar</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Google Material Symbols CDN -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- CSS & JS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-body antialiased text-text-app selection:bg-primary/10 selection:text-primary">

    <div class="flex min-h-full">
        
        <!-- Left Panel: Split Banner (Hidden on Mobile) -->
        <div class="relative hidden w-0 flex-1 lg:block bg-gray-900 overflow-hidden">
            <!-- Background Image -->
            <img class="absolute inset-0 h-full w-full object-cover opacity-85" 
                 src="https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=1200" 
                 alt="Keindahan Alam Desa Santanamekar">
                 
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/60"></div>

            <!-- Content -->
            <div class="relative z-10 flex h-full flex-col justify-between p-12 text-white">
                <div>
                    <!-- White rounded logo box -->
                    <div class="w-28 h-14 bg-white/95 backdrop-blur-md rounded-2xl flex items-center justify-center gap-2 shadow-lg mb-8 p-2">
                        <img src="{{ asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" class="w-8 h-8 object-contain" alt="Logo Pemkab Tasikmalaya">
                        <img src="{{ asset('storage/logo/BSI-Explore2026.png') }}" class="w-13 h-13 object-contain" alt="Logo BSI Explore 2026">
                    </div>

                    <!-- Text message -->
                    <h1 class="font-heading text-4xl font-extrabold tracking-tight leading-tight max-w-lg mt-6">
                        Preserving Heritage,<br>Cultivating Horizon.
                    </h1>
                    <p class="mt-4 text-sm text-gray-300 max-w-md leading-relaxed">
                        Welcome to the official internal portal of SantanaMekar Village. Empowering local tourism through technology.
                    </p>
                </div>

                <!-- Footer Indicators -->
                <div class="border-t border-white/20 pt-6 flex items-center gap-6 text-[10px] font-bold text-gray-300 tracking-wider uppercase">
                    <span class="flex items-center gap-1.5">
                        <span class="material-symbols-rounded text-sm text-emerald-400">verified_user</span>
                        OFFICIAL PORTAL
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="material-symbols-rounded text-sm text-emerald-400">cloud_done</span>
                        SYSTEM ONLINE
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Panel: Centered Login Form -->
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white">
            <div class="mx-auto w-full max-w-sm lg:w-96 flex flex-col justify-between h-full min-h-[580px]">
                
                <!-- Form Container -->
                <div class="space-y-6">
                    <div>
                        <h2 class="font-heading text-3xl font-extrabold tracking-tight text-text-app">Welcome Back</h2>
                        <p class="mt-2 text-xs text-gray-500 font-medium leading-relaxed">
                            Authorized personnel can continue managing the village tourism information system.
                        </p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="p-3 bg-emerald-50 border border-emerald-150 rounded-xl text-emerald-700 text-xs">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }" class="space-y-5">
                        @csrf

                        <!-- Email Input -->
                        <div>
                            <label for="email" class="block text-[10px] font-bold text-gray-400 tracking-wider uppercase mb-1.5">
                                EMAIL ADDRESS
                            </label>
                            <div class="relative rounded-xl shadow-3xs">
                                <span class="material-symbols-rounded absolute left-3.5 top-3 text-gray-400 text-[18px]">
                                    alternate_email
                                </span>
                                <input id="email" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus 
                                       placeholder="name@santanamekar.gov.id"
                                       class="w-full pl-11 pr-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-medium" />
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs text-danger font-medium" id="email-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div>
                            <label for="password" class="block text-[10px] font-bold text-gray-400 tracking-wider uppercase mb-1.5">
                                PASSWORD
                            </label>
                            <div class="relative rounded-xl shadow-3xs">
                                <span class="material-symbols-rounded absolute left-3.5 top-3 text-gray-400 text-[18px]">
                                    lock
                                </span>
                                <input id="password" 
                                       :type="showPassword ? 'text' : 'password'" 
                                       name="password" 
                                       required 
                                       placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                                       class="w-full pl-11 pr-11 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-medium" />
                                
                                <!-- Password Toggle Button -->
                                <button type="button" 
                                        @click="showPassword = !showPassword" 
                                        class="absolute right-3.5 top-3 text-gray-400 hover:text-text-app transition focus:outline-none">
                                    <span class="material-symbols-rounded text-[18px]" 
                                          x-text="showPassword ? 'visibility' : 'visibility_off'">
                                    </span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs text-danger font-medium" id="password-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Extra Row: Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <label for="remember_me" class="flex items-center gap-2 cursor-pointer text-gray-600">
                                <input id="remember_me" 
                                       type="checkbox" 
                                       name="remember" 
                                       class="rounded border-gray-300 text-primary focus:ring-primary/20 w-4 h-4" />
                                <span>Remember Me</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-primary hover:underline transition">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>

                        <!-- Sign In Button -->
                        <div class="pt-2">
                            <button type="submit" 
                                    class="w-full flex items-center justify-center px-4 py-3 text-sm font-bold text-white bg-[#1E4632] hover:bg-[#153324] focus:outline-none focus:ring-2 focus:ring-primary/20 active:scale-[0.98] rounded-xl shadow-md transition-all cursor-pointer">
                                Sign In
                            </button>
                        </div>
                    </form>

                    <!-- Secure Access Advisory Box -->
                    <div class="bg-gray-50 border border-gray-150 rounded-2xl p-4 flex gap-3 text-[11px] leading-relaxed text-gray-600">
                        <span class="material-symbols-rounded text-rose-600 text-lg flex-shrink-0 mt-0.5">
                            gpp_maybe
                        </span>
                        <div>
                            <strong class="text-text-app block mb-0.5">Secure Access Only</strong>
                            This portal is restricted to authorized Administrators and Tourism Officers. System activity is logged and monitored for security.
                        </div>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="flex justify-center gap-6 text-[10px] font-bold text-gray-400 tracking-wider uppercase mt-8 border-t border-gray-100 pt-6">
                    <a href="#" class="hover:text-text-app transition">SUPPORT</a>
                    <a href="#" class="hover:text-text-app transition">GUIDELINES</a>
                    <a href="#" class="hover:text-text-app transition">PRIVACY</a>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
