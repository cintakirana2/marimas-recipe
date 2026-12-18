<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe->title }} — Marimas Recipe</title>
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('recipes.catalog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-orange-600 hover:text-orange-700 transition">
                <span>←</span>
                <span>Kembali</span>
            </a>

            <a href="{{ route('recipes.index') }}" class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white font-extrabold text-sm shadow-sm">
                    M
                </span>
                <span class="text-base font-extrabold tracking-tight text-slate-900 hidden sm:inline">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>
        </div>
    </nav>

    @php
        $imageUrl = $recipe->image
            ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
            : 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80';

        $creatorName = data_get($recipe, 'author.name')
            ?? data_get($recipe, 'user.name')
            ?? (is_string($recipe->author ?? null) ? $recipe->author : 'Chef Marimas');

        $prepTime = $recipe->prep_time_minutes ?? $recipe->prep_time ?? 15;
        $cookTime = $recipe->cook_time_minutes ?? $recipe->cook_time ?? 0;
    @endphp

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="mb-5 flex items-center justify-between">
            <a href="{{ route('recipes.catalog') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-orange-200 bg-white px-4 py-2 text-sm font-bold text-orange-600 hover:bg-orange-50 transition">
                <span>←</span>
                <span>Kembali ke Katalog</span>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif
        
    <article class="bg-white rounded-3xl border border-orange-100 shadow-md shadow-orange-900/5 overflow-hidden">

            {{-- HERO FOTO RESEP --}}
            <div class="relative aspect-video sm:aspect-[21/10] bg-orange-100 overflow-hidden">
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $recipe->title }}"
                    class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-slate-900/15 to-transparent"></div>
                <div class="absolute bottom-4 left-4 sm:bottom-6 sm:left-7 right-4 flex flex-wrap items-end justify-between gap-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full bg-white/95 text-orange-700 shadow-sm">
                        🍹 Kreasi Segar
                    </span>
                    <span class="text-xs font-semibold text-white/95 bg-slate-900/50 backdrop-blur-xs px-3 py-1 rounded-full">
                        Oleh {{ $creatorName }}
                    </span>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $recipe->title }}
                </h1>

                {{-- RINGKASAN WAKTU & PORSI --}}
                <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="p-3.5 rounded-2xl bg-orange-50/70 border border-orange-100">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-orange-700/80">Persiapan</p>
                        <p class="text-base font-extrabold text-slate-900 mt-0.5">⏱️ {{ $prepTime }} menit</p>
                    </div>
                    @if($cookTime > 0)
                        <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-100">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800/80">Proses</p>
                            <p class="text-base font-extrabold text-slate-900 mt-0.5">🔥 {{ $cookTime }} menit</p>
                        </div>
                    @endif
                    <div class="p-3.5 rounded-2xl bg-orange-50/70 border border-orange-100">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-orange-700/80">Sajian</p>
                        <p class="text-base font-extrabold text-slate-900 mt-0.5">🥤 {{ $recipe->servings ?? 2 }} porsi</p>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                @if($recipe->description)
                    <p class="mt-6 text-slate-600 leading-relaxed text-sm sm:text-base">
                        {{ $recipe->description }}
                    </p>
                @endif

                {{-- BAHAN-BAHAN INTERAKTIF (BISA DICENTANG) --}}
                <section class="mt-8 pt-6 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-xl font-extrabold text-slate-900">Bahan-Bahan</h2>
                        <span class="text-xs font-semibold text-slate-400">Klik untuk menandai</span>
                    </div>

                    @if(!empty($recipe->ingredients) && count($recipe->ingredients) > 0)
                        <ul class="space-y-2">
                            @foreach ($recipe->ingredients as $item)
                                <li>
                                    <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-100 hover:border-orange-200 hover:bg-orange-50/40 transition cursor-pointer select-none">
                                        <input type="checkbox" class="peer w-4 h-4 rounded accent-orange-600 cursor-pointer">
                                        <span class="text-sm sm:text-base font-semibold text-slate-800 peer-checked:line-through peer-checked:text-slate-400 transition">
                                            {{ $item->ingredient_name }}
                                            @if(!empty($item->amount))
                                                <span class="font-normal text-slate-500 peer-checked:text-slate-400">({{ $item->amount }})</span>
                                            @endif
                                        </span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-slate-500">Detail bahan belum tersedia.</p>
                    @endif
                </section>

                {{-- LANGKAH PEMBUATAN --}}
                <section class="mt-8 pt-6 border-t border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-900 mb-4">Langkah Pembuatan</h2>
                    @if(!empty($recipe->steps) && count($recipe->steps) > 0)
                        <ol class="space-y-4">
                            @foreach ($recipe->steps as $step)
                                <li class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/70 border border-slate-100">
                                    <span class="w-7 h-7 rounded-xl bg-gradient-to-br from-orange-600 to-amber-500 text-white font-extrabold text-xs flex items-center justify-center shrink-0 shadow-xs mt-0.5">
                                        {{ $step->step_number }}
                                    </span>
                                    <span class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $step->instruction }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-sm text-slate-500">Langkah pembuatan belum tersedia.</p>
                    @endif
                </section>
            </div>
        </article>
    </main>

    <footer class="bg-white border-t border-slate-100 py-8 text-center text-sm text-slate-500 mt-10">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
    </footer>

</body>

</html>