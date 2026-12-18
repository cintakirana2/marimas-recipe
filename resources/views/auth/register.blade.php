<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @keyframes smoothEnter {
            0% {
                opacity: 0;
                transform: translateY(14px) scale(0.99);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .auth-card-enter {
            animation: smoothEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-card-enter {
                animation: none;
            }
        }
    </style>
</head>
<body class="bg-[#FFFDF9] text-slate-800 antialiased min-h-screen flex flex-col justify-center px-4 py-10">
    <div class="auth-card-enter w-full max-w-md mx-auto bg-white rounded-3xl border border-orange-100 p-6 sm:p-8 shadow-sm">
        <div class="text-center mb-6">
            <a href="{{ route('recipes.index') }}" class="inline-flex items-center gap-2.5 mb-3 group">
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition-transform duration-300 ease-out">
                    M
                </span>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Buat Akun Baru</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Daftar gratis untuk mulai berbagi kreasi resep segarmu.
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

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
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

            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1">Konfirmasi Password</label>
                <div class="relative">
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                           placeholder="Ulangi password"
                           class="w-full rounded-xl border border-slate-300 pl-3.5 pr-11 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
                    <button type="button" data-toggle-target="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password"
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

            <button type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 hover:-translate-y-0.5 active:translate-y-0 text-white font-extrabold py-2.5 text-sm shadow-md shadow-orange-600/20 hover:shadow-lg hover:shadow-orange-600/25 transition-all duration-200 ease-out cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center space-y-2">
            @if (Route::has('login'))
                <p class="text-xs sm:text-sm text-slate-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-orange-600 hover:text-orange-700 transition-colors">
                        Masuk di sini
                    </a>
                </p>
            @endif
            <div>
                <a href="{{ route('recipes.index') }}" class="text-xs font-semibold text-slate-500 hover:text-orange-600 transition-colors">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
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