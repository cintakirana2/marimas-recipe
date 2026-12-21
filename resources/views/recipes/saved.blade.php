<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Tersimpan — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: opacity 0.22s ease;
        }

        body.page-leaving {
            opacity: 0.45;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>

<body class="bg-[#FAF8F5] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900 overflow-x-hidden">

    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('recipes.catalog') }}"
               class="page-nav-link inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                <span>Katalog</span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <a href="{{ route('recipes.index') }}" class="page-nav-link flex items-center gap-2 group shrink-0">
                    <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white font-extrabold text-sm shadow-sm group-hover:scale-105 transition-transform">
                        M
                    </span>
                    <span class="text-base font-extrabold tracking-tight text-slate-900 hidden sm:inline">
                        Marimas <span class="text-orange-600">Recipe</span>
                    </span>
                </a>

                @if (Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}"
                       class="page-nav-link inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-orange-700 transition shrink-0">
                        <span>Profil</span>
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">

        {{-- NOTIFIKASI --}}
        @if (session('success') || session('status'))
            <div class="animate-fade-up flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-xs">
                <div class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="truncate">{{ session('success') ?? session('status') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-lg leading-none cursor-pointer shrink-0">&times;</button>
            </div>
        @endif

        {{-- HEADER HALAMAN --}}
        <header class="animate-fade-up bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-orange-50 text-orange-700 mb-2.5">
                    Koleksi Pribadi
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Resep Tersimpan
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar kreasi minuman favorit yang kamu simpan untuk dicoba lagi.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-extrabold bg-[#FAF8F5] border border-slate-200/80 text-slate-700">
                    <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                    </svg>
                    <span>{{ method_exists($recipes, 'total') ? $recipes->total() : $recipes->count() }} resep</span>
                </span>

                <a href="{{ route('recipes.catalog') }}"
                   class="page-nav-link inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-orange-600 hover:bg-orange-700 text-white shadow-sm active:scale-[0.98] transition-all">
                    <span>Jelajah Katalog</span>
                </a>
            </div>
        </header>

        {{-- GRID RESEP TERSIMPAN --}}
        <section class="animate-fade-up">
            @if ($recipes->isEmpty())
                <div class="bg-white rounded-3xl border border-slate-200/80 p-10 sm:p-14 text-center shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center mx-auto mb-3.5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                        </svg>
                    </div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Belum ada resep yang disimpan</h2>
                    <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                        Tekan ikon simpan pada kartu katalog atau halaman detail resep untuk mengumpulkannya di sini.
                    </p>
                    <a href="{{ route('recipes.catalog') }}"
                       class="page-nav-link mt-5 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold shadow-sm active:scale-[0.98] transition-all">
                        <span>Cari Resep Segar</span>
                    </a>
                </div>
            @else
                @include('recipes._grid', ['recipes' => $recipes])

                @if (method_exists($recipes, 'hasPages') && $recipes->hasPages())
                    <div class="mt-8">
                        {{ $recipes->links() }}
                    </div>
                @endif
            @endif
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200/70 py-8 text-center text-sm text-slate-500 mt-12">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
    </footer>

    <script>
        document.querySelectorAll('a.page-nav-link').forEach((link) => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href') || '';
                if (
                    e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ||
                    link.target === '_blank' ||
                    href.startsWith('#') ||
                    href.startsWith('javascript:')
                ) {
                    return;
                }
                document.body.classList.add('page-leaving');
            });
        });
    </script>

</body>

</html>