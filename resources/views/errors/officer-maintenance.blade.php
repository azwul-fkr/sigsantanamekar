<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Offline - Pemeliharaan Operasional</title>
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
        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto shadow-3xs">
            <span class="material-symbols-rounded text-5xl">build_circle</span>
        </div>
        
        {{-- Message --}}
        <div class="space-y-2">
            <h1 class="font-heading font-extrabold text-xl text-text-app">Portal Petugas Sedang Ditangguhkan</h1>
            <p class="text-xs text-gray-500 leading-relaxed">
                Halo Rekan Petugas Wisata, sistem operasional saat ini sedang dinonaktifkan sementara oleh Administrator Desa untuk penyesuaian data internal.
            </p>
        </div>

        {{-- Actions --}}
        <div class="pt-4 border-t border-gray-100 flex flex-col gap-2">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1.5 cursor-pointer">
                    <span class="material-symbols-rounded text-base">logout</span> Keluar Akun
                </button>
            </form>
        </div>

        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
            Portal Internal Petugas
        </div>
    </div>
</body>
</html>
