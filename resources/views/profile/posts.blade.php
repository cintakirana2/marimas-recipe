
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Postingan Saya - Marimas Recipe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FAF8F5] min-h-screen text-slate-800">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-orange-100 sticky top-0 z-50">

        <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between">

            <a href="{{ route('recipes.index') }}"
                class="text-lg font-extrabold text-slate-900">

                Marimas <span class="text-orange-600">Recipe</span>

            </a>

            <a href="{{ route('profile.edit') }}"
                class="text-sm font-bold text-slate-600 hover:text-orange-600">

                Kembali ke Profil

            </a>

        </div>

    </nav>


    {{-- KONTEN --}}
    <main class="max-w-6xl mx-auto px-5 py-8">

        {{-- HEADER --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm mb-6">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                <div>

                    <h1 class="text-2xl font-extrabold text-slate-900">
                        Postingan Saya
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Lihat dan kelola semua resep yang sudah kamu buat.
                    </p>

                </div>

                <span class="px-4 py-2 rounded-xl bg-orange-50 text-orange-700 text-sm font-extrabold w-fit">

                    {{ $userRecipes->total() }} Resep

                </span>

            </div>

        </div>


        {{-- DAFTAR RESEP --}}
        @if ($userRecipes->count() > 0)

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                @foreach ($userRecipes as $recipe)

                    @php

                        $image = $recipe->image_url ?? $recipe->image ?? null;

                        if (
                            $image &&
                            !str_starts_with($image, 'http://') &&
                            !str_starts_with($image, 'https://')
                        ) {
                            $image = asset(ltrim($image, '/'));
                        }

                        $status = $recipe->review_status ?? (
                            $recipe->is_published
                                ? 'approved'
                                : 'pending_review'
                        );

                        $statuses = [
                            'approved' => [
                                'label' => 'Terbit',
                                'class' => 'bg-green-50 text-green-700 border-green-200'
                            ],

                            'pending_review' => [
                                'label' => 'Menunggu Review',
                                'class' => 'bg-yellow-50 text-yellow-700 border-yellow-200'
                            ],

                            'pending_re_review' => [
                                'label' => 'Menunggu Review Ulang',
                                'class' => 'bg-blue-50 text-blue-700 border-blue-200'
                            ],

                            'rejected' => [
                                'label' => 'Ditolak',
                                'class' => 'bg-red-50 text-red-700 border-red-200'
                            ],
                        ];

                        $badge = $statuses[$status] ?? [
                            'label' => 'Menunggu Review',
                            'class' => 'bg-yellow-50 text-yellow-700 border-yellow-200'
                        ];

                    @endphp


                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg hover:border-orange-200 transition-all">

                        {{-- GAMBAR --}}
                        <div class="h-48 bg-slate-100">

                            @if ($image)

                                <img src="{{ $image }}"
                                    alt="{{ $recipe->title }}"
                                    class="w-full h-full object-cover">

                            @else

                                <div class="h-full flex items-center justify-center text-slate-400 text-sm">
                                    Belum ada gambar
                                </div>

                            @endif

                        </div>


                        {{-- INFORMASI --}}
                        <div class="p-4">

                            <div class="flex flex-wrap gap-2 mb-3">

                                <span class="text-[11px] font-bold px-3 py-1 rounded-full border {{ $badge['class'] }}">

                                    {{ $badge['label'] }}

                                </span>

                                @if ($recipe->last_edited_at)

                                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-slate-50 text-slate-600 border border-slate-200">

                                        Diperbarui

                                    </span>

                                @endif

                            </div>


                            <h2 class="font-extrabold text-slate-900 text-base">

                                {{ $recipe->title }}

                            </h2>


                            <p class="text-xs text-slate-500 mt-3">

                                Terakhir diperbarui:

                                {{ ($recipe->last_edited_at ?? $recipe->updated_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                WIB

                            </p>


                            {{-- EDIT RESEP --}}
                            <div class="flex justify-end mt-4">

                                <a href="{{ route('recipes.edit', $recipe) }}"
                                    class="bg-orange-600 hover:bg-orange-700 text-white rounded-xl px-4 py-2 text-xs font-extrabold transition">

                                    ✎ Edit Resep

                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- PAGINATION --}}
            <div class="mt-8">

                {{ $userRecipes->links() }}

            </div>


        @else

            {{-- JIKA BELUM ADA RESEP --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center shadow-sm">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-3xl mb-4">

                    ✎

                </div>

                <h2 class="font-extrabold text-lg text-slate-900">
                    Belum Ada Postingan
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Yuk, mulai bagikan resep pertamamu!
                </p>

                <a href="{{ route('recipes.create') }}"
                    class="inline-block mt-5 bg-orange-600 hover:bg-orange-700 text-white px-5 py-3 rounded-xl text-sm font-bold">

                    + Buat Resep

                </a>

            </div>

        @endif

    </main>


    {{-- FOOTER --}}
    <footer class="text-center py-8 text-xs text-slate-500">

        © {{ date('Y') }} Marimas Recipe.

    </footer>

</body>
</html>
