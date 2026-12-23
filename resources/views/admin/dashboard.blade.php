<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">

    <!-- Overlay untuk Sidebar Mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/40 z-40 hidden lg:hidden transition-opacity"></div>

    <!-- Sidebar (Desktop tetap tampil, Mobile jadi drawer) -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <div class="h-16 px-5 border-b border-slate-200 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-orange-600 flex items-center justify-center text-white font-bold text-sm">
                    M
                </span>
                <span class="text-sm font-bold tracking-tight text-slate-900">
                    Marimas <span class="text-slate-500 font-medium">Admin</span>
                </span>
            </a>
            <button id="closeSidebar" type="button" class="lg:hidden p-1.5 rounded-md text-slate-500 hover:bg-slate-100" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm font-medium overflow-y-auto">
            <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg bg-orange-50 text-orange-700 font-semibold">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('admin.recipes.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                Kelola Resep
            </a>
            <a href="{{ route('admin.recipes.create') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Resep
            </a>

            <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lainnya</p>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengguna
            </a>
            <a href="{{ route('admin.kuis') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Kelola Kuis
            </a>
            <a href="{{ route('notifications.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                Notifikasi
                @if(($unreadNotifications ?? 0) > 0)
                    <span class="ml-auto bg-orange-600 text-white text-[11px] font-semibold px-1.5 py-0.5 rounded-full">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </a>
        </nav>

        <div class="p-3 border-t border-slate-200">
            <a href="{{ route('recipes.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Web
            </a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="lg:pl-64 flex flex-col min-h-screen">
        <!-- Topbar Mobile -->
        <header class="sticky top-0 z-30 h-14 bg-white border-b border-slate-200 px-4 flex items-center justify-between lg:hidden">
            <div class="flex items-center gap-3">
                <button id="openSidebar" type="button" class="p-1.5 -ml-1.5 rounded-md text-slate-600 hover:bg-slate-100" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="text-sm font-bold text-slate-900">Marimas Admin</span>
            </div>
            <a href="{{ route('recipes.index') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 border border-slate-200 px-2.5 py-1.5 rounded-md">
                Lihat Web
            </a>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
            <!-- Header Halaman -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Dashboard Admin</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Ringkasan resep, pengguna, dan aktivitas terbaru.</p>
                </div>
                <a href="{{ route('admin.recipes.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium transition w-full sm:w-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Resep
                </a>
            </div>

            <!-- Kartu Statistik (2x2 di HP, 4 kolom di Desktop) -->
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-5">
                    <span class="text-xs font-medium text-slate-500">Total Resep</span>
                    <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $totalRecipes ?? 0 }}</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-5">
                    <span class="text-xs font-medium text-slate-500">Total Pengguna</span>
                    <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $totalUsers ?? 0 }}</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-5">
                    <span class="text-xs font-medium text-slate-500">Resep Tersimpan</span>
                    <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $totalSaved ?? 0 }}</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-5">
                    <span class="text-xs font-medium text-slate-500">Notifikasi Baru</span>
                    <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $unreadNotifications ?? 0 }}</p>
                </div>
            </section>

            <!-- Tabel Daftar Resep Terbaru -->
            <section class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-2">
                    <h2 class="font-semibold text-sm sm:text-base text-slate-900">Resep Terbaru</h2>
                    <a href="{{ route('admin.recipes.index') }}" class="text-xs sm:text-sm font-medium text-orange-600 hover:text-orange-700">
                        Lihat semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs border-b border-slate-200">
                                <th class="py-3 px-4 sm:px-5 font-medium whitespace-nowrap">Judul Resep</th>
                                <th class="py-3 px-4 sm:px-5 font-medium whitespace-nowrap">Penulis</th>
                                <th class="py-3 px-4 sm:px-5 font-medium whitespace-nowrap hidden sm:table-cell">Kategori</th>
                                <th class="py-3 px-4 sm:px-5 font-medium whitespace-nowrap">Status</th>
                                <th class="py-3 px-4 sm:px-5 font-medium text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($recipes ?? [] as $recipe)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3 px-4 sm:px-5 font-medium text-slate-900 max-w-[180px] sm:max-w-xs truncate">
                                        {{ $recipe->title }}
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 text-slate-600 whitespace-nowrap">
                                        {{ $recipe->author->name ?? 'Admin' }}
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 text-slate-500 whitespace-nowrap hidden sm:table-cell">
                                        {{ $recipe->category ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 whitespace-nowrap">
                                        @if($recipe->is_published)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                                Terbit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200/70">
                                                Draft
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 text-right whitespace-nowrap">
                                        @if($recipe->slug)
                                            <a href="{{ route('recipes.show', $recipe->slug) }}" class="inline-flex items-center px-2.5 py-1 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition">
                                                Lihat
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 px-4 text-center text-slate-500 text-sm">
                                        Belum ada data resep. Klik <strong>Tambah Resep</strong> untuk mulai menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Script Toggle Sidebar Mobile -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        function toggleSidebar(show) {
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        openBtn.addEventListener('click', () => toggleSidebar(true));
        closeBtn.addEventListener('click', () => toggleSidebar(false));
        overlay.addEventListener('click', () => toggleSidebar(false));
    </script>
</body>
</html>