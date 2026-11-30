﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('A Digital Bouquet for') }} {{ $bouquet->recipient ?: __('Someone Special') }} — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen overflow-x-hidden bg-gradient-to-b from-[#f3eaff] via-[#fff9fc] to-[#f5ecff] antialiased">
    <x-navbar />

    <main class="flex min-h-screen items-center justify-center px-4 pt-32 pb-16 sm:pt-40">
        <section class="w-full max-w-xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#8b5cf6]">{{ __('A bouquet made especially for you') }}</p>
            <h1 class="mt-3 text-4xl sm:text-5xl font-bold text-[#6d2857]"
                style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                {{ __('For') }} {{ $bouquet->recipient ?: __('Someone Special') }}
            </h1>

            <x-bouquet-arrangement :bouquet="$bouquet"
                                   class="mx-auto mt-8 h-56 w-full max-w-md rounded-3xl bg-gradient-to-br from-[#f8efff] via-[#fffafc] to-[#f7eafd] sm:h-64" />

            <article class="mt-6 rounded-3xl border-2 border-[#ddd6fe] bg-white/95 p-7 sm:p-9 text-left shadow-[0_18px_45px_rgba(91,33,182,0.15)]">
                <p class="text-xl italic text-[#6d2857]" style="font-family:'Brush Script MT','Segoe Script',cursive;">{{ __('To') }} {{ $bouquet->recipient ?: __('You') }}</p>
                <p class="my-6 whitespace-pre-line text-center text-sm sm:text-base leading-relaxed text-[#8b5cf6]">{{ $bouquet->message ?: __('A bouquet made with love.') }}</p>
                <p class="text-right text-xl italic text-[#6d2857]" style="font-family:'Brush Script MT','Segoe Script',cursive;">{{ __('From') }} {{ $bouquet->sender ?: __('Someone who cares') }}</p>
            </article>

            <a href="{{ route('pick.flowers') }}" class="mt-8 inline-flex rounded-full bg-[#5b21b6] px-7 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-[#7c3aed]">
                {{ __('Create Your Own Bouquet') }}
            </a>
        </section>
    </main>

    <x-footer />
</body>
</html>
