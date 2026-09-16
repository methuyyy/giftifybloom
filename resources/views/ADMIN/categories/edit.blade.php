@extends('admin.layouts.app')
@section('title', 'Edit Kategori')

@section('content')

{{-- Header --}}
<div class="flex items-center gap-3 mb-5">
    <a href="{{ route('admin.categories.index') }}"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Kategori</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">{{ $category->nama }}</p>
    </div>
</div>

<div class="max-w-lg">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6 flex flex-col gap-5">

            {{-- Preview --}}
            <div class="flex items-center gap-4 p-4 bg-[#faf5ff] rounded-xl border border-[#ede9fe]">
                <div id="iconPreview"
                     class="w-14 h-14 rounded-2xl bg-[#ede9fe] flex items-center justify-center text-3xl shrink-0 select-none">
                    {{ old('icon', $category->icon) ?: '📦' }}
                </div>
                <div>
                    <p id="namaPreview" class="font-bold text-gray-800 text-base leading-tight">
                        {{ old('nama', $category->nama) }}
                    </p>
                    <p class="text-xs text-[#a18bb5] mt-0.5">
                        {{ $category->products_count ?? $category->products()->count() }} produk dalam kategori ini
                    </p>
                </div>
            </div>

            {{-- Nama --}}
            <div>
                <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                    Nama Kategori <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama" id="namaInput"
                       value="{{ old('nama', $category->nama) }}"
                       placeholder="Contoh: Bouquet, Gift Box, Romantic Set..."
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Icon --}}
            <div>
                <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                    Icon Emoji
                    <span class="text-[#b3a7c2] font-normal ml-1">(opsional)</span>
                </label>
                <input type="text" name="icon" id="iconInput"
                       value="{{ old('icon', $category->icon) }}"
                       placeholder="💐"
                       maxlength="10"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <p class="text-[11px] text-[#b3a7c2] mt-1">Ketik atau paste emoji, misal: 💐 🎁 🌸 📦 💜</p>
                @error('icon')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Emoji shortcuts --}}
            <div>
                <p class="text-xs font-semibold text-[#6d2857] mb-2">Pilih Cepat</p>
                <div class="flex flex-wrap gap-2">
                    @foreach (['💐','🎁','🌸','📦','💜','✨','🌷','🌹','💝','🎀','🌺','🧸'] as $emoji)
                        <button type="button"
                                onclick="setEmoji('{{ $emoji }}')"
                                class="w-9 h-9 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] text-lg flex items-center justify-center transition-colors border-2 border-transparent hover:border-[#c4b5fd]
                                       {{ old('icon', $category->icon) === $emoji ? 'border-[#8b5cf6] bg-[#ede9fe]' : '' }}">
                            {{ $emoji }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Slug info --}}
            <div class="flex items-center gap-2 bg-[#faf5ff] rounded-xl px-3.5 py-2.5 border border-[#ede9fe]">
                <svg class="h-3.5 w-3.5 text-[#c4b5fd] shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/>
                </svg>
                <p class="text-xs text-[#a18bb5]">Slug: <span class="font-mono text-[#7c3aed]">{{ $category->slug }}</span></p>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-1">
                <button type="submit"
                        class="flex-1 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex-1 bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                    Batal
                </a>
            </div>

        </div>
    </form>
</div>

<script>
function setEmoji(emoji) {
    document.getElementById('iconInput').value = emoji;
    document.getElementById('iconPreview').textContent = emoji;
    // Update highlight
    document.querySelectorAll('[onclick^="setEmoji"]').forEach(function (btn) {
        btn.classList.remove('border-[#8b5cf6]', 'bg-[#ede9fe]');
        btn.classList.add('border-transparent');
    });
    event.currentTarget.classList.add('border-[#8b5cf6]', 'bg-[#ede9fe]');
    event.currentTarget.classList.remove('border-transparent');
}

document.getElementById('iconInput').addEventListener('input', function () {
    const val = this.value.trim();
    document.getElementById('iconPreview').textContent = val || '📦';
});

document.getElementById('namaInput').addEventListener('input', function () {
    const val = this.value.trim();
    document.getElementById('namaPreview').textContent = val || 'Nama Kategori';
});
</script>

@endsection
