<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Resep – Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50/40 text-slate-800">
    <div class="max-w-3xl mx-auto py-10 px-4">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold">Upload Resep Baru</h1>
            <a href="{{ route('recipes.catalog') }}" class="text-sm font-semibold text-orange-600 hover:underline">
                ← Kembali ke Katalog
            </a>
        </div>
        
        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                <p class="font-bold">{{ session('error') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold mb-1">Ada beberapa data yang perlu diperbaiki:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data"
              class="space-y-6 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            @csrf

            <div class="space-y-4">
                <h2 class="text-lg font-semibold">Informasi Utama</h2>

                <div>
                    <label class="block text-sm font-medium mb-1">Judul Resep</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Es Mangga Susu Segar"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" required
                              placeholder="Ceritakan singkat tentang kreasi resep ini..."
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Gambar Resep</label>
                    <input type="file" name="image" accept="image/*" required
                           class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-orange-50 file:px-4 file:py-2 file:font-semibold file:text-orange-600 hover:file:bg-orange-100">
                </div>
            </div>

            {{-- Bahan Dinamis --}}
            <div class="space-y-3 pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Bahan-Bahan</h2>
                    <button type="button" id="btn-add-ingredient"
                            class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-100">
                        + Tambah Bahan
                    </button>
                </div>

                <div id="ingredients-container" class="space-y-2.5">
                    @foreach (old('ingredients', ['']) as $ingredient)
                        <div class="flex gap-2 dynamic-item">
                            <input type="text" name="ingredients[]" value="{{ $ingredient }}" required
                                   placeholder="Contoh: 1 sachet Marimas rasa Mangga"
                                   class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-orange-500 focus:outline-none">
                            <button type="button" onclick="removeDynamicItem(this)"
                                    class="rounded-xl border border-slate-200 px-3 text-xs text-slate-500 hover:bg-red-50 hover:text-red-600">
                                Hapus
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Langkah Dinamis --}}
            <div class="space-y-3 pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Langkah Pembuatan</h2>
                    <button type="button" id="btn-add-step"
                            class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-100">
                        + Tambah Langkah
                    </button>
                </div>

                <div id="steps-container" class="space-y-2.5">
                    @foreach (old('steps', ['']) as $step)
                        <div class="flex gap-2 dynamic-item">
                            <textarea name="steps[]" rows="2" required
                                      placeholder="Tuliskan langkah pembuatan..."
                                      class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-orange-500 focus:outline-none">{{ $step }}</textarea>
                            <button type="button" onclick="removeDynamicItem(this)"
                                    class="rounded-xl border border-slate-200 px-3 text-xs text-slate-500 hover:bg-red-50 hover:text-red-600">
                                Hapus
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('recipes.catalog') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">
                    Simpan Resep
                </button>
            </div>
        </form>
    </div>

    <script>
        function removeDynamicItem(btn) {
            const container = btn.closest('#ingredients-container, #steps-container');
            if (container.querySelectorAll('.dynamic-item').length > 1) {
                btn.closest('.dynamic-item').remove();
            }
        }

        document.getElementById('btn-add-ingredient').addEventListener('click', () => {
            const container = document.getElementById('ingredients-container');
            const row = document.createElement('div');
            row.className = 'flex gap-2 dynamic-item';
            row.innerHTML = `
                <input type="text" name="ingredients[]" required
                       placeholder="Contoh: Es batu secukupnya"
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-orange-500 focus:outline-none">
                <button type="button" onclick="removeDynamicItem(this)"
                        class="rounded-xl border border-slate-200 px-3 text-xs text-slate-500 hover:bg-red-50 hover:text-red-600">
                    Hapus
                </button>
            `;
            container.appendChild(row);
        });

        document.getElementById('btn-add-step').addEventListener('click', () => {
            const container = document.getElementById('steps-container');
            const row = document.createElement('div');
            row.className = 'flex gap-2 dynamic-item';
            row.innerHTML = `
                <textarea name="steps[]" rows="2" required
                          placeholder="Tuliskan langkah berikutnya..."
                          class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-orange-500 focus:outline-none"></textarea>
                <button type="button" onclick="removeDynamicItem(this)"
                        class="rounded-xl border border-slate-200 px-3 text-xs text-slate-500 hover:bg-red-50 hover:text-red-600">
                    Hapus
                </button>
            `;
            container.appendChild(row);
        });
    </script>
</body>
</html>