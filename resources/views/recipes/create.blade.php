<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($recipe) && $recipe->exists ? 'Edit Resep' : 'Upload Resep' }} — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: opacity 0.24s ease;
        }

        body.page-leaving {
            opacity: 0.45;
        }

        @media (prefers-reduced-motion: reduce) {
            body {
                transition: none;
            }
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900 overflow-x-hidden">

    @php
    $isEdit = isset($recipe) && $recipe->exists;

    $reviewStatus = $isEdit
    ? ($recipe->review_status ?? ($recipe->is_published ? 'approved' : 'pending_review'))
    : null;

    $isAlreadyPublished = $isEdit && (
    (bool) $recipe->is_published ||
    in_array($reviewStatus, ['approved', 'published'], true)
    );

    $existingImagePath = $isEdit && !empty($recipe->image)
    ? public_path($recipe->image)
    : null;

    $existingImage = (
    $existingImagePath && file_exists($existingImagePath)
    ) ? asset($recipe->image) : '';

    $removeImageOld = old('remove_image', '0');

    $ingredientsList = old('ingredients');

    if ($ingredientsList === null) {
    $ingredientsList = (
    $isEdit &&
    $recipe->relationLoaded('ingredients') &&
    $recipe->ingredients->isNotEmpty()
    )
    ? $recipe->ingredients->sortBy('sort_order')->pluck('ingredient_name')->all()
    : [''];
    }

    $stepsList = old('steps');

    if ($stepsList === null) {
    $stepsList = (
    $isEdit &&
    $recipe->relationLoaded('steps') &&
    $recipe->steps->isNotEmpty()
    )
    ? $recipe->steps->sortBy('step_number')->pluck('instruction')->all()
    : [''];
    }

    $isImageRequired = !$isEdit ||
    $existingImage === '' ||
    $removeImageOld === '1';
    @endphp

    <nav class="sticky top-0 z-50 bg-white/85 backdrop-blur-lg border-b border-orange-100/90">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

            {{-- Logo --}}
            <a href="{{ route('recipes.index') }}" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('recipes.catalog') }}"
                    class="page-nav-link inline-flex items-center gap-1.5 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>

                    <span>Katalog</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">

        <div class="mb-7">
            <div class="flex flex-wrap items-center gap-2 mb-2.5">

                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-orange-700 bg-orange-100/80 px-3.5 py-1 rounded-full">
                    {{ $isEdit ? 'Perbarui Kreasi' : 'Bagikan Kreasi' }}
                </span>

                @if ($isEdit)

                @if ($reviewStatus === 'pending_re_review')
                <span class="inline-flex items-center text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-200">
                    Menunggu Review Ulang
                </span>

                @elseif ($reviewStatus === 'pending_review')
                <span class="inline-flex items-center text-xs font-bold px-3 py-1 rounded-full bg-sky-100 text-sky-800 border border-sky-200">
                    Menunggu Review
                </span>

                @elseif ($reviewStatus === 'rejected')
                <span class="inline-flex items-center text-xs font-bold px-3 py-1 rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                    Ditolak
                </span>

                @elseif ($isAlreadyPublished)
                <span class="inline-flex items-center text-xs font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                    Terbit
                </span>
                @endif

                @if (!empty($recipe->last_edited_at))
                <span class="inline-flex items-center text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700">
                    Diperbarui {{ \Illuminate\Support\Carbon::parse($recipe->last_edited_at)->diffForHumans() }}
                </span>
                @endif

                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                {{ $isEdit ? 'Edit Resep' : 'Upload Resep Baru' }}
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                @if ($isAlreadyPublished)
                Resep ini sudah terbit. Menyimpan perubahan akan mengubah statusnya menjadi
                <strong>Menunggu Review Ulang</strong> oleh admin.
                @else
                Tulis bahan dan langkah pembuatan dengan jelas supaya mudah diikuti siapa saja.
                @endif
            </p>
        </div>

        @if (session('error'))
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 shadow-xs">
            <p class="font-bold">{{ session('error') }}</p>
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-700 shadow-xs">

            <p class="font-bold mb-1.5">
                Ada beberapa data yang perlu diperbaiki:
            </p>

            <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
        @endif

        <form id="recipe-form"
            data-is-edit="{{ $isEdit ? '1' : '0' }}"
            data-has-image="{{ $existingImage !== '' ? '1' : '0' }}"
            action="{{ $isEdit ? route('recipes.update', $recipe) : route('recipes.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-7 bg-white p-5 sm:p-8 rounded-3xl shadow-sm border border-orange-100/90">

            @csrf

            @if ($isEdit)
            @method('PUT')
            @endif

            <input type="hidden"
                name="remove_image"
                id="remove-image-input"
                value="{{ $removeImageOld }}">

            <div class="space-y-4">

                <h2 class="text-lg font-extrabold text-slate-900">
                    Informasi Utama
                </h2>

                <div>
                    <label for="title"
                        class="block text-sm font-bold text-slate-700 mb-1.5">
                        Judul Resep
                    </label>

                    <input id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $isEdit ? $recipe->title : '') }}"
                        required
                        maxlength="150"
                        placeholder="Contoh: Es Mangga Susu Segar"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">
                </div>

                <div>
                    <label for="description"
                        class="block text-sm font-bold text-slate-700 mb-1.5">
                        Deskripsi
                    </label>

                    <textarea id="description"
                        name="description"
                        rows="3"
                        required
                        maxlength="1000"
                        placeholder="Ceritakan singkat tentang kreasi resep ini..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">{{ old('description', $isEdit ? $recipe->description : '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label for="prep_time"
                            class="block text-sm font-bold text-slate-700 mb-1.5">
                            Waktu Persiapan (menit)
                        </label>

                        <input id="prep_time"
                            type="number"
                            name="prep_time"
                            min="1"
                            value="{{ old('prep_time', $isEdit ? ($recipe->prep_time_minutes ?? 15) : 15) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="servings"
                            class="block text-sm font-bold text-slate-700 mb-1.5">
                            Porsi (orang)
                        </label>

                        <input id="servings"
                            type="number"
                            name="servings"
                            min="1"
                            value="{{ old('servings', $isEdit ? $recipe->servings : 2) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">
                    </div>

                </div>

                <x-image-upload
                    name="image"
                    id="image-input"
                    label="Gambar Resep"
                    buttonText="Pilih Gambar Resep"
                    :required="$isImageRequired"
                    :existing-image="$existingImage"
                    :show-existing-image="$existingImage !== '' && $removeImageOld !== '1'" />

            </div>

            <div class="space-y-3 pt-6 border-t border-slate-100">

                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-extrabold text-slate-900">
                        Bahan-Bahan
                    </h2>

                    <button type="button"
                        id="btn-add-ingredient"
                        class="rounded-xl bg-orange-50 border border-orange-200/80 px-3.5 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition cursor-pointer">
                        + Tambah Bahan
                    </button>
                </div>

                <div id="ingredients-container" class="space-y-2.5">

                    @foreach ($ingredientsList as $ingredient)
                    <div class="flex gap-2 dynamic-item">

                        <input type="text"
                            name="ingredients[]"
                            value="{{ $ingredient }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: 1 sachet Marimas rasa Mangga"
                            class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">

                        <button type="button"
                            data-remove-item
                            class="rounded-xl border border-slate-200 px-3.5 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer">
                            Hapus
                        </button>

                    </div>
                    @endforeach

                </div>
            </div>

            <div class="space-y-3 pt-6 border-t border-slate-100">

                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-extrabold text-slate-900">
                        Langkah Pembuatan
                    </h2>

                    <button type="button"
                        id="btn-add-step"
                        class="rounded-xl bg-orange-50 border border-orange-200/80 px-3.5 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition cursor-pointer">
                        + Tambah Langkah
                    </button>
                </div>

                <div id="steps-container" class="space-y-2.5">

                    @foreach ($stepsList as $index => $step)
                    <div class="flex items-start gap-2.5 dynamic-item">

                        <span class="step-number mt-2.5 w-6 h-6 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>

                        <textarea name="steps[]"
                            rows="2"
                            required
                            maxlength="1000"
                            placeholder="Tuliskan langkah pembuatan..."
                            class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">{{ $step }}</textarea>

                        <button type="button"
                            data-remove-item
                            class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer">
                            Hapus
                        </button>

                    </div>
                    @endforeach

                </div>
            </div>

            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row justify-end gap-3">

                <a href="{{ route('recipes.saved') }}"
                    class="page-nav-link text-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 px-6 py-2.5 text-sm font-extrabold text-white shadow-md shadow-orange-600/20 transition cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Resep' }}
                </button>

            </div>

        </form>
    </main>

    @if (session('pending_review'))
    <div id="review-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="review-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/55 backdrop-blur-xs opacity-0 transition-opacity duration-200 ease-out">

        <div id="review-modal-card"
            style="transition-timing-function: cubic-bezier(0.34, 1.56, 0.64, 1);"
            class="w-full max-w-md bg-white rounded-3xl border border-orange-100 shadow-2xl shadow-orange-950/15 p-6 sm:p-7 text-center space-y-4 opacity-0 scale-90 translate-y-4 transition-all duration-300">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100 text-orange-600 border border-orange-200/70 flex items-center justify-center mx-auto shadow-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="space-y-1.5">
                <h2 id="review-modal-title" class="text-lg sm:text-xl font-extrabold text-slate-900">
                    Sedang Dikaji Admin
                </h2>

                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ session('pending_review') }}
                </p>
            </div>

            <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-center gap-2.5">
                <a href="{{ route('recipes.catalog') }}"
                    class="page-nav-link flex-1 whitespace-nowrap inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-200 bg-white text-slate-700 hover:bg-orange-50/60 hover:border-orange-200 hover:text-orange-700 hover:-translate-y-0.5 active:scale-[0.97] transition-all duration-150">
                    Ke Katalog
                </a>

                <button type="button"
                    id="close-review-modal"
                    class="flex-1 whitespace-nowrap inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white shadow-sm shadow-orange-500/25 hover:shadow-md hover:shadow-orange-500/30 hover:-translate-y-0.5 active:scale-[0.97] transition-all duration-150 cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
    @endif

    <footer class="bg-white border-t border-slate-200/70 py-4 sm:py-6 px-4 text-center text-xs text-slate-500">
        <p class="leading-relaxed">
            © {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.
        </p>
    </footer>

    <script>
        const recipeForm = document.getElementById('recipe-form');

        const isEditMode = recipeForm ?
            recipeForm.dataset.isEdit === '1' :
            false;

        const removeImageInput = document.getElementById('remove-image-input');

        document.querySelectorAll('a.page-nav-link').forEach((link) => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href') || '';

                if (
                    e.metaKey ||
                    e.ctrlKey ||
                    e.shiftKey ||
                    e.altKey ||
                    link.target === '_blank' ||
                    href.startsWith('#') ||
                    href.startsWith('javascript:')
                ) {
                    return;
                }

                document.body.classList.add('page-leaving');
            });
        });

        const ingredientsContainer = document.getElementById('ingredients-container');
        const stepsContainer = document.getElementById('steps-container');

        function refreshStepNumbers() {
            stepsContainer.querySelectorAll('.step-number').forEach((badge, idx) => {
                badge.textContent = idx + 1;
            });
        }

        function handleDynamicContainerClick(e) {
            const removeBtn = e.target.closest('[data-remove-item]');

            if (!removeBtn) return;

            const container = e.currentTarget;
            const item = removeBtn.closest('.dynamic-item');

            if (item && container.querySelectorAll('.dynamic-item').length > 1) {
                item.remove();
                refreshStepNumbers();
            }
        }

        ingredientsContainer.addEventListener('click', handleDynamicContainerClick);
        stepsContainer.addEventListener('click', handleDynamicContainerClick);

        document.getElementById('btn-add-ingredient').addEventListener('click', () => {

            const row = document.createElement('div');
            row.className = 'flex gap-2 dynamic-item';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'ingredients[]';
            input.required = true;
            input.maxLength = 255;
            input.placeholder = 'Contoh: Es batu secukupnya';

            input.className = 'flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition';

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.setAttribute('data-remove-item', '');
            delBtn.textContent = 'Hapus';

            delBtn.className = 'rounded-xl border border-slate-200 px-3.5 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer';

            row.append(input, delBtn);
            ingredientsContainer.appendChild(row);
        });

        document.getElementById('btn-add-step').addEventListener('click', () => {

            const row = document.createElement('div');
            row.className = 'flex items-start gap-2.5 dynamic-item';

            const badge = document.createElement('span');
            badge.className = 'step-number mt-2.5 w-6 h-6 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold flex items-center justify-center shrink-0';
            badge.textContent = stepsContainer.querySelectorAll('.dynamic-item').length + 1;

            const textarea = document.createElement('textarea');
            textarea.name = 'steps[]';
            textarea.rows = 2;
            textarea.required = true;
            textarea.maxLength = 1000;
            textarea.placeholder = 'Tuliskan langkah berikutnya...';

            textarea.className = 'flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition';

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.setAttribute('data-remove-item', '');
            delBtn.textContent = 'Hapus';

            delBtn.className = 'rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer';

            row.append(badge, textarea, delBtn);
            stepsContainer.appendChild(row);

            refreshStepNumbers();
        });

        // Upload dan preview gambar
        document.querySelectorAll('.image-upload-wrapper').forEach((wrapper) => {

            const input = wrapper.querySelector('.upload-input');
            const filenameEl = wrapper.querySelector('.upload-filename');
            const errorEl = wrapper.querySelector('.upload-error');
            const previewWrap = wrapper.querySelector('.upload-preview-wrap');
            const previewImg = wrapper.querySelector('.upload-preview');
            const removeBtn = wrapper.querySelector('.upload-remove');

            const maxBytes = Number(wrapper.dataset.maxBytes || 2097152);
            const maxMb = wrapper.dataset.maxMb || 2;

            const hasComponentExistingImage =
                wrapper.dataset.hasExistingImage === '1';

            const existingImageSrc =
                previewImg?.dataset.existingSrc || '';

            const defaultText = filenameEl ?
                filenameEl.textContent.trim() :
                'Belum ada file dipilih';

            const showError = (message) => {
                if (!errorEl) return;

                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            };

            const clearError = () => {
                if (!errorEl) return;

                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            };

            const resetUpload = (removeExisting = false) => {

                if (input) {
                    input.value = '';
                }

                clearError();

                if (
                    removeExisting &&
                    isEditMode &&
                    hasComponentExistingImage
                ) {
                    if (removeImageInput) {
                        removeImageInput.value = '1';
                    }

                    if (filenameEl) {
                        filenameEl.textContent = 'Gambar lama akan dihapus';
                    }

                    if (previewImg) {
                        previewImg.src = '';
                    }

                    if (previewWrap) {
                        previewWrap.classList.add('hidden');
                    }

                    if (input) {
                        input.required = true;
                    }

                    return;
                }

                if (removeImageInput) {
                    removeImageInput.value = '0';
                }

                if (hasComponentExistingImage && existingImageSrc) {

                    if (filenameEl) {
                        filenameEl.textContent = 'Menggunakan gambar saat ini';
                    }

                    if (previewImg) {
                        previewImg.src = existingImageSrc;
                    }

                    if (previewWrap) {
                        previewWrap.classList.remove('hidden');
                    }

                } else {

                    if (filenameEl) {
                        filenameEl.textContent = defaultText;
                    }

                    if (previewImg) {
                        previewImg.src = '';
                    }

                    if (previewWrap) {
                        previewWrap.classList.add('hidden');
                    }
                }

                if (input) {
                    input.required = !hasComponentExistingImage;
                }
            };

            const handleFile = (file) => {

                clearError();

                if (!file) {
                    resetUpload();
                    return;
                }

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    resetUpload(false);
                    showError('Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.');
                    return;
                }

                if (file.size > maxBytes) {
                    resetUpload(false);
                    showError(`Ukuran file terlalu besar. Maksimal ${maxMb} MB.`);
                    return;
                }

                if (removeImageInput) {
                    removeImageInput.value = '0';
                }

                if (input) {
                    input.required = false;
                }

                const sizeKb = file.size < 1024 * 1024 ?
                    `${Math.round(file.size / 1024)} KB` :
                    `${(file.size / (1024 * 1024)).toFixed(2)} MB`;

                if (filenameEl) {
                    filenameEl.textContent = `${file.name} (${sizeKb})`;
                }

                const reader = new FileReader();

                reader.onload = (e) => {
                    if (previewImg && previewWrap) {
                        previewImg.src = e.target.result;
                        previewWrap.classList.remove('hidden');
                    }
                };

                reader.readAsDataURL(file);
            };

            input?.addEventListener('change', (e) => {
                handleFile(e.target.files[0]);
            });

            removeBtn?.addEventListener('click', () => {
                resetUpload(true);
            });

            // Drag and drop gambar
            const dropzone = wrapper.querySelector('.upload-dropzone');

            if (dropzone && input) {

                ['dragenter', 'dragover'].forEach((eventName) => {
                    dropzone.addEventListener(eventName, (e) => {
                        e.preventDefault();

                        dropzone.classList.add(
                            'border-orange-500',
                            'bg-orange-100/60'
                        );
                    });
                });

                ['dragleave', 'drop'].forEach((eventName) => {
                    dropzone.addEventListener(eventName, (e) => {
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

                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);

                    input.files = dataTransfer.files;

                    handleFile(file);
                });
            }
        });

        // Modal pemberitahuan review
        const reviewModal = document.getElementById('review-modal');

        if (reviewModal) {
            const card = document.getElementById('review-modal-card');
            const closeBtn = document.getElementById('close-review-modal');
            let isClosing = false;

            requestAnimationFrame(() => {
                reviewModal.classList.remove('opacity-0');
                card?.classList.remove('opacity-0', 'scale-90', 'translate-y-4');
                card?.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });

            const closeModal = () => {
                if (isClosing) return;
                isClosing = true;

                reviewModal.classList.add('opacity-0');
                card?.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
                card?.classList.add('opacity-0', 'scale-90', 'translate-y-4');

                setTimeout(() => {
                    reviewModal.remove();
                }, 220);
            };

            closeBtn?.addEventListener('click', closeModal);

            reviewModal.addEventListener('click', (e) => {
                if (card && !card.contains(e.target)) {
                    closeModal();
                }
            });

            const handleKeyDown = (e) => {
                if (e.key === 'Escape') {
                    document.removeEventListener('keydown', handleKeyDown);
                    closeModal();
                }
            };

            document.addEventListener('keydown', handleKeyDown);
        }
    </script>

</body>

</html>