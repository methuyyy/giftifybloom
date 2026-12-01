﻿﻿﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop All — Giftify Bloom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/admin/sidebar/Group 113.png') }}" type="image/png" sizes="1000x1000">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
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

    <section class="w-full relative bg-[#fdf5be] overflow-hidden">
        <div class="relative w-full overflow-hidden min-h-[360px] sm:min-h-[420px] lg:min-h-[480px] flex items-center justify-center">

            <!-- Hero background illustration -->
            <img
                src="{{ asset('images/shopall/heroshopall.png') }}"
                alt="{{ __('Shop All Bouquete Banner') }}"
                class="absolute inset-0 w-full h-full object-cover object-top select-none pointer-events-none"
            />

            <!-- Hero Center Content: Left Rose + Title + Right Rose -->
            <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center gap-3 sm:gap-6 lg:gap-10 pt-28 sm:pt-32 lg:pt-36 pb-16 sm:pb-20 lg:pb-24">
                <!-- Left Rose -->
                <div class="flex-shrink-0">
                    <img
                        src="{{ asset('images/shopall/Group 86.png') }}"
                        alt="{{ __('Rose Decoration') }}"
                        class="w-14 h-14 sm:w-24 sm:h-24 md:w-32 md:h-32 lg:w-36 lg:h-36 object-contain drop-shadow-sm select-none"
                    />
                </div>

                <!-- Center Title -->
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-[68px] font-normal text-[#8a3564] text-center tracking-normal leading-tight select-none sm:whitespace-nowrap"
                    style="font-family: 'Alex Brush', 'Great Vibes', 'Brush Script MT', 'Segoe Script', cursive;">
                    {{ __('Shop All Bouquete') }}
                </h1>

                <!-- Right Rose -->
                <div class="flex-shrink-0">
                    <img
                        src="{{ asset('images/shopall/Group 86.png') }}"
                        alt="{{ __('Rose Decoration') }}"
                        class="w-14 h-14 sm:w-24 sm:h-24 md:w-32 md:h-32 lg:w-36 lg:h-36 object-contain drop-shadow-sm select-none"
                    />
                </div>
            </div>

            <!-- Scalloped wave divider at the bottom -->
            <div class="absolute bottom-0 left-0 right-0 z-10 overflow-hidden leading-none pointer-events-none" aria-hidden="true">
                <svg class="w-full h-8 sm:h-12 lg:h-14 block" viewBox="0 0 1440 60" preserveAspectRatio="none">
                    <path
                        fill="#ffffff"
                        d="M0,45
                           A 60 38 0 0 1 120 45
                           A 60 38 0 0 1 240 45
                           A 60 38 0 0 1 360 45
                           A 60 38 0 0 1 480 45
                           A 60 38 0 0 1 600 45
                           A 60 38 0 0 1 720 45
                           A 60 38 0 0 1 840 45
                           A 60 38 0 0 1 960 45
                           A 60 38 0 0 1 1080 45
                           A 60 38 0 0 1 1200 45
                           A 60 38 0 0 1 1320 45
                           A 60 38 0 0 1 1440 45
                           L1440,60 L0,60 Z"
                    ></path>
                </svg>
            </div>
        </div>
    </section>

    <section class="w-full bg-white relative pt-14 sm:pt-20 pb-10 sm:pb-14">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">

            <div class="w-full flex flex-col items-center text-center mb-8 sm:mb-10">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857] mb-2 tracking-tight">
                    {{ __('Categories') }}
                </h2>
                <p class="text-xs sm:text-sm lg:text-base text-gray-600 max-w-2xl leading-relaxed">
                    {{ __('Explore our curated selection of flowers and personalized gifts for every special occasion. From fresh blooms to custom gift boxes, find the perfect way to make every moment memorable.') }}
                </p>
            </div>

            {{-- Kategori interaktif — lingkaran warna-warni dari kategori asli --}}
            <div class="w-full overflow-x-auto pb-2 mb-12 sm:mb-16" style="-webkit-overflow-scrolling:touch; scrollbar-width:none;">
                <div class="flex items-start justify-center gap-5 sm:gap-8 min-w-max mx-auto px-2">

                    @php
                        $activeCategory = request('category');
                        $catPalette = [
                            'birthday'    => ['#fef3c7', '#fcd34d', '#d97706'],
                            'valentine'   => ['#ffe4e6', '#fda4af', '#e11d48'],
                            'anniversary' => ['#ffe4e6', '#fda4af', '#e11d48'],
                            'wedding'     => ['#ede9fe', '#f9a8d4', '#db2777'],
                            'graduation'  => ['#d1fae5', '#6ee7b7', '#059669'],
                            'butterfly'   => ['#e0f2fe', '#7dd3fc', '#0284c7'],
                            'love'        => ['#ffe4e6', '#fda4af', '#e11d48'],
                        ];
                        $fallbackPalette = [
                            ['#fff7ed', '#fdba74', '#c2410c'],
                            ['#ecfccb', '#a3e635', '#65a30d'],
                            ['#fef9c3', '#fde047', '#a16207'],
                            ['#ffe4e6', '#fda4af', '#e11d48'],
                            ['#e0f2fe', '#7dd3fc', '#0284c7'],
                            ['#ede9fe', '#f9a8d4', '#db2777'],
                        ];
                        $catIndex = 0;
                    @endphp

                    {{-- Semua produk --}}
                    <a href="{{ route('shop') }}"
                       class="group flex flex-col items-center gap-2 shrink-0">
                        <span class="w-16 h-16 sm:h-[72px] sm:w-[72px] rounded-full flex items-center justify-center
                                     border-2 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md
                                     {{ ! $activeCategory ? 'ring-4 ring-[#f0b4cd] scale-110 shadow-md' : '' }}"
                              style="background-color: #f5f3ff; border-color: #c4b5fd;">
                            <span class="text-2xl sm:text-3xl leading-none select-none">🛍️</span>
                        </span>
                        <span class="text-[10px] sm:text-xs font-semibold text-center leading-tight max-w-[72px]
                                     {{ ! $activeCategory ? 'text-[#8b5cf6] font-bold' : 'text-[#6d2857]' }}">
                            {{ __('Semua') }}
                        </span>
                    </a>

                    {{-- Bunga digital (katalog admin) --}}
                    <a href="{{ route('shop.digital') }}"
                       class="group flex flex-col items-center gap-2 shrink-0">
                        <span class="w-16 h-16 sm:h-[72px] sm:w-[72px] rounded-full flex items-center justify-center
                                     border-2 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md
                                     {{ request()->routeIs('shop.digital') ? 'ring-4 ring-[#f0b4cd] scale-110 shadow-md' : '' }}"
                              style="background-color: #fdf2f8; border-color: #f9a8d4;">
                            <span class="text-2xl sm:text-3xl leading-none select-none">💐</span>
                        </span>
                        <span class="text-[10px] sm:text-xs font-semibold text-center leading-tight max-w-[72px]
                                     {{ request()->routeIs('shop.digital') ? 'text-[#8b5cf6] font-bold' : 'text-[#6d2857]' }}">
                            {{ __('Digital') }}
                        </span>
                    </a>

                    @foreach ($categories as $cat)
                        @php
                            $slugName = \Illuminate\Support\Str::slug($cat->nama);
                            $palette = $fallbackPalette[$catIndex % count($fallbackPalette)];
                            foreach ($catPalette as $key => $tone) {
                                if (str_contains($slugName, $key)) {
                                    $palette = $tone;
                                    break;
                                }
                            }
                            $catIndex++;
                            $isActive = $activeCategory == $cat->id;
                        @endphp
                        <a href="{{ route('shop', ['category' => $cat->id]) }}"
                           class="group flex flex-col items-center gap-2 shrink-0">
                            <span class="w-16 h-16 sm:h-[72px] sm:w-[72px] rounded-full flex items-center justify-center
                                         border-2 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md
                                         {{ $isActive ? 'ring-4 ring-[#f0b4cd] scale-110 shadow-md' : '' }}"
                                  style="background-color: {{ $palette[0] }}; border-color: {{ $palette[1] }};">
                                <x-category-icon :icon="$cat->icon" :color="$palette[2]" size="1.5rem" />
                            </span>
                            <span class="text-[10px] sm:text-xs font-semibold text-center leading-tight max-w-[72px]
                                         {{ $isActive ? 'text-[#8b5cf6] font-bold' : 'text-[#6d2857]' }}">
                                {{ \Illuminate\Support\Str::title($cat->nama) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Filter bar --}}
            <form method="GET" action="{{ route('shop') }}" data-live-search data-live-target="#shop-results"
                  class="flex flex-wrap items-center gap-3 mb-8">
                {{-- Search --}}
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('Cari produk...') }}"
                           class="w-full pl-9 pr-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all"/>
                </div>
                {{-- Kategori --}}
                <select name="category"
                        class="px-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all">
                    <option value="">{{ __('Semua Kategori') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
                {{-- Toko --}}
                <select name="store"
                        class="px-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all">
                    <option value="">{{ __('Semua Toko') }}</option>
                    @foreach ($stores as $st)
                        <option value="{{ $st->id }}" {{ request('store') == $st->id ? 'selected' : '' }}>
                            {{ $st->nama }}
                        </option>
                    @endforeach
                </select>
                {{-- Sort --}}
                <select name="sort"
                        class="px-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all">
                    <option value="newest"     {{ request('sort','newest') === 'newest'     ? 'selected' : '' }}>{{ __('Terbaru') }}</option>
                    <option value="price_asc"  {{ request('sort') === 'price_asc'           ? 'selected' : '' }}>{{ __('Harga: Termurah') }}</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc'          ? 'selected' : '' }}>{{ __('Harga: Termahal') }}</option>
                </select>
                <button type="submit"
                        class="px-5 py-2.5 bg-[#8b5cf6] text-white text-sm font-semibold rounded-full hover:bg-[#5a1f46] transition-colors">
                    {{ __('Cari') }}
                </button>
                @if (request()->hasAny(['search','category','sort','store']))
                    <a href="{{ route('shop') }}"
                       class="px-5 py-2.5 bg-[#f5f3ff] text-[#8b5cf6] text-sm font-semibold rounded-full hover:bg-[#f7dce6] transition-colors">
                        {{ __('Reset') }}
                    </a>
                @endif
            </form>

            <div id="shop-results">
            {{-- Info hasil --}}
            <p class="text-xs text-[#a89588] mb-5">
                {{ __('Menampilkan') }} {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} {{ __('dari') }} {{ $products->total() }} {{ __('produk') }}
            </p>

            <div
                id="products-grid"
                class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8 lg:gap-10 mb-12 sm:mb-16"
            >
                @forelse ($products as $p)
                    @php
                        $thumb = $p->images->firstWhere('urutan', 0) ?? $p->images->first();
                    @endphp
                    <a href="{{ route('product.detail', $p->id) }}"
                       class="group w-full flex flex-col items-center text-center cursor-pointer transition-transform duration-300 ease-out hover:scale-105">
                        <div class="relative w-full max-w-[224px] sm:max-w-[256px] aspect-square mx-auto flex items-center justify-center">
                            <div class="absolute inset-0 rounded-full"
                                 style="background: radial-gradient(ellipse at center, rgba(139,92,246,0.35) 0%, rgba(196,181,253,0.22) 50%, transparent 75%);"></div>
                            @if ($thumb)
                                <img src="{{ Storage::url($thumb->url) }}"
                                     alt="{{ $p->nama }}"
                                     class="relative z-10 w-[85%] h-[85%] object-contain drop-shadow-lg"/>
                            @else
                                <div class="relative z-10 w-[75%] h-[75%] flex items-center justify-center bg-[#f5f0ff] rounded-full">
                                    <svg class="h-14 w-14 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <h3 class="mt-3 text-sm sm:text-base lg:text-[17px] font-extrabold text-[#3b1a4a] tracking-tight leading-snug">
                            {{ $p->nama }}
                        </h3>
                        <p class="text-[12px] sm:text-sm text-[#8b5cf6] mt-0.5 font-medium">
                            {{ $p->category?->nama ?? '' }}
                        </p>
                        @if ($p->store)
                            <p class="text-[11px] sm:text-xs text-[#a18bb5] mt-0.5">
                                {{ $p->store->nama }}
                            </p>
                        @endif
                        <p class="text-[12px] sm:text-sm text-[#3b1a4a] mt-0.5 font-medium">
                            @currency($p->harga)
                        </p>
                    </a>
                @empty
                    <div class="col-span-4 py-16 flex flex-col items-center text-[#a89588]">
                        <svg class="h-14 w-14 mb-3 text-[#ddd6fe]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <p class="text-sm font-medium">{{ __('Belum ada produk yang tersedia.') }}</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="w-full flex items-center justify-center gap-2 sm:gap-3">
                    {{-- Prev --}}
                    @if ($products->onFirstPage())
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </a>
                    @endif

                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page == $products->currentPage())
                            <span class="w-10 h-10 sm:w-11 sm:h-11 inline-flex items-center justify-center rounded-full text-sm font-bold bg-[#8b5cf6] text-white shadow-lg scale-105">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-10 h-10 sm:w-11 sm:h-11 inline-flex items-center justify-center rounded-full text-sm font-bold bg-white text-[#6d2857] hover:bg-[#f5f3ff] transition-all">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    @else
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </span>
                    @endif
                </div>
            @endif
            </div>

        </div>
    </section>

    <section class="w-full relative py-16 sm:py-24 pb-16 sm:pb-28 lg:pb-40 mb-10 sm:mb-20 overflow-hidden"
             style="background: #ffffff;">

        <!-- Daun kiri atas: besar, turun, masuk ke dalam halaman -->
        <div class="absolute left-0 top-0 w-48 sm:w-64 lg:w-80 pointer-events-none" aria-hidden="true">
            <img src="{{ asset('images/landing/daun_2.png') }}"
                 alt="{{ __('Leaf decoration') }}" class="w-full h-auto object-contain opacity-95 drop-shadow-lg"/>
        </div>

        <!-- Bear kanan bawah -->
        <div class="absolute right-3 bottom-4 w-14 sm:w-16 lg:w-20 pointer-events-none opacity-70" aria-hidden="true">
            <img src="{{ asset('images/landing/kupu.png') }}"
                 alt="{{ __('Bear decoration') }}" class="w-full h-auto object-contain drop-shadow-md"/>
        </div>

        <div class="w-full max-w-6xl mx-auto px-4 sm:px-8 lg:px-16 relative z-10">

            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857] mb-10 sm:mb-14 tracking-tight text-center">
                {{ __('Digital Flowers') }}
            </h2>

            <div class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7 lg:gap-8">
                @forelse ($digitalFlowers as $flower)
                    <a href="{{ route('pick.flowers') }}"
                       class="group w-full bg-white rounded-2xl border-2 border-[#d4e157]
                              flex flex-col items-center text-center aspect-square justify-center p-4 sm:p-5
                              transition-transform duration-300 hover:scale-105">
                        <img
                            src="{{ $flower->imageUrl() }}"
                            alt="{{ $flower->label }}"
                            class="w-3/4 max-w-[128px] h-auto aspect-square object-contain drop-shadow-md mb-3"
                        />
                        <h3 class="text-sm sm:text-base font-extrabold text-[#4a1a5c] tracking-tight">
                            {{ __($flower->label) }}
                        </h3>
                    </a>
                @empty
                    <p class="col-span-2 sm:col-span-3 lg:col-span-4 text-center text-gray-400 text-sm py-8">
                        {{ __('Belum ada bunga digital yang tersedia.') }}
                    </p>
                @endforelse
            </div>

        </div>
    </section>

    <x-footer></x-footer>

</body>
</html>
