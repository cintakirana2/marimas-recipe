<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi — Marimas Recipe</title>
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
            animation: fadeUp 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900 min-h-screen flex flex-col">

    <nav class="sticky top-0 z-50 bg-white/85 backdrop-blur-lg border-b border-orange-100/90">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">

            <a href="{{ route('recipes.index') }}" class="page-nav-link flex items-center gap-2 sm:gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>
                <span class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                @include('partials.user-nav-links')
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('profile.edit') }}"
                    class="page-nav-link inline-flex items-center gap-1.5 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>

                    <span>Profile</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">

        @if (session('success'))
        <div class="animate-fade-up flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-bold text-emerald-700">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-lg leading-none cursor-pointer">&times;</button>
        </div>
        @endif

        <header class="animate-fade-up bg-white rounded-3xl border border-orange-100/90 shadow-sm p-5 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Notifikasi Kamu
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500">
                    Pantau status kajian resep, komentar, dan pembaruan terbaru seputar akunmu.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white text-xs sm:text-sm font-extrabold shadow-sm shadow-orange-500/20 transition cursor-pointer">
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>
        </header>

        <section class="animate-fade-up bg-white border border-orange-100 rounded-3xl overflow-hidden shadow-sm">
            <div class="px-4 sm:px-6 py-4 border-b border-orange-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-sm sm:text-base text-slate-900">Aktivitas Terbaru</h2>
                    <span class="text-xs font-bold text-orange-700 bg-orange-50 border border-orange-200/70 px-2.5 py-0.5 rounded-full tabular-nums">
                        {{ method_exists($notifications, 'total') ? $notifications->total() : count($notifications) }} notifikasi
                    </span>
                </div>

                <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold self-start sm:self-auto" role="group" aria-label="Filter status notifikasi">
                    <button type="button" data-filter="all"
                        class="filter-btn px-2.5 py-1 rounded-lg bg-white text-slate-900 shadow-2xs transition cursor-pointer">
                        Semua
                    </button>
                    <button type="button" data-filter="unread"
                        class="filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        Belum Dibaca
                    </button>
                    <button type="button" data-filter="read"
                        class="filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        Dibaca
                    </button>
                </div>
            </div>

            <div id="notificationsList" class="divide-y divide-orange-100/70">
                @forelse($notifications as $item)
                @php
                $id = is_array($item) ? ($item['id'] ?? null) : ($item->id ?? null);
                $title = is_array($item) ? ($item['title'] ?? 'Notifikasi Baru') : ($item->title ?? 'Notifikasi Baru');
                $message = is_array($item) ? ($item['message'] ?? '') : ($item->message ?? '');
                $type = is_array($item) ? ($item['type'] ?? null) : ($item->type ?? null);
                $recipeTitle = is_array($item) ? ($item['recipe_title'] ?? null) : ($item->recipe_title ?? null);
                $recipeSlug = is_array($item) ? ($item['recipe_slug'] ?? null) : ($item->recipe_slug ?? null);
                $readAt = is_array($item) ? ($item['read_at'] ?? null) : ($item->read_at ?? null);
                $createdAt = is_array($item) ? ($item['created_at'] ?? null) : ($item->created_at ?? null);
                $isDeletedByAdmin =$type === 'deleted_by_admin';
                @endphp

                <div data-read-state="{{ $readAt ? 'read' : 'unread' }}"
                    class="notif-item p-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition hover:bg-orange-50/30 {{ $readAt ? 'bg-white' : 'bg-orange-50/45' }}">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            @if(!$readAt)
                            <span class="w-2 h-2 rounded-full bg-orange-500 shrink-0"></span>
                            @endif
                            <h3 class="font-bold text-sm text-slate-900">{{ $title }}</h3>
                            @if($isDeletedByAdmin)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                Dihapus oleh Admin
                            </span>
                            @elseif($type)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-orange-50 text-orange-800 border border-orange-200/70">
                                {{ $type }}
                            </span>
                            @endif
                        </div>

                        @if($message)
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $message }}</p>
                        @endif

                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400 font-semibold pt-0.5">
                            @if($createdAt)
                            <span>{{ \Carbon\Carbon::parse($createdAt)->diffForHumans() }}</span>
                            @endif
                            @if(!$isDeletedByAdmin && $recipeSlug &&$recipeTitle)
                            <a href="{{ route('recipes.show', $recipeSlug) }}"
                                class="page-nav-link text-orange-600 hover:text-orange-700 hover:underline font-bold">
                                Lihat Resep: {{ $recipeTitle }} &rarr;
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                        @if(!$readAt &&$id)
                        <form action="{{ route('notifications.read', $id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="px-3 py-1.5 rounded-xl bg-orange-50/80 hover:bg-orange-100 text-orange-700 border border-orange-200/80 text-xs font-bold transition cursor-pointer">
                                Tandai Dibaca
                            </button>
                        </form>
                        @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200/70">
                            Dibaca
                        </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="py-14 px-5 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">Belum ada notifikasi</p>
                    <p class="text-xs text-slate-500">Yuk jelajahi katalog resep segar atau kembali ke beranda.</p>
                    <div class="pt-1 flex flex-wrap items-center justify-center gap-2.5">
                        <a href="{{ route('recipes.catalog') }}"
                            class="page-nav-link px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold transition">
                            Jelajah Katalog
                        </a>
                        <a href="{{ route('recipes.index') }}"
                            class="page-nav-link px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                            Ke Beranda
                        </a>
                    </div>
                </div>
                @endforelse

                <div id="emptyFilterRow" class="hidden py-10 px-5 text-center text-slate-500 text-sm">
                    Tidak ada notifikasi dengan status tersebut pada halaman ini.
                </div>
            </div>

            @if(method_exists($notifications, 'links'))
            <div class="px-4 sm:px-6 py-3.5 border-t border-orange-100 bg-orange-50/30">
                {{ $notifications->withQueryString()->links() }}
            </div>
            @endif
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200/70 py-4 sm:py-6 px-4 text-center text-xs text-slate-500">
        <p class="leading-relaxed">
            © {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.
        </p>
    </footer>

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

        const filterButtons = document.querySelectorAll('.filter-btn');
        const notifItems = document.querySelectorAll('.notif-item');
        const emptyFilterRow = document.getElementById('emptyFilterRow');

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
                notifItems.forEach((item) => {
                    const match = selected === 'all' || item.dataset.readState === selected;
                    item.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                if (emptyFilterRow && notifItems.length > 0) {
                    emptyFilterRow.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    </script>

</body>

</html>