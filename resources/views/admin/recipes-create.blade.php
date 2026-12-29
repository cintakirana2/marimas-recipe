<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep — Marimas Recipe</title>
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

            <p class="px-3 pt-4 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Komunitas &amp; Konten</p>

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

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-4xl w-full mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-2.5 py-1 rounded-full mb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                        Mode Admin Aktif
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Tambah Resep Baru</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Buat kreasi minuman atau dessert Marimas lengkap dengan bahan dan langkah.</p>
                </div>

                <a href="{{ route('admin.recipes.index') }}"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-orange-200/80 hover:bg-orange-50 text-slate-700 hover:text-orange-700 text-xs sm:text-sm font-bold transition w-full sm:w-auto">
                    &larr; Daftar Resep
                </a>
            </div>

            @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm">
                <div class="font-bold mb-1">Periksa kembali isian form:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.recipes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <section class="bg-white border border-orange-100 rounded-2xl p-4 sm:p-6 shadow-2xs space-y-4">
                    <h2 class="font-extrabold text-sm sm:text-base text-slate-900 border-b border-orange-100 pb-3">Informasi Utama</h2>

                    <div>
                        <label for="title" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">
                            Judul Resep <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Contoh: Es Jeruk Marimas Milky Jelly"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">
                    </div>

                    <div>
                        <label for="description" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Ceritakan keunikan rasa dan kesegaran resep ini..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="prep_time_minutes" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Waktu Persiapan (mnt)</label>
                            <input
                                type="number"
                                id="prep_time_minutes"
                                name="prep_time_minutes"
                                value="{{ old('prep_time_minutes', 10) }}"
                                min="0"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 focus:outline-none focus:border-orange-400 transition">
                        </div>
                        <div>
                            <label for="cook_time_minutes" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Waktu Racik/Masak (mnt)</label>
                            <input
                                type="number"
                                id="cook_time_minutes"
                                name="cook_time_minutes"
                                value="{{ old('cook_time_minutes', 5) }}"
                                min="0"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 focus:outline-none focus:border-orange-400 transition">
                        </div>
                        <div>
                            <label for="servings" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Porsi</label>
                            <input
                                type="number"
                                id="servings"
                                name="servings"
                                value="{{ old('servings', 2) }}"
                                min="1"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 focus:outline-none focus:border-orange-400 transition">
                        </div>
                    </div>

                    <div class="space-y-4 pt-1">
                        <x-image-upload
                            name="image"
                            id="image-upload"
                            label="Foto Resep"
                            buttonText="Pilih Foto Resep" />

                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="is_published"
                                value="1"
                                {{ old('is_published', '1') ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-orange-300 text-orange-600 focus:ring-orange-500">
                            <span class="text-xs sm:text-sm font-bold text-slate-700">Langsung Terbitkan Resep</span>
                        </label>
                    </div>
                </section>

                <section class="bg-white border border-orange-100 rounded-2xl p-4 sm:p-6 shadow-2xs space-y-4">
                    <div class="flex justify-between items-center gap-2 border-b border-orange-100 pb-3">
                        <h2 class="font-extrabold text-sm sm:text-base text-slate-900">Bahan-bahan</h2>
                        <button type="button" id="add-ingredient"
                            class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200/70 text-xs font-bold transition cursor-pointer shrink-0">
                            + Tambah Bahan
                        </button>
                    </div>

                    @php
                    $oldIngredients = old('ingredients', ['']);
                    @endphp
                    <div id="ingredients-list" class="space-y-2.5">
                        @foreach($oldIngredients as $ingredient)
                        <div class="flex items-center gap-2 ingredient-row">
                            <input
                                type="text"
                                name="ingredients[]"
                                value="{{ $ingredient }}"
                                placeholder="Contoh: 1 sachet Marimas Jeruk"
                                class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">
                            <button type="button"
                                class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer shrink-0">
                                Hapus
                            </button>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section class="bg-white border border-orange-100 rounded-2xl p-4 sm:p-6 shadow-2xs space-y-4">
                    <div class="flex justify-between items-center gap-2 border-b border-orange-100 pb-3">
                        <h2 class="font-extrabold text-sm sm:text-base text-slate-900">Langkah Pembuatan</h2>
                        <button type="button" id="add-step"
                            class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200/70 text-xs font-bold transition cursor-pointer shrink-0">
                            + Tambah Langkah
                        </button>
                    </div>

                    @php
                    $oldSteps = old('steps', ['']);
                    @endphp
                    <div id="steps-list" class="space-y-2.5">
                        @foreach($oldSteps as $step)
                        <div class="flex items-center gap-2 step-row">
                            <input
                                type="text"
                                name="steps[]"
                                value="{{ $step }}"
                                placeholder="Tuliskan langkah pembuatan..."
                                class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">
                            <button type="button"
                                class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer shrink-0">
                                Hapus
                            </button>
                        </div>
                        @endforeach
                    </div>
                </section>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 sm:gap-3">
                    <a href="{{ route('admin.recipes.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs sm:text-sm font-bold transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white text-xs sm:text-sm font-extrabold shadow-sm shadow-orange-500/25 transition cursor-pointer">
                        Simpan Resep
                    </button>
                </div>
            </form>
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

        // Tambah & hapus baris bahan / langkah
        document.getElementById('add-ingredient').addEventListener('click', function() {
            const list = document.getElementById('ingredients-list');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 ingredient-row';
            row.innerHTML = `
                <input type="text" name="ingredients[]" placeholder="Contoh: 1 sachet Marimas Jeruk"
                    class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">
                <button type="button" class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer shrink-0">
                    Hapus
                </button>
            `;
            list.appendChild(row);
        });

        document.getElementById('add-step').addEventListener('click', function() {
            const list = document.getElementById('steps-list');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 step-row';
            row.innerHTML = `
                <input type="text" name="steps[]" placeholder="Tuliskan langkah pembuatan..."
                    class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-orange-200/80 bg-[#FFFDF9] focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 transition">
                <button type="button" class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer shrink-0">
                    Hapus
                </button>
            `;
            list.appendChild(row);
        });

        document.addEventListener('click', function(e) {
            if (!e.target.classList.contains('remove-row')) return;
            const row = e.target.closest('.ingredient-row, .step-row');
            const container = row ? row.parentElement : null;
            if (container && container.children.length > 1) {
                row.remove();
            }
        });

        // Handler komponen upload gambar (.image-upload-wrapper)
        document.querySelectorAll('.image-upload-wrapper').forEach((wrapper) => {
            const input = wrapper.querySelector('.upload-input');
            const dropzone = wrapper.querySelector('.upload-dropzone');
            const filenameEl = wrapper.querySelector('.upload-filename');
            const errorEl = wrapper.querySelector('.upload-error');
            const previewWrap = wrapper.querySelector('.upload-preview-wrap');
            const previewImg = wrapper.querySelector('.upload-preview');
            const removeBtn = wrapper.querySelector('.upload-remove');
            const maxBytes = Number(wrapper.dataset.maxBytes || 2097152);
            const maxMb = wrapper.dataset.maxMb || 2;
            const defaultText = filenameEl ? filenameEl.textContent.trim() : 'Belum ada file dipilih';

            const showError = (msg) => {
                if (!errorEl) return;
                errorEl.textContent = msg;
                errorEl.classList.remove('hidden');
            };

            const clearError = () => {
                if (!errorEl) return;
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            };

            const resetUpload = () => {
                if (input) input.value = '';
                if (filenameEl) filenameEl.textContent = defaultText;
                if (previewImg) previewImg.src = '';
                if (previewWrap) previewWrap.classList.add('hidden');
                clearError();
            };

            const handleFile = (file) => {
                clearError();
                if (!file) {
                    resetUpload();
                    return;
                }

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    resetUpload();
                    showError('Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.');
                    return;
                }

                if (file.size > maxBytes) {
                    resetUpload();
                    showError(`Ukuran file terlalu besar. Maksimal ${maxMb} MB.`);
                    return;
                }

                const sizeKb = file.size < 1024 * 1024 ?
                    `${Math.round(file.size / 1024)} KB` :
                    `${(file.size / (1024 * 1024)).toFixed(2)} MB`;

                if (filenameEl) {
                    filenameEl.textContent = `${file.name} (${sizeKb})`;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    if (previewImg && previewWrap) {
                        previewImg.src = e.target.result;
                        previewWrap.classList.remove('hidden');
                    }
                };
                reader.readAsDataURL(file);
            };

            input?.addEventListener('change', (e) => handleFile(e.target.files[0]));
            removeBtn?.addEventListener('click', resetUpload);

            if (dropzone && input) {
                ['dragenter', 'dragover'].forEach((evt) => {
                    dropzone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        dropzone.classList.add('border-orange-500', 'bg-orange-100/60');
                    });
                });

                ['dragleave', 'drop'].forEach((evt) => {
                    dropzone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        dropzone.classList.remove('border-orange-500', 'bg-orange-100/60');
                    });
                });

                dropzone.addEventListener('drop', (e) => {
                    const file = e.dataTransfer?.files?.[0];
                    if (!file) return;

                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                    handleFile(file);
                });
            }
        });
    </script>
    @include('partials.logout-modal')
</body>

</html>