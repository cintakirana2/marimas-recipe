<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengguna - Marimas Admin</title>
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
            <a href="{{ route('admin.recipes.create') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Tambah Resep
            </a>
            <a href="{{ route('admin.users') }}" class="block px-3 py-2.5 rounded-xl bg-orange-50 text-orange-700 border border-orange-200/70">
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
                <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-lg bg-orange-100 text-orange-800 border border-orange-200 shrink-0">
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
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Pengguna</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Daftar akun pengguna yang terdaftar di Marimas Recipe.</p>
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
            <form method="GET" action="{{ route('admin.users') }}" class="bg-white border border-orange-100 rounded-2xl p-4 mb-5 shadow-sm flex flex-col sm:flex-row gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama atau email pengguna..."
                    class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200/80 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400">
                <div class="flex items-center gap-2">
                    @if(request('search'))
                        <a href="{{ route('admin.users') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                            Reset
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold transition cursor-pointer">
                        Cari
                    </button>
                </div>
            </form>

            <!-- Tabel Pengguna -->
            <section class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-orange-100 flex justify-between items-center">
                    <h2 class="font-bold text-base text-slate-900">Semua Pengguna</h2>
                    <span class="text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-3 py-1 rounded-full">
                        {{ method_exists($users, 'total') ? $users->total() : $users->count() }} pengguna
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-orange-50/60 text-slate-500 text-xs uppercase border-b border-orange-100">
                                <th class="py-3 px-5 font-bold">Pengguna</th>
                                <th class="py-3 px-5 font-bold">Email</th>
                                <th class="py-3 px-5 font-bold">Peran</th>
                                <th class="py-3 px-5 font-bold">Bergabung</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100/70">
                            @forelse($users as $user)
                                @php
                                    $initial = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
                                    $roleLabel = $user->role ?? ($user->is_admin ? 'Admin' : 'Pengguna');
                                @endphp
                                <tr class="hover:bg-orange-50/40 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-200/70 flex items-center justify-center text-orange-700 font-extrabold text-sm shrink-0">
                                                {{ $initial }}
                                            </div>
                                            <div class="font-bold text-slate-900">{{ $user->name }}</div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600 font-medium">
                                        {{ $user->email }}
                                    </td>
                                    <td class="py-3.5 px-5">
                                        @if(strtolower((string) $roleLabel) === 'admin' || ($user->is_admin ?? false))
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-800">
                                                Admin
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                                {{ ucfirst((string) $roleLabel) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-500 text-xs font-semibold">
                                        {{ optional($user->created_at)->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 px-4 text-center text-slate-500">
                                        Belum ada data pengguna yang cocok atau tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($users, 'links'))
                    <div class="px-5 py-3.5 border-t border-orange-100 bg-orange-50/30">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>

</body>
</html>