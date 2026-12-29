<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Postingan Saya — Marimas Recipe</title>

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

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200/70">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">

            <a href="{{ route('recipes.index') }}"
                class="page-nav-link flex items-center gap-2.5 group shrink-0">

                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-base shadow-sm shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>

                <span class="text-lg font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>

            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                @include('partials.user-nav-links')
            </div>

        </div>

    </nav>


    {{-- KONTEN UTAMA --}}
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">


        {{-- HEADER --}}
        <header class="animate-fade-up bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div class="min-w-0">

                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-orange-50 text-orange-700 mb-2.5">
                    Koleksi Pribadi
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Postingan Saya
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Lihat dan kelola semua resep yang sudah kamu buat.
                </p>

            </div>

            <div class="flex items-center gap-3 shrink-0">

                <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-extrabold bg-[#FAF8F5] border border-slate-200/80 text-slate-700">

                    <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                    </svg>

                    {{ $userRecipes->total() }} resep

                </span>

                <a href="{{ route('recipes.create') }}"
                    class="page-nav-link inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-orange-600 hover:bg-orange-700 text-white shadow-sm active:scale-[0.98] transition-all">

                    + Buat Resep

                </a>

            </div>

        </header>


        {{-- DAFTAR POSTINGAN --}}
        <section class="animate-fade-up">

            @if ($userRecipes->isEmpty())

                {{-- JIKA BELUM ADA POSTINGAN --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-10 sm:p-14 text-center shadow-sm">

                    <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center mx-auto mb-3.5">

                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>

                    </div>

                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                        Belum Ada Postingan
                    </h2>

                    <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                        Yuk, mulai bagikan resep pertamamu!
                    </p>

                    <a href="{{ route('recipes.create') }}"
                        class="page-nav-link mt-5 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold shadow-sm transition-all">

                        + Buat Resep

                    </a>

                </div>

            @else

                {{-- GRID RESEP --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-7">

                    @foreach ($userRecipes as $recipe)

                        @php

                            // GAMBAR RESEP
                            $image = $recipe->image_url ?? $recipe->image ?? null;

                            if (
                                $image &&
                                !str_starts_with($image, 'http://') &&
                                !str_starts_with($image, 'https://')
                            ) {
                                $image = asset(ltrim($image, '/'));
                            }

                            // STATUS RESEP
                            $status = $recipe->review_status ?? (
                                $recipe->is_published
                                    ? 'approved'
                                    : 'pending_review'
                            );

                            $statuses = [
                                'approved' => [
                                    'label' => 'Terbit',
                                    'class' => 'bg-green-50 text-green-700 border-green-200'
                                ],

                                'pending_review' => [
                                    'label' => 'Menunggu Review',
                                    'class' => 'bg-yellow-50 text-yellow-700 border-yellow-200'
                                ],

                                'pending_re_review' => [
                                    'label' => 'Menunggu Review Ulang',
                                    'class' => 'bg-blue-50 text-blue-700 border-blue-200'
                                ],

                                'rejected' => [
                                    'label' => 'Ditolak',
                                    'class' => 'bg-red-50 text-red-700 border-red-200'
                                ],
                            ];

                            $badge = $statuses[$status] ?? $statuses['pending_review'];

                            // JUMLAH INTERAKSI
                            $likesCount = $recipe->likes_count ?? $recipe->likes()->count();

                            $commentsCount = $recipe->comments_count ?? $recipe->comments()->count();

                            $savedCount = $recipe->saved_by_users_count ?? $recipe->savedByUsers()->count();

                            // WAKTU DAN PORSI
                            $prepTime = $recipe->prep_time_minutes ?? $recipe->prep_time ?? 15;

                            $servings = $recipe->servings ?? 2;

                            // LINK DETAIL
                            $detailUrl = route('recipes.show', $recipe->slug ?? $recipe->id);

                        @endphp


                        {{-- KARTU RESEP --}}
                        <article class="relative group bg-white rounded-3xl border border-slate-200/80 hover:border-orange-200 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-orange-900/5 hover:-translate-y-1 transition-all duration-300 flex flex-col min-w-0">

                            {{-- GAMBAR --}}
                            <a href="{{ $detailUrl }}"
                                class="page-nav-link relative block aspect-[16/10] bg-orange-100 overflow-hidden">

                                @if ($image)

                                    <img src="{{ $image }}"
                                        alt="{{ $recipe->title }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                                @else

                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                        Belum ada gambar
                                    </div>

                                @endif

                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 via-transparent to-transparent"></div>

                                <div class="absolute top-3 left-3">

                                    <span class="bg-white/95 backdrop-blur-sm text-orange-700 text-[11px] font-bold px-3 py-1 rounded-full shadow-sm">
                                        Kreasi Segar
                                    </span>

                                </div>

                            </a>


                            {{-- INFORMASI RESEP --}}
                            <div class="p-4 sm:p-5 flex-1 flex flex-col min-w-0">

                                {{-- STATUS --}}
                                <div class="flex flex-wrap items-center gap-2 mb-2.5">

                                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full border {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>

                                    @if ($recipe->last_edited_at)

                                        <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-50 text-slate-600 border border-slate-200">
                                            Diperbarui
                                        </span>

                                    @endif

                                </div>


                                {{-- JUDUL --}}
                                <a href="{{ $detailUrl }}"
                                    class="page-nav-link">

                                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-orange-600 transition-colors line-clamp-1">
                                        {{ $recipe->title }}
                                    </h3>

                                </a>

                                <p class="text-xs font-semibold text-orange-600 mt-1 truncate">
                                    Oleh {{ $user->name }}
                                </p>


                                {{-- JUMLAH LIKE, KOMENTAR, SIMPAN --}}
                                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center gap-4 text-xs font-bold text-slate-600">

                                    {{-- LIKE --}}
                                    <span class="inline-flex items-center gap-1.5">

                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                        </svg>

                                        {{ $likesCount }}

                                    </span>


                                    {{-- KOMENTAR --}}
                                    <span class="inline-flex items-center gap-1.5">

                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                                        </svg>

                                        {{ $commentsCount }}

                                    </span>


                                    {{-- SIMPAN --}}
                                    <span class="inline-flex items-center gap-1.5">

                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                                        </svg>

                                        {{ $savedCount }}

                                    </span>

                                </div>


                                {{-- WAKTU DAN PORSI --}}
                                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs font-semibold text-slate-500">

                                    <div class="flex items-center gap-2 min-w-0">

                                        <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg shrink-0">

                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>

                                            {{ $prepTime }} mnt

                                        </span>

                                        <span class="inline-flex items-center gap-1 bg-slate-50 px-2.5 py-1 rounded-lg shrink-0">

                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                            </svg>

                                            {{ $servings }} porsi

                                        </span>

                                    </div>

                                </div>


                                {{-- TANGGAL UPDATE --}}
                                <p class="text-[11px] text-slate-400 mt-3">

                                    Terakhir diperbarui:

                                    {{ ($recipe->last_edited_at ?? $recipe->updated_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                    WIB

                                </p>


                                {{-- TOMBOL EDIT --}}
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-end">

                                    <a href="{{ route('recipes.edit', $recipe) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-orange-50 border border-orange-200 text-orange-600 hover:bg-orange-100 hover:border-orange-300 font-bold text-xs transition-all">

                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.67a4.5 4.5 0 01-1.897 1.13l-3.17.907.907-3.17a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
                                         </svg>

                                        Edit Resep

                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- PAGINATION --}}
                @if ($userRecipes->hasPages())

                    <div class="mt-8">
                        {{ $userRecipes->links() }}
                    </div>

                @endif

            @endif

        </section>

    </main>


    {{-- FOOTER --}}
    <footer class="bg-white border-t border-slate-200/70 py-8 text-center text-sm text-slate-500 mt-12">

        <p>
            © {{ date('Y') }}
            <span class="font-semibold text-slate-700">Marimas Recipe</span>.
            Dibuat dengan penuh kesegaran.
        </p>

    </footer>


    {{-- ANIMASI NAVIGASI --}}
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
