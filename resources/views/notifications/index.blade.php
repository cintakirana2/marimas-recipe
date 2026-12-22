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
            animation: fadeUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>

<body class="bg-[#FAF8F5] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900 overflow-x-hidden min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200/70">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('recipes.index') }}"
               class="page-nav-link inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                <span>Beranda</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('recipes.catalog') }}"
                   class="page-nav-link text-xs sm:text-sm font-bold text-slate-600 hover:text-orange-600 transition-colors">
                    Katalog
                </a>
                @if (Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}"
                       class="page-nav-link inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-orange-700 transition">
                        Profil
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-5">

        @if (session('status'))
            <div class="animate-fade-up flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-800">
                <span>{{ session('status') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-lg leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        {{-- HEADER --}}
        <header class="animate-fade-up bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Notifikasi</h1>
                    @if ($unreadCount > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-orange-600 text-white">
                            {{ $unreadCount }} baru
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-slate-500">
                    Kabar terbaru seputar status persetujuan resep yang kamu bagikan.
                </p>
            </div>

            @if ($unreadCount > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold border border-orange-200 bg-orange-50 hover:bg-orange-100 text-orange-700 transition cursor-pointer">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </header>

        {{-- LIST NOTIFIKASI --}}
        <section class="animate-fade-up space-y-3">
            @forelse ($notifications as $notif)
                @php
                    $isUnread = is_null($notif->read_at);
                    $iconClasses = match ($notif->type) {
                        'approved' => 'bg-emerald-50 text-emerald-600 border-emerald-200/70',
                        'rejected' => 'bg-red-50 text-red-600 border-red-200/70',
                        default    => 'bg-orange-50 text-orange-600 border-orange-200/70',
                    };
                @endphp

                <form action="{{ route('notifications.read', $notif) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="w-full text-left rounded-3xl border p-4 sm:p-5 flex items-start gap-3.5 sm:gap-4 transition-all duration-200 cursor-pointer
                            {{ $isUnread
                                ? 'bg-orange-50/40 border-orange-200 shadow-sm hover:border-orange-300'
                                : 'bg-white border-slate-200/80 hover:border-slate-300' }}">

                        <span class="w-10 h-10 rounded-2xl border flex items-center justify-center shrink-0 {{ $iconClasses }}">
                            @if ($notif->type === 'approved')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @elseif ($notif->type === 'rejected')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                            @endif
                        </span>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    {{ $notif->title }}
                                </h2>
                                @if ($isUnread)
                                    <span class="mt-1.5 w-2.5 h-2.5 rounded-full bg-orange-600 shrink-0" title="Belum dibaca"></span>
                                @endif
                            </div>

                            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                {{ $notif->message }}
                            </p>

                            <div class="mt-2.5 flex flex-wrap items-center gap-3 text-[11px] font-semibold text-slate-400">
                                <span>{{ $notif->created_at->diffForHumans() }}</span>
                                @if ($notif->recipe && $notif->recipe->is_published)
                                    <span class="text-orange-600 font-bold">Lihat resep →</span>
                                @endif
                            </div>
                        </div>
                    </button>
                </form>
            @empty
                <div class="bg-white rounded-3xl border border-slate-200/80 p-10 sm:p-14 text-center shadow-sm">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </div>
                    <h2 class="text-base font-extrabold text-slate-900">Belum ada notifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                        Saat resep yang kamu kirim disetujui admin, kabarnya akan langsung muncul di sini.
                    </p>
                </div>
            @endforelse

            @if ($notifications->hasPages())
                <div class="pt-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200/70 py-3.5 sm:py-4 text-center text-xs text-slate-500 mt-6">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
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
    </script>
</body>

</html>