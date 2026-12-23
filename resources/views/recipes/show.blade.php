<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe->title }} — Marimas Recipe</title>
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

    @php
    $imageUrl = $recipe->image
    ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
    : 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1200&q=80';

    $creatorName = data_get($recipe, 'author.name')
    ?? data_get($recipe, 'user.name')
    ?? (is_string($recipe->author ?? null) ? $recipe->author : 'Chef Marimas');

    $creatorInitial = mb_strtoupper(mb_substr($creatorName, 0, 1));
    $prepTime = $recipe->prep_time_minutes ?? $recipe->prep_time ?? 15;
    $cookTime = $recipe->cook_time_minutes ?? $recipe->cook_time ?? 0;
    $totalIngredients = !empty($recipe->ingredients) ? count($recipe->ingredients) : 0;
    $commentsCollection = $recipe->comments ?? collect();

    $isLiked = auth()->check() && method_exists($recipe, 'isLikedBy')
    ? $recipe->isLikedBy(auth()->user())
    : false;

    $isSaved = false;
    if (auth()->check()) {
    if (method_exists($recipe, 'favoritedBy')) {
    $isSaved = $recipe->favoritedBy()->where('user_id', auth()->id())->exists();
    } elseif (method_exists($recipe, 'isSavedBy')) {
    $isSaved = $recipe->isSavedBy(auth()->user());
    }
    }
    @endphp

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            @php
            $isFromAdmin = auth()->check()
            && auth()->user()->role === 'admin'
            && request('from') === 'admin';
            @endphp

            @if ($isFromAdmin)
            <a href="{{ route('admin.dashboard') }}"
                class="page-nav-link inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                <span>Kembali</span>
            </a>
            @else
            <a href="{{ route('recipes.catalog') }}"
                class="page-nav-link inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                <span>Katalog</span>
            </a>
            @endif

            <a href="{{ route('recipes.index') }}" class="page-nav-link flex items-center gap-2.5 group shrink-0">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white font-extrabold text-sm shadow-sm group-hover:scale-105 transition-transform">
                    M
                </span>
                <span class="text-base font-extrabold tracking-tight text-slate-900 hidden sm:inline">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>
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

        {{-- KARTU HERO UTAMA --}}
        <section class="animate-fade-up bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">

                {{-- FOTO RESEP --}}
                <div class="lg:col-span-6 relative aspect-[16/11] lg:aspect-auto lg:min-h-[380px] bg-slate-100 overflow-hidden">
                    <img src="{{ $imageUrl }}"
                        alt="{{ $recipe->title }}"
                        class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/45 via-transparent to-transparent lg:hidden"></div>
                    <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full bg-white/95 backdrop-blur-sm text-orange-700 shadow-sm">
                        Kreasi Segar
                    </span>
                </div>

                {{-- INFO & AKSI RESEP --}}
                <div class="lg:col-span-6 p-5 sm:p-8 lg:p-10 flex flex-col justify-between gap-6 min-w-0">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                {{ $creatorInitial }}
                            </span>
                            <div class="text-xs leading-tight min-w-0">
                                <p class="text-slate-400 font-medium">Resep oleh</p>
                                <p class="font-bold text-slate-800 truncate">{{ $creatorName }}</p>
                            </div>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-[1.15] break-words">
                            {{ $recipe->title }}
                        </h1>

                        @if($recipe->description)
                        <p class="mt-4 text-slate-600 leading-relaxed text-sm sm:text-[15px] break-words">
                            {{ $recipe->description }}
                        </p>
                        @endif
                    </div>

                    <div class="space-y-5">
                        {{-- METADATA WAKTU & PORSI --}}
                        <div class="grid grid-cols-2 {{ $cookTime > 0 ? 'sm:grid-cols-3' : '' }} gap-3 pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Persiapan</p>
                                    <p class="text-sm font-extrabold text-slate-900 truncate">{{ $prepTime }} mnt</p>
                                </div>
                            </div>

                            @if($cookTime > 0)
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Proses</p>
                                    <p class="text-sm font-extrabold text-slate-900 truncate">{{ $cookTime }} mnt</p>
                                </div>
                            </div>
                            @endif

                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Sajian</p>
                                    <p class="text-sm font-extrabold text-slate-900 truncate">{{ $recipe->servings ?? 2 }} porsi</p>
                                </div>
                            </div>
                        </div>

                        {{-- TOMBOL AKSI (LIKE, SIMPAN & BAGIKAN) --}}
                        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
                            @if (Route::has('recipes.like'))
                            @auth
                            <form action="{{ route('recipes.like', $recipe) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold border active:scale-[0.98] transition-all duration-200 cursor-pointer {{ $isLiked ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-white text-slate-700 hover:text-rose-600 hover:bg-rose-50/60 border-slate-200 hover:border-rose-200' }}">
                                    <svg class="w-4 h-4" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                    <span>{{ $isLiked ? 'Disukai' : 'Suka' }}</span>
                                </button>
                            </form>
                            @endauth
                            @endif

                            @auth
                            @if (Route::has('recipes.save'))
                            <form action="{{ route('recipes.save', $recipe) }}" method="POST" class="inline-flex">
                                @csrf
                                <button type="submit"
                                    class="w-auto inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3.5 py-2.5 sm:px-5 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 active:scale-[0.98] cursor-pointer shadow-sm {{ $isSaved ? 'bg-orange-600 text-white hover:bg-orange-700 border border-orange-600 shadow-orange-600/20' : 'bg-slate-900 text-white hover:bg-slate-800 border border-slate-900' }}">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                                    </svg>
                                    <span>{{ $isSaved ? 'Tersimpan' : 'Simpan Resep' }}</span>
                                </button>
                            </form>
                            @endif
                            @else
                            <a href="{{ route('login') }}"
                                class="page-nav-link flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-slate-900 text-white hover:bg-slate-800 border border-slate-900 shadow-sm active:scale-[0.98] transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                                </svg>
                                <span>Simpan Resep</span>
                            </a>
                            @endauth

                            <button type="button" id="share-btn"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-white text-slate-700 hover:text-orange-600 hover:bg-orange-50/70 border border-slate-200 hover:border-orange-200 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z" />
                                </svg>
                                <span id="share-label">Bagikan</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- KONTEN 2 KOLOM: BAHAN & LANGKAH --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- KOLOM KIRI: BAHAN-BAHAN (STICKY DI DESKTOP) --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 min-w-0">
                <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
                    <h2 class="text-lg font-extrabold text-slate-900">Bahan-Bahan</h2>
                    @if($totalIngredients > 0)
                    <span id="ingredient-progress" class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-orange-50 text-orange-700 shrink-0">
                        0/{{ $totalIngredients }} siap
                    </span>
                    @endif
                </div>

                @if($totalIngredients > 0)
                <ul class="space-y-2">
                    @foreach ($recipe->ingredients as $item)
                    <li>
                        <label class="group flex items-start gap-3 p-2.5 rounded-xl hover:bg-orange-50/50 transition-colors cursor-pointer select-none">
                            <input type="checkbox" class="ingredient-check peer mt-0.5 w-4 h-4 rounded border-slate-300 accent-orange-600 cursor-pointer shrink-0">
                            <span class="text-sm font-semibold text-slate-800 peer-checked:line-through peer-checked:text-slate-400 transition-colors leading-snug break-words">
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
            </aside>

            {{-- KOLOM KANAN: LANGKAH PEMBUATAN --}}
            <section class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-8 min-w-0">
                <div class="flex items-center justify-between gap-2 mb-5 pb-3 border-b border-slate-100">
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Langkah Pembuatan</h2>
                    @if(!empty($recipe->steps) && count($recipe->steps) > 0)
                    <span class="text-xs font-semibold text-slate-400 shrink-0">{{ count($recipe->steps) }} langkah</span>
                    @endif
                </div>

                @if(!empty($recipe->steps) && count($recipe->steps) > 0)
                <ol class="space-y-3.5 sm:space-y-4">
                    @foreach ($recipe->steps as $step)
                    <li class="flex items-start gap-3.5 sm:gap-4 p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200/60 hover:border-orange-200 transition-colors">
                        <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-orange-600 to-amber-500 text-white font-extrabold text-xs flex items-center justify-center shrink-0 shadow-xs mt-0.5">
                            {{ $step->step_number }}
                        </span>
                        <p class="text-sm sm:text-[15px] text-slate-700 leading-relaxed pt-0.5 break-words min-w-0">
                            {{ $step->instruction }}
                        </p>
                    </li>
                    @endforeach
                </ol>
                @else
                <p class="text-sm text-slate-500">Langkah pembuatan belum tersedia.</p>
                @endif
            </section>
        </div>

        {{-- KOMENTAR --}}
        <section id="komentar" class="w-full bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-8 scroll-mt-24 min-w-0">
            <div class="flex items-center justify-between gap-2 mb-5 pb-3 border-b border-slate-100">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Komentar</h2>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-orange-50 text-orange-700 shrink-0">
                    {{ $commentsCollection->count() }} komentar
                </span>
            </div>

            @auth
            <form id="comment-form" action="{{ route('recipes.comments.store', $recipe) }}" method="POST" class="mb-6 space-y-3">
                @csrf
                <textarea name="body"
                    rows="3"
                    required
                    placeholder="Tulis pendapat atau pengalamanmu mencoba resep ini..."
                    class="w-full rounded-2xl border border-slate-200 bg-[#FAF8F5] px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:outline-none transition">{{ old('body') }}</textarea>

                @error('body')
                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror

                <div class="flex justify-end">
                    <button type="submit" id="comment-submit-btn"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-orange-600 hover:bg-orange-700 text-white shadow-sm active:scale-[0.98] transition-all cursor-pointer">
                        <span id="comment-submit-label">Kirim Komentar</span>
                    </button>
                </div>
            </form>
            @else
            <div class="mb-6 rounded-2xl border border-slate-200/80 bg-[#FAF8F5] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-sm text-slate-600">Login terlebih dahulu untuk ikut berkomentar pada resep ini.</p>
                <a href="{{ route('login') }}"
                    class="page-nav-link inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white transition shrink-0">
                    Login
                </a>
            </div>
            @endauth

            @if ($commentsCollection->isNotEmpty())
            <div class="space-y-3.5">
                @foreach ($commentsCollection as $comment)
                @php
                $commenterName = data_get($comment, 'user.name') ?? 'Pengguna';
                $commenterInitial = mb_strtoupper(mb_substr($commenterName, 0, 1));
                @endphp
                <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200/60 flex items-start justify-between gap-3 min-w-0">
                    <div class="flex items-start gap-3 min-w-0 flex-1">
                        <span class="w-8 h-8 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">
                            {{ $commenterInitial }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-slate-900">{{ $commenterName }}</span>
                                <span class="text-[11px] font-medium text-slate-400">
                                    {{ $comment->created_at?->diffForHumans() }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-slate-700 leading-relaxed break-words">
                                {{ $comment->body }}
                            </p>
                        </div>
                    </div>

                    @if (auth()->id() === $comment->user_id)
                    <form action="{{ route('recipes.comments.destroy', $comment) }}" method="POST" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            title="Hapus komentar"
                            class="text-xs font-semibold text-slate-400 hover:text-rose-600 transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-500">Belum ada komentar. Jadilah yang pertama berkomentar.</p>
            @endif
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200/70 py-8 text-center text-sm text-slate-500 mt-12">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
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

        // Hitung progres centang bahan
        const checks = document.querySelectorAll('.ingredient-check');
        const progressEl = document.getElementById('ingredient-progress');
        const updateProgress = () => {
            if (!progressEl) return;
            const done = document.querySelectorAll('.ingredient-check:checked').length;
            progressEl.textContent = `${done}/${checks.length} siap`;
        };
        checks.forEach((cb) => cb.addEventListener('change', updateProgress));

        // Tombol bagikan (salin tautan)
        const shareBtn = document.getElementById('share-btn');
        const shareLabel = document.getElementById('share-label');
        shareBtn?.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                shareLabel.textContent = 'Link Disalin!';
                setTimeout(() => {
                    shareLabel.textContent = 'Bagikan';
                }, 1800);
            } catch {
                shareLabel.textContent = 'Gagal menyalin';
                setTimeout(() => {
                    shareLabel.textContent = 'Bagikan';
                }, 1800);
            }
        });

        // Status loading saat kirim komentar
        const commentForm = document.getElementById('comment-form');
        const commentBtn = document.getElementById('comment-submit-btn');
        const commentLabel = document.getElementById('comment-submit-label');
        commentForm?.addEventListener('submit', () => {
            if (commentBtn && commentLabel) {
                commentBtn.disabled = true;
                commentBtn.classList.add('opacity-75');
                commentLabel.textContent = 'Mengirim...';
            }
        });
    </script>

</body>

</html>