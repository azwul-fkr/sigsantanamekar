<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemeliharaan Sistem - ExploreSantanaMekar</title>
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7FAF7] min-h-screen flex items-center justify-center p-6 antialiased font-body text-text-app">
    <div class="max-w-md w-full bg-white rounded-3xl border border-gray-150 shadow-xl p-8 text-center space-y-6">
        {{-- Icon --}}
        <div class="w-20 h-20 bg-green-50 text-[#2E7D32] rounded-3xl flex items-center justify-center mx-auto shadow-3xs">
            <span class="material-symbols-rounded text-5xl">construction</span>
        </div>
        
        {{-- Message --}}
        <div class="space-y-2">
            <h1 class="font-heading font-extrabold text-xl text-text-app">Sistem Sedang Pemeliharaan</h1>
            <p class="text-xs text-gray-500 leading-relaxed">
                Kami sedang melakukan pembaruan berkala untuk meningkatkan performa layanan portal Desa Wisata SantanaMekar. Halaman ini akan segera dapat diakses kembali.
            </p>
        </div>

        {{-- Contact Info Card --}}
        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 text-left space-y-2 text-xs">
            <h4 class="font-bold text-text-app">Kontak Resmi Desa</h4>
            <div class="flex items-center gap-2 text-gray-500 font-medium">
                <span class="material-symbols-rounded text-base text-primary">mail</span>
                <span>info@santanamekar.desa.id</span>
            </div>
            <div class="flex items-center gap-2 text-gray-500 font-medium">
                <span class="material-symbols-rounded text-base text-primary">call</span>
                <span>+62 811-2345-6789</span>
            </div>
        </div>

        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
            ExploreSantanaMekar © 2026
        </div>
    </div>
</body>
</html>
