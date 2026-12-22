<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep - Marimas Admin</title>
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
            <a href="{{ route('admin.recipes.index') }}" class="block px-3 py-2.5 rounded-xl bg-orange-50 text-orange-700 border border-orange-200/70">
                Kelola Resep
            </a>
            <a href="{{ route('admin.recipes.create') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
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
                <a href="{{ route('admin.recipes.create') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 shrink-0">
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
        <main class="flex-1 p-5 md:p-8 max-w-6xl w-full">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Kelola Resep</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Terbitkan, sembunyikan, atau hapus resep minuman dan dessert Marimas.</p>
                </div>
                <a href="{{ route('admin.recipes.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white text-sm font-bold shadow-sm shadow-orange-500/20 transition">
                    + Tambah Resep
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Pencarian -->
            <form method="GET" action="{{ route('admin.recipes.index') }}" class="bg-white border border-orange-100 rounded-2xl p-4 mb-5 shadow-sm flex flex-col sm:flex-row gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul resep atau nama penulis..."
                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                <div class="flex items-center gap-2">
                    @if(request('search'))
                        <a href="{{ route('admin.recipes.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                            Reset
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold transition cursor-pointer">
                        Cari
                    </button>
                </div>
            </form>

            <!-- Tabel Resep -->
            <section class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-orange-100 flex justify-between items-center">
                    <h2 class="font-bold text-base text-slate-900">Semua Resep</h2>
                    <span class="text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-3 py-1 rounded-full">
                        {{ method_exists($recipes, 'total') ? $recipes->total() : $recipes->count() }} resep
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-orange-50/60 text-slate-500 text-xs uppercase border-b border-orange-100">
                                <th class="py-3 px-5 font-bold">Resep</th>
                                <th class="py-3 px-5 font-bold">Penulis</th>
                                <th class="py-3 px-5 font-bold">Waktu / Porsi</th>
                                <th class="py-3 px-5 font-bold">Status</th>
                                <th class="py-3 px-5 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100/70">
                            @forelse($recipes as $recipe)
                                @php
                                    $thumbUrl = $recipe->image
                                        ? (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image))
                                        : null;
                                    $totalMinutes = ($recipe->prep_time_minutes ?? $recipe->prep_time ?? 10) + ($recipe->cook_time_minutes ?? 5);
                                @endphp
                                <tr class="hover:bg-orange-50/40 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            @if($thumbUrl)
                                                <img src="{{ $thumbUrl }}" alt="{{ $recipe->title }}" class="w-11 h-11 rounded-xl object-cover border border-orange-100 shrink-0">
                                            @else
                                                <div class="w-11 h-11 rounded-xl bg-orange-50 border border-orange-200/60 flex items-center justify-center text-orange-600 font-extrabold text-sm shrink-0">
                                                    🥤
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $recipe->title }}</div>
                                                <div class="text-xs text-slate-400 line-clamp-1">{{ $recipe->description ?? 'Kreasi Segar' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-700 font-medium">
                                        {{ $recipe->author->name ?? 'Admin' }}
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-500 text-xs font-semibold">
                                        {{ $totalMinutes }} mnt · {{ $recipe->servings ?? 2 }} porsi
                                    </td>
                                    <td class="py-3.5 px-5">
                                        @if($recipe->is_published)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                                Terbit
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                                Menunggu Kajian
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($recipe->is_published && $recipe->slug)
                                                <a href="{{ route('recipes.show', $recipe->slug) }}" class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200/70 text-xs font-bold transition">
                                                    Lihat
                                                </a>
                                            @endif

                                            <form action="{{ route('admin.recipes.publish', $recipe->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/70 text-xs font-bold transition cursor-pointer">
                                                    {{ $recipe->is_published ? 'Sembunyikan' : 'Terbitkan' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.recipes.destroy', $recipe->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus resep ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/70 text-xs font-bold transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 px-4 text-center text-slate-500">
                                        Belum ada resep yang cocok atau tersedia. Klik <strong>+ Tambah Resep</strong> untuk menambahkan resep baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($recipes, 'links'))
                    <div class="px-5 py-3.5 border-t border-orange-100 bg-orange-50/30">
                        {{ $recipes->withQueryString()->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>

</body>
</html>