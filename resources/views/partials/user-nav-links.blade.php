@php
$unreadNotif = $unreadNotif ?? (
auth()->check() && method_exists(auth()->user(), 'unreadNotificationsCount')
? auth()->user()->unreadNotificationsCount()
: 0
);
@endphp

@if (auth()->check() && auth()->user()->role === 'user' && Route::has('notifications.index') && ! request()->routeIs('notifications.*'))
<div class="flex items-center gap-1.5 sm:gap-2">
    @if (! request()->routeIs('recipes.index'))
    <a href="{{ route('recipes.index') }}"
        class="page-nav-link hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold text-slate-600 hover:text-orange-700 hover:bg-orange-50/80 hover:-translate-y-0.5 transition-all duration-200">
        <span>Beranda</span>
    </a>
    @endif

    @if (($showCatalog ?? true) && ! request()->routeIs('recipes.catalog'))
        <a href="{{ route('recipes.catalog') }}"
            class="page-nav-link inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold text-slate-700 bg-orange-50/80 border border-orange-200/70 hover:bg-orange-100/90 hover:text-orange-700 hover:-translate-y-0.5 transition-all duration-200">
            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
            <span>Katalog</span>
        </a>
    @endif

    @if (Route::has('recipes.saved') && ! request()->routeIs('recipes.saved'))
    <a href="{{ route('recipes.saved') }}"
        class="page-nav-link hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold text-slate-600 hover:text-orange-700 hover:bg-orange-50/80 hover:-translate-y-0.5 transition-all duration-200">
        <span>Tersimpan</span>
    </a>
    @endif

    @if (Route::has('notifications.index') && ! request()->routeIs('notifications.*'))
    <a href="{{ route('notifications.index') }}"
        aria-label="Notifikasi"
        class="page-nav-link group relative inline-flex items-center justify-center w-9 h-9 rounded-full border bg-white text-slate-700 border-slate-200/80 hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600 hover:-translate-y-0.5 transition-all duration-200 shrink-0">
        <svg class="w-4 h-4 sm:w-[18px] sm:h-[18px] transition-transform duration-200 group-hover:rotate-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
        </svg>
        @if (($unreadNotif ?? 0) > 0)
        <span class="absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-amber-500 text-white text-[10px] font-extrabold flex items-center justify-center ring-2 ring-white tabular-nums">
            {{ $unreadNotif > 9 ? '9+' : $unreadNotif }}
        </span>
        @endif
    </a>
    @endif
</div>
@endif