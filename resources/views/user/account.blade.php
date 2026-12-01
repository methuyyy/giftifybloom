﻿﻿﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Akun Saya — {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <x-navbar />
    <div class="h-[126px]"></div>

    <section class="w-full py-8 sm:py-10 lg:py-14 z-10 relative">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">

            <!-- Page Header -->
            <div class="mb-6 sm:mb-8">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#2d1532] tracking-tight leading-tight">{{ __('Profil') }}</h1>
                <p class="text-sm sm:text-base text-[#8b7aa0] font-medium mt-1">{{ __('Kelola Informasi akun dan data pribadi Anda.') }}</p>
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
                                ['id' => 'profil',    'label' => __('Profil')],
                                ['id' => 'alamat',    'label' => __('Alamat')],
                                ['id' => 'keamanan',  'label' => __('Keamanan')],
                                ['id' => 'pesanan',   'label' => __('Pesanan')],
                                ['id' => 'wishlist',  'label' => __('Wishlist')],
                                ['id' => 'galeri',    'label' => __('Galeri 🌸')],
                                ['id' => 'pesan',     'label' => __('Pesan 💬')],
                            ];
                        @endphp
                        @foreach ($mobileTabs as $mt)
                            <button type="button"
                                    data-tab="{{ $mt['id'] }}"
                                    class="mobile-tab-btn px-4 py-2 rounded-full text-sm font-bold border-2 transition-all whitespace-nowrap
                                           {{ $loop->first ? 'bg-[#5b21b6] text-white border-[#5b21b6]' : 'bg-white text-[#504068] border-[#ddd6fe] hover:border-[#8b5cf6] hover:text-[#6d2857]' }}">
                                {{ $mt['label'] }}
                            </button>
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}" class="inline" data-ajax data-ajax-success="redirect">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-full text-sm font-bold border-2 bg-white text-red-500 border-red-200 hover:bg-red-50 transition-all whitespace-nowrap">
                                {{ __('Keluar') }}
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Desktop sidebar --}}
                <aside class="hidden lg:block w-full">
                    <nav class="w-full bg-white/85 backdrop-blur-sm rounded-[20px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] overflow-hidden">
                        <ul class="flex flex-col py-2">

                            <li>
                                <a href="#" id="nav-profil" data-tab="profil"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          bg-[#f5f3ff] text-[#6d2857]" aria-current="page">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f5f3ff] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                                        </svg>
                                    </span>
                                    {{ __('Profil Saya') }}
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-alamat" data-tab="alamat"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5f3ff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                        </svg>
                                    </span>
                                    {{ __('Alamat Saya') }}
                                    @if(isset($addresses) && $addresses->count() > 0)
                                        <span class="ml-auto text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-[#ede9fe] text-[#7c3aed]">
                                            {{ $addresses->count() }}
                                        </span>
                                    @endif
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-keamanan" data-tab="keamanan"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5f3ff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                        </svg>
                                    </span>
                                    {{ __('Keamanan Akun') }}
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-pesanan" data-tab="pesanan"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5f3ff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                        </svg>
                                    </span>
                                    {{ __('Pesanan Saya') }}
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-wishlist" data-tab="wishlist"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5f3ff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                        </svg>
                                    </span>
                                    {{ __('Wishlist') }}
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-galeri" data-tab="galeri"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5f3ff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                        </svg>
                                    </span>
                                    {{ __('Galeri Buket') }}
                                </a>
                            </li>

                            <li>
                                <a href="#" id="nav-pesan" data-tab="pesan"
                                   class="account-nav-link flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#504068] hover:bg-[#f5f3ff] hover:text-[#6d2857]">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#f3f4f6] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                                        </svg>
                                    </span>
                                    {{ __('Pesan Saya') }}
                                    @if(isset($contactMessages) && $contactMessages->where('is_read', false)->where('reply', '!=', null)->count() > 0)
                                        <span class="ml-auto w-5 h-5 rounded-full bg-[#8b5cf6] text-white text-[10px] font-bold flex items-center justify-center">
                                            {{ $contactMessages->where('is_read', false)->where('reply', '!=', null)->count() }}
                                        </span>
                                    @endif
                                </a>
                            </li>

                            <li class="border-t border-[#ddd6fe] mt-1 pt-1">
                                <a href="#" id="nav-keluar"
                                   class="flex items-center gap-3 px-5 py-3.5 text-sm font-semibold rounded-xl mx-2 my-0.5 transition-all
                                          text-[#b91c1c] hover:bg-red-50">
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#fef2f2] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                                        </svg>
                                    </span>
                                    {{ __('Keluar') }}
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
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7 mb-5">

                            <!-- Avatar + Name -->
                            <div class="flex items-center gap-5 mb-7 pb-6 border-b border-[#ddd6fe]">
                                <div class="relative shrink-0">
                                    {{-- Avatar --}}
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden
                                                bg-gradient-to-br from-[#c4b5fd] to-[#d68bb4]
                                                flex items-center justify-center
                                                shadow-[0_8px_20px_rgba(139,92,246,0.3)]
                                                ring-4 ring-white">
                                        @if ($user->foto_profil)
                                            <img src="{{ Storage::url($user->foto_profil) }}"
                                                 alt="{{ $user->nama }}"
                                                 id="avatar-preview"
                                                 class="w-full h-full object-cover"/>
                                        @else
                                            <span id="avatar-preview"
                                                  class="text-2xl sm:text-3xl font-bold text-white select-none">
                                                {{ strtoupper(substr($user->nama ?? $user->username, 0, 2)) }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Tombol kamera --}}
                                    <label for="foto-profil-input"
                                           class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full
                                                  bg-[#5b21b6] border-2 border-white
                                                  inline-flex items-center justify-center
                                                  shadow-md hover:bg-[#8b5cf6] transition-colors cursor-pointer"
                                           title="{{ __('Ganti foto profil') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                                        </svg>
                                    </label>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#2d1532] tracking-tight leading-tight truncate">
                                        {{ $user->nama ?? $user->username }}
                                    </h2>
                                    <p class="text-sm text-[#8b7aa0] font-medium mt-0.5">
                                        {{ __('Member sejak') }} {{ $user->created_at->translatedFormat('d F Y') }}
                                    </p>
                                    @if ($user->is_verified)
                                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                            {{ __('Terverifikasi') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Form upload foto (hidden, trigger via label) --}}
                            <form id="form-foto" method="POST"
                                  action="{{ route('account.photo') }}"
                                  enctype="multipart/form-data"
                                  data-ajax
                                  data-ajax-success="reload"
                                  data-ajax-message="{{ __('Foto profil diperbarui.') }}"
                                  class="hidden">
                                @csrf
                                <input type="file" id="foto-profil-input" name="foto_profil"
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       class="hidden"/>
                            </form>

                            {{-- Tombol hapus foto (hanya muncul jika ada foto) --}}
                            @if ($user->foto_profil)
                                <div class="mb-5 -mt-2">
                                    <form method="POST" action="{{ route('account.photo.delete') }}"
                                          data-ajax
                                          data-ajax-success="reload"
                                          data-confirm="{{ __('Hapus foto profil?') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs text-red-400 hover:text-red-600 hover:underline transition-colors">
                                            {{ __('Hapus foto profil') }}
                                        </button>
                                    </form>
                                </div>
                            @endif

                            {{-- Peringatan verifikasi email --}}
                            @if (! $user->hasVerifiedEmail())
                                <div class="mb-5 p-4 rounded-2xl bg-amber-50 border border-amber-200">
                                    <p class="text-xs font-bold text-amber-800">{{ __('Email belum diverifikasi') }}</p>
                                    <p class="mt-1 text-[11px] text-amber-700 leading-relaxed">
                                        {{ __('Verifikasi email Anda untuk mengamankan akun. Cek inbox, atau kirim ulang link verifikasi di bawah.') }}
                                    </p>
                                    <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 text-[11px] font-bold rounded-full bg-[#8b5cf6] text-white hover:bg-[#7c3aed] transition">
                                            {{ __('Kirim ulang link verifikasi') }}
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <!-- Form Informasi Pribadi -->
                            <form method="POST" action="{{ route('account.profile') }}"
                                  data-ajax
                                  data-ajax-success="reload"
                                  data-ajax-message="{{ __('Profil berhasil diperbarui.') }}">
                                @csrf

                                <div class="flex items-center gap-2.5 mb-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#6d2857] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                                    </svg>
                                    <h3 class="text-base font-extrabold text-[#2d1532] tracking-tight">{{ __('Informasi Pribadi') }}</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                    {{-- Nama --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">{{ __('Nama Lengkap') }} <span class="text-red-400">*</span></label>
                                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                                               placeholder="{{ __('Nama lengkap') }}"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-[#ddd6fe]' }} text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Username --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">{{ __('Username') }} <span class="text-red-400">*</span></label>
                                        <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                               placeholder="{{ __('username') }}"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('username') ? 'border-red-400 bg-red-50' : 'border-[#ddd6fe]' }} text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">{{ __('Email') }} <span class="text-red-400">*</span></label>
                                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                               placeholder="{{ __('email@contoh.com') }}"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-[#ddd6fe]' }} text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- No HP --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#504068] mb-1.5">
                                            {{ __('No. HP') }}
                                            <span class="text-[#b3a7c2] font-normal">{{ __('(opsional)') }}</span>
                                        </label>
                                        <input type="tel" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                               placeholder="08xxxxxxxxx"
                                               class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                        @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed]
                                                   text-white font-bold text-sm py-3 px-8
                                                   shadow-[0_10px_25px_rgba(139,92,246,0.3)]
                                                   hover:-translate-y-0.5 transition-all duration-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                        </svg>
                                        {{ __('Simpan Perubahan') }}
                                    </button>
                                </div>
                            </form>

                        </div>

                    </div>

                    <!-- TAB: ALAMAT SAYA -->
                    <div id="tab-alamat" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7">

                            {{-- Header --}}
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5f3ff] text-[#6d2857]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <h3 class="text-lg font-extrabold text-[#2d1532]">{{ __('Alamat Saya') }}</h3>
                                        <p class="text-xs text-[#8b7aa0]">{{ $addresses->count() }} {{ __('alamat tersimpan') }}</p>
                                    </div>
                                </div>
                                <button type="button" onclick="openAddressModal()"
                                        class="inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-2.5 px-5 shadow-md shadow-purple-200 hover:-translate-y-0.5 transition-all">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    {{ __('Tambah Alamat') }}
                                </button>
                            </div>

                            @if ($addresses->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5f3ff] inline-flex items-center justify-center mb-4">
                                        <svg class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">{{ __('Belum ada alamat') }}</p>
                                    <p class="text-sm text-[#8b7aa0] mb-5">{{ __('Tambahkan alamat pengiriman agar checkout lebih cepat.') }}</p>
                                    <button type="button" onclick="openAddressModal()"
                                            class="inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-8 shadow-md hover:-translate-y-0.5 transition-all">
                                        {{ __('+ Tambah Alamat Pertama') }}
                                    </button>
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($addresses as $addr)
                                        <div class="relative flex flex-col rounded-2xl border-2 p-4 transition-all
                                                    {{ $addr->is_default ? 'border-[#8b5cf6] bg-[#faf9ff]' : 'border-[#ede9fe] bg-white hover:border-[#c4b5fd]' }}">

                                            {{-- Badge utama --}}
                                            @if ($addr->is_default)
                                                <span class="absolute top-3 right-3 text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#ede9fe] text-[#7c3aed]">
                                                    ★ {{ __('Utama') }}
                                                </span>
                                            @endif

                                            <p class="font-bold text-[#2d1532] text-sm pr-14">{{ $addr->nama_penerima }}</p>
                                            <p class="text-xs text-[#8b7aa0] mt-0.5">{{ $addr->no_hp }}</p>
                                            <p class="text-xs text-[#504068] mt-2 leading-relaxed">
                                                {{ $addr->alamat }},
                                                {{ $addr->kota }},
                                                {{ $addr->provinsi }}
                                                @if($addr->kode_pos) {{ $addr->kode_pos }} @endif
                                            </p>
                                            @if ($addr->catatan_khusus)
                                                <p class="text-xs text-[#a89588] mt-1 italic">"{{ $addr->catatan_khusus }}"</p>
                                            @endif

                                            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-[#ede9fe]">
                                                {{-- Set utama --}}
                                                @if (!$addr->is_default)
                                                    <form method="POST" action="{{ route('account.address.default', $addr) }}"
                                                          data-ajax
                                                          data-ajax-success="reload"
                                                          data-ajax-message="{{ __('Alamat utama diperbarui.') }}">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="text-xs text-[#8b5cf6] hover:underline font-semibold">
                                                            {{ __('Jadikan Utama') }}
                                                        </button>
                                                    </form>
                                                    <span class="text-[#ddd6fe]">|</span>
                                                @endif
                                                {{-- Edit --}}
                                                <button type="button"
                                                        onclick="openAddressModal({{ $addr->id }}, {{ json_encode([
                                                            'nama_penerima'  => $addr->nama_penerima,
                                                            'no_hp'          => $addr->no_hp,
                                                            'alamat'         => $addr->alamat,
                                                            'provinsi'       => $addr->provinsi,
                                                            'kota'           => $addr->kota,
                                                            'kode_pos'       => $addr->kode_pos,
                                                            'catatan_khusus' => $addr->catatan_khusus,
                                                            'is_default'     => $addr->is_default,
                                                        ]) }})"
                                                        class="text-xs text-[#8b5cf6] hover:underline font-semibold">
                                                    {{ __('Edit') }}
                                                </button>
                                                <span class="text-[#ddd6fe]">|</span>
                                                {{-- Hapus --}}
                                                <form method="POST" action="{{ route('account.address.destroy', $addr) }}"
                                                      data-ajax
                                                      data-ajax-success="reload"
                                                      data-confirm="{{ __('Hapus alamat ini?') }}">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-xs text-red-400 hover:text-red-600 hover:underline font-semibold">
                                                        {{ __('Hapus') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB: KEAMANAN AKUN -->
                    <div id="tab-keamanan" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5f3ff] text-[#6d2857]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                    </svg>
                                </span>
                                <h3 class="text-lg font-extrabold text-[#2d1532]">{{ __('Keamanan Akun') }}</h3>
                            </div>

                            <form method="POST" action="{{ route('account.password') }}"
                                  data-ajax
                                  data-ajax-reset
                                  data-ajax-message="{{ __('Password berhasil diubah.') }}">
                                @csrf
                                <div class="flex flex-col gap-4">
                                    <div class="flex flex-col gap-2">
                                        <label class="text-xs font-bold text-[#504068]">{{ __('Password Saat Ini') }} <span class="text-red-400">*</span></label>
                                        <input type="password" name="current_password" placeholder="••••••••"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('current_password') ? 'border-red-400 bg-red-50' : 'border-[#ddd6fe]' }} text-sm text-[#2d1532] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] bg-white/90 transition-all"/>
                                        @error('current_password') <p class="text-red-500 text-xs mt-0.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label class="text-xs font-bold text-[#504068]">{{ __('Password Baru') }} <span class="text-red-400">*</span></label>
                                        <input type="password" name="password" placeholder="{{ __('Minimal 8 karakter') }}"
                                               class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-[#ddd6fe]' }} text-sm text-[#2d1532] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] bg-white/90 transition-all"/>
                                        @error('password') <p class="text-red-500 text-xs mt-0.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label class="text-xs font-bold text-[#504068]">{{ __('Konfirmasi Password Baru') }} <span class="text-red-400">*</span></label>
                                        <input type="password" name="password_confirmation" placeholder="{{ __('Ulangi password baru') }}"
                                               class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] bg-white/90 transition-all"/>
                                    </div>
                                    <div class="flex justify-end mt-2">
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_25px_rgba(139,92,246,0.3)] hover:-translate-y-0.5 transition-all duration-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                            {{ __('Simpan Password') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- TAB: PESANAN SAYA -->
                    <div id="tab-pesanan" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5f3ff] text-[#6d2857]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                        </svg>
                                    </span>
                                    <h3 class="text-lg font-extrabold text-[#2d1532]">{{ __('Pesanan Saya') }}</h3>
                                </div>
                                <span class="text-xs text-[#a89588] bg-[#f5f3ff] px-2.5 py-1 rounded-full font-medium">
                                    {{ $orders->count() }} {{ __('pesanan') }}
                                </span>
                            </div>

                            @if ($orders->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5f3ff] inline-flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">{{ __('Belum ada pesanan') }}</p>
                                    <p class="text-sm text-[#8b7aa0]">{{ __('Pesanan kamu akan muncul di sini.') }}</p>
                                    <a href="{{ route('shop') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_25px_rgba(139,92,246,0.3)] hover:-translate-y-0.5 transition-all duration-200">
                                        {{ __('Mulai Belanja') }}
                                    </a>
                                </div>
                            @else
                                <div class="flex flex-col gap-4">
                                    @foreach ($orders as $order)
                                        @php
                                            $statusConfig = match($order->status) {
                                                'pending'    => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => __('Menunggu Bayar')],
                                                'processing' => ['bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'label' => __('Diproses')],
                                                'shipping'   => ['bg' => 'bg-purple-100',  'text' => 'text-purple-700',  'label' => __('Dikirim')],
                                                'completed'  => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => __('Selesai')],
                                                'cancelled'  => ['bg' => 'bg-red-100',     'text' => 'text-red-600',     'label' => __('Dibatalkan')],
                                                default      => ['bg' => 'bg-gray-100',     'text' => 'text-gray-600',    'label' => ucfirst($order->status)],
                                            };
                                            $payStatus = $order->payment?->status ?? 'pending';
                                            $payConfig = match($payStatus) {
                                                'sukses'  => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'label' => __('Lunas')],
                                                'gagal'   => ['bg' => 'bg-red-50',     'text' => 'text-red-500',     'label' => __('Gagal')],
                                                'refund'  => ['bg' => 'bg-orange-50',  'text' => 'text-orange-600',  'label' => __('Refund')],
                                                default   => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600',   'label' => __('Belum Lunas')],
                                            };
                                        @endphp

                                        <div class="w-full bg-white rounded-2xl border border-[#f5f3ff] shadow-sm overflow-hidden"
                                             @if($order->status === 'pending') data-pending-order="{{ $order->kode_order }}" @endif>
                                            {{-- Header order --}}
                                            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 bg-[#f5f3ff] border-b border-[#f5f3ff]">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                    </svg>
                                                    <span class="text-xs font-bold text-[#7c3aed]">{{ $order->kode_order }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[10px] text-[#a89588]">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span>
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
                                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-b from-[#8b5cf6] to-[#8b5cf6] p-1.5 shrink-0 overflow-hidden">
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
                                                            <p class="text-xs text-[#a89588]">{{ $item->qty }}× @currency($item->harga)</p>
                                                        </div>
                                                        <p class="text-sm font-bold text-[#6d2857] shrink-0">
                                                            @currency($item->subtotal)
                                                        </p>
                                                    </div>
                                                @endforeach

                                                @if ($order->items->count() > 3)
                                                    <p class="text-xs text-[#a89588] pl-13">
                                                        +{{ $order->items->count() - 3 }} {{ __('produk lainnya') }}
                                                    </p>
                                                @endif
                                            </div>

                                            {{-- Info Resi (jika sudah dikirim) --}}
                                            @if ($order->status === 'shipping' && ($order->kurir || $order->resi))
                                                <div class="px-4 py-2.5 bg-purple-50 border-t border-purple-100 flex flex-wrap items-center gap-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                                                    </svg>
                                                    <div class="flex flex-wrap items-center gap-3 flex-1">
                                                        @if ($order->kurir)
                                                            <span class="text-xs font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded-full">
                                                                {{ strtoupper($order->kurir) }}
                                                            </span>
                                                        @endif
                                                        @if ($order->resi)
                                                            <span class="text-xs text-purple-600">
                                                                {{ __('Resi:') }} <strong class="font-mono">{{ $order->resi }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if ($order->resi && $order->kurir)
                                                        @php
                                                            $trackUrl = match(strtolower($order->kurir)) {
                                                                'jne'        => 'https://www.jne.co.id/id/tracking/trace?from=&to=&awbNo=' . $order->resi,
                                                                'jnt', 'j&t' => 'https://www.jet.co.id/track?awb=' . $order->resi,
                                                                'sicepat'    => 'https://www.sicepat.com/checkAwb?awb=' . $order->resi,
                                                                'anteraja'   => 'https://anteraja.id/tracking/' . $order->resi,
                                                                default      => null,
                                                            };
                                                        @endphp
                                                        @if ($trackUrl)
                                                            <a href="{{ $trackUrl }}" target="_blank" rel="noopener"
                                                               class="text-[11px] font-bold text-purple-600 hover:text-purple-800 underline whitespace-nowrap">
                                                                {{ __('Lacak Paket →') }}
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endif

                                            {{-- Upload bukti bayar (hanya untuk pending payment & metode manual) --}}
                                            @if ($order->payment && $order->payment->status === 'pending'
                                                && in_array($order->payment->metode, ['transfer', 'cod', 'manual']))
                                                <div class="px-4 py-3 bg-amber-50 border-t border-amber-100">
                                                    <p class="text-xs font-bold text-amber-700 mb-2">
                                                        {{ __('💳 Upload Bukti Pembayaran') }}
                                                    </p>
                                                    @if ($order->payment->bukti_bayar)
                                                        <div class="flex items-center gap-3 mb-2">
                                                            <a href="{{ Storage::url($order->payment->bukti_bayar) }}"
                                                               target="_blank"
                                                               class="text-xs text-[#8b5cf6] underline font-medium">
                                                                {{ __('Lihat bukti yang sudah dikirim') }}
                                                            </a>
                                                            <span class="text-[10px] text-amber-600">
                                                                ({{ $order->payment->bukti_dikirim_at?->diffForHumans() }})
                                                            </span>
                                                        </div>
                                                    @endif
                                                    <form method="POST"
                                                          action="{{ route('account.bukti-bayar', $order->kode_order) }}"
                                                          enctype="multipart/form-data"
                                                          data-ajax
                                                          data-ajax-success="reload"
                                                          data-ajax-message="{{ __('Bukti bayar berhasil diunggah.') }}"
                                                          class="flex items-center gap-2">
                                                        @csrf
                                                        <label class="flex-1 flex items-center gap-2 px-3 py-2 rounded-xl border-2 border-dashed border-amber-300 bg-white cursor-pointer hover:border-amber-400 transition-colors">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                                            </svg>
                                                            <span class="text-xs text-amber-600 truncate" id="bukti-label-{{ $order->id }}">
                                                                {{ $order->payment->bukti_bayar ? __('Ganti bukti...') : __('Pilih gambar...') }}
                                                            </span>
                                                            <input type="file" name="bukti_bayar"
                                                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                                                   class="hidden"
                                                                   onchange="document.getElementById('bukti-label-{{ $order->id }}').textContent = this.files[0]?.name || '{{ __("Pilih gambar...") }}'"/>
                                                        </label>
                                                        <button type="submit"
                                                                class="shrink-0 px-3 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition-colors">
                                                            {{ __('Kirim') }}
                                                        </button>
                                                    </form>
                                                    <p class="text-[10px] text-amber-500 mt-1.5">
                                                        {{ __('Format: JPG/PNG/WEBP, maks. 3 MB. Admin verifikasi dalam 1×24 jam.') }}
                                                    </p>
                                                </div>
                                            @endif

                                            {{-- Footer order --}}
                                            <div class="flex items-center justify-between px-4 py-3 border-t border-[#f5f3ff] bg-white">
                                                <div>
                                                    <p class="text-xs text-[#a89588]">{{ __('Total Pembayaran') }}</p>
                                                    <p class="text-base font-extrabold text-[#6d2857]">
                                                        @currency($order->total)
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('orders.show', $order->kode_order) }}"
                                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                                              ring-1 ring-[#ddd6fe] text-[#7c3aed] text-xs font-bold hover:bg-[#f5f3ff] transition-colors">
                                                        {{ __('Lacak') }}
                                                    </a>
                                                    {{-- Jika pending & punya snap token, tampilkan tombol bayar --}}
                                                    @if ($order->status === 'pending' && $order->payment?->snap_token)
                                                        <button type="button"
                                                                onclick="bayarSekarang('{{ $order->payment->snap_token }}', '{{ $order->kode_order }}')"
                                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                                                       bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-xs font-bold transition-colors">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                                                            </svg>
                                                            {{ __('Bayar') }}
                                                        </button>
                                                    @endif
                                                    <a href="{{ route('shop') }}"
                                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                                              bg-[#f5f3ff] hover:bg-[#f5f3ff] text-[#7c3aed] text-xs font-bold transition-colors">
                                                        {{ __('Beli Lagi') }}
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
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5f3ff] text-[#6d2857]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                        </svg>
                                    </span>
                                    <h3 class="text-lg font-extrabold text-[#2d1532]">{{ __('Wishlist') }}</h3>
                                </div>
                                <span class="text-xs text-[#a89588] bg-[#f5f3ff] px-2.5 py-1 rounded-full font-medium">
                                    {{ $wishlists->count() }} {{ __('produk') }}
                                </span>
                            </div>

                            @if ($wishlists->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5f3ff] inline-flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">{{ __('Wishlist masih kosong') }}</p>
                                    <p class="text-sm text-[#8b7aa0]">{{ __('Klik ikon ♡ di halaman produk untuk menyimpan favorit kamu.') }}</p>
                                    <a href="{{ route('shop') }}"
                                       class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_25px_rgba(139,92,246,0.3)] hover:-translate-y-0.5 transition-all duration-200">
                                        {{ __('Lihat Produk') }}
                                    </a>
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($wishlists as $wl)
                                        @php
                                            $prod  = $wl->product;
                                            $thumb = $prod?->images->firstWhere('urutan', 0) ?? $prod?->images->first();
                                        @endphp
                                        <div class="group flex items-start gap-3 bg-white rounded-2xl border border-[#f5f3ff] shadow-sm p-3 hover:shadow-md transition-all"
                                             id="wl-{{ $wl->product_id }}">

                                            {{-- Gambar --}}
                                            <a href="{{ $prod ? route('product.detail', $prod->id) : '#' }}"
                                               class="w-16 h-16 rounded-xl bg-gradient-to-b from-[#8b5cf6] to-[#8b5cf6] p-1.5 shrink-0 overflow-hidden">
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
                                                        {{ $prod?->nama ?? __('(Produk Dihapus)') }}
                                                    </p>
                                                </a>
                                                @if ($prod?->category)
                                                    <p class="text-xs text-[#8b5cf6] mt-0.5">{{ $prod->category->nama }}</p>
                                                @endif
                                                <p class="text-sm font-extrabold text-[#6d2857] mt-1">
                                                    @if ($prod)
                                                        @currency($prod->harga)
                                                    @else
                                                        —
                                                    @endif
                                                </p>

                                                {{-- Actions --}}
                                                <div class="flex items-center gap-2 mt-2">
                                                    @if ($prod && $prod->stok > 0)
                                                        <form method="POST" action="{{ route('cart.add') }}"
                                                              data-ajax
                                                              data-ajax-message="{{ __('Produk ditambahkan ke keranjang.') }}">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                                            <input type="hidden" name="qty" value="1">
                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-[11px] font-bold transition-colors">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                                                </svg>
                                                                {{ __('Keranjang') }}
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-400 text-[11px] font-bold">{{ __('Habis') }}</span>
                                                    @endif

                                                    {{-- Hapus dari wishlist --}}
                                                    <button type="button"
                                                            onclick="removeWishlist({{ $wl->product_id }})"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 hover:bg-red-100 text-red-400 text-[11px] font-bold transition-colors"
                                                            title="{{ __('Hapus dari wishlist') }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                        {{ __('Hapus') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB: GALERI BUKET DIGITAL -->
                    <div id="tab-galeri" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5f3ff] text-[#6d2857]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                        </svg>
                                    </span>
                                    <h3 class="text-lg font-extrabold text-[#2d1532]">{{ __('Galeri Buket Digital') }}</h3>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-[#a89588] bg-[#f5f3ff] px-2.5 py-1 rounded-full font-medium">
                                        {{ $digitalBouquets->count() }} {{ __('buket') }}
                                    </span>
                                    <a href="{{ route('pick.flowers') }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-xs font-bold transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                        </svg>
                                        {{ __('Buat Baru') }}
                                    </a>
                                </div>
                            </div>

                            @if ($digitalBouquets->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5f3ff] inline-flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">{{ __('Belum ada buket digital') }}</p>
                                    <p class="text-sm text-[#8b7aa0] mb-5">{{ __('Buat buket digital pertamamu dan simpan di sini!') }}</p>
                                    <a href="{{ route('pick.flowers') }}"
                                       class="inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_25px_rgba(139,92,246,0.3)] hover:-translate-y-0.5 transition-all duration-200">
                                        {{ __('🌸 Buat Buket Digital') }}
                                    </a>
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($digitalBouquets as $bouquet)
                                        <div class="group relative bg-white rounded-2xl border border-[#f5f3ff] shadow-sm overflow-hidden hover:shadow-md transition-all"
                                             id="bouquet-card-{{ $bouquet->slug }}">
                                            <div class="relative h-32 overflow-hidden bg-gradient-to-br from-[#c4b5fd] via-[#d68bb4] to-[#5b21b6]">
                                                <a href="{{ route('bouquet.show', $bouquet->slug) }}"
                                                   class="block h-full"
                                                   aria-label="{{ __('Lihat detail buket untuk') }} {{ $bouquet->recipient ?: __('penerima') }}">
                                                    <x-bouquet-arrangement :bouquet="$bouquet" class="h-full w-full transition-transform duration-300 group-hover:scale-105" />
                                                </a>
                                                {{-- Hapus button --}}
                                                <button type="button"
                                                        onclick="deleteBouquet('{{ $bouquet->slug }}')"
                                                        class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/20 hover:bg-red-500 text-white flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100"
                                                        title="{{ __('Hapus dari galeri') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            {{-- Info kartu --}}
                                            <div class="p-3">
                                                {{-- Pesan --}}
                                                @if ($bouquet->recipient)
                                                    <p class="text-xs text-[#a89588] mb-0.5">{{ __('To:') }} <span class="font-semibold text-[#6d2857]">{{ $bouquet->recipient }}</span></p>
                                                @endif
                                                @if ($bouquet->message)
                                                    <p class="text-xs text-gray-600 italic line-clamp-2 mb-2">
                                                        "{{ $bouquet->message }}"
                                                    </p>
                                                @endif
                                                @if ($bouquet->sender)
                                                    <p class="text-[10px] text-[#a89588] text-right mb-2">{{ __('From:') }} {{ $bouquet->sender }}</p>
                                                @endif

                                                <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#ddd6fe]">
                                                    <span class="text-[10px] text-[#b3a7c2]">{{ $bouquet->created_at->translatedFormat('d M Y') }}</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <a href="{{ route('bouquet.show', $bouquet->slug) }}"
                                                           class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-[#f5f3ff] hover:bg-[#ede9fe] text-[#a02c68] text-[11px] font-bold transition-colors">
                                                            {{ __('Lihat detail') }}
                                                        </a>
                                                        {{-- Copy link --}}
                                                        <button type="button"
                                                                onclick="copyBouquetLink('{{ $bouquet->share_url ?? route('bouquet.show', $bouquet->slug) }}')"
                                                                class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-[#f5f3ff] hover:bg-[#f5f3ff] text-[#7c3aed] text-[11px] font-bold transition-colors"
                                                                title="{{ __('Salin link') }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/>
                                                            </svg>
                                                            {{ __('Salin') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB: PESAN SAYA -->
                    <div id="tab-pesan" class="account-tab-panel hidden">
                        <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-[#f5f3ff] text-[#6d2857]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                                        </svg>
                                    </span>
                                    <h3 class="text-lg font-extrabold text-[#2d1532]">{{ __('Pesan Saya') }}</h3>
                                </div>
                                <span class="text-xs text-[#a89588] bg-[#f5f3ff] px-2.5 py-1 rounded-full font-medium">
                                    {{ $contactMessages->count() }} {{ __('pesan') }}
                                </span>
                            </div>

                            @if ($contactMessages->isEmpty())
                                <div class="flex flex-col items-center justify-center py-12 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#f5f3ff] inline-flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-[#504068] mb-1">{{ __('Belum ada pesan') }}</p>
                                    <p class="text-sm text-[#8b7aa0]">{{ __('Pesan yang kamu kirim ke kami akan muncul di sini.') }}</p>
                                    <a href="{{ route('about') }}#contact"
                                       class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-8 shadow-[0_10px_25px_rgba(139,92,246,0.3)] hover:-translate-y-0.5 transition-all duration-200">
                                        {{ __('Kirim Pesan') }}
                                    </a>
                                </div>
                            @else
                                <div class="flex flex-col gap-4">
                                    @foreach ($contactMessages as $msg)
                                        <div class="rounded-2xl border overflow-hidden
                                            {{ $msg->isReplied() ? 'border-[#ddd6fe]' : 'border-[#f5f0eb]' }}">

                                            {{-- Header pesan --}}
                                            <div class="flex items-start justify-between gap-3 px-5 py-4 bg-[#f5f3ff]">
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-bold text-[#2d1532] leading-tight truncate">
                                                        {{ $msg->subject ?: __('Pesan') }}
                                                    </p>
                                                    <p class="text-[11px] text-[#a89588] mt-0.5">
                                                        {{ $msg->created_at->translatedFormat('d M Y, H:i') }}
                                                    </p>
                                                </div>
                                                @if ($msg->isReplied())
                                                    <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                                        </svg>
                                                        {{ __('Dibalas') }}
                                                    </span>
                                                @else
                                                    <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">
                                                        {{ __('Menunggu') }}
                                                    </span>
                                                @endif
                                            </div>

                                            {{-- Isi pesan user --}}
                                            <div class="px-5 py-4 bg-white">
                                                <p class="text-xs font-semibold text-[#a89588] mb-2 uppercase tracking-wide">{{ __('Pesan kamu') }}</p>
                                                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                            </div>

                                            {{-- Balasan admin --}}
                                            @if ($msg->isReplied())
                                                <div class="px-5 py-4 bg-gradient-to-r from-[#f5f3ff] to-[#f5f0ff] border-t border-[#ddd6fe]">
                                                    <div class="flex items-center gap-2 mb-2">
                                                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-[#8b5cf6] to-[#5b21b6] flex items-center justify-center shrink-0">
                                                            <svg class="h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                                                            </svg>
                                                        </div>
                                                        <div>
                                                            <p class="text-[11px] font-bold text-[#6d2857]">
                                                                {{ $msg->repliedBy?->nama ?? __('Admin Giftify Bloom') }}
                                                            </p>
                                                            <p class="text-[10px] text-[#b3a7c2]">
                                                                {{ $msg->replied_at?->translatedFormat('d M Y, H:i') }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $msg->reply }}</p>
                                                </div>
                                            @else
                                                <div class="px-5 py-3 bg-[#faf5ff] border-t border-[#f0e8ff]">
                                                    <p class="text-xs text-[#b3a7c2] italic">{{ __('Belum ada balasan dari admin. Kami akan membalas secepatnya 🌸') }}</p>
                                                </div>
                                            @endif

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
                    <div class="w-full rounded-[20px] bg-[#f5f3ff] border border-[#ddd6fe] p-5 sm:p-6 shadow-[0_4px_16px_rgba(91,33,182,0.08)]">
                        <h3 class="text-base font-extrabold text-[#2d1532] mb-2">{{ __('Akun Anda Aman') }}</h3>
                        <p class="text-sm text-[#504068] leading-relaxed">
                            {{ __('Pastikan data pribadi Anda selalu terupdate untuk pengalaman belanja yang lebih baik') }}
                        </p>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="w-full bg-white/90 backdrop-blur-sm rounded-[20px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-5 sm:p-6">
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#6d2857] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                            </svg>
                            <h3 class="text-base font-extrabold text-[#2d1532]">{{ __('Informasi Akun') }}</h3>
                        </div>

                        <div class="flex flex-col divide-y divide-[#ddd6fe]">

                            <!-- Username -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5f3ff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-0.5">{{ __('Username') }}</p>
                                    <p class="text-sm font-semibold text-[#2d1532]">{{ $user->username }}</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5f3ff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-0.5">{{ __('Email') }}</p>
                                    <p class="text-sm font-semibold text-[#2d1532] truncate">{{ $user->email }}</p>
                                </div>
                            </div>

                            <!-- No HP -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5f3ff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-0.5">{{ __('No. HP') }}</p>
                                    <p class="text-sm font-semibold text-[#2d1532]">{{ $user->no_hp ?? '—' }}</p>
                                </div>
                            </div>

                            <!-- Status Akun -->
                            <div class="flex items-center gap-3 py-4">
                                <span class="w-8 h-8 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#f5f3ff] text-[#8b5cf6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-[#8b7aa0] font-semibold mb-1">{{ __('Status Akun') }}</p>
                                    @if ($user->is_verified)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] text-[#15803d] text-xs font-bold px-3 py-1 border border-[#bbf7d0]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                            {{ __('Terverifikasi') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 border border-amber-200">
                                            {{ __('Belum Verifikasi') }}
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

    {{-- Modal Tambah/Edit Alamat --}}
    <style>
        .no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>

    <div id="address-modal" class="fixed inset-0 z-[9999] hidden" role="dialog" aria-modal="true" aria-labelledby="address-modal-title">
        <div class="absolute inset-0 bg-[#2d1532]/40 backdrop-blur-sm" onclick="closeAddressModal()"></div>

        <div class="relative z-10 flex min-h-full items-center justify-center p-4">
            <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto no-scrollbar bg-white rounded-[28px] border border-[#ede9fe] shadow-2xl shadow-purple-900/20">

                {{-- Header --}}
                <div class="flex items-start justify-between gap-4 p-6 pb-4 border-b border-[#f3e8ff]">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 inline-flex items-center justify-center rounded-2xl bg-[#f5f3ff] text-[#6d2857] shrink-0">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                        </span>
                        <div>
                            <h3 id="address-modal-title" class="text-lg font-extrabold text-[#2d1532]">{{ __('Tambah Alamat') }}</h3>
                            <p class="text-xs text-[#8b7aa0]">{{ __('Lengkapi detail alamat pengiriman.') }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeAddressModal()"
                            class="w-9 h-9 inline-flex items-center justify-center rounded-full text-[#8b7aa0] hover:bg-[#f5f3ff] hover:text-[#6d2857] transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Form --}}
                <form id="address-form" method="POST" action="{{ route('account.address.store') }}" class="p-6 pt-5"
                      data-ajax
                      data-ajax-success="reload"
                      data-ajax-message="{{ __('Alamat berhasil disimpan.') }}">
                    @csrf
                    <input type="hidden" name="_method" id="address-method" value="POST">

                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-bold text-[#504068]">{{ __('Nama Penerima') }} <span class="text-red-400">*</span></label>
                                <input type="text" name="nama_penerima" id="addr-nama" required maxlength="100"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-bold text-[#504068]">{{ __('No. HP') }} <span class="text-red-400">*</span></label>
                                <input type="text" name="no_hp" id="addr-no_hp" required maxlength="20"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-[#504068]">{{ __('Alamat Lengkap') }} <span class="text-red-400">*</span></label>
                            <textarea name="alamat" id="addr-alamat" rows="2" required maxlength="500"
                                      placeholder="{{ __('Nama jalan, nomor rumah, RT/RW, patokan') }}"
                                      class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all resize-none"></textarea>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-[#504068]">{{ __('Kode Pos') }} <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <input type="text" name="kode_pos" id="addr-kode_pos" inputmode="numeric" maxlength="5" required
                                       placeholder="65111"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                                <span id="addr-kode-spinner" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                                    <svg class="h-4 w-4 animate-spin text-[#8b5cf6]" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                    </svg>
                                </span>
                            </div>
                            <p class="text-[11px] text-[#8b7aa0]">{{ __('Isi kode pos, provinsi & kota akan terisi otomatis.') }}</p>
                            <p id="addr-kode-info" class="text-[11px] font-medium hidden"></p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-bold text-[#504068]">{{ __('Provinsi') }} <span class="text-red-400">*</span></label>
                                <input type="text" name="provinsi" id="addr-provinsi" required maxlength="100"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-bold text-[#504068]">{{ __('Kota / Kabupaten') }} <span class="text-red-400">*</span></label>
                                <input type="text" name="kota" id="addr-kota" required maxlength="100"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-[#504068]">{{ __('Catatan Khusus') }}</label>
                            <input type="text" name="catatan_khusus" id="addr-catatan_khusus" maxlength="255"
                                   placeholder="{{ __('Contoh: titip ke resepsionis') }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-[#ddd6fe] text-sm text-[#2d1532] bg-white/90 placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40 focus:border-[#8b5cf6] transition-all"/>
                        </div>

                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" name="is_default" id="addr-is_default" value="1"
                                   class="w-4 h-4 rounded border-[#ddd6fe] text-[#8b5cf6] focus:ring-[#8b5cf6]/40"/>
                            <span class="text-sm text-[#504068] font-medium">{{ __('Jadikan alamat utama') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 mt-6 pt-5 border-t border-[#f3e8ff]">
                        <button type="button" onclick="closeAddressModal()"
                                class="rounded-full px-5 py-2.5 text-sm font-bold text-[#504068] hover:bg-[#f5f3ff] transition-colors">
                            {{ __('Batal') }}
                        </button>
                        <button type="submit"
                                class="rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-2.5 px-6 shadow-md shadow-purple-200 hover:-translate-y-0.5 transition-all">
                            {{ __('Simpan Alamat') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const addressStoreUrl    = @json(route('account.address.store'));
        const addressUpdateUrl   = @json(route('account.address.update', ['address' => '__ID__']));
        const postalLookupUrl    = @json(route('shipping.lookup-postal'));

        let postalTimer = null;

        // ── Buka/tutup modal alamat ────────────────────────────────────
        function openAddressModal(id, data) {
            const modal   = document.getElementById('address-modal');
            const form    = document.getElementById('address-form');
            const title   = document.getElementById('address-modal-title');
            const method  = document.getElementById('address-method');

            form.reset();
            resetPostalInfo();

            if (id && data) {
                title.textContent = @json(__('Edit Alamat'));
                form.action       = addressUpdateUrl.replace('__ID__', id);
                method.value      = 'PUT';

                document.getElementById('addr-nama').value           = data.nama_penerima || '';
                document.getElementById('addr-no_hp').value          = data.no_hp || '';
                document.getElementById('addr-alamat').value         = data.alamat || '';
                document.getElementById('addr-kode_pos').value       = data.kode_pos || '';
                document.getElementById('addr-provinsi').value       = data.provinsi || '';
                document.getElementById('addr-kota').value           = data.kota || '';
                document.getElementById('addr-catatan_khusus').value = data.catatan_khusus || '';
                document.getElementById('addr-is_default').checked   = !! data.is_default;
            } else {
                title.textContent = @json(__('Tambah Alamat'));
                form.action       = addressStoreUrl;
                method.value      = 'POST';
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeAddressModal() {
            document.getElementById('address-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // ── Auto-fill dari kode pos (dataset lokal) ───────────────────
        function resetPostalInfo() {
            const info = document.getElementById('addr-kode-info');
            info.classList.add('hidden');
            info.textContent = '';
        }

        function showPostalInfo(message, isError) {
            const info = document.getElementById('addr-kode-info');
            info.textContent = message;
            info.classList.remove('hidden');
            info.className = 'text-[11px] font-medium ' + (isError ? 'text-amber-600' : 'text-emerald-600');
        }

        async function lookupPostal(code) {
            const spinner = document.getElementById('addr-kode-spinner');
            spinner.classList.remove('hidden');

            try {
                const res  = await fetch(postalLookupUrl + '?code=' + encodeURIComponent(code), {
                    headers: { 'Accept': 'application/json' },
                });

                if (! res.ok) {
                    showPostalInfo(@json(__('Kode pos tidak ditemukan. Silakan isi provinsi & kota manual.')), true);
                    return;
                }

                const data = await res.json();
                document.getElementById('addr-provinsi').value = data.province || '';
                document.getElementById('addr-kota').value     = data.city || '';

                const district = data.district ? @json(__('Kec.')) + ' ' + data.district : '';
                showPostalInfo(district || @json(__('Alamat berhasil diisi otomatis.')), false);
            } catch (e) {
                showPostalInfo(@json(__('Gagal mengambil data kode pos.')), true);
            } finally {
                spinner.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const kodePos = document.getElementById('addr-kode_pos');
            if (! kodePos) return;

            kodePos.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '');
                resetPostalInfo();
                clearTimeout(postalTimer);

                if (this.value.length < 5) return;

                postalTimer = setTimeout(() => lookupPostal(this.value), 350);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeAddressModal();
            });
        });
    </script>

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
                    alert('{{ __("Pembayaran gagal. Silakan coba lagi.") }}');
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
                alert('{{ __("Gagal menghapus dari wishlist.") }}');
            });
        }

        // ── Auto-sync pesanan pending dari Midtrans API ───────────────
        function copyBouquetLink(url) {
            navigator.clipboard.writeText(url).then(function () {
                alert('{{ __("Link buket berhasil disalin.") }}');
            }).catch(function () {
                window.prompt('{{ __("Salin link buket ini:") }}', url);
            });
        }

        function deleteBouquet(slug) {
            if (!window.confirm('{{ __("Hapus buket ini dari galeri?") }}')) {
                return;
            }

            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const deleteUrl = '{{ route('bouquet.destroy', ':slug') }}'.replace(':slug', slug);

            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }).then(function (response) {
                if (!response.ok) {
                    throw new Error('{{ __("Gagal menghapus buket.") }}');
                }

                const card = document.getElementById('bouquet-card-' + slug);
                if (card) {
                    card.remove();
                }
            }).catch(function () {
                alert('{{ __("Gagal menghapus buket. Silakan coba lagi.") }}');
            });
        }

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
                        l.classList.remove('bg-[#f5f3ff]', 'text-[#6d2857]');
                        l.classList.add('text-[#504068]');
                        l.removeAttribute('aria-current');
                    });
                    link.classList.add('bg-[#f5f3ff]', 'text-[#6d2857]');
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
                        b.classList.remove('bg-[#5b21b6]', 'text-white', 'border-[#5b21b6]');
                        b.classList.add('bg-white', 'text-[#504068]', 'border-[#ddd6fe]');
                    });
                    btn.classList.add('bg-[#5b21b6]', 'text-white', 'border-[#5b21b6]');
                    btn.classList.remove('bg-white', 'text-[#504068]', 'border-[#ddd6fe]');

                    // Show the matching tab panel
                    document.querySelectorAll('.account-tab-panel').forEach(function(p) {
                        p.classList.add('hidden');
                    });
                    var panel = document.getElementById('tab-' + tab);
                    if (panel) panel.classList.remove('hidden');

                    // Also sync desktop sidebar
                    document.querySelectorAll('.account-nav-link').forEach(function(l) {
                        l.classList.remove('bg-[#f5f3ff]', 'text-[#6d2857]');
                        l.classList.add('text-[#504068]', 'hover:bg-[#f5f3ff]', 'hover:text-[#6d2857]');
                    });
                    var desktopLink = document.getElementById('nav-' + tab);
                    if (desktopLink) {
                        desktopLink.classList.add('bg-[#f5f3ff]', 'text-[#6d2857]');
                        desktopLink.classList.remove('text-[#504068]');
                    }
                });
            });

            // ── Keluar (logout) ────────────────────────────
            const keluarBtn = document.getElementById('nav-keluar');
            if (keluarBtn) {
                keluarBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (confirm('{{ __("Yakin ingin keluar dari akun?") }}')) {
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

    {{-- JS: preview foto profil sebelum submit --}}
    <script>
    (function () {
        var input = document.getElementById('foto-profil-input');
        if (!input) return;

        input.addEventListener('change', function () {
            if (!this.files || !this.files[0]) return;

            var file = this.files[0];

            // Validasi sisi klien
            var allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!allowed.includes(file.type)) {
                alert('{{ __("Format file tidak didukung. Gunakan JPG, PNG, atau WebP.") }}');
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('{{ __("Ukuran file maksimal 2 MB.") }}');
                this.value = '';
                return;
            }

            // Preview
            var reader = new FileReader();
            reader.onload = function (e) {
                var preview = document.getElementById('avatar-preview');
                if (!preview) return;

                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    // Ganti span inisial dengan img
                    var img = document.createElement('img');
                    img.id = 'avatar-preview';
                    img.src = e.target.result;
                    img.alt = '{{ __("Preview") }}';
                    img.className = 'w-full h-full object-cover';
                    preview.parentNode.replaceChild(img, preview);
                }
            };
            reader.readAsDataURL(file);

            // Auto-submit form
            document.getElementById('form-foto').requestSubmit();
        });
    })();
    </script>
</body>
</html>
