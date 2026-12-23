<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Resep — Marimas Recipe</title>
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

        [x-cloak] {
            display: none !important;
        }

        @media (prefers-reduced-motion: reduce) {
            body {
                transition: none;
            }
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900 overflow-x-hidden">

    {{-- NAVBAR (DISAMAKAN DENGAN INDEX) --}}
    <nav class="sticky top-0 z-50 bg-white/85 backdrop-blur-lg border-b border-orange-100/90">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">

            <a href="{{ route('recipes.index') }}" class="page-nav-link flex items-center gap-2 sm:gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>
                <span class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>

            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                <a href="{{ route('recipes.index') }}"
                    class="page-nav-link hidden md:inline-flex items-center text-sm font-semibold text-slate-600 hover:text-orange-600 px-3 py-1.5 rounded-lg transition">
                    Beranda
                </a>

                <a href="{{ route('kuis') }}"
                    class="page-nav-link hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-orange-700 bg-orange-50 hover:bg-orange-100 border border-orange-200/70 px-3.5 py-1.5 rounded-full transition">
                    <span>🍹</span>
                    <span>Kuis Rasa</span>
                </a>

                @auth
                @php
                $navUser = auth()->user();
                $avatarPath = $navUser->avatar ?? $navUser->photo ?? null;
                $avatarUrl = $avatarPath
                ? (str_starts_with($avatarPath, 'http') ? $avatarPath : asset('storage/' . ltrim($avatarPath, '/')))
                : null;
                $initial = mb_strtoupper(mb_substr($navUser->name ?? 'U', 0, 1));
                $unreadNotif = $navUser->unreadNotificationsCount();
                @endphp

                @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                    class="hidden sm:inline-flex items-center text-sm font-bold text-orange-700 bg-orange-50 hover:bg-orange-100 border border-orange-200/80 px-3.5 py-1.5 rounded-full transition">
                    Admin
                </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-2 text-sm font-bold text-slate-800 bg-orange-50/90 hover:bg-orange-100 border border-orange-200/80 pl-1.5 pr-3.5 py-1 rounded-full shadow-xs transition">
                    @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Foto profil {{ $navUser->name }}"
                        class="w-7 h-7 rounded-full object-cover border border-orange-200">
                    @else
                    <span class="w-7 h-7 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-xs font-extrabold flex items-center justify-center">
                        {{ $initial }}
                    </span>
                    @endif
                    <span class="max-w-[110px] truncate">{{ $navUser->name }}</span>
                </a>

                {{-- Lonceng notifikasi ditaruh di sini (masih di dalam @auth) --}}
                @if(auth()->check() && auth()->user()->role === 'user')
                <a href="{{ route('notifications.index') }}"
                    aria-label="Notifikasi"
                    class="page-nav-link relative inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-orange-600 transition shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    @if (($unreadNotif ?? 0) > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-orange-600 text-white text-[10px] font-extrabold flex items-center justify-center ring-2 ring-white">
                        {{ $unreadNotif > 9 ? '9+' : $unreadNotif }}
                    </span>
                    @endif
                </a>
                @endif
                @else
                @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="inline-flex items-center justify-center text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-full shadow-sm shadow-orange-500/20 transition hover:scale-105">
                    Buat Akun
                </a>
                @elseif (Route::has('login'))
                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-full shadow-sm shadow-orange-500/20 transition hover:scale-105">
                    Masuk
                </a>
                @endif
                @endauth
                </a>
            </div>

        </div>
    </nav>

    {{-- BUNGKUS UTAMA ALPINE --}}
    <div x-data="recipeSearch(
        '{{ route('recipes.catalog') }}',
        {{ json_encode((array) request('ingredients', [])) }},
        {{ json_encode((string) request('extra_ingredient', '')) }},
        {{ $recipes->total() }},
        {{ json_encode((string) request('search', '')) }}
    )">

        {{-- HEADER KATALOG & 2 MODE PENCARIAN --}}
        <header class="relative overflow-hidden bg-gradient-to-b from-orange-100/75 via-amber-50/45 to-transparent pt-8 sm:pt-10 pb-8 sm:pb-10">
            <div class="pointer-events-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-orange-300/20 blur-3xl"></div>
            <div class="pointer-events-none absolute top-20 -left-24 w-72 h-72 rounded-full bg-amber-300/25 blur-3xl"></div>

            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-orange-700 bg-white/90 border border-orange-200/80 px-4 py-1.5 rounded-full shadow-sm mb-3">
                        Katalog Lengkap
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Eksplor Semua Resep Marimas
                    </h1>
                    <p class="mt-2 sm:mt-2.5 text-sm sm:text-base text-slate-600 leading-relaxed">
                        Cari berdasarkan judul, varian rasa, atau centang bahan yang lagi ada di rumahmu sekarang.
                    </p>
                </div>

                {{-- PENCARIAN & MODE BAHAN DI RUMAH --}}
                <div class="mt-6 sm:mt-8 max-w-3xl mx-auto" x-data="{ mode: '{{ request('ingredients') ? 'bahan' : 'keyword' }}' }">
                    {{-- Switch Mode --}}
                    <div class="flex flex-wrap items-center justify-center gap-2 mb-3">
                        <button
                            type="button"
                            @click="mode = 'keyword'"
                            :class="mode === 'keyword' ? 'bg-orange-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:text-orange-600 border border-orange-200/80'"
                            class="px-3.5 sm:px-4 py-1.5 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer">
                            🔎 Cari Judul / Rasa
                        </button>
                        <button
                            type="button"
                            @click="mode = 'bahan'"
                            :class="mode === 'bahan' ? 'bg-orange-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:text-orange-600 border border-orange-200/80'"
                            class="px-3.5 sm:px-4 py-1.5 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer">
                            🧊 Ada Bahan Apa Saja di Rumah?
                        </button>
                    </div>

                    {{-- Form Cari Kata Kunci (LIVE AJAX) --}}
                    <form x-show="mode === 'keyword'" action="{{ route('recipes.catalog') }}" method="GET" @submit.prevent="fetchRecipes()">
                        <div class="flex items-center bg-white p-1.5 sm:p-2 rounded-2xl shadow-lg shadow-orange-900/5 border border-orange-200/70 focus-within:border-orange-400 focus-within:ring-4 focus-within:ring-orange-500/10 transition">
                            <svg class="w-5 h-5 text-orange-500 ml-2.5 sm:ml-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input
                                type="text"
                                name="search"
                                x-model="searchKeyword"
                                @input.debounce.300ms="fetchRecipes()"
                                placeholder="Cari judul resep atau rasa (misal: es kelapa, mangga, cincau)..."
                                class="w-full min-w-0 px-2.5 sm:px-3 py-2 sm:py-2.5 text-xs sm:text-base text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none">
                            <button
                                type="button"
                                x-show="searchKeyword.trim() !== ''"
                                @click="resetSearch()"
                                class="text-xs font-semibold text-slate-400 hover:text-slate-700 px-2 cursor-pointer shrink-0">
                                Reset
                            </button>
                            <button type="submit" class="bg-orange-600 hover:bg-orange-700 active:scale-[0.98] text-white font-bold px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm transition shadow-sm shrink-0 cursor-pointer">
                                Cari
                            </button>
                        </div>

                        {{-- Quick Chip Rasa --}}
                        <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 text-xs">
                            <span class="text-slate-400 font-medium">Populer:</span>
                            @foreach(['Jeruk', 'Mangga', 'Kelapa Muda', 'Cincau', 'Susu'] as $rasa)
                            <button
                                type="button"
                                @click="searchKeyword = '{{ $rasa }}'; fetchRecipes()"
                                class="px-3 py-1 rounded-full bg-white hover:bg-orange-50 text-slate-600 hover:text-orange-700 border border-slate-200/80 hover:border-orange-300 font-semibold transition cursor-pointer">
                                {{ $rasa }}
                            </button>
                            @endforeach
                        </div>
                    </form>

                    {{-- Form Cari Dari Bahan di Rumah (LIVE AJAX) --}}
                    <form x-show="mode === 'bahan'" x-cloak action="{{ route('recipes.catalog') }}" method="GET"
                        @submit.prevent="fetchRecipes()"
                        class="bg-white p-4 sm:p-5 rounded-2xl shadow-lg shadow-orange-900/5 border border-orange-200/80">
                        <p class="text-sm font-bold text-slate-800 mb-1">
                            Centang bahan yang lagi ada di rumah sekarang:
                        </p>
                        <p class="text-xs text-slate-500 mb-3.5">
                            Hasil resep akan otomatis berubah begitu kamu centang bahan.
                        </p>

                        @php
                        $popularIngredients = [
                        'Es Batu',
                        'Susu Kental Manis',
                        'Selasih',
                        'Kelapa Muda',
                        'Nata de Coco',
                        'Soda',
                        'Cincau',
                        'Jeruk / Lemon',
                        'Gula / Sirup',
                        ];
                        @endphp

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($popularIngredients as $bahan)
                            <label class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl border border-slate-200 hover:border-orange-300 hover:bg-orange-50/50 transition cursor-pointer select-none min-w-0">
                                <input
                                    type="checkbox"
                                    name="ingredients[]"
                                    value="{{ $bahan }}"
                                    x-model="selectedIngredients"
                                    @change="fetchRecipes()"
                                    class="w-4 h-4 rounded accent-orange-600 cursor-pointer shrink-0">
                                <span class="text-xs sm:text-sm font-semibold text-slate-700 truncate">{{ $bahan }}</span>
                            </label>
                            @endforeach
                        </div>

                        <div class="mt-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
                            <input
                                type="text"
                                name="extra_ingredient"
                                x-model="extraIngredient"
                                @input.debounce.300ms="fetchRecipes()"
                                placeholder="Bahan lain (opsional, misal: melon)..."
                                class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">

                            <div class="flex items-center gap-2">
                                <button type="button" @click="resetIngredients()"
                                    x-show="selectedIngredients.length > 0 || extraIngredient.trim() !== ''"
                                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                                    Reset
                                </button>
                                <button type="submit" class="flex-1 sm:flex-initial bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white font-bold px-5 py-2.5 rounded-xl text-xs sm:text-sm shadow-sm transition shrink-0 cursor-pointer">
                                    Cari Resep Cocok
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </header>

        {{-- DAFTAR RESEP --}}
        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div class="min-w-0">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Semua Koleksi Resep</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Punya ide racikan sendiri? Yuk bagikan lewat tombol Upload Resep.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <span x-text="totalCount + ' resep tersedia'"
                        class="text-xs sm:text-sm font-semibold text-slate-600 bg-white border border-slate-200/80 px-3.5 py-1.5 rounded-full shadow-sm">
                        {{ $recipes->total() }} resep tersedia
                    </span>

                    <a href="{{ Route::has('recipes.create') ? route('recipes.create') : '#' }}"
                        class="page-nav-link group relative overflow-hidden inline-flex items-center gap-2 text-xs sm:text-sm font-extrabold text-white bg-gradient-to-r from-orange-600 to-amber-500 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full shadow-md shadow-orange-500/30 hover:shadow-lg hover:shadow-orange-500/45 hover:scale-[1.02] transition-all duration-200">
                        <span class="absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-700 bg-gradient-to-r from-transparent via-white/25 to-transparent"></span>
                        <span class="relative">🍹</span>
                        <span class="relative">Upload Resepmu</span>
                        <span class="relative bg-white text-orange-600 w-5 h-5 rounded-full flex items-center justify-center text-xs font-black shadow-xs group-hover:scale-110 transition-transform">
                            +
                        </span>
                    </a>
                </div>
            </div>

            {{-- GRID RESEP (di-update otomatis lewat AJAX) --}}
            <div id="recipe-grid-container" :class="loading ? 'opacity-60 transition-opacity' : 'transition-opacity'">
                @include('recipes._grid')
            </div>

            {{-- PAGINATION --}}
            <div class="mt-10">
                {{ $recipes->links() }}
            </div>
        </main>

    </div>

    <footer class="bg-white border-t border-slate-200/70 py-4 sm:py-6 px-4 text-center text-xs text-slate-500">
        <p class="leading-relaxed">
            © {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.
        </p>
    </footer>

    <script>
        // Transisi halus saat pindah halaman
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

        function recipeSearch(baseUrl, initialIngredients, initialExtra, initialTotal, initialSearch = '') {
            return {
                searchKeyword: initialSearch,
                selectedIngredients: initialIngredients,
                extraIngredient: initialExtra,
                totalCount: initialTotal,
                loading: false,
                async fetchRecipes() {
                    this.loading = true;
                    const params = new URLSearchParams();

                    if (this.searchKeyword.trim() !== '') {
                        params.set('search', this.searchKeyword.trim());
                    }
                    this.selectedIngredients.forEach(item => params.append('ingredients[]', item));
                    if (this.extraIngredient.trim() !== '') {
                        params.set('extra_ingredient', this.extraIngredient.trim());
                    }

                    const queryString = params.toString();
                    const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;

                    try {
                        const res = await fetch(targetUrl, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        document.getElementById('recipe-grid-container').innerHTML = data.html;
                        this.totalCount = data.count;
                        window.history.replaceState({}, '', targetUrl);
                    } finally {
                        this.loading = false;
                    }
                },
                resetSearch() {
                    this.searchKeyword = '';
                    this.fetchRecipes();
                },
                resetIngredients() {
                    this.selectedIngredients = [];
                    this.extraIngredient = '';
                    this.fetchRecipes();
                }
            };
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>