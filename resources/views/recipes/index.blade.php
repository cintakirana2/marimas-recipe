<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marimas Recipe — Jelajahi Resep</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50/40 text-gray-800">
    <nav class="bg-white border-b border-orange-100 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('recipes.index') }}" class="text-xl font-bold text-orange-600">Marimas Recipe</a>
        <div class="text-sm text-gray-500">Cari & baca resep gratis</div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-10">
        <form method="GET" action="{{ route('recipes.index') }}" class="flex gap-2 mb-8">
            <input type="text" name="q" value="{{ $keyword }}"
                placeholder="Cari judul resep atau bahan (misal: nasi goreng, telur)..."
                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:border-orange-500 bg-white">
            <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-6 py-3 rounded-xl">
                Cari
            </button>
        </form>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($recipes as $recipe)
                <a href="{{ route('recipes.show', $recipe->slug) }}"
                   class="block bg-white rounded-2xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition">
                    <h2 class="text-lg font-bold text-gray-900 mb-1">{{ $recipe->title }}</h2>
                    <p class="text-xs text-orange-600 mb-3">Oleh {{ $recipe->author->name }}</p>
                    <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $recipe->description }}</p>
                    <div class="text-xs text-gray-400">
                        ⏱ {{ ($recipe->prep_time_minutes ?? 0) + ($recipe->cook_time_minutes ?? 0) }} menit • 🍽 {{ $recipe->servings ?? '-' }} porsi
                    </div>
                </a>
            @empty
                <p class="text-gray-500 col-span-full text-center py-10">Belum ada resep yang cocok dengan pencarianmu.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $recipes->links() }}</div>
    </main>
</body>
</html>