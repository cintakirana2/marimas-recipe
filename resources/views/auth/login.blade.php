<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Marimas Recipe</title>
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
            <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke Akunmu</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Login dulu untuk mengunggah kreasi resep segarmu.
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

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm transition-all duration-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none">
            </div>

            <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                    <span>Ingat saya</span>
                </label>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="font-bold text-orange-600 hover:text-orange-700 transition-colors duration-200">
                        Belum punya akun? Daftar
                    </a>
                @endif
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 hover:-translate-y-0.5 active:translate-y-0 text-white font-extrabold py-2.5 text-sm shadow-md shadow-orange-600/20 hover:shadow-lg hover:shadow-orange-600/25 transition-all duration-200 ease-out cursor-pointer">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('recipes.index') }}" class="text-xs font-semibold text-slate-500 hover:text-orange-600 transition-colors duration-200">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>