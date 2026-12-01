@extends('SUPER_ADMIN.layouts.app')
@section('title', 'Edit Admin — ' . $admin->nama)

@section('content')

<div class="flex items-center gap-3 mb-5">
    <a href="{{ route('super_admin.admins.index') }}"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Admin</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">{{ $admin->nama }} &bull; {{ $admin->username }}</p>
    </div>
</div>

<div class="max-w-xl">
    <form method="POST" action="{{ route('super_admin.admins.update', $admin) }}" data-ajax data-ajax-success="redirect" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6 flex flex-col gap-4">

            <div class="flex items-center gap-2 pb-2 border-b border-[#f0e8ff]">
                <span class="text-base">🛡️</span>
                <h2 class="text-sm font-bold text-gray-800">Perbarui Data Admin</h2>
            </div>

            {{-- Nama --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama', $admin->nama) }}"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('nama') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Username --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Username <span class="text-red-400">*</span>
                </label>
                <input type="text" name="username" value="{{ old('username', $admin->username) }}"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('username') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Email <span class="text-red-400">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('email') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- No HP --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    No. Handphone
                    <span class="text-[#b3a7c2] font-normal ml-1">(opsional)</span>
                </label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $admin->no_hp) }}"
                       placeholder="08123456789"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Status Verifikasi / Aktif --}}
            <div class="flex items-center gap-3 p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                <input type="checkbox" id="is_verified" name="is_verified" value="1"
                       {{ old('is_verified', $admin->is_verified) ? 'checked' : '' }}
                       class="h-4 w-4 rounded text-[#7c3aed] focus:ring-[#7c3aed] border-gray-300"/>
                <label for="is_verified" class="text-xs font-semibold text-[#5b21b6] cursor-pointer">
                    Status Akun Aktif / Terverifikasi
                </label>
            </div>

            <hr class="border-[#f0e8ff] my-1"/>

            <div class="flex items-center gap-2 pb-2 border-b border-[#f0e8ff]">
                <span class="text-base">🏬</span>
                <h2 class="text-sm font-bold text-gray-800">Informasi Toko</h2>
            </div>

            {{-- Nama Toko --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Nama Toko <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama_toko" value="{{ old('nama_toko', $admin->store?->nama) }}"
                       placeholder="Contoh: Bloom Florist"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('nama_toko') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('nama_toko') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Username Toko --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Username Toko <span class="text-red-400">*</span>
                </label>
                <input type="text" name="username_toko" value="{{ old('username_toko', $admin->store?->username) }}"
                       placeholder="bloomflorist"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('username_toko') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('username_toko') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Logo Toko --}}
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Logo Toko
                    <span class="text-[#b3a7c2] font-normal ml-1">(opsional, maks 2MB)</span>
                </label>
                @if ($admin->store?->logoUrl())
                    <div class="flex items-center gap-3 mb-2">
                        <img src="{{ $admin->store->logoUrl() }}" alt="Logo {{ $admin->store->nama }}"
                             class="h-12 w-12 rounded-xl object-cover border border-[#ede9fe]"/>
                        <span class="text-xs text-[#a18bb5]">Logo saat ini. Unggah file baru untuk mengganti.</span>
                    </div>
                @endif
                <input type="file" name="logo_toko" accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="w-full text-xs text-[#8b7aa0] rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('logo_toko') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              p-1.5 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0
                              file:text-xs file:font-semibold file:bg-[#ede9fe] file:text-[#7c3aed] hover:file:bg-[#ddd6fe]"/>
                @error('logo_toko') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <hr class="border-[#f0e8ff] my-1"/>

            {{-- Ganti Password (Opsional) --}}
            <div>
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ganti Password (Kosongkan jika tidak diubah)</h3>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Password Baru
                </label>
                <input type="password" name="password"
                       placeholder="Minimal 8 karakter"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              {{ $errors->has('password') ? 'border-red-400' : 'border-[#ede9fe]' }}
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#f0e8ff]">
                <a href="{{ route('super_admin.admins.index') }}"
                   class="px-4 py-2.5 text-sm font-semibold text-[#8b7aa0] hover:bg-[#f5f0ff] rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
                    Perbarui Data Admin
                </button>
            </div>

        </div>
    </form>
</div>

@endsection
