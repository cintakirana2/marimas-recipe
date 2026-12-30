<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-900 min-h-screen antialiased selection:bg-orange-200 selection:text-orange-900">

    <div id="sidebarOverlay"
        class="fixed inset-0 bg-slate-900/45 backdrop-blur-[1px] z-40 hidden lg:hidden transition-opacity duration-200"></div>

    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-orange-100 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out shadow-xl lg:shadow-none">
        <div class="h-16 px-5 border-b border-orange-100 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-sm shadow-sm shadow-orange-500/25 group-hover:scale-105 transition">
                    M
                </span>
                <div class="leading-tight">
                    <span class="text-sm font-extrabold tracking-tight text-slate-900 block">
                        Marimas <span class="text-orange-600">Admin</span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Panel Moderasi</span>
                </div>
            </a>
            <button id="closeSidebar" type="button"
                class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-orange-50 hover:text-orange-700 transition cursor-pointer"
                aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm font-semibold overflow-y-auto">
            <p class="px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.recipes.index') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.recipes.index') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Kelola Resep
            </a>

            <a href="{{ route('admin.recipes.create') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.recipes.create') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Resep
            </a>

            <p class="px-3 pt-4 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Komunitas & Konten</p>

            <a href="{{ route('admin.users') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Pengguna
            </a>

            <a href="{{ route('admin.kuis') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.kuis') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Kelola Kuis
            </a>

            <a href="{{ route('notifications.index') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-orange-50/60 hover:text-orange-700 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                Notifikasi
                @if(($unreadNotifications ?? 0) > 0)
                <span class="ml-auto bg-orange-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full">
                    {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                </span>
                @endif
            </a>
        </nav>

        @if (Route::has('logout'))
        <div class="p-3 border-t border-orange-100 space-y-1">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 hover:text-red-700 transition cursor-pointer">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                        </svg>
                        Logout
                    </span>
                </button>
            </form>

            <a href="{{ route('recipes.catalog') }}"
                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-orange-50 hover:text-orange-700 transition">
                <span class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Katalog Resep
                </span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">Web</span>
            </a>
        </div>
        @endif
    </aside>

    <div class="lg:pl-64 flex flex-col min-h-screen">
        <header class="sticky top-0 z-30 h-14 bg-white/95 backdrop-blur border-b border-orange-100 px-4 flex items-center justify-between lg:hidden">
            <div class="flex items-center gap-2.5">
                <button id="openSidebar" type="button"
                    class="p-2 -ml-2 rounded-xl text-slate-600 hover:bg-orange-50 hover:text-orange-700 transition cursor-pointer"
                    aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-sm font-extrabold text-slate-900">
                    Marimas <span class="text-orange-600">Admin</span>
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('recipes.catalog') }}"
                    class="text-xs font-bold text-slate-600 hover:text-orange-700 bg-orange-50/70 border border-orange-200/70 px-2.5 py-1.5 rounded-lg transition">
                    Katalog
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Kelola Resep</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Terbitkan, sembunyikan, atau hapus resep minuman dan dessert Marimas.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('recipes.catalog') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-orange-50 text-slate-700 hover:text-orange-700 border border-orange-200/80 text-xs sm:text-sm font-bold transition">
                        Buka Katalog
                    </a>
                    <a href="{{ route('admin.recipes.create') }}"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white text-xs sm:text-sm font-extrabold shadow-sm shadow-orange-500/25 hover:-translate-y-0.5 transition w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Resep
                    </a>
                </div>
            </div>

            @if(session('success'))
            <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm font-bold flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <form method="GET" action="{{ route('admin.recipes.index') }}"
                class="bg-white border border-orange-100 rounded-2xl p-3.5 sm:p-4 mb-6 shadow-2xs flex flex-col sm:flex-row gap-2.5 sm:gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul resep atau nama penulis..."
                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">
                <div class="flex items-center justify-end gap-2">
                    @if(request('search'))
                    <a href="{{ route('admin.recipes.index') }}"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                        Reset
                    </a>
                    @endif
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs sm:text-sm font-bold transition cursor-pointer">
                        Cari
                    </button>
                </div>
            </form>

            <section class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-2xs">
                <div class="px-4 sm:px-6 py-4 border-b border-orange-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-extrabold text-sm sm:text-base text-slate-900">Semua Resep</h2>
                            <span class="text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-2.5 py-0.5 rounded-full tabular-nums">
                                {{ method_exists($recipes, 'total') ? $recipes->total() : $recipes->count() }} resep
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">Filter cepat berdasarkan status publikasi</p>
                    </div>

                    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold self-start sm:self-auto" role="group" aria-label="Filter status resep">
                        <button type="button" data-filter="all"
                            class="filter-btn px-2.5 py-1 rounded-lg bg-white text-slate-900 shadow-2xs transition cursor-pointer">
                            Semua
                        </button>
                        <button type="button" data-filter="published"
                            class="filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">
                            Terbit
                        </button>
                        <button type="button" data-filter="draft"
                            class="filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">
                            Draft
                        </button>
                    </div>
                </div>

                {{-- Tampilan HP (tanpa geser kanan-kiri) --}}
                <div id="recipesMobileList" class="md:hidden divide-y divide-orange-100/70">
                    @forelse($recipes as $recipe)
                    @php
                    $thumbUrl = $recipe->image
                    ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
                    : null;
                    $totalMinutes = ($recipe->prep_time_minutes ?? $recipe->prep_time ?? 10) + ($recipe->cook_time_minutes ?? 5);
                    @endphp
                    <div data-status="{{ $recipe->is_published ? 'published' : 'draft' }}"
                        class="recipe-item p-4 hover:bg-orange-50/40 transition space-y-3">
                        <div class="flex items-start gap-3">
                            @if($thumbUrl)
                            <img src="{{ $thumbUrl }}" alt="{{ $recipe->title }}"
                                class="w-12 h-12 rounded-xl object-cover border border-orange-100 shrink-0">
                            @else
                            <div class="w-12 h-12 rounded-xl bg-orange-50 border border-orange-200/60 flex items-center justify-center text-orange-600 font-extrabold text-sm shrink-0">
                                🥤
                            </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-sm text-slate-900 leading-snug break-words">
                                        {{ $recipe->title }}
                                    </h3>
                                    @if($recipe->is_published)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Terbit
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/80 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Menunggu
                                    </span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-400 line-clamp-2 mt-0.5">
                                    {{ $recipe->description ?? 'Kreasi Segar' }}
                                </p>

                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] font-semibold text-slate-500 mt-1.5">
                                    <span>Penulis: <strong class="text-slate-700">{{ $recipe->author->name ?? 'Admin' }}</strong></span>
                                    <span>&middot;</span>
                                    <span>{{ $totalMinutes }} mnt &middot; {{ $recipe->servings ?? 2 }} porsi</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-1.5 pt-2 border-t border-orange-100/60">
                            @if($recipe->is_published && $recipe->slug)
                            <a href="{{ route('recipes.show', [$recipe->slug, 'from' => 'admin']) }}"
                                class="px-3 py-1.5 rounded-xl bg-orange-50/70 hover:bg-orange-100 text-orange-700 border border-orange-200/80 text-xs font-bold transition">
                                Lihat
                            </a>
                            @endif

                            <form action="{{ route('admin.recipes.publish', $recipe->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/80 text-xs font-bold transition cursor-pointer">
                                    {{ $recipe->is_published ? 'Sembunyikan' : 'Terbitkan' }}
                                </button>
                            </form>

                            <button type="button"
                                data-delete-url="{{ route('admin.recipes.destroy', $recipe->id) }}"
                                data-recipe-title="{{ $recipe->title }}"
                                class="open-delete-modal px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 text-xs font-bold transition cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="py-10 px-4 text-center text-slate-500 text-xs sm:text-sm">
                        Belum ada resep yang cocok atau tersedia. Klik <strong>+ Tambah Resep</strong> untuk menambahkan resep baru.
                    </div>
                    @endforelse

                    <div id="emptyMobileFilterRow" class="hidden py-8 px-4 text-center text-slate-500 text-xs sm:text-sm">
                        Tidak ada resep dengan status tersebut pada halaman ini.
                    </div>
                </div>

                {{-- Tampilan Tablet & Desktop --}}
                {{-- Tampilan Tablet & Desktop --}}
                <div class="hidden md:block">
                    <table class="w-full table-fixed text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-orange-50/60 text-slate-500 text-xs uppercase border-b border-orange-100">
                                <th class="py-3.5 pl-5 pr-3 font-bold w-[31%]">Resep</th>
                                <th class="py-3.5 px-3 font-bold w-[15%]">Penulis</th>
                                <th class="py-3.5 px-3 font-bold w-[15%]">Waktu / Porsi</th>
                                <th class="py-3.5 px-3 font-bold w-[14%]">Status</th>
                                <th class="py-3.5 pl-3 pr-5 font-bold text-right w-[25%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="recipesTableBody" class="divide-y divide-orange-100/70">
                            @forelse($recipes as $recipe)
                            @php
                            $thumbUrl = $recipe->image
                            ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
                            : null;
                            $totalMinutes = ($recipe->prep_time_minutes ?? $recipe->prep_time ?? 10) + ($recipe->cook_time_minutes ?? 5);
                            @endphp
                            <tr data-status="{{ $recipe->is_published ? 'published' : 'draft' }}"
                                class="recipe-item hover:bg-orange-50/40 transition">
                                <td class="py-4 pl-5 pr-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        @if($thumbUrl)
                                        <img src="{{ $thumbUrl }}" alt="{{ $recipe->title }}"
                                            class="w-10 h-10 rounded-xl object-cover border border-orange-100 shrink-0">
                                        @else
                                        <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-200/60 flex items-center justify-center text-orange-600 font-extrabold text-sm shrink-0">
                                            🥤
                                        </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <div class="font-bold text-slate-900 truncate">{{ $recipe->title }}</div>
                                            <div class="text-xs text-slate-400 truncate mt-0.5">{{ $recipe->description ?? 'Kreasi Segar' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-3 text-slate-600 font-medium truncate">
                                    {{ $recipe->author->name ?? 'Admin' }}
                                </td>
                                <td class="py-4 px-3 text-slate-500 text-xs font-semibold whitespace-nowrap">
                                    {{ $totalMinutes }} mnt &middot; {{ $recipe->servings ?? 2 }} porsi
                                </td>
                                <td class="py-4 px-3">
                                    @if($recipe->is_published)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Terbit
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200/80 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Menunggu
                                    </span>
                                    @endif
                                </td>
                                <td class="py-4 pl-3 pr-5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5 flex-wrap xl:flex-nowrap">
                                        @if($recipe->is_published && $recipe->slug)
                                        <a href="{{ route('recipes.show', [$recipe->slug, 'from' => 'admin']) }}"
                                            class="px-2.5 py-1.5 rounded-xl bg-orange-50/70 hover:bg-orange-100 text-orange-700 border border-orange-200/80 text-xs font-bold transition whitespace-nowrap">
                                            Lihat
                                        </a>
                                        @endif

                                        <form action="{{ route('admin.recipes.publish', $recipe->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/80 text-xs font-bold transition cursor-pointer whitespace-nowrap">
                                                {{ $recipe->is_published ? 'Sembunyikan' : 'Terbitkan' }}
                                            </button>
                                        </form>

                                        <button type="button"
                                            data-delete-url="{{ route('admin.recipes.destroy', $recipe->id) }}"
                                            data-recipe-title="{{ $recipe->title }}"
                                            class="open-delete-modal px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 text-xs font-bold transition cursor-pointer whitespace-nowrap">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 px-4 text-center text-slate-500 text-sm">
                                    Belum ada resep yang cocok atau tersedia. Klik <strong>+ Tambah Resep</strong> untuk menambahkan resep baru.
                                </td>
                            </tr>
                            @endforelse
                            <tr id="emptyDesktopFilterRow" class="hidden">
                                <td colspan="5" class="py-8 px-4 text-center text-slate-500 text-sm">
                                    Tidak ada resep dengan status tersebut pada halaman ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if(method_exists($recipes, 'links'))
                <div class="px-4 sm:px-6 py-3.5 border-t border-orange-100 bg-orange-50/30">
                    {{ $recipes->withQueryString()->links() }}
                </div>
                @endif
            </section>
        </main>
    </div>

    <div id="deleteRecipeModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4">
        <div class="bg-white border border-orange-100 rounded-2xl max-w-md w-full p-5 shadow-xl">
            <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Hapus Resep</h3>
            <p class="text-xs text-slate-500 mt-1">
                Resep <span id="deleteModalRecipeTitle" class="font-bold text-slate-800"></span> akan dihapus dan pemiliknya akan menerima pemberitahuan.
            </p>

            <form id="deleteRecipeForm" method="POST" class="mt-4 space-y-3">
                @csrf
                @method('DELETE')

                <div>
                    <label for="deleteReasonInput" class="block text-xs font-bold text-slate-700 mb-1">
                        Alasan Penghapusan
                    </label>
                    <div class="flex flex-wrap gap-1.5 mb-2">
                        <button type="button" data-reason="Informasi kurang lengkap atau tidak jelas"
                            class="quick-reason-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-orange-50 hover:bg-orange-100 text-orange-800 border border-orange-200/80 transition cursor-pointer">
                            Info kurang jelas
                        </button>
                        <button type="button" data-reason="Tidak memenuhi ketentuan konten"
                            class="quick-reason-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-orange-50 hover:bg-orange-100 text-orange-800 border border-orange-200/80 transition cursor-pointer">
                            Melanggar ketentuan
                        </button>
                        <button type="button" data-reason="Foto atau langkah pembuatan kurang sesuai"
                            class="quick-reason-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-orange-50 hover:bg-orange-100 text-orange-800 border border-orange-200/80 transition cursor-pointer">
                            Foto/langkah kurang sesuai
                        </button>
                    </div>
                    <input id="deleteReasonInput" type="text" name="reason" required maxlength="255"
                        placeholder="Pilih alasan di atas atau ketik alasan sendiri..."
                        class="w-full px-3 py-2 rounded-xl border border-orange-200/80 bg-[#FFFDF9] text-sm text-slate-800 focus:outline-none focus:border-orange-400">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" id="cancelDeleteModal"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold cursor-pointer">
                        Ya, Hapus Resep
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle Sidebar Mobile + ESC key
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        function toggleSidebar(show) {
            if (!sidebar || !overlay) return;
            sidebar.classList.toggle('-translate-x-full', !show);
            overlay.classList.toggle('hidden', !show);
        }

        openBtn?.addEventListener('click', () => toggleSidebar(true));
        closeBtn?.addEventListener('click', () => toggleSidebar(false));
        overlay?.addEventListener('click', () => toggleSidebar(false));

        // Modal Konfirmasi Hapus Resep
        const deleteModal = document.getElementById('deleteRecipeModal');
        const deleteForm = document.getElementById('deleteRecipeForm');
        const deleteTitleEl = document.getElementById('deleteModalRecipeTitle');
        const deleteReasonInput = document.getElementById('deleteReasonInput');
        const cancelDeleteBtn = document.getElementById('cancelDeleteModal');

        function closeDeleteModal() {
            if (!deleteModal) return;
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        }

        document.querySelectorAll('.open-delete-modal').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!deleteForm || !deleteModal) return;
                deleteForm.action = btn.dataset.deleteUrl;
                if (deleteTitleEl) {
                    deleteTitleEl.textContent = `"${btn.dataset.recipeTitle}"`;
                }
                if (deleteReasonInput) {
                    deleteReasonInput.value = '';
                }
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            });
        });

        document.querySelectorAll('.quick-reason-btn').forEach((chipBtn) => {
            chipBtn.addEventListener('click', () => {
                if (!deleteReasonInput) return;
                deleteReasonInput.value = chipBtn.dataset.reason || '';
                deleteReasonInput.focus();
            });
        });

        cancelDeleteBtn?.addEventListener('click', closeDeleteModal);
        deleteModal?.addEventListener('click', (e) => {
            if (e.target === deleteModal) closeDeleteModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleSidebar(false);
                closeDeleteModal();
            }
        });

        // Filter status resep di tabel
        const filterButtons = document.querySelectorAll('.filter-btn');
        const recipeItems = document.querySelectorAll('.recipe-item');
        const emptyMobileFilterRow = document.getElementById('emptyMobileFilterRow');
        const emptyDesktopFilterRow = document.getElementById('emptyDesktopFilterRow');

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.filter;

                filterButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-white', active);
                    b.classList.toggle('text-slate-900', active);
                    b.classList.toggle('shadow-2xs', active);
                    b.classList.toggle('text-slate-600', !active);
                });

                let visibleCount = 0;
                recipeItems.forEach((item) => {
                    const match = selected === 'all' || item.dataset.status === selected;
                    item.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                if (recipeItems.length > 0) {
                    emptyMobileFilterRow?.classList.toggle('hidden', visibleCount > 0);
                    emptyDesktopFilterRow?.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    </script>
    @include('partials.logout-modal')
</body>

</html>