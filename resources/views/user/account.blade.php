<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Akun Saya — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-gradient-to-br from-[#f5efff] via-[#fbf6ff] to-[#fff5f0] antialiased min-h-screen w-full overflow-x-hidden">

    <x-navbar />

    <section class="w-full py-8 sm:py-10 lg:py-14 z-10 relative">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">

            <!-- Page Header -->
            <div class="mb-6 sm:mb-8">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#2d1532] tracking-tight leading-tight">Profil</h1>
                <p class="text-sm sm:text-base text-[#8b7aa0] font-medium mt-1">Kelola Informasi akun dan data pribadi Anda.</p>
            </div>

            <div class="w-full grid grid-cols-1 lg:grid-cols-[220px_1fr_300px] gap-5 lg:gap-6 items-start">

                <!-- =========================================== -->
                <!-- SIDEBAR KIRI: NAVIGASI AKUN                -->
                <!-- Desktop: vertical sidebar | Mobile: tab strip -->
                <!-- =========================================== -->

                {{-- Mobile tab strip (visible < lg) --}}
                <div class="lg:hidden w-full overflow-x-auto pb-1" style="-webkit-overflow-scrolling:touch; scrollbar-width:none;">
                    <div class="flex gap-2 min-w-max">
                        @php
                            $mobileTabs = [
                                ['id' => 'profil',    'label' => 'Profil'],
                                ['id' => 'keamanan',  'label' => 'Keamanan'],
                                ['id' => 'pesanan',   'label' => 'Pesanan'],
                                ['id' => 'wishlist',  'label' => 'Wishlist'],
                            ];
                        @endphp
                        @foreach ($mobileTabs as $mt)
                            <button type="button"
                                    data-tab="{{ $mt['id'] }}"
                                    class="mobile-tab-btn px-4 py-2 rounded-full text-sm font-bold border-2 transition-all whitespace-nowrap
                                           {{ $loop->first ? 'bg-[#6d2857] text-white border-[#6d2857]' : 'bg-white text-[#504068] border-[#d9c7ee] hover:border-[#8b5cf6] hover:text-[#6d2857]' }}">
                                {{ $mt['label'] }}
                            </button>
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-full text-sm font-bold border-2 bg-white text-red-500 border-red-200 hover:bg-red-50 transition-all whitespace-nowrap">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Desktop sidebar --}}
                <aside class="hidden lg:block w-full">
                    <nav class="w-full bg-white/85 backdrop-blur-sm rounded-[20px] border border-[#ecdfff] shadow-[0_8px_24px_rgba(109,40,87,0.07)] overflow-hidden">
                        <ul class="flex flex-col py-2">

                            <li>
                                <a href="#" id="nav-profil" data-tab="profil"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          bg-[#f5edff] text-[#6d2857]" aria-current="page">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#ede0ff] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                                        </svg>
                                    </span>
                                    Profil Saya
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-keamanan" data-tab="keamanan"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5edff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                        </svg>
                                    </span>
                                    Keamanan Akun
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-pesanan" data-tab="pesanan"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5edff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                        </svg>
                                    </span>
                                    Pesanan Saya
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-wishlist" data-tab="wishlist"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5edff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                        </svg>
                                    </span>
                                    Wishlist
                                </a>
                            </li>

                            <li class="border-t border-[#f0e8ff] mt-1 pt-1">
                                <a href="#" id="nav-keluar"
                                   class="flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#b91c1c] hover:bg-red-50">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#fef2f2] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                                        </svg>
                                    </span>
                                    Keluar
                                </a>
                            </li>

                        </ul>
                    </nav>
                </aside>

                <!-- =========================================== -->
                <!-- PANEL TENGAH: KONTEN TAB                   -->
                <!-- =========================================== -->
                <main class="w-full flex flex-col gap-5">

                    <!-- TAB: PROFIL SAYA -->
                    <div id="tab-profil" class="account-tab-panel">

                        <!-- Flash message -->
                        @if (session('success'))
                            <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-2xl">
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Profile Card -->
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ecdfff] shadow-[0_8px_24px_rgba(109,40,87,0.07)] p-6 sm:p-7 mb-5">

                            <!-- Avatar + Name -->
                            <div class="flex items-center gap-5 mb-7 pb-6 border-b border-[#f0e8ff]">
                                <div class="relative shrink-0">
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shadow-[0_8px_20px_rgba(139,92,246,0.3)]">
                                        <span class="text-2xl sm:text-3xl font-bold text-white">
                                            {{ strtoupper(substr($user->nama ?? $user->username, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#2d1532] tracking-tight leading-tight">
                                        {{ $user->nama ?? $user->username }}
                                    </h2>
                                    <p class="text-sm text-[#8b7aa0] font-medium mt-0.5">
                                        Member sejak {{ $user->created_at->format('d M Y') }}
                                    </p>
                                    @if ($user->is_verified)
                                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                            Terverifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Form Informasi Pribadi -->
                            <form method="POST" action="{{ route('account.profile') }}">
                                @csrf

                                <div class="flex items-center gap-2.5 mb-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#6d2857] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                                    </svg>
                                    <h3 class="text-base font-extrabold text-[#2d1532] tracking-tight">Informasi Pribadi</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                    {{-- Nama --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                                               placeholder="Nama lengkap"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-[#d9c7ee]' }} text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Username --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">Username <span class="text-red-400">*</span></label>
                                        <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                               placeholder="username"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('username') ? 'border-red-400 bg-red-50' : 'border-[#d9c7ee]' }} text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">Email <span class="text-red-400">*</span></label>
                                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                               placeholder="email@contoh.com"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-[#d9c7ee]' }} text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- No HP --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">
                                            No. HP
                                            <span class="text-[#b3a7c2] font-normal">(opsional)</span>
                                        </label>
                                        <input type="tel" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                               placeholder="08xxxxxxxxx"
                                               class="w-full px-4 py-3 rounded-2xl border border-[#d9c7ee] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#6d2857]
                                                   hover:from-[#8b5cf6] hover:via-[#7c3aed] hover:to-[#55234a]
                                                   text-white font-bold text-sm py-3 px-8
                                                   shadow-[0_10px_24px_rgba(109,40,87,0.25)]
                                                   hover:-translate-y-0.5 transition-all duration-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                        </svg>
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>

                        </div>

                    </div>

                    <!-- TAB: KEAMANAN AKUN -->
                    <div id="tab-keamanan" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ecdfff] shadow-[0_8px_24px_rgba(109,40,87,0.07)] p-6 sm:p-7">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5edff] text-[#6d2857]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                    </svg>
                                </span>
                                <h3 class="text-lg font-extrabold text-[#2d1532]">Keamanan Akun</h3>
                            </div>

                            <form method="POST" action="{{ route('account.password') }}">
                                @csrf
                                <div class="flex flex-col gap-4">
                                    <div class="flex flex-col gap-2">
                                        <label class="text-xs font-bold text-[#504068]">Password Saat Ini <span class="text-red-400">*</span></label>
                                        <input type="password" name="current_password" placeholder="••••••••"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('current_password') ? 'border-red-400 bg-red-50' : 'border-[#d9c7ee]' }} text-sm text-[#2d1532] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] bg-white/90 transition-all"/>
                                        @error('current_password') <p class="text-red-500 text-xs mt-0.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label class="text-xs font-bold text-[#504068]">Password Baru <span class="text-red-400">*</span></label>
                                        <input type="password" name="password" placeholder="Minimal 8 karakter"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-[#d9c7ee]' }} text-sm text-[#2d1532] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] bg-white/90 transition-all"/>
                                        @error('password') <p class="text-red-500 text-xs mt-0.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label class="text-xs font-bold text-[#504068]">Konfirmasi Password Baru <span class="text-red-400">*</span></label>
                                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                               class="w-full px-4 py-3 rounded-2xl border border-[#d9c7ee] text-sm text-[#2d1532] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] bg-white/90 transition-all"/>
                                    </div>
                                    <div class="flex justify-end mt-2">
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#6d2857] hover:from-[#8b5cf6] hover:via-[#7c3aed] hover:to-[#55234a] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_24px_rgba(109,40,87,0.25)] hover:-translate-y-0.5 transition-all duration-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                            Simpan Password
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- TAB: PESANAN SAYA -->
                    <div id="tab-pesanan" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ecdfff] shadow-[0_8px_24px_rgba(109,40,87,0.07)] p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5edff] text-[#6d2857]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                        </svg>
                                    </span>
                                    <h3 class="text-lg font-extrabold text-[#2d1532]">Pesanan Saya</h3>
                                </div>
                                <span class="text-xs text-[#a18bb5] bg-[#f5f0ff] px-2.5 py-1 rounded-full font-medium">
                                    {{ $orders->count() }} pesanan
                                </span>
                            </div>

                            @if ($orders->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5edff] inline-flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">Belum ada pesanan</p>
                                    <p class="text-sm text-[#8b7aa0]">Pesanan kamu akan muncul di sini.</p>
                                    <a href="{{ route('shop') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#6d2857] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_24px_rgba(109,40,87,0.25)] hover:-translate-y-0.5 transition-all duration-200">
                                        Mulai Belanja
                                    </a>
                                </div>
                            @else
                                <div class="flex flex-col gap-4">
                                    @foreach ($orders as $order)
                                        @php
                                            $statusConfig = match($order->status) {
                                                'pending'    => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => 'Menunggu Bayar'],
                                                'processing' => ['bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'label' => 'Diproses'],
                                                'shipping'   => ['bg' => 'bg-purple-100',  'text' => 'text-purple-700',  'label' => 'Dikirim'],
                                                'completed'  => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Selesai'],
                                                'cancelled'  => ['bg' => 'bg-red-100',     'text' => 'text-red-600',     'label' => 'Dibatalkan'],
                                                default      => ['bg' => 'bg-gray-100',     'text' => 'text-gray-600',    'label' => ucfirst($order->status)],
                                            };
                                            $payStatus = $order->payment?->status ?? 'pending';
                                            $payConfig = match($payStatus) {
                                                'sukses'  => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'label' => 'Lunas'],
                                                'gagal'   => ['bg' => 'bg-red-50',     'text' => 'text-red-500',     'label' => 'Gagal'],
                                                'refund'  => ['bg' => 'bg-orange-50',  'text' => 'text-orange-600',  'label' => 'Refund'],
                                                default   => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600',   'label' => 'Belum Lunas'],
                                            };
                                        @endphp

                                        <div class="w-full bg-white rounded-2xl border border-[#ede9fe] shadow-sm overflow-hidden"
                                             @if($order->status === 'pending') data-pending-order="{{ $order->kode_order }}" @endif>
                                            {{-- Header order --}}
                                            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 bg-[#faf5ff] border-b border-[#ede9fe]">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                    </svg>
                                                    <span class="text-xs font-bold text-[#7c3aed]">{{ $order->kode_order }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[10px] text-[#a18bb5]">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }}">
                                                        {{ $statusConfig['label'] }}
                                                    </span>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $payConfig['bg'] }} {{ $payConfig['text'] }}">
                                                        {{ $payConfig['label'] }}
                                                    </span>
                                                </div>
                                            </div>

                                            {{-- Items --}}
                                            <div class="px-4 py-3 flex flex-col gap-2">
                                                @foreach ($order->items->take(3) as $item)
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-b from-[#8c52a5] to-[#6e3787] p-1.5 shrink-0 overflow-hidden">
                                                            @if ($item->gambar)
                                                                <img src="{{ $item->gambar }}" alt="{{ $item->nama_produk }}"
                                                                     class="w-full h-full object-contain"/>
                                                            @else
                                                                <svg class="w-full h-full text-white/50" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                                </svg>
                                                            @endif
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-sm font-semibold text-[#2d1532] truncate">{{ $item->nama_produk }}</p>
                                                            <p class="text-xs text-[#a18bb5]">{{ $item->qty }}× Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                                        </div>
                                                        <p class="text-sm font-bold text-[#6d2857] shrink-0">
                                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                                        </p>
                                                    </div>
                                                @endforeach

                                                @if ($order->items->count() > 3)
                                                    <p class="text-xs text-[#a18bb5] pl-13">
                                                        +{{ $order->items->count() - 3 }} produk lainnya
                                                    </p>
                                                @endif
                                            </div>

                                            {{-- Footer order --}}
                                            <div class="flex items-center justify-between px-4 py-3 border-t border-[#ede9fe] bg-white">
                                                <div>
                                                    <p class="text-xs text-[#a18bb5]">Total Pembayaran</p>
                                                    <p class="text-base font-extrabold text-[#6d2857]">
                                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    {{-- Jika pending & punya snap token, tampilkan tombol bayar --}}
                                                    @if ($order->status === 'pending' && $order->payment?->snap_token)
                                                        <button type="button"
                                                                onclick="bayarSekarang('{{ $order->payment->snap_token }}', '{{ $order->kode_order }}')"
                                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                                                       bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-xs font-bold transition-colors">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                                                            </svg>
                                                            Bayar
                                                        </button>
                                                    @endif
                                                    <a href="{{ route('shop') }}"
                                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                                              bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-xs font-bold transition-colors">
                                                        Beli Lagi
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB: WISHLIST -->
                    <div id="tab-wishlist" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ecdfff] shadow-[0_8px_24px_rgba(109,40,87,0.07)] p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5edff] text-[#6d2857]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                        </svg>
                                    </span>
                                    <h3 class="text-lg font-extrabold text-[#2d1532]">Wishlist</h3>
                                </div>
                                <span class="text-xs text-[#a18bb5] bg-[#f5f0ff] px-2.5 py-1 rounded-full font-medium">
                                    {{ $wishlists->count() }} produk
                                </span>
                            </div>

                            @if ($wishlists->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5edff] inline-flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">Wishlist masih kosong</p>
                                    <p class="text-sm text-[#8b7aa0]">Klik ikon ♡ di halaman produk untuk menyimpan favorit kamu.</p>
                                    <a href="{{ route('shop') }}"
                                       class="mt-5 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#6d2857] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_24px_rgba(109,40,87,0.25)] hover:-translate-y-0.5 transition-all duration-200">
                                        Lihat Produk
                                    </a>
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($wishlists as $wl)
                                        @php
                                            $prod  = $wl->product;
                                            $thumb = $prod?->images->firstWhere('urutan', 0) ?? $prod?->images->first();
                                        @endphp
                                        <div class="group flex items-start gap-3 bg-white rounded-2xl border border-[#ede9fe] shadow-sm p-3 hover:shadow-md transition-all"
                                             id="wl-{{ $wl->product_id }}">

                                            {{-- Gambar --}}
                                            <a href="{{ $prod ? route('product.detail', $prod->id) : '#' }}"
                                               class="w-16 h-16 rounded-xl bg-gradient-to-b from-[#8c52a5] to-[#6e3787] p-1.5 shrink-0 overflow-hidden">
                                                @if ($thumb)
                                                    <img src="{{ Storage::url($thumb->url) }}"
                                                         alt="{{ $prod->nama }}"
                                                         class="w-full h-full object-contain"/>
                                                @else
                                                    <svg class="w-full h-full text-white/50" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                    </svg>
                                                @endif
                                            </a>

                                            {{-- Info --}}
                                            <div class="flex-1 min-w-0">
                                                <a href="{{ $prod ? route('product.detail', $prod->id) : '#' }}">
                                                    <p class="text-sm font-bold text-[#2d1532] truncate hover:text-[#6d2857] transition-colors">
                                                        {{ $prod?->nama ?? '(Produk Dihapus)' }}
                                                    </p>
                                                </a>
                                                @if ($prod?->category)
                                                    <p class="text-xs text-[#8b5cf6] mt-0.5">{{ $prod->category->nama }}</p>
                                                @endif
                                                <p class="text-sm font-extrabold text-[#6d2857] mt-1">
                                                    {{ $prod ? 'Rp ' . number_format($prod->harga, 0, ',', '.') : '—' }}
                                                </p>

                                                {{-- Actions --}}
                                                <div class="flex items-center gap-2 mt-2">
                                                    @if ($prod && $prod->stok > 0)
                                                        <form method="POST" action="{{ route('cart.add') }}">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                                            <input type="hidden" name="qty" value="1">
                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-[11px] font-bold transition-colors">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                                                </svg>
                                                                Keranjang
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-400 text-[11px] font-bold">Habis</span>
                                                    @endif

                                                    {{-- Hapus dari wishlist --}}
                                                    <button type="button"
                                                            onclick="removeWishlist({{ $wl->product_id }})"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 hover:bg-red-100 text-red-400 text-[11px] font-bold transition-colors"
                                                            title="Hapus dari wishlist">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                </main>

                <!-- =========================================== -->
                <!-- SIDEBAR KANAN: INFO AKUN                   -->
                <!-- =========================================== -->
                <aside class="w-full flex flex-col gap-5 lg:sticky lg:top-6" id="right-sidebar">

                    <!-- Akun Anda Aman -->
                    <div class="w-full rounded-[20px] bg-[#ede0ff] border border-[#d9c7ee] p-5 sm:p-6 shadow-[0_4px_16px_rgba(109,40,87,0.08)]">
                        <h3 class="text-base font-extrabold text-[#2d1532] mb-2">Akun Anda Aman</h3>
                        <p class="text-sm text-[#504068] leading-relaxed">
                            Pastikan data pribadi Anda selalu terupdate untuk pengalaman belanja yang lebih baik
                        </p>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="w-full bg-white/90 backdrop-blur-sm rounded-[20px] border border-[#ecdfff] shadow-[0_8px_24px_rgba(109,40,87,0.07)] p-5 sm:p-6">
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#6d2857] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                            </svg>
                            <h3 class="text-base font-extrabold text-[#2d1532]">Informasi Akun</h3>
                        </div>

                        <div class="flex flex-col divide-y divide-[#f0e8ff]">

                            <!-- Username -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5edff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-0.5">Username</p>
                                    <p class="text-sm font-semibold text-[#2d1532]">@{{ $user->username }}</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5edff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-0.5">Email</p>
                                    <p class="text-sm font-semibold text-[#2d1532] truncate">{{ $user->email }}</p>
                                </div>
                            </div>

                            <!-- No HP -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5edff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-0.5">No. HP</p>
                                    <p class="text-sm font-semibold text-[#2d1532]">{{ $user->no_hp ?? '—' }}</p>
                                </div>
                            </div>

                            <!-- Status Akun -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5edff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-1">Status Akun</p>
                                    @if ($user->is_verified)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] text-[#15803d] text-xs font-bold px-3 py-1 border border-[#bbf7d0]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                            Terverifikasi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 border border-amber-200">
                                            Belum Verifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                </aside>

            </div>

        </div>
    </section>

    <x-footer />

    {{-- Midtrans Snap JS (untuk tombol Bayar di riwayat pesanan) --}}
    <script src="{{ config('midtrans.snap_url') }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script>
        function bayarSekarang(snapToken, kodeOrder) {
            window.snap.pay(snapToken, {
                onSuccess: function(result) {
                    window.location.href = '{{ route("payment.finish") }}?order_id=' + kodeOrder;
                },
                onPending: function(result) {
                    window.location.href = '{{ route("payment.finish") }}?order_id=' + kodeOrder;
                },
                onError: function(result) {
                    alert('Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: function() {
                    // user menutup popup tanpa bayar
                }
            });
        }

        // ── Hapus dari wishlist ────────────────────────────────────────
        function removeWishlist(productId) {
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/wishlist/' + productId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN'    : csrf,
                    'Accept'          : 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    const el = document.getElementById('wl-' + productId);
                    if (el) {
                        el.style.transition = 'opacity .2s, transform .2s';
                        el.style.opacity = '0';
                        el.style.transform = 'scale(0.95)';
                        setTimeout(function() { el.remove(); }, 200);
                    }
                }
            })
            .catch(function() {
                alert('Gagal menghapus dari wishlist.');
            });
        }

        // ── Auto-sync pesanan pending dari Midtrans API ───────────────
        function syncPendingOrders() {            const pendingOrders = document.querySelectorAll('[data-pending-order]');
            if (pendingOrders.length === 0) return;

            pendingOrders.forEach(function(el) {
                const kodeOrder = el.dataset.pendingOrder;
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch('{{ route("payment.sync") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ kode_order: kodeOrder }),
                })
                .then(r => r.json())
                .then(function(data) {
                    if (data.updated) {
                        // Status berubah, reload halaman agar tampilan update
                        window.location.reload();
                    }
                })
                .catch(function() {
                    // Gagal sync, abaikan
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function () {

            // ── Tab navigation ─────────────────────────────
            const navLinks = document.querySelectorAll('.account-nav-link');
            const tabPanels = document.querySelectorAll('.account-tab-panel');
            const rightSidebar = document.getElementById('right-sidebar');

            navLinks.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const tab = link.getAttribute('data-tab');
                    if (!tab) return;

                    // Update nav styles
                    navLinks.forEach(function (l) {
                        l.classList.remove('bg-[#f5edff]', 'text-[#6d2857]');
                        l.classList.add('text-[#504068]');
                        l.removeAttribute('aria-current');
                    });
                    link.classList.add('bg-[#f5edff]', 'text-[#6d2857]');
                    link.classList.remove('text-[#504068]');
                    link.setAttribute('aria-current', 'page');

                    // Show/hide panels
                    tabPanels.forEach(function (panel) {
                        panel.classList.add('hidden');
                    });
                    const target = document.getElementById('tab-' + tab);
                    if (target) target.classList.remove('hidden');

                    // Sync pesanan pending saat tab pesanan dibuka
                    if (tab === 'pesanan') {
                        syncPendingOrders();
                    }

                    // Hide right sidebar on non-profil tabs for cleaner layout on mobile
                    if (rightSidebar) {
                        rightSidebar.style.display = (tab === 'profil') ? '' : '';
                    }
                });
            });

            // ── Mobile tab strip ──────────────────────────
            document.querySelectorAll('.mobile-tab-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var tab = btn.dataset.tab;

                    // Update button styles
                    document.querySelectorAll('.mobile-tab-btn').forEach(function(b) {
                        b.classList.remove('bg-[#6d2857]', 'text-white', 'border-[#6d2857]');
                        b.classList.add('bg-white', 'text-[#504068]', 'border-[#d9c7ee]');
                    });
                    btn.classList.add('bg-[#6d2857]', 'text-white', 'border-[#6d2857]');
                    btn.classList.remove('bg-white', 'text-[#504068]', 'border-[#d9c7ee]');

                    // Show the matching tab panel
                    document.querySelectorAll('.account-tab-panel').forEach(function(p) {
                        p.classList.add('hidden');
                    });
                    var panel = document.getElementById('tab-' + tab);
                    if (panel) panel.classList.remove('hidden');

                    // Also sync desktop sidebar
                    document.querySelectorAll('.account-nav-link').forEach(function(l) {
                        l.classList.remove('bg-[#f5edff]', 'text-[#6d2857]');
                        l.classList.add('text-[#504068]', 'hover:bg-[#f5edff]', 'hover:text-[#6d2857]');
                    });
                    var desktopLink = document.getElementById('nav-' + tab);
                    if (desktopLink) {
                        desktopLink.classList.add('bg-[#f5edff]', 'text-[#6d2857]');
                        desktopLink.classList.remove('text-[#504068]');
                    }
                });
            });

            // ── Keluar (logout) ────────────────────────────
            const keluarBtn = document.getElementById('nav-keluar');
            if (keluarBtn) {
                keluarBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (confirm('Yakin ingin keluar dari akun?')) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '{{ route("logout") }}';
                        const csrf = document.createElement('input');
                        csrf.type = 'hidden';
                        csrf.name = '_token';
                        csrf.value = '{{ csrf_token() }}';
                        form.appendChild(csrf);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        });
    </script>

</body>
</html>
