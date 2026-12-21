@if($recipes->isEmpty())
<div class="bg-white rounded-3xl border border-orange-100 p-10 sm:p-12 text-center shadow-sm">
    <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center mx-auto mb-3">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
    </div>
    <p class="text-slate-700 font-bold text-base">Resep yang kamu cari belum ditemukan</p>
    <p class="text-slate-500 text-sm mt-1">Coba kata kunci rasa atau kombinasi bahan lain ya.</p>
    <a href="{{ route('recipes.index') }}" class="mt-5 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold shadow-sm active:scale-[0.98] transition-all">
        Lihat Semua Resep
    </a>
</div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-7">
    @foreach($recipes as $recipe)
    @php
        $imageUrl = $recipe->image
            ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
            : 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80';

        $creatorName = data_get($recipe, 'user.name')
            ?? data_get($recipe, 'author.name')
            ?? (is_string($recipe->author ?? null) ? $recipe->author : 'Chef Marimas');

        $likesCount = $recipe->likes_count ?? $recipe->likes()->count();
        $commentsCount = $recipe->comments_count ?? $recipe->comments()->count();
        $savedCount = $recipe->saved_by_users_count ?? $recipe->savedByUsers()->count();

        $isLiked = auth()->check() ? $recipe->isLikedBy(auth()->user()) : false;
        $isSaved = auth()->check() ? $recipe->isSavedBy(auth()->user()) : false;
        $detailUrl = route('recipes.show', $recipe->slug ?? $recipe->id);

        $prepTime = $recipe->prep_time_minutes ?? $recipe->prep_time ?? 15;
    @endphp

    <article class="relative group bg-white rounded-3xl border border-slate-200/80 hover:border-orange-200 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-orange-900/5 hover:-translate-y-1 transition-all duration-300 flex flex-col min-w-0">
        {{-- LINK PENUH SATU KARTU --}}
        <a href="{{ $detailUrl }}"
           aria-label="Lihat detail resep {{ $recipe->title }}"
           class="page-nav-link absolute inset-0 z-10 focus:outline-none">
        </a>

        {{-- THUMBNAIL --}}
        <div class="relative aspect-[16/10] bg-orange-100 overflow-hidden">
            <img src="{{ $imageUrl }}"
                 alt="{{ $recipe->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-transparent opacity-80"></div>
            <div class="absolute top-3 left-3">
                <span class="bg-white/95 backdrop-blur-sm text-orange-700 text-[11px] font-bold px-3 py-1 rounded-full shadow-xs">
                    Kreasi Segar
                </span>
            </div>
        </div>

        {{-- KONTEN KARTU --}}
        <div class="p-4 sm:p-5 flex-1 flex flex-col min-w-0">
            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-orange-600 transition-colors line-clamp-1">
                {{ $recipe->title }}
            </h3>
            <p class="text-xs font-semibold text-orange-600 mt-1 truncate">
                Oleh {{ $creatorName }}
            </p>

            {{-- 3 IKON INTERAKTIF: LIKE, KOMENTAR, SIMPAN --}}
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center gap-4 text-xs font-bold text-slate-600">
                {{-- 1. LIKE --}}
                @if (Route::has('recipes.like'))
                    @auth
                        <form action="{{ route('recipes.like', $recipe) }}" method="POST" class="relative z-20 inline-flex items-center">
                            @csrf
                            <button type="submit"
                                    title="{{ $isLiked ? 'Batal suka' : 'Sukai resep' }}"
                                    class="inline-flex items-center gap-1.5 py-1 px-1.5 -ml-1.5 rounded-lg active:scale-95 transition-all cursor-pointer {{ $isLiked ? 'text-rose-600' : 'text-slate-500 hover:text-rose-600' }}">
                                <svg class="w-4 h-4 shrink-0" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                                <span>{{ $likesCount }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           title="Login untuk menyukai resep"
                           class="page-nav-link relative z-20 inline-flex items-center gap-1.5 py-1 px-1.5 -ml-1.5 rounded-lg text-slate-500 hover:text-rose-600 transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                            <span>{{ $likesCount }}</span>
                        </a>
                    @endauth
                @else
                    <span class="inline-flex items-center gap-1.5 text-slate-500">
                        <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                        <span>{{ $likesCount }}</span>
                    </span>
                @endif

                {{-- 2. KOMENTAR --}}
                <a href="{{ $detailUrl }}#komentar"
                   title="Lihat & tulis komentar"
                   class="page-nav-link relative z-20 inline-flex items-center gap-1.5 py-1 px-1.5 rounded-lg text-slate-500 hover:text-orange-600 transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                    <span>{{ $commentsCount }}</span>
                </a>

                {{-- 3. SIMPAN --}}
                @if (Route::has('recipes.save'))
                    @auth
                        <form action="{{ route('recipes.save', $recipe) }}" method="POST" class="relative z-20 inline-flex items-center">
                            @csrf
                            <button type="submit"
                                    title="{{ $isSaved ? 'Hapus dari tersimpan' : 'Simpan resep' }}"
                                    class="inline-flex items-center gap-1.5 py-1 px-1.5 rounded-lg active:scale-95 transition-all cursor-pointer {{ $isSaved ? 'text-orange-600' : 'text-slate-500 hover:text-orange-600' }}">
                                <svg class="w-4 h-4 shrink-0" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                                </svg>
                                <span>{{ $savedCount }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           title="Login untuk menyimpan resep"
                           class="page-nav-link relative z-20 inline-flex items-center gap-1.5 py-1 px-1.5 rounded-lg text-slate-500 hover:text-orange-600 transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                            </svg>
                            <span>{{ $savedCount }}</span>
                        </a>
                    @endauth
                @else
                    <span class="inline-flex items-center gap-1.5 text-slate-500">
                        <svg class="w-4 h-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                        </svg>
                        <span>{{ $savedCount }}</span>
                    </span>
                @endif
            </div>

            {{-- FOOTER KARTU: WAKTU, PORSI, & LIHAT --}}
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs font-semibold text-slate-500">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg shrink-0">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $prepTime }} mnt</span>
                    </span>
                    <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg shrink-0">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>{{ $recipe->servings ?? 2 }} porsi</span>
                    </span>
                </div>

                <span class="inline-flex items-center gap-1 text-orange-600 font-bold group-hover:text-orange-700 shrink-0">
                    <span>Lihat</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
            </div>
        </div>
    </article>
    @endforeach
</div>
@endif