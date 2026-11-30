﻿@extends('admin.layouts.app')
@section('title', 'Tambah Produk')

@section('content')

{{-- Header --}}
<div class="flex items-center gap-3 mb-5">
    <a href="{{ route('admin.products.index') }}"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Tambah Produk</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Isi detail produk baru di bawah ini.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" data-ajax data-ajax-success="redirect">
    @csrf

    <div class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-5">

        {{-- Left: Detail Produk --}}
        <div class="flex flex-col gap-5">

            {{-- Info Dasar --}}
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <h2 class="text-sm font-bold text-gray-800 mb-4">Informasi Produk</h2>

                <div class="flex flex-col gap-4">
                    {{-- Nama --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                            Nama Produk <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                               placeholder="Contoh: Sweet Bloom Bouquet"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                      {{ $errors->has('nama') ? 'border-red-400' : 'border-[#ede9fe]' }}
                                      placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                            Kategori <span class="text-red-400">*</span>
                        </label>
                        <select name="category_id"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                       {{ $errors->has('category_id') ? 'border-red-400' : 'border-[#ede9fe]' }}
                                       text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all">
                            <option value="">— Pilih Kategori —</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga & Stok --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                                Harga (Rp) <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="harga" value="{{ old('harga') }}"
                                   min="0" step="500" placeholder="150000"
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                          {{ $errors->has('harga') ? 'border-red-400' : 'border-[#ede9fe]' }}
                                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                            @error('harga')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                                Stok <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="stok" value="{{ old('stok', 0) }}"
                                   min="0" placeholder="0"
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                          {{ $errors->has('stok') ? 'border-red-400' : 'border-[#ede9fe]' }}
                                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                            @error('stok')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="4"
                                  placeholder="Tuliskan deskripsi produk..."
                                  class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                         placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all resize-none">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

        </div>

        {{-- Right: Upload Gambar --}}
        <div class="flex flex-col gap-5">

            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <h2 class="text-sm font-bold text-gray-800 mb-1">Foto Produk</h2>
                <p class="text-xs text-[#a18bb5] mb-4">Maksimal 5 foto. Format JPG, PNG, atau WebP. Maks. 2 MB per foto. Setiap foto akan dipotong 1:1 (1000 × 1000 px).</p>

                {{-- Drop zone --}}
                <div id="dropzone"
                     class="border-2 border-dashed border-[#d4b8ff] rounded-xl p-6 text-center cursor-pointer hover:border-[#8b5cf6] hover:bg-[#faf5ff] transition-all"
                     onclick="document.getElementById('imageInput').click()">
                    <svg class="h-10 w-10 mx-auto mb-2 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                    </svg>
                    <p class="text-sm text-[#8b7aa0] font-medium">Klik atau seret foto ke sini</p>
                    <p class="text-xs text-[#c4b5fd] mt-1">Bisa pilih lebih dari satu foto</p>
                </div>
                <input type="file" id="imageInput" name="images[]" multiple accept="image/*" class="hidden"/>

                {{-- Preview grid --}}
                <div id="previewGrid" class="grid grid-cols-3 gap-2 mt-4 hidden"></div>

                {{-- Hidden input thumbnail index --}}
                <input type="hidden" name="thumbnail" id="thumbnailInput" value="0"/>

                <p id="thumbnailHint" class="text-[11px] text-[#a18bb5] mt-2 hidden">
                    ✨ Klik foto untuk jadikan thumbnail utama.
                </p>

                @error('images')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col gap-2">
                <button type="submit"
                        class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="w-full bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                    Batal
                </a>
            </div>

        </div>
    </div>
</form>

<script>
(function () {
    const input      = document.getElementById('imageInput');
    const grid       = document.getElementById('previewGrid');
    const thumbInput = document.getElementById('thumbnailInput');
    const hint       = document.getElementById('thumbnailHint');
    const MAX        = 5;
    let files        = [];

    input.addEventListener('change', async function () {
        const selected = Array.from(this.files).slice(0, MAX - files.length);
        this.value = '';
        // Setiap foto dipotong 1:1 dulu sebelum ditambahkan
        for (let i = 0; i < selected.length; i++) {
            if (files.length >= MAX) { break; }
            const cropped = window.GiftifyCropper
                ? await window.GiftifyCropper.crop(selected[i], i, selected.length)
                : selected[i];
            if (cropped) { files.push(cropped); }
        }
        renderPreviews();
        // Rebuild DataTransfer so the input always has the combined file list
        rebuildInput();
    });

    function renderPreviews() {
        grid.innerHTML = '';
        if (files.length === 0) {
            grid.classList.add('hidden');
            hint.classList.add('hidden');
            return;
        }
        grid.classList.remove('hidden');
        hint.classList.remove('hidden');
        const currentThumb = parseInt(thumbInput.value) || 0;

        files.forEach(function (file, i) {
            const url = URL.createObjectURL(file);
            const wrap = document.createElement('div');
            wrap.className = 'relative group cursor-pointer rounded-xl overflow-hidden border-2 transition-all ' +
                (i === currentThumb ? 'border-[#8b5cf6]' : 'border-transparent hover:border-[#c4b5fd]');
            wrap.innerHTML =
                '<img src="' + url + '" class="w-full aspect-square object-cover"/>' +
                (i === currentThumb
                    ? '<div class="absolute top-1 left-1 bg-[#8b5cf6] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md">Utama</div>'
                    : '') +
                '<button type="button" data-idx="' + i + '" class="remove-btn absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full text-xs font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">×</button>';

            wrap.addEventListener('click', function (e) {
                if (e.target.closest('.remove-btn')) return;
                thumbInput.value = i;
                renderPreviews();
                rebuildInput();
            });

            wrap.querySelector('.remove-btn').addEventListener('click', function () {
                files.splice(i, 1);
                if (parseInt(thumbInput.value) >= files.length) {
                    thumbInput.value = 0;
                }
                renderPreviews();
                rebuildInput();
            });

            grid.appendChild(wrap);
        });
    }

    function rebuildInput() {
        const dt = new DataTransfer();
        files.forEach(function (f) { dt.items.add(f); });
        input.files = dt.files;
    }
})();
</script>

@endsection

@section('body-modals')
    <x-image-cropper />
@endsection
