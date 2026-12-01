﻿﻿﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Digital Flowers') }} — Giftify Bloom</title>
    <link rel="icon" href="{{ asset('images/admin/sidebar/Group 113.png') }}" type="image/png" sizes="1000x1000">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

<x-marquee-ticker />

<x-navbar />

<div class="mt-[126px]"></div>

<section class="relative w-full py-12 sm:py-16 lg:py-20 overflow-hidden"
         style="background: linear-gradient(180deg, #fffdf5 0%, #ffffff 60%);">

    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-8 lg:px-16">

        {{-- Heading --}}
        <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-14">
            <a href="{{ route('shop') }}"
               class="mb-5 inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#8b5cf6] hover:text-[#6d2857] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
                {{ __('Kembali ke Shop') }}
            </a>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857]"
                style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                {{ __('Digital Flowers') }}
            </h1>
            <p class="mt-3 text-sm sm:text-base text-gray-500 max-w-xl leading-relaxed">
                {{ __('Choose your favorite flowers for every special moment.') }}
            </p>
        </div>

        {{-- Grid bunga digital dari katalog admin --}}
        <div class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7 lg:gap-8">
            @forelse ($flowers as $flower)
                <a href="{{ route('pick.flowers') }}"
                   class="group flex flex-col items-center text-center bg-white rounded-2xl
                          border-2 border-[#e7e59d] hover:border-[#c4b5fd] hover:shadow-lg
                          px-4 py-6 sm:px-5 sm:py-7 transition-all duration-300 hover:scale-[1.03]">
                    <div class="w-full flex-1 flex items-center justify-center mb-4" style="min-height: 120px;">
                        <img src="{{ $flower->imageUrl() }}"
                             alt="{{ $flower->label }}"
                             class="w-[65%] h-auto max-h-[130px] object-contain drop-shadow-sm
                                    group-hover:scale-105 transition-transform duration-300"/>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-[#8b5cf6] leading-tight">
                        {{ __($flower->label) }}
                    </h3>
                </a>
            @empty
                <p class="col-span-2 sm:col-span-3 lg:col-span-4 text-center text-gray-400 text-sm py-10">
                    {{ __('Belum ada bunga digital yang tersedia.') }}
                </p>
            @endforelse
        </div>

        {{-- CTA --}}
        <div class="flex justify-center mt-12 sm:mt-16">
            <a href="{{ route('pick.flowers') }}"
               class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full
                      bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm
                      shadow-[0_8px_24px_rgba(139,92,246,0.30)] hover:-translate-y-0.5
                      transition-all duration-200">
                {{ __('Buat Buket Digital Sekarang') }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

    </div>
</section>

<x-footer></x-footer>

</body>
</html>
