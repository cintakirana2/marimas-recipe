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

    $likesCount = $recipe->likes_count ?? (method_exists($recipe, 'likes') ? $recipe->likes()->count() : 0);
    $commentsCount = $recipe->comments_count ?? (method_exists($recipe, 'comments') ? $recipe->comments()->count() : 0);
    $savedCount = $recipe->favorited_by_count ?? $recipe->saved_count ?? (method_exists($recipe, 'favoritedBy') ? $recipe->favoritedBy()->count() : 0);
    @endphp

    <article class="relative group bg-white rounded-3xl border border-slate-100 hover:border-orange-200 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-orange-900/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
        {{-- LINK PENUH SATU KARTU --}}
        <a href="{{ route('recipes.show', $recipe->slug ?? $recipe->id) }}"
            aria-label="Lihat detail resep {{ $recipe->title }}"
            class="absolute inset-0 z-10 focus:outline-none">
        </a>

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

            {{-- LIKE, KOMENTAR, & TERSIMPAN --}}
            <div class="mt-3 flex items-center gap-3.5 text-xs font-semibold text-slate-500">
                <span class="inline-flex items-center gap-1" title="Jumlah Like">
                    <span>❤️</span>
                    <span>{{ $likesCount }}</span>
                </span>
                <span class="inline-flex items-center gap-1" title="Jumlah Komentar">
                    <span>💬</span>
                    <span>{{ $commentsCount }}</span>
                </span>
                <span class="inline-flex items-center gap-1" title="Jumlah Tersimpan">
                    <span>🔖</span>
                    <span>{{ $savedCount }}</span>
                </span>
            </div>

            {{-- WAKTU, PORSI, & INDIKATOR LIHAT --}}
            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg">
                        ⏱️ {{ $recipe->prep_time_minutes ?? $recipe->prep_time ?? 15 }} mnt
                    </span>
                    <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg">
                        🥤 {{ $recipe->servings ?? 2 }} porsi
                    </span>
                </div>
                <span class="inline-flex items-center gap-1 text-orange-600 font-bold group-hover:text-orange-700">
                    <span>Lihat</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">→</span>
                </span>
            </div>
        </div>
    </article>
    @endforeach
</div>
@endif