<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'ExploreSantanaMekar') }}</title>
    <link rel="icon" href="{{ $_settings['favicon'] ?? asset('favicon.ico') }}" type="image/x-icon">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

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
<body class="font-body antialiased bg-background-app text-text-app min-h-screen flex flex-col">
    <!-- Navbar Component -->
    <x-navigation.navbar />

    <!-- Hero / Header Slot -->
    @isset($hero)
        {{ $hero }}
    @endisset

    <!-- Main Content -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <x-ui.alert variant="success" dismissible="true">
                    {{ session('success') }}
                </x-ui.alert>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <x-ui.alert variant="danger" dismissible="true">
                    {{ session('error') }}
                </x-ui.alert>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer Component -->
    <x-navigation.footer />

    <!-- Back to Top Button -->
    <button id="back-to-top" class="back-to-top" aria-label="Kembali ke atas">
        <i data-lucide="chevron-up" class="w-5 h-5"></i>
    </button>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>

    <!-- Reusable System Toast Component -->
    <x-ui.toast />
</body>
</html>
