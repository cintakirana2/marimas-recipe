<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Resep — Marimas Recipe</title>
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

        @keyframes backdropFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes backdropFadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }

        @keyframes modalPopIn {
            from {
                opacity: 0;
                transform: translateY(14px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes modalPopOut {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(10px) scale(0.96);
            }
        }

        .modal-backdrop-enter {
            animation: backdropFadeIn 0.26s ease-out both;
        }

        .modal-backdrop-leave {
            animation: backdropFadeOut 0.2s ease-in forwards;
        }

        .modal-card-enter {
            animation: modalPopIn 0.34s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .modal-card-leave {
            animation: modalPopOut 0.2s cubic-bezier(0.4, 0, 1, 1) forwards;
        }

        @media (prefers-reduced-motion: reduce) {
            body {
                transition: none;
            }

            .modal-backdrop-enter,
            .modal-backdrop-leave,
            .modal-card-enter,
            .modal-card-leave {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-[#FFFDF9] text-slate-800 antialiased selection:bg-orange-200 selection:text-orange-900 overflow-x-hidden">
    <nav class="sticky top-0 z-40 bg-white/85 backdrop-blur-lg border-b border-orange-100/90">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('recipes.index') }}" class="page-nav-link flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>
                <span class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>

            <a href="{{ route('recipes.catalog') }}"
                class="page-nav-link inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                <span>Katalog</span>
            </a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto py-8 sm:py-10 px-4 sm:px-6">
        <div class="mb-7">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-orange-700 bg-orange-100/80 px-3.5 py-1 rounded-full mb-2.5">
                Bagikan Kreasi
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Upload Resep Baru</h1>
            <p class="text-sm text-slate-500 mt-1">
                Tulis bahan dan langkah pembuatan dengan jelas supaya mudah diikuti siapa saja.
            </p>
        </div>

        @if (session('error'))
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 shadow-xs">
            <p class="font-bold">{{ session('error') }}</p>
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-700 shadow-xs">
            <p class="font-bold mb-1.5">Ada beberapa data yang perlu diperbaiki:</p>
            <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-7 bg-white p-5 sm:p-8 rounded-3xl shadow-sm border border-orange-100/90">
            @csrf

            <div class="space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900">Informasi Utama</h2>

                <div>
                    <label for="title" class="block text-sm font-bold text-slate-700 mb-1.5">Judul Resep</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required maxlength="120"
                        placeholder="Contoh: Es Mangga Susu Segar"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">
                </div>

                <div>
                    <label for="description" class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" required maxlength="1000"
                        placeholder="Ceritakan singkat tentang kreasi resep ini..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">{{ old('description') }}</textarea>
                </div>

                <x-image-upload
                    name="image"
                    id="image-input"
                    label="Gambar Resep"
                    buttonText="Pilih Gambar Resep"
                    :required="true" />
            </div>

            <div class="space-y-3 pt-6 border-t border-slate-100">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-extrabold text-slate-900">Bahan-Bahan</h2>
                    <button type="button" id="btn-add-ingredient"
                        class="rounded-xl bg-orange-50 border border-orange-200/80 px-3.5 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition cursor-pointer">
                        + Tambah Bahan
                    </button>
                </div>

                <div id="ingredients-container" class="space-y-2.5">
                    @foreach (old('ingredients', ['']) as $ingredient)
                    <div class="flex gap-2 dynamic-item">
                        <input type="text" name="ingredients[]" value="{{ $ingredient }}" required maxlength="150"
                            placeholder="Contoh: 1 sachet Marimas rasa Mangga"
                            class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">
                        <button type="button" onclick="removeDynamicItem(this)"
                            class="rounded-xl border border-slate-200 px-3.5 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer">
                            Hapus
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-3 pt-6 border-t border-slate-100">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-extrabold text-slate-900">Langkah Pembuatan</h2>
                    <button type="button" id="btn-add-step"
                        class="rounded-xl bg-orange-50 border border-orange-200/80 px-3.5 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition cursor-pointer">
                        + Tambah Langkah
                    </button>
                </div>

                <div id="steps-container" class="space-y-2.5">
                    @foreach (old('steps', ['']) as $index => $step)
                    <div class="flex items-start gap-2.5 dynamic-item">
                        <span class="step-number mt-2.5 w-6 h-6 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <textarea name="steps[]" rows="2" required maxlength="1000"
                            placeholder="Tuliskan langkah pembuatan..."
                            class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition">{{ $step }}</textarea>
                        <button type="button" onclick="removeDynamicItem(this)"
                            class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer">
                            Hapus
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('recipes.catalog') }}"
                    class="page-nav-link text-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 px-6 py-2.5 text-sm font-extrabold text-white shadow-md shadow-orange-600/20 transition cursor-pointer">
                    Simpan Resep
                </button>
            </div>
        </form>
    </main>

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

        function refreshStepNumbers() {
            document.querySelectorAll('#steps-container .step-number').forEach((badge, idx) => {
                badge.textContent = idx + 1;
            });
        }

        function removeDynamicItem(btn) {
            const container = btn.closest('#ingredients-container, #steps-container');
            if (container && container.querySelectorAll('.dynamic-item').length > 1) {
                btn.closest('.dynamic-item').remove();
                refreshStepNumbers();
            }
        }

        document.getElementById('btn-add-ingredient').addEventListener('click', () => {
            const container = document.getElementById('ingredients-container');
            const row = document.createElement('div');
            row.className = 'flex gap-2 dynamic-item';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'ingredients[]';
            input.required = true;
            input.maxLength = 150;
            input.placeholder = 'Contoh: Es batu secukupnya';
            input.className = 'flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition';

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.textContent = 'Hapus';
            delBtn.className = 'rounded-xl border border-slate-200 px-3.5 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer';
            delBtn.addEventListener('click', () => removeDynamicItem(delBtn));

            row.append(input, delBtn);
            container.appendChild(row);
        });

        document.getElementById('btn-add-step').addEventListener('click', () => {
            const container = document.getElementById('steps-container');
            const row = document.createElement('div');
            row.className = 'flex items-start gap-2.5 dynamic-item';

            const badge = document.createElement('span');
            badge.className = 'step-number mt-2.5 w-6 h-6 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold flex items-center justify-center shrink-0';
            badge.textContent = container.querySelectorAll('.dynamic-item').length + 1;

            const textarea = document.createElement('textarea');
            textarea.name = 'steps[]';
            textarea.rows = 2;
            textarea.required = true;
            textarea.maxLength = 1000;
            textarea.placeholder = 'Tuliskan langkah berikutnya...';
            textarea.className = 'flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 focus:outline-none transition';

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.textContent = 'Hapus';
            delBtn.className = 'rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer';
            delBtn.addEventListener('click', () => removeDynamicItem(delBtn));

            row.append(badge, textarea, delBtn);
            container.appendChild(row);
            refreshStepNumbers();
        });

        const previewWrap = document.getElementById('image-preview-wrap');
        const previewImg = document.getElementById('image-preview');

        imageInput.addEventListener('change', () => {
            const file = imageInput.files && imageInput.files[0];
            if (!file) {
                previewWrap.classList.add('hidden');
                previewImg.src = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewWrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>

    @if (session('pending_review'))
    <div id="review-modal"
        class="modal-backdrop-enter fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs">
        <div id="review-modal-card"
            class="modal-card-enter w-full max-w-md bg-white rounded-3xl border border-orange-100 shadow-xl p-6 sm:p-7 text-center space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="space-y-1.5">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                    Sedang Dikaji Admin
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ session('pending_review') }}
                </p>
            </div>

            <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5">
                <a href="{{ route('recipes.catalog') }}"
                    class="page-nav-link w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                    Ke Katalog
                </a>
                <button type="button" id="close-review-modal"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-700 hover:to-amber-600 text-white shadow-sm active:scale-[0.98] transition-all cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('review-modal');
            const card = document.getElementById('review-modal-card');
            const closeBtn = document.getElementById('close-review-modal');
            let isClosing = false;

            const closeModal = () => {
                if (!modal || !card || isClosing) return;
                isClosing = true;
                modal.classList.remove('modal-backdrop-enter');
                card.classList.remove('modal-card-enter');
                modal.classList.add('modal-backdrop-leave');
                card.classList.add('modal-card-leave');

                setTimeout(() => {
                    modal.remove();
                }, 200);
            };

            closeBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (card && !card.contains(e.target)) {
                    closeModal();
                }
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });
        })();
    </script>
    @endif

    <script>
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
            const defaultText = filenameEl ? filenameEl.textContent.trim() : 'Belum ada file dipilih';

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

            input?.addEventListener('change', (e) => handleFile(e.target.files[0]));
            removeBtn?.addEventListener('click', resetUpload);

            if (dropzone && input) {
                ['dragenter', 'dragover'].forEach((evt) => {
                    dropzone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        dropzone.classList.add('border-orange-500', 'bg-orange-100/60');
                    });
                });

                ['dragleave', 'drop'].forEach((evt) => {
                    dropzone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        dropzone.classList.remove('border-orange-500', 'bg-orange-100/60');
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
    </script>
</body>

</html>