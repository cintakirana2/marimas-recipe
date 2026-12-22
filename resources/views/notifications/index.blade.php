<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Marimas Recipe</title>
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
            <a href="{{ route('admin.users') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Pengguna
            </a>
            <a href="{{ route('admin.kuis') }}" class="block px-3 py-2.5 rounded-xl hover:bg-orange-50/70 hover:text-orange-700 transition">
                Kelola Kuis
            </a>
            <a href="{{ route('notifications.index') }}" class="block px-3 py-2.5 rounded-xl bg-orange-50 text-orange-700 border border-orange-200/70">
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
                <a href="{{ route('notifications.index') }}" class="px-3 py-1.5 rounded-lg bg-orange-100 text-orange-800 border border-orange-200 shrink-0">
                    Notifikasi
                </a>
            </nav>
        </div>

        <!-- Main -->
        <main class="flex-1 p-5 md:p-8 max-w-6xl w-full">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Notifikasi</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Pantau aktivitas terbaru, interaksi resep, dan pembaruan sistem.</p>
                </div>

                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white text-sm font-bold shadow-sm shadow-orange-500/20 transition cursor-pointer">
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>

            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <section class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-orange-100 flex justify-between items-center">
                    <h2 class="font-bold text-base text-slate-900">Daftar Notifikasi</h2>
                    <span class="text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-3 py-1 rounded-full">
                        {{ method_exists($notifications, 'total') ? $notifications->total() : count($notifications) }} notifikasi
                    </span>
                </div>

                <div class="divide-y divide-orange-100/70">
                    @forelse($notifications as $item)
                        @php
                            $id = is_array($item) ? ($item['id'] ?? null) : ($item->id ?? null);
                            $title = is_array($item) ? ($item['title'] ?? 'Notifikasi Baru') : ($item->title ?? 'Notifikasi Baru');
                            $message = is_array($item) ? ($item['message'] ?? '') : ($item->message ?? '');
                            $type = is_array($item) ? ($item['type'] ?? null) : ($item->type ?? null);
                            $userName = is_array($item) ? ($item['user_name'] ?? null) : ($item->user_name ?? null);
                            $recipeTitle = is_array($item) ? ($item['recipe_title'] ?? null) : ($item->recipe_title ?? null);
                            $recipeSlug = is_array($item) ? ($item['recipe_slug'] ?? null) : ($item->recipe_slug ?? null);
                            $readAt = is_array($item) ? ($item['read_at'] ?? null) : ($item->read_at ?? null);
                            $createdAt = is_array($item) ? ($item['created_at'] ?? null) : ($item->created_at ?? null);
                        @endphp
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition {{ $readAt ? 'bg-white' : 'bg-orange-50/40' }}">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if(! $readAt)
                                        <span class="w-2 h-2 rounded-full bg-orange-500 shrink-0"></span>
                                    @endif
                                    <h3 class="font-bold text-sm text-slate-900">{{ $title }}</h3>
                                    @if($type)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-orange-100/80 text-orange-800">
                                            {{ $type }}
                                        </span>
                                    @endif
                                    @if($userName)
                                        <span class="text-xs text-slate-500 font-medium">· {{ $userName }}</span>
                                    @endif
                                </div>
                                @if($message)
                                    <p class="text-sm text-slate-600">{{ $message }}</p>
                                @endif
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400 font-medium">
                                    @if($createdAt)
                                        <span>{{ \Carbon\Carbon::parse($createdAt)->diffForHumans() }}</span>
                                    @endif
                                    @if($recipeSlug && $recipeTitle)
                                        <a href="{{ route('recipes.show', $recipeSlug) }}" class="text-orange-600 hover:underline font-semibold">
                                            Resep: {{ $recipeTitle }} →
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if(! $readAt && $id)
                                    <form action="{{ route('notifications.read', $id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200/70 text-xs font-bold transition cursor-pointer">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500">
                                        Dibaca
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-12 px-5 text-center text-slate-500 text-sm">
                            Belum ada notifikasi saat ini.
                        </div>
                    @endforelse
                </div>

                @if(method_exists($notifications, 'links'))
                    <div class="px-5 py-3.5 border-t border-orange-100 bg-orange-50/30">
                        {{ $notifications->withQueryString()->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>

</body>
</html>