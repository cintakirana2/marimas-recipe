
@props([
    'name' => 'image',
    'id' => null,
    'label' => 'Foto Resep',
    'required' => false,
    'accept' => 'image/jpeg,image/png,image/webp',
    'maxSizeMb' => 2,
    'buttonText' => 'Pilih Gambar',
    'helper' => 'JPG, PNG, atau WEBP (maks. 2 MB)',
    'previewClass' => 'max-h-64 w-full object-cover',
    'existingImage' => '',
    'showExistingImage' => false,
])

@php
    $inputId = $id ?? $name . '-input';
    $maxBytes = $maxSizeMb * 1024 * 1024;
    $hasExistingImage = $showExistingImage && !empty($existingImage);
@endphp

<div
    class="image-upload-wrapper w-full"
    data-max-bytes="{{ $maxBytes }}"
    data-max-mb="{{ $maxSizeMb }}"
    data-has-existing-image="{{ $hasExistingImage ? '1' : '0' }}"
>
    <label for="{{ $inputId }}"
        class="block text-sm font-bold text-slate-800 mb-1.5 cursor-pointer">
        {{ $label }}
        @if($required)
            <span class="text-rose-500">*</span>
        @endif
    </label>

    <input
        id="{{ $inputId }}"
        type="file"
        name="{{ $name }}"
        accept="{{ $accept }}"
        @if($required && !$hasExistingImage) required @endif
        class="sr-only upload-input"
    >

    <label for="{{ $inputId }}"
        class="upload-dropzone group flex flex-col sm:flex-row items-center gap-3.5 w-full rounded-2xl border-2 border-dashed border-orange-200 bg-orange-50/35 hover:bg-orange-50 hover:border-orange-400 p-4 transition-all duration-200 cursor-pointer">

        <div class="w-11 h-11 rounded-xl bg-white border border-orange-200/80 shadow-xs flex items-center justify-center text-orange-600 shrink-0 group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
            </svg>
        </div>

        <div class="flex-1 text-center sm:text-left min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2">
                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-xl bg-white border border-orange-200 text-xs font-bold text-orange-700 shadow-xs">
                    {{ $buttonText }}
                </span>

                <span class="upload-filename text-xs text-slate-500 truncate max-w-full">
                    {{ $hasExistingImage ? 'Menggunakan gambar saat ini' : 'Belum ada file dipilih (atau seret gambar ke sini)' }}
                </span>
            </div>

            <p class="text-[11px] text-slate-400 mt-1.5">
                {{ $helper }}
            </p>
        </div>
    </label>

    <p class="upload-error hidden mt-1.5 text-xs font-semibold text-rose-600"></p>

    <div class="upload-preview-wrap {{ $hasExistingImage ? '' : 'hidden' }} mt-3 relative">

        <img
            src="{{ $hasExistingImage ? $existingImage : '' }}"
            data-existing-src="{{ $existingImage }}"
            alt="Pratinjau {{ $label }}"
            class="upload-preview {{ $previewClass }} rounded-2xl border border-orange-100 shadow-xs bg-slate-50"
        >

        <button
            type="button"
            class="upload-remove absolute top-2.5 right-2.5 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-900/75 hover:bg-rose-600 text-white text-xs font-bold backdrop-blur-xs transition cursor-pointer"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6 18L18 6M6 6l12 12" />
            </svg>
            Hapus
        </button>
    </div>
</div>
