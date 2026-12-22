<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep - Marimas Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FFFDF9] text-slate-800 flex min-h-screen antialiased selection:bg-orange-200 selection:text-orange-900">

    <!-- Sidebar Desktop -->
    <aside class="w-60 bg-white border-r border-orange-100 text-slate-600 flex-col p-4 fixed inset-y-0 left-0 hidden md:flex">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-2 pb-5 border-b border-orange-100 mb-4">
            <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-sm shadow-sm shadow-orange-500/20">
                M
            </span>
            <span class="text-base font-extrabold tracking-tight text-slate-900">
                Marimas <span class="text-orange-600">Admin</span>
            </span>
        </a>

        <nav class="space-y-1 text-sm font-semibold">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Dashboard
            </a>
            <a href="{{ route('admin.recipes.index') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Kelola Resep
            </a>
            <a href="{{ route('admin.recipes.create') }}" class="block px-3 py-2.5 rounded-xl bg-orange-50 text-orange-700 border border-orange-200/70">
                Tambah Resep
            </a>
            <a href="{{ route('admin.users') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Pengguna
            </a>
            <a href="{{ route('admin.kuis') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Kelola Kuis
            </a>
            <a href="{{ route('notifications.index') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Notifikasi
            </a>
        </nav>

        <div class="mt-auto pt-4 border-t border-orange-100 text-sm font-semibold">
            <a href="{{ route('recipes.index') }}" class="block px-3 py-2.5 rounded-xl text-slate-600 hover:bg-orange-50/70 hover:text-orange-700 transition">
                ← Kembali ke Web
            </a>
        </div>
    </aside>

    <!-- Wrapper Kanan -->
    <div class="flex-1 md:ml-60 flex flex-col min-w-0">

        <!-- Navigasi HP -->
        <div class="md:hidden sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-orange-100 px-4 py-3">
            <div class="flex items-center justify-between gap-2 mb-2.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-xs">
                        M
                    </span>
                    <span class="text-sm font-extrabold text-slate-900">
                        Marimas <span class="text-orange-600">Admin</span>
                    </span>
                </a>
                <a href="{{ route('recipes.index') }}" class="text-xs font-bold text-slate-600 hover:text-orange-700 bg-orange-50/80 px-2.5 py-1.5 rounded-lg border border-orange-200/60">
                    ← Web
                </a>
            </div>
            <nav class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-bold">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 shrink-0">
                    Dashboard
                </a>
                <a href="{{ route('admin.recipes.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 shrink-0">
                    Kelola Resep
                </a>
                <a href="{{ route('admin.recipes.create') }}" class="px-3 py-1.5 rounded-lg bg-orange-100 text-orange-800 border border-orange-200 shrink-0">
                    Tambah Resep
                </a>
                <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 shrink-0">
                    Pengguna
                </a>
                <a href="{{ route('admin.kuis') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 shrink-0">
                    Kelola Kuis
                </a>
                <a href="{{ route('notifications.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 shrink-0">
                    Notifikasi
                </a>
            </nav>
        </div>

        <!-- Main -->
        <main class="flex-1 p-5 md:p-8 max-w-4xl w-full">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Tambah Resep Baru</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Buat kreasi minuman atau dessert Marimas lengkap dengan bahan dan langkah.</p>
                </div>
                <a href="{{ route('admin.recipes.index') }}" class="px-4 py-2 rounded-xl bg-white border border-orange-200/80 hover:bg-orange-50 text-slate-700 text-sm font-bold transition">
                    ← Daftar Resep
                </a>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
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

                <!-- Informasi Utama -->
                <section class="bg-white border border-orange-100 rounded-2xl p-5 md:p-6 shadow-sm space-y-4">
                    <h2 class="font-bold text-base text-slate-900 border-b border-orange-100 pb-3">Informasi Utama</h2>

                    <div>
                        <label for="title" class="block text-sm font-bold text-slate-700 mb-1.5">Judul Resep <span class="text-rose-500">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Contoh: Es Jeruk Marimas Milky Jelly"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Ceritakan keunikan rasa dan kesegaran resep ini..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="prep_time_minutes" class="block text-sm font-bold text-slate-700 mb-1.5">Waktu Persiapan (mnt)</label>
                            <input
                                type="number"
                                id="prep_time_minutes"
                                name="prep_time_minutes"
                                value="{{ old('prep_time_minutes', 10) }}"
                                min="0"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 text-sm text-slate-800 focus:outline-none focus:border-orange-400">
                        </div>
                        <div>
                            <label for="cook_time_minutes" class="block text-sm font-bold text-slate-700 mb-1.5">Waktu Racik/Masak (mnt)</label>
                            <input
                                type="number"
                                id="cook_time_minutes"
                                name="cook_time_minutes"
                                value="{{ old('cook_time_minutes', 5) }}"
                                min="0"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 text-sm text-slate-800 focus:outline-none focus:border-orange-400">
                        </div>
                        <div>
                            <label for="servings" class="block text-sm font-bold text-slate-700 mb-1.5">Porsi</label>
                            <input
                                type="number"
                                id="servings"
                                name="servings"
                                value="{{ old('servings', 2) }}"
                                min="1"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200/80 text-sm text-slate-800 focus:outline-none focus:border-orange-400">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center pt-1">
                        <div>
                            <label for="image" class="block text-sm font-bold text-slate-700 mb-1.5">Foto Resep</label>
                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/*"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border file:border-orange-200 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 cursor-pointer">
                        </div>

                        <label class="inline-flex items-center gap-2.5 pt-5 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="is_published"
                                value="1"
                                {{ old('is_published', '1') ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-orange-300 text-orange-600 focus:ring-orange-500">
                            <span class="text-sm font-bold text-slate-700">Langsung Terbitkan Resep</span>
                        </label>
                    </div>
                </section>

                <!-- Bahan-bahan -->
                <section class="bg-white border border-orange-100 rounded-2xl p-5 md:p-6 shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-orange-100 pb-3">
                        <h2 class="font-bold text-base text-slate-900">Bahan-bahan</h2>
                        <button type="button" id="add-ingredient" class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200/70 text-xs font-bold transition cursor-pointer">
                            + Tambah Bahan
                        </button>
                    </div>

                    @php
                        $oldIngredients = old('ingredients', ['1 sachet Marimas Jeruk', '150 ml air dingin', 'Es batu secukupnya']);
                    @endphp
                    <div id="ingredients-list" class="space-y-2.5">
                        @foreach($oldIngredients as $ingredient)
                            <div class="flex items-center gap-2 ingredient-row">
                                <input
                                    type="text"
                                    name="ingredients[]"
                                    value="{{ $ingredient }}"
                                    placeholder="Contoh: 1 sachet Marimas Mangga"
                                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                                <button type="button" class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Langkah-langkah -->
                <section class="bg-white border border-orange-100 rounded-2xl p-5 md:p-6 shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-orange-100 pb-3">
                        <h2 class="font-bold text-base text-slate-900">Langkah Pembuatan</h2>
                        <button type="button" id="add-step" class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200/70 text-xs font-bold transition cursor-pointer">
                            + Tambah Langkah
                        </button>
                    </div>

                    @php
                        $oldSteps = old('steps', ['Larutkan Marimas dengan air dingin dan aduk rata.', 'Tuang ke gelas berisi es batu dan sajikan segera.']);
                    @endphp
                    <div id="steps-list" class="space-y-2.5">
                        @foreach($oldSteps as $step)
                            <div class="flex items-center gap-2 step-row">
                                <input
                                    type="text"
                                    name="steps[]"
                                    value="{{ $step }}"
                                    placeholder="Tuliskan langkah pembuatan..."
                                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                                <button type="button" class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Tombol Simpan -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.recipes.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-bold transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white text-sm font-bold shadow-sm shadow-orange-500/20 transition cursor-pointer">
                        Simpan Resep
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script>
        document.getElementById('add-ingredient').addEventListener('click', function () {
            const list = document.getElementById('ingredients-list');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 ingredient-row';
            row.innerHTML = `
                <input type="text" name="ingredients[]" placeholder="Contoh: 2 sdm nata de coco"
                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                <button type="button" class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                    Hapus
                </button>
            `;
            list.appendChild(row);
        });

        document.getElementById('add-step').addEventListener('click', function () {
            const list = document.getElementById('steps-list');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 step-row';
            row.innerHTML = `
                <input type="text" name="steps[]" placeholder="Tuliskan langkah pembuatan..."
                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                <button type="button" class="remove-row px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                    Hapus
                </button>
            `;
            list.appendChild(row);
        });

        document.addEventListener('click', function (e) {
            if (!e.target.classList.contains('remove-row')) return;
            const row = e.target.closest('.ingredient-row, .step-row');
            const container = row ? row.parentElement : null;
            if (container && container.children.length > 1) {
                row.remove();
            }
        });
    </script>

</body>
</html>