<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marimas Recipe — Kreasi Minuman & Dessert Segar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900">

    
{{-- NAVBAR --}}
<nav class="sticky top-0 z-50 bg-white/85 backdrop-blur-lg border-b border-orange-100/90">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

        <a href="{{ route('recipes.index') }}" class="flex items-center gap-2.5 group">
            <span class="w-9 h-9 rounded-xl bg-linear-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                M
            </span>
            <span class="text-xl font-extrabold tracking-tight text-slate-900">
                Marimas <span class="text-orange-600">Recipe</span>
            </span>
        </a>

        <div class="flex items-center gap-2 sm:gap-3">

            <a href="#profil-marimas" class="hidden md:inline-flex items-center text-sm font-semibold text-slate-600 hover:text-orange-600 px-3 py-1.5 rounded-lg transition">
                Tentang Marimas
            </a>

            <a href="{{ route('kuis') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-orange-700 bg-orange-50 hover:bg-orange-100 border border-orange-200/70 px-3.5 py-1.5 rounded-full transition">
                <span>🍹</span>
                <span>Kuis Rasa</span>
            </a>

            <span class="hidden lg:inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-full bg-amber-100/80 text-amber-800">
                ✨ Kreasi Segar Gratis
            </span>
            git
            <a href="#"
                class="inline-flex items-center justify-center text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-full shadow-sm shadow-orange-500/20 transition hover:scale-105">
                Buat Akun
            </a>

        </div>
    </div>
</nav>

    {{-- HERO & KUIS --}}
    <header class="relative overflow-hidden bg-linear-to-b from-orange-100/75 via-amber-50/45 to-transparent pt-10 pb-12">
        <div class="pointer-events-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-orange-300/20 blur-3xl"></div>
        <div class="pointer-events-none absolute top-20 -left-24 w-72 h-72 rounded-full bg-amber-300/25 blur-3xl"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- JUDUL --}}
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-orange-700 bg-white/90 border border-orange-200/80 px-4 py-1.5 rounded-full shadow-xs mb-4">
                    <span>🍊</span>
                    <span>Inspirasi Kreasi Segar Setiap Hari</span>
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                    Racik Minuman & Dessert<span class="bg-gradient-to-r from-orange-600 to-amber-500 bg-clip-text text-transparent"> Favoritmu</span>
                </h1>
                <p class="mt-3.5 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    Temukan puluhan ide kreasi minuman kekinian, es segar, hingga camilan manis praktis berbahan dasar Marimas.
                </p>
            </div>

            {{-- BANNER KUIS --}}
            <div class="mt-8">
                <a href="{{ route('kuis') }}"
                    class="group relative w-full min-h-48 sm:min-h-56 rounded-3xl bg-gradient-to-br from-white via-white to-orange-50/80 hover:to-amber-50/80 text-slate-900 border border-orange-200/90 shadow-md shadow-orange-900/5 hover:shadow-xl hover:shadow-orange-900/10 hover:border-orange-300 transition-all duration-300 p-6 sm:p-8 flex items-stretch justify-between gap-6 overflow-hidden">

                    <div class="flex flex-col justify-between items-start z-10">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-amber-100 text-amber-900">
                                    🍹 Kuis Interaktif
                                </span>
                                <span class="text-xs font-semibold text-orange-700 bg-orange-100/80 px-2.5 py-1 rounded-full">
                                    5 Pertanyaan Cepat
                                </span>
                            </div>
                            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 group-hover:text-orange-600 transition-colors">
                                Kuis Karakter Rasa
                            </h2>
                            <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-md leading-relaxed">
                                Temukan rasa Marimas yang paling cocok sama karaktermu lalu langsung intip resep rekomendasinya.
                            </p>
                        </div>

                        <span class="mt-6 inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 group-hover:from-orange-700 group-hover:to-amber-600 text-white font-bold text-sm shadow-md shadow-orange-600/20 transition-all">
                            <span>Mainkan Sekarang</span>
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </span>
                    </div>

                    <div class="hidden sm:flex items-center justify-end shrink-0 w-64 md:w-80 lg:w-96 z-10">
                        <div class="w-full aspect-video rounded-2xl overflow-hidden border-2 border-white shadow-lg bg-orange-100 ring-1 ring-orange-200/70">
                            <img
                                src="{{ asset('images/quiz/banner-kuis.jpg') }}"
                                alt="Ilustrasi Kuis Karakter Rasa Marimas"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                    </div>
                </a>
            </div>

            {{-- PENCARIAN & MODE BAHAN DI RUMAH --}}
            <div class="mt-8 max-w-3xl mx-auto" x-data="{ mode: '{{ request('ingredients') ? 'bahan' : 'keyword' }}' }">
                {{-- Switch Mode --}}
                <div class="flex items-center justify-center gap-2 mb-3">
                    <button
                        type="button"
                        @click="mode = 'keyword'"
                        :class="mode === 'keyword' ? 'bg-orange-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:text-orange-600 border border-orange-200/80'"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer">
                        🔎 Cari Judul / Rasa
                    </button>
                    <button
                        type="button"
                        @click="mode = 'bahan'"
                        :class="mode === 'bahan' ? 'bg-orange-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:text-orange-600 border border-orange-200/80'"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer">
                        🧊 Ada Bahan Apa Saja di Rumah?
                    </button>
                </div>

                {{-- Form Cari Kata Kunci --}}
                <form x-show="mode === 'keyword'" action="{{ route('recipes.index') }}" method="GET">
                    <div class="flex items-center bg-white p-2 rounded-2xl shadow-lg shadow-orange-900/5 border border-orange-200/70 focus-within:border-orange-400 focus-within:ring-4 focus-within:ring-orange-500/10 transition">
                        <svg class="w-5 h-5 text-orange-500 ml-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul resep atau rasa (misal: es kelapa, mangga, cincau)..."
                            class="w-full px-3 py-2.5 text-sm sm:text-base text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none">
                        @if(request('search'))
                        <a href="{{ route('recipes.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-700 px-2.5">
                            Reset
                        </a>
                        @endif
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 active:scale-[0.98] text-white font-bold px-6 py-2.5 rounded-xl transition shadow-sm shrink-0 cursor-pointer">
                            Cari
                        </button>
                    </div>

                    {{-- Quick Chip Rasa --}}
                    <div class="mt-3 flex flex-wrap items-center justify-center gap-2 text-xs">
                        <span class="text-slate-400 font-medium">Populer:</span>
                        @foreach(['Jeruk', 'Mangga', 'Kelapa Muda', 'Cincau', 'Susu'] as $rasa)
                        <a href="{{ route('recipes.index', ['search' => $rasa]) }}"
                            class="px-3 py-1 rounded-full bg-white hover:bg-orange-50 text-slate-600 hover:text-orange-700 border border-slate-200/80 hover:border-orange-300 font-semibold transition">
                            {{ $rasa }}
                        </a>
                        @endforeach
                    </div>
                </form>

                {{-- Form Cari Dari Bahan di Rumah --}}
                <form x-show="mode === 'bahan'" x-cloak action="{{ route('recipes.index') }}" method="GET"
                    class="bg-white p-4 sm:p-5 rounded-2xl shadow-lg shadow-orange-900/5 border border-orange-200/80">
                    <p class="text-sm font-bold text-slate-800 mb-1">
                        Centang bahan yang lagi ada di rumah sekarang:
                    </p>
                    <p class="text-xs text-slate-500 mb-3.5">
                        Sistem akan mencarikan resep yang cocok dengan bahan pilihanmu.
                    </p>

                    @php
                    $selectedIngredients = (array) request('ingredients', []);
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
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200 hover:border-orange-300 hover:bg-orange-50/50 transition cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="ingredients[]"
                                value="{{ $bahan }}"
                                {{ in_array($bahan, $selectedIngredients) ? 'checked' : '' }}
                                class="w-4 h-4 rounded accent-orange-600 cursor-pointer">
                            <span class="text-xs sm:text-sm font-semibold text-slate-700">{{ $bahan }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
                        <input
                            type="text"
                            name="extra_ingredient"
                            value="{{ request('extra_ingredient') }}"
                            placeholder="Bahan lain (opsional, misal: melon)..."
                            class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">

                        <button type="submit" class="bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-sm transition shrink-0 cursor-pointer">
                            Cari Resep Cocok
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </header>

    {{-- DAFTAR RESEP --}}
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Koleksi Resep Terbaru</h2>
                @if(request('search') || request('ingredients') || request('extra_ingredient'))
                @php
                $bahanTerpilih = collect((array) request('ingredients', []))
                ->when(request('extra_ingredient'), fn($c, $extra) => $c->push($extra))
                ->filter()
                ->implode(', ');
                $labelPencarian = request('search') ?: $bahanTerpilih;
                @endphp
                @if($labelPencarian)
                <p class="text-xs sm:text-sm text-orange-600 font-medium mt-0.5">
                    Menampilkan hasil untuk "{{ $labelPencarian }}"
                </p>
                @endif
                @endif
            </div>
            <span class="text-xs sm:text-sm font-semibold text-slate-600 bg-white border border-slate-200/80 px-3.5 py-1.5 rounded-full shadow-2xs">
                {{ $recipes->count() }} resep tersedia
            </span>
        </div>

        @if($recipes->isEmpty())
        <div class="bg-white rounded-3xl border border-orange-100 p-12 text-center shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-orange-50 text-2xl flex items-center justify-center mx-auto mb-3">
                🥤
            </div>
            <p class="text-slate-700 font-bold text-base">Resep yang kamu cari belum ditemukan</p>
            <p class="text-slate-500 text-sm mt-1">Coba kata kunci rasa atau kombinasi bahan lain ya.</p>
            <a href="{{ route('recipes.index') }}" class="mt-5 inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold transition">
                Lihat Semua Resep
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($recipes as $recipe)
            @php
            $imageUrl = $recipe->image
            ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
            : 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80';

            $creatorName = data_get($recipe, 'user.name')
            ?? data_get($recipe, 'author.name')
            ?? (is_string($recipe->author ?? null) ? $recipe->author : 'Chef Marimas');
            @endphp

            <article class="group bg-white rounded-3xl border border-slate-100 hover:border-orange-200 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-orange-900/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                <div class="relative aspect-[16/10] bg-orange-100 overflow-hidden">
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $recipe->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/35 via-transparent to-transparent opacity-80"></div>
                    <div class="absolute top-3 left-3">
                        <span class="bg-white/95 backdrop-blur-sm text-orange-700 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                            Kreasi Segar
                        </span>
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-orange-600 transition-colors line-clamp-1">
                        {{ $recipe->title }}
                    </h3>
                    <p class="text-xs font-semibold text-orange-600 mt-1 truncate">
                        Oleh {{ $creatorName }}
                    </p>

                    <div class="mt-auto pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg">
                                ⏱️ {{ $recipe->prep_time ?? 15 }} mnt
                            </span>
                            <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg">
                                🥤 {{ $recipe->servings ?? 2 }} porsi
                            </span>
                        </div>
                        <a href="{{ route('recipes.show', $recipe->slug ?? $recipe->id) }}" class="inline-flex items-center gap-1 text-orange-600 font-bold hover:text-orange-700">
                            <span>Lihat</span>
                            <span class="group-hover:translate-x-0.5 transition-transform">→</span>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        @endif

        {{-- PROFIL SINGKAT MARIMAS --}}
        <section id="profil-marimas" class="mt-16 rounded-3xl bg-gradient-to-r from-orange-600 to-amber-500 p-7 sm:p-10 text-white shadow-lg shadow-orange-600/15">
            <div class="max-w-3xl">
                <span class="inline-block text-xs font-bold uppercase tracking-wider bg-white/20 backdrop-blur-xs px-3.5 py-1 rounded-full mb-3">
                    Tentang Marimas
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Segarnya Dekat dengan Keseharianmu
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-orange-50 leading-relaxed">
                    Marimas hadir menemani momen santai dan kumpul seru dengan beragam varian rasa buah segar yang mudah dikreasikan menjadi es kekinian, mocktail rumahan, hingga dessert manis.
                </p>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-slate-100 py-8 text-center text-sm text-slate-500">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>