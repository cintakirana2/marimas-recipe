
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya — Marimas Recipe</title>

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

        @keyframes smoothUp {
            0% {
                opacity: 0;
                transform: translateY(14px) scale(0.99);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .card-enter {
            animation: smoothUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .delay-1 {
            animation-delay: 0.06s;
        }

        .delay-2 {
            animation-delay: 0.14s;
        }

        .delay-3 {
            animation-delay: 0.22s;
        }

        @media (prefers-reduced-motion: reduce) {
            body {
                transition: none;
            }

            .card-enter {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-[#FAF8F5] text-slate-800 antialiased min-h-screen flex flex-col overflow-x-hidden">

    @php
        $avatarPath = $user->avatar ?? $user->photo ?? null;

        $avatarUrl = $avatarPath
            ? (str_starts_with($avatarPath, 'http')
                ? $avatarPath
                : asset('storage/' . ltrim($avatarPath, '/')))
            : null;

        $initial = mb_strtoupper(mb_substr($user->name ?? 'U', 0, 1));

        $unreadNotif = ($user && method_exists($user, 'unreadNotificationsCount'))
            ? $user->unreadNotificationsCount()
            : 0;
    @endphp


    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-orange-100/90">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">

            <a href="{{ route('recipes.index') }}"
                class="page-nav-link flex items-center gap-2.5 group shrink-0">

                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-base shadow-sm shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>

                <span class="text-lg font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>

            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                @include('partials.user-nav-links')
            </div>

        </div>

    </nav>


    {{-- KONTEN PROFIL --}}
    <main class="flex-1 py-6 sm:py-10 px-4">

        <div class="max-w-2xl mx-auto space-y-5 sm:space-y-6">


            {{-- INFORMASI DAN FOTO PROFIL --}}
            <section class="card-enter delay-1 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-7 shadow-sm hover:shadow-md hover:shadow-orange-900/5 transition-shadow duration-300">

                <div class="flex items-center justify-between gap-2 mb-5">

                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                        Informasi & Foto Profil
                    </h2>

                    <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-orange-50 text-orange-700 border border-orange-200/70 shrink-0">
                        {{ ucfirst($user->role ?? 'User') }}
                    </span>

                </div>


                @if (session('status'))

                    <div class="alert-box mb-4 flex items-center justify-between gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-800">

                        <span class="min-w-0">
                            {{ session('status') }}
                        </span>

                        <button type="button"
                            onclick="this.parentElement.remove()"
                            class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none cursor-pointer shrink-0"
                            aria-label="Tutup pesan">
                            &times;
                        </button>

                    </div>

                @endif


                @if ($errors->any())

                    <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">

                        <ul class="list-disc list-inside space-y-1">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 submit-loading-form">

                    @csrf
                    @method('PATCH')


                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200/70">

                        <label for="avatar"
                            class="group relative w-20 h-20 rounded-2xl overflow-hidden cursor-pointer shrink-0 mx-auto sm:mx-0 ring-2 ring-orange-200/80 hover:ring-orange-400 transition-all duration-200">

                            @if($avatarUrl)

                                <img id="avatar-preview"
                                    src="{{ $avatarUrl }}"
                                    alt="Foto profil {{ $user->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                <span id="avatar-fallback"
                                    class="hidden w-full h-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-2xl font-extrabold items-center justify-center">
                                    {{ $initial }}
                                </span>

                            @else

                                <img id="avatar-preview"
                                    src=""
                                    alt="Pratinjau foto profil"
                                    class="hidden w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                <span id="avatar-fallback"
                                    class="w-full h-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-2xl font-extrabold flex items-center justify-center">
                                    {{ $initial }}
                                </span>

                            @endif

                            <span class="absolute inset-0 bg-slate-900/45 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-xs font-bold transition-opacity duration-200">
                                Ubah
                            </span>

                        </label>


                        <x-image-upload
                            name="avatar"
                            id="avatar-upload"
                            label="Foto Profil"
                            buttonText="Pilih Foto Baru"
                            previewClass="w-28 h-28 object-cover" />

                    </div>


                    <div>

                        <label for="name"
                            class="block text-sm font-bold text-slate-700 mb-1">
                            Nama / Username
                        </label>

                        <input id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            maxlength="100"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">

                    </div>


                    <div>

                        <label for="email"
                            class="block text-sm font-bold text-slate-700 mb-1">
                            Email
                        </label>

                        <input id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            maxlength="150"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">

                    </div>


                    <div class="pt-2 flex justify-end">

                        <button type="submit"
                            data-loading-text="Menyimpan..."
                            class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] text-white font-extrabold px-6 py-2.5 text-sm shadow-md shadow-orange-600/20 hover:shadow-lg hover:shadow-orange-600/25 transition-all duration-200 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed">

                            Simpan Profil

                        </button>

                    </div>

                </form>

            </section>


            {{-- UBAH PASSWORD --}}
            <section class="card-enter delay-2 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-7 shadow-sm hover:shadow-md hover:shadow-orange-900/5 transition-shadow duration-300">

                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-4">
                    Ubah Password
                </h2>


                @if (session('password_status'))

                    <div class="alert-box mb-4 flex items-center justify-between gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-800">

                        <span class="min-w-0">
                            {{ session('password_status') }}
                        </span>

                        <button type="button"
                            onclick="this.parentElement.remove()"
                            class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none cursor-pointer shrink-0"
                            aria-label="Tutup pesan">
                            &times;
                        </button>

                    </div>

                @endif


                <form action="{{ route('profile.password') }}"
                    method="POST"
                    class="space-y-4 submit-loading-form">

                    @csrf
                    @method('PUT')


                    <div>

                        <label for="current_password"
                            class="block text-sm font-bold text-slate-700 mb-1">
                            Password Saat Ini
                        </label>

                        <div class="relative">

                            <input id="current_password"
                                type="password"
                                name="current_password"
                                required
                                placeholder="Masukkan password saat ini"
                                class="w-full rounded-xl border border-slate-300 pl-3.5 pr-11 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">

                            <button type="button"
                                data-toggle-target="current_password"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="toggle-pwd absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-orange-600 transition-colors cursor-pointer">

                                <svg class="icon-open w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                </svg>

                                <svg class="icon-off w-5 h-5 hidden"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />

                                </svg>

                            </button>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>

                            <label for="password"
                                class="block text-sm font-bold text-slate-700 mb-1">
                                Password Baru
                            </label>

                            <div class="relative">

                                <input id="password"
                                    type="password"
                                    name="password"
                                    required
                                    minlength="8"
                                    placeholder="Minimal 8 karakter"
                                    class="w-full rounded-xl border border-slate-300 pl-3.5 pr-11 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">

                                <button type="button"
                                    data-toggle-target="password"
                                    aria-label="Tampilkan atau sembunyikan password baru"
                                    class="toggle-pwd absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-orange-600 transition-colors cursor-pointer">

                                    <svg class="icon-open w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                    </svg>

                                    <svg class="icon-off w-5 h-5 hidden"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />

                                    </svg>

                                </button>

                            </div>

                        </div>


                        <div>

                            <label for="password_confirmation"
                                class="block text-sm font-bold text-slate-700 mb-1">
                                Konfirmasi Password
                            </label>

                            <div class="relative">

                                <input id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    minlength="8"
                                    placeholder="Ulangi password baru"
                                    class="w-full rounded-xl border border-slate-300 pl-3.5 pr-11 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">

                                <button type="button"
                                    data-toggle-target="password_confirmation"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    class="toggle-pwd absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-orange-600 transition-colors cursor-pointer">

                                    <svg class="icon-open w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                    </svg>

                                    <svg class="icon-off w-5 h-5 hidden"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />

                                    </svg>

                                </button>

                            </div>

                        </div>

                    </div>


                    <div class="pt-2 flex justify-end">

                        <button type="submit"
                            data-loading-text="Memperbarui..."
                            class="w-full sm:w-auto rounded-xl bg-slate-900 hover:bg-slate-800 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] text-white font-bold px-6 py-2.5 text-sm shadow-sm transition-all duration-200 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed">

                            Perbarui Password

                        </button>

                    </div>

                </form>

            </section>


            {{-- POSTINGAN SAYA --}}
            <a href="{{ route('profile.posts') }}"
                class="page-nav-link card-enter delay-3 group bg-white rounded-3xl border border-slate-200/80 hover:border-orange-200 p-5 sm:p-6 shadow-sm hover:shadow-md hover:shadow-orange-900/5 flex items-center justify-between gap-4 transition-all duration-200">

                <div class="flex items-center gap-3.5 min-w-0">

                    <span class="w-11 h-11 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 group-hover:bg-orange-600 group-hover:text-white transition-colors">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.75h6.75A2.25 2.25 0 0121 9v10.5A2.25 2.25 0 0118.75 21h-13.5A2.25 2.25 0 013 18.75V5.25A2.25 2.25 0 015.25 3H15"/>

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7.5 9h9M7.5 13h9M7.5 17h5"/>

                        </svg>

                    </span>


                    <div class="min-w-0">

                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-orange-600 transition-colors">
                            Postingan Saya
                        </h3>

                        <p class="text-xs text-slate-500 mt-0.5 truncate">
                            Lihat dan kelola resep yang sudah kamu buat.
                        </p>

                    </div>

                </div>


                <svg class="w-5 h-5 text-slate-400 group-hover:text-orange-600 group-hover:translate-x-0.5 transition-all shrink-0"
                    fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>

                </svg>

            </a>


            {{-- RESEP TERSIMPAN --}}
            @auth

                @if (Route::has('recipes.saved'))

                    <a href="{{ route('recipes.saved') }}"
                        class="page-nav-link card-enter delay-3 group bg-white rounded-3xl border border-slate-200/80 hover:border-orange-200 p-5 sm:p-6 shadow-sm hover:shadow-md hover:shadow-orange-900/5 flex items-center justify-between gap-4 transition-all duration-200">

                        <div class="flex items-center gap-3.5 min-w-0">

                            <span class="w-11 h-11 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 group-hover:bg-orange-600 group-hover:text-white transition-colors">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />

                                </svg>

                            </span>


                            <div class="min-w-0">

                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-orange-600 transition-colors">
                                    Resep Tersimpan
                                </h3>

                                <p class="text-xs text-slate-500 mt-0.5 truncate">
                                    Lihat dan kelola koleksi resep yang sudah kamu simpan.
                                </p>

                            </div>

                        </div>


                        <svg class="w-5 h-5 text-slate-400 group-hover:text-orange-600 group-hover:translate-x-0.5 transition-all shrink-0"
                            fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />

                        </svg>

                    </a>

                @endif

            @endauth


            {{-- KELUAR DARI AKUN --}}
            @if (Route::has('logout'))

                <section class="card-enter delay-3 bg-white rounded-3xl border border-red-100 p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                    <div class="min-w-0">

                        <h3 class="text-sm font-extrabold text-slate-900">
                            Keluar dari Akun
                        </h3>

                        <p class="text-xs text-slate-500 mt-0.5">
                            Sesi login kamu di perangkat ini akan diakhiri.
                        </p>

                    </div>

                    <form action="{{ route('logout') }}"
                        method="POST"
                        class="w-full sm:w-auto shrink-0">

                        @csrf

                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 font-bold px-5 py-2.5 text-xs sm:text-sm active:scale-[0.98] transition-all duration-150 cursor-pointer">

                            Keluar Sekarang

                        </button>

                    </form>

                </section>

            @endif

        </div>

    </main>


    {{-- JAVASCRIPT --}}
    <script>

        // Transisi halaman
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


        // Preview upload foto profil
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

            const defaultText = filenameEl
                ? filenameEl.textContent.trim()
                : 'Belum ada file dipilih';

            const avatarPreview = document.getElementById('avatar-preview');
            const avatarFallback = document.getElementById('avatar-fallback');

            const initialAvatarSrc = avatarPreview?.getAttribute('src') || '';
            const hadInitialAvatar = Boolean(initialAvatarSrc);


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


                if (avatarPreview && avatarFallback) {

                    if (hadInitialAvatar) {

                        avatarPreview.src = initialAvatarSrc;
                        avatarPreview.classList.remove('hidden');
                        avatarFallback.classList.add('hidden');

                    } else {

                        avatarPreview.src = '';
                        avatarPreview.classList.add('hidden');
                        avatarFallback.classList.remove('hidden');

                    }

                }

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


                const sizeKb = file.size < 1024 * 1024
                    ? `${Math.round(file.size / 1024)} KB`
                    : `${(file.size / (1024 * 1024)).toFixed(2)} MB`;


                if (filenameEl) {
                    filenameEl.textContent = `${file.name} (${sizeKb})`;
                }


                const reader = new FileReader();

                reader.onload = (e) => {

                    const result = e.target.result;

                    if (previewImg && previewWrap) {

                        previewImg.src = result;
                        previewWrap.classList.remove('hidden');

                    }

                    if (avatarPreview) {

                        avatarPreview.src = result;
                        avatarPreview.classList.remove('hidden');

                        avatarFallback?.classList.add('hidden');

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

                        dropzone.classList.add(
                            'border-orange-500',
                            'bg-orange-100/60'
                        );

                    });

                });


                ['dragleave', 'drop'].forEach((evt) => {

                    dropzone.addEventListener(evt, (e) => {

                        e.preventDefault();

                        dropzone.classList.remove(
                            'border-orange-500',
                            'bg-orange-100/60'
                        );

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


        // Tampilkan / sembunyikan password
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


        // Loading tombol saat form dikirim
        document.querySelectorAll('.submit-loading-form').forEach((form) => {

            form.addEventListener('submit', () => {

                const btn = form.querySelector('button[type="submit"]');

                if (!btn) return;

                btn.disabled = true;

                btn.textContent = btn.dataset.loadingText || 'Memproses...';

            });

        });

    </script>

</body>

</html>
