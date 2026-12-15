<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe->title }} — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50/40 text-gray-800">
    <nav class="bg-white border-b border-orange-100 px-6 py-4">
        <a href="{{ route('recipes.index') }}" class="text-sm font-semibold text-orange-600">← Kembali ke Daftar Resep</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10 bg-white my-8 rounded-2xl shadow-sm border border-gray-100">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $recipe->title }}</h1>
        <p class="text-sm text-gray-500 mb-4">
            Kreator: <span class="font-semibold text-gray-700">{{ $recipe->author->name }}</span> •
            Persiapan {{ $recipe->prep_time_minutes ?? 0 }} mnt • Masak {{ $recipe->cook_time_minutes ?? 0 }} mnt • {{ $recipe->servings ?? '-' }} porsi
        </p>
        <p class="text-gray-700 mb-8">{{ $recipe->description }}</p>

        <h2 class="text-xl font-bold mb-3">Bahan-Bahan</h2>
        <ul class="list-disc list-inside space-y-1.5 mb-8 text-gray-700">
            @foreach ($recipe->ingredients as $item)
                <li><span class="font-medium">{{ $item->ingredient_name }}</span> {{ $item->amount ? "({$item->amount})" : '' }}</li>
            @endforeach
        </ul>

        <h2 class="text-xl font-bold mb-3">Langkah Memasak</h2>
        <ol class="space-y-3 text-gray-700">
            @foreach ($recipe->steps as $step)
                <li class="flex gap-3">
                    <span class="font-bold text-orange-600">{{ $step->step_number }}.</span>
                    <span>{{ $step->instruction }}</span>
                </li>
            @endforeach
        </ol>
    </main>
</body>
</html>