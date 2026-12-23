<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-900 min-h-screen antialiased selection:bg-orange-200 selection:text-orange-900">

    <!-- Overlay Sidebar Mobile -->
    <div id="sidebarOverlay"
        class="fixed inset-0 bg-slate-900/45 backdrop-blur-[1px] z-40 hidden lg:hidden transition-opacity duration-200"></div>

    <!-- Sidebar -->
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

            <p class="px-3 pt-4 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Komunitas &amp; Konten</p>

            <a href="{{ route('admin.users') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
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
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('notifications.index') ? 'bg-gradient-to-r from-orange-50 to-amber-50/70 text-orange-700 border border-orange-200/80 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/60 hover:text-orange-700' }}">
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

        <div class="p-3 border-t border-orange-100 space-y-1">
            <form action="{{ route('logout') }}" method="POST">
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
    </aside>

    <!-- Konten Utama -->
    <div class="lg:pl-64 flex flex-col min-h-screen">
        <!-- Topbar Mobile -->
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

            <a href="{{ route('admin.users') }}"
                class="text-xs font-bold text-slate-600 hover:text-orange-700 bg-orange-50/70 border border-orange-200/70 px-2.5 py-1.5 rounded-lg transition">
                ← Daftar Pengguna
            </a>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
            <!-- Header Halaman -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-2.5 py-1 rounded-full mb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                        Mode Admin Aktif
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Tambah Pengguna</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Buat akun pengguna baru untuk Marimas Recipe.</p>
                </div>

                <a href="{{ route('admin.users') }}"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-orange-50 text-slate-700 hover:text-orange-700 border border-orange-200/80 text-xs sm:text-sm font-bold transition w-full sm:w-auto">
                    ← Daftar Pengguna
                </a>
            </div>

            <!-- Kartu Form -->
            <div class="w-full max-w-3xl mx-auto bg-white rounded-3xl border border-orange-100 p-6 sm:p-8 shadow-sm">
                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-slate-900">Informasi Akun Baru</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Lengkapi data akun dan tentukan peran pengguna.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs sm:text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-1">Nama / Username</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus maxlength="100"
                               placeholder="Contoh: Budi Santoso"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150"
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-bold text-slate-700 mb-1">Peran</label>
                        <select id="role" name="role" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
                            <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>Pengguna (User)</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-700 mb-1">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required minlength="8"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-xl border border-slate-300 pl-3.5 pr-11 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
                            <button type="button" data-toggle-target="password" aria-label="Tampilkan atau sembunyikan password"
                                    class="toggle-pwd absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-orange-600 transition-colors cursor-pointer">
                                <svg class="icon-open w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="icon-off w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-2.5">
                        <button type="submit"
                                class="flex-1 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 hover:-translate-y-0.5 active:translate-y-0 text-white font-extrabold py-2.5 px-4 text-sm shadow-md shadow-orange-600/20 hover:shadow-lg hover:shadow-orange-600/25 transition-all duration-200 ease-out cursor-pointer">
                            Simpan Pengguna
                        </button>
                        <a href="{{ route('admin.users') }}"
                           class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold py-2.5 px-4 text-sm text-center transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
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
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleSidebar(false);
        });

        // Toggle tampil/sembunyi password
        document.querySelectorAll('.toggle-pwd').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.toggleTarget);
                const iconOpen = btn.querySelector('.icon-open');
                const iconOff = btn.querySelector('.icon-off');
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                iconOpen.classList.toggle('hidden', isHidden);
                iconOff.classList.toggle('hidden', !isHidden);
            });
        });
    </script>

</body>

</html>