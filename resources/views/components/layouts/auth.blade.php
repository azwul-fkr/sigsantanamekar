<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Sign In - ExploreSantanaMekar') }}</title>
    <link rel="icon" href="{{ $_settings['favicon'] ?? asset('favicon.ico') }}" type="image/x-icon">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Material Symbols Rounded CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <style>
        .material-symbols-rounded {
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
            font-size: 20px;
            display: inline-block;
            line-height: 1;
            width: 1em;
            height: 1em;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }
    </style>
</head>
<body class="h-full font-body antialiased text-text-app">
    <div class="flex min-h-full">
        <!-- Left Side: Visual Banner (Desktop Only) -->
        <div class="relative hidden w-0 flex-1 lg:block bg-gray-900">
            <img class="absolute inset-0 h-full w-full object-cover opacity-80" src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=1200" alt="Santanamekar Landscape">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/50 flex flex-col justify-between p-12 text-white">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" class="w-8 h-8 object-contain" alt="Logo Pemkab Tasikmalaya">
                    <img src="{{ asset('storage/logo/BSI-Explore2026.png') }}" class="w-13 h-13 object-contain" alt="Logo BSI Explore 2026">
                    <div class="flex flex-col">
                        <span class="font-heading font-extrabold text-sm tracking-tight text-white leading-none">ExploreSantanaMekar</span>
                        <span class="text-[8px] text-gray-300 font-bold uppercase tracking-wider leading-none mt-1">Desa Wisata Santanamekar</span>
                    </div>
                </div>
                <div>
                    <h1 class="font-heading text-4xl font-extrabold leading-tight mb-4 text-white">
                        Preserving Heritage,<br>Cultivating Horizon.
                    </h1>
                    <p class="text-gray-200 max-w-md text-sm leading-relaxed">
                        Welcome to the official internal portal of SantanaMekar Village. Empowering local tourism through technology.
                    </p>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-1.5"><span class="material-symbols-rounded text-sm text-emerald-400">verified_user</span> OFFICIAL PORTAL</span>
                    <span class="flex items-center gap-1.5"><span class="material-symbols-rounded text-sm text-emerald-400">cloud_done</span> SYSTEM ONLINE</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Content Area (Form) -->
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
