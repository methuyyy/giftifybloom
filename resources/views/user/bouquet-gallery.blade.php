﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Bouquet Gallery — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen overflow-x-hidden bg-gradient-to-b from-[#f5edff] via-[#fffafd] to-white antialiased">
    <x-navbar />

    <main class="w-full pt-36 sm:pt-44 pb-16 sm:pb-24">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-10 sm:mb-14">
                <div>
                    <p class="text-xs sm:text-sm font-semibold tracking-[0.2em] uppercase text-[#8b5cf6]">{{ __('Your creations') }}</p>
                    <h1 class="mt-2 text-4xl sm:text-5xl font-bold text-[#6d2857]"
                        style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                        {{ __('Bouquet Gallery') }}
                    </h1>
                    <p class="mt-3 max-w-xl text-sm sm:text-base leading-relaxed text-[#806b80]">
                        {{ __('Simpan dan lihat kembali digital bouquet yang sudah kamu buat.') }}
                    </p>
                </div>
                <a href="{{ route('pick.flowers') }}"
                   class="inline-flex items-center justify-center rounded-full bg-[#5b21b6] px-6 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(91,33,182,0.25)] transition hover:-translate-y-0.5 hover:bg-[#7c3aed]">
                    {{ __('Create a Bouquet') }}
                </a>
            </div>

            @if ($bouquets->isEmpty())
                <div class="rounded-3xl border border-[#ddd6fe] bg-white/90 px-6 py-14 text-center shadow-sm">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#ede9fe] text-3xl">🌷</div>
                    <h2 class="mt-5 text-xl font-bold text-[#6d2857]">{{ __('Gallery kamu masih kosong') }}</h2>
                    <p class="mt-2 text-sm text-[#806b80]">{{ __('Buat digital bouquet pertamamu dan karya itu akan muncul di sini.') }}</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
                    @foreach ($bouquets as $bouquet)
                        <article class="group overflow-hidden rounded-3xl border border-[#ddd6fe] bg-white shadow-[0_10px_30px_rgba(91,33,182,0.08)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(91,33,182,0.15)]">
                            <div class="relative aspect-[5/4] overflow-hidden bg-gradient-to-br from-[#f8efff] via-[#fffafc] to-[#f7eafd] p-5">
                                <x-bouquet-arrangement :bouquet="$bouquet" class="h-full w-full transition duration-300 group-hover:scale-105" />
                                <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#8b5cf6] shadow-sm">
                                    {{ $bouquet->theme ?: __('Custom bouquet') }}
                                </span>
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-[#a087a0]">{{ __('For') }} {{ $bouquet->recipient ?: __('Someone special') }}</p>
                                <h2 class="mt-1 truncate text-lg font-bold text-[#6d2857]">{{ ucfirst($bouquet->flower) }} {{ __('Bouquet') }}</h2>
                                <p class="mt-2 min-h-10 text-sm leading-relaxed text-[#806b80]">
                                    {{ $bouquet->message ?: __('A bouquet made with love.') }}
                                </p>
                                <div class="mt-5 flex items-center justify-between gap-3 border-t border-[#f0e7f3] pt-4">
                                    <a href="{{ route('bouquet.show', $bouquet->slug) }}" class="text-sm font-semibold text-[#8b5cf6] hover:text-[#6d2857]">{{ __('View bouquet') }}</a>
                                    <button type="button"
                                            data-ajax-action="{{ route('bouquet.destroy', $bouquet->slug) }}"
                                            data-method="DELETE"
                                            data-confirm="{{ __('Hapus bouquet ini dari galeri?') }}"
                                            data-ajax-remove="article"
                                            data-ajax-message="{{ __('Bouquet dihapus dari galeri.') }}"
                                            class="text-xs font-semibold text-[#7c3aed] transition hover:text-red-600">
                                        {{ __('Delete') }}
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $bouquets->links() }}
                </div>
            @endif
        </div>
    </main>

    <x-footer />
</body>
</html>
