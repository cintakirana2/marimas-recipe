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

<body class="bg-orange-50/40 text-slate-800 antialiased">

    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-orange-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white font-extrabold text-lg shadow-sm">
                    M
                </span>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>
            <div class="flex items-center gap-4">
                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-orange-100 text-orange-700">
                    ✨ Cari & baca resep gratis
                </span>
            </div>
        </div>
    </nav>

    <header class="relative overflow-hidden bg-gradient-to-b from-orange-100/70 via-amber-50/40 to-transparent pt-10 pb-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 1. JUDUL & DESKRIPSI --}}
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-orange-600 bg-orange-100/80 px-3.5 py-1 rounded-full mb-4">
                    Inspirasi Kreasi Segar Setiap Hari
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Racik Minuman & Dessert <span class="text-orange-600">Favoritmu</span>
                </h1>
                <p class="mt-3 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
                    Temukan puluhan ide kreasi minuman kekinian, es segar, hingga camilan manis praktis berbahan dasar Marimas.
                </p>
            </div>

            {{-- 2. KOTAK KUIS --}}
            <div class="mt-8">
                <a href="{{ url('/kuis') }}"
                    class="group w-full min-h-[190px] sm:min-h-[220px] rounded-3xl bg-white hover:bg-orange-50/50 text-slate-900 border border-orange-200/90 shadow-md shadow-orange-900/5 hover:shadow-xl hover:border-orange-300 transition p-6 sm:p-8 flex items-stretch justify-between gap-6">

                    {{-- SISI KIRI: JUDUL DI ATAS, TOMBOL "MAINKAN" DI BAWAH POJOK KIRI --}}
                    <div class="flex flex-col justify-between items-start z-10">
                        <div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-amber-100 text-amber-800 mb-3">
                                🍹 Kuis Interaktif
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 group-hover:text-orange-600 transition-colors">
                                Kuis Karakter Rasa
                            </h2>
                            <p class="text-sm sm:text-base text-slate-600 mt-1.5 max-w-md">
                                Temukan rasa Marimas yang paling cocok sama karaktermu dalam 5 pertanyaan singkat.
                            </p>
                        </div>

                        <span class="mt-6 inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-orange-600 group-hover:bg-orange-700 text-white font-bold text-sm shadow-sm transition">
                            <span>Mainkan</span>
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </span>
                    </div>

                    {{-- SISI KANAN: GAMBAR PERSEGI PANJANG --}}
                    <div class="hidden sm:flex items-center justify-end shrink-0 w-64 md:w-80 lg:w-96">
                        <div class="w-full aspect-[16/9] rounded-2xl overflow-hidden border border-orange-100 shadow-sm bg-orange-50">
                            <img
                                src="{{ asset('images/quiz/banner-kuis.jpg') }}"
                                alt="Ilustrasi Kuis Karakter Rasa Marimas"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                    </div>
                </a>
            </div>

            {{-- 3. FORM SEARCH DI BAWAH KUIS --}}
            <form action="/" method="GET" class="mt-8 max-w-2xl mx-auto">
                <div class="flex items-center bg-white p-2 rounded-2xl shadow-lg shadow-orange-900/5 border border-orange-100 focus-within:border-orange-400 focus-within:ring-4 focus-within:ring-orange-500/10 transition">
                    <svg class="w-5 h-5 text-slate-400 ml-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul resep atau rasa (misal: es kelapa, mangga, cincau)..."
                        class="w-full px-3 py-2.5 text-sm sm:text-base text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none">
                    <button type="submit" class="bg-orange-600 hover:bg-orange-700 active:scale-[0.98] text-white font-semibold px-6 py-2.5 rounded-xl transition shadow-sm shrink-0">
                        Cari
                    </button>
                </div>
            </form>

        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-900">Koleksi Resep Terbaru</h2>
            <span class="text-sm text-slate-500">{{ $recipes->count() }} resep tersedia</span>
        </div>

        @if($recipes->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center shadow-sm">
            <p class="text-slate-500 font-medium">Resep yang kamu cari belum ditemukan. Coba kata kunci rasa lain!</p>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($recipes as $recipe)
            <article class="group bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                <!-- Thumbnail Gambar -->
                <div class="relative aspect-[16/10] bg-orange-100 overflow-hidden">
                    @php
                    $imageUrl = $recipe->image
                    ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
                    : 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $recipe->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3 left-3">
                        <span class="bg-white/95 backdrop-blur-sm text-orange-700 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                            Kreasi Segar
                        </span>
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-orange-600 transition-colors line-clamp-1">
                        {{ $recipe->title }}
                    </h3>
                    <p class="text-xs font-semibold text-orange-600 mt-1 truncate">
                        Oleh {{ data_get($recipe, 'user.name') ?? data_get($recipe, 'author.name') ?? (is_string($recipe->author ?? null) ? $recipe->author : 'Chef Marimas') }}
                    </p>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-medium text-slate-500">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1">
                                ⏱️ {{ $recipe->prep_time ?? 15 }} menit
                            </span>
                            <span>•</span>
                            <span class="inline-flex items-center gap-1">
                                🥤 {{ $recipe->servings ?? 2 }} porsi
                            </span>
                        </div>
                        <a href="{{ route('recipes.show', $recipe->id) }}" class="text-orange-600 font-bold hover:underline">
                            Lihat Resep →
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        @endif
    </main>

    <footer class="bg-white border-t border-slate-100 py-8 text-center text-sm text-slate-500">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
    </footer>

</body>

</html>