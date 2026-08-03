<x-layouts.public>
    <x-slot:title>{{ $announcement->title }} - ExploreSantanaMekar</x-slot:title>

    <section class="bg-background-app border-b border-gray-100 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-primary hover:text-primary-hover transition mb-8">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali ke Beranda
            </a>

            <article class="bg-white border border-gray-150 rounded-2xl p-6 sm:p-8 shadow-3xs">
                <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-150">
                        <i data-lucide="megaphone" class="w-3.5 h-3.5"></i>
                        Pengumuman Resmi
                    </span>
                    <span>{{ $announcement->created_at->translatedFormat('d F Y') }}</span>
                </div>

                <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-text-app leading-tight">
                    {{ $announcement->title }}
                </h1>

                <div class="prose prose-sm max-w-none text-gray-600 leading-relaxed mt-6 whitespace-pre-line">
                    {{ $announcement->content }}
                </div>
            </article>
        </div>
    </section>
</x-layouts.public>
