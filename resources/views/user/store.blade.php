<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $store->nama }} — Giftify Bloom</title>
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

{{-- Header toko --}}
<section class="w-full bg-gradient-to-b from-[#f5f3ff] to-white border-b border-[#ede9fe]">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <nav class="flex flex-wrap items-center gap-2 text-[13px] text-[#a1a1aa] mb-6">
            <a href="{{ url('/') }}" class="transition-colors hover:text-[#7c3aed]">{{ __('Home') }}</a>
            <span>/</span>
            <a href="{{ route('shop') }}" class="transition-colors hover:text-[#7c3aed]">{{ __('Shop') }}</a>
            <span>/</span>
            <span class="text-[#52525b]">{{ $store->nama }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center gap-5 sm:gap-7">
            @if ($store->logoUrl())
                <img src="{{ $store->logoUrl() }}" alt="Logo {{ $store->nama }}"
                     class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl object-cover border border-[#ede9fe] shadow-sm shrink-0"/>
            @else
                <div class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl bg-[#ede9fe] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#7c3aed]" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 001.423-5.546A3 3 0 013 4.5a3 3 0 013-3h.008a3 3 0 013 3 3 3 0 01-2.173 2.803A3 3 0 0110.5 10.5h3a3 3 0 013-3 3 3 0 01-2.173-2.803A3 3 0 0117.335 3h.006a3 3 0 013 3 3 3 0 01-2.173 2.803A3.001 3.001 0 0119.5 9.349"/>
                    </svg>
                </div>
            @endif

            <div class="min-w-0">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3b1a4a] tracking-tight">{{ $store->nama }}</h1>
                <p class="text-sm text-[#8b5cf6] font-semibold mt-0.5">&#64;{{ $store->username }}</p>
                @if ($store->tagline)
                    <p class="text-sm text-[#52525b] mt-2 max-w-xl leading-relaxed">{{ $store->tagline }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-3 text-[13px] text-[#71717a]">
                    <span class="inline-flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                        {{ $totalProducts }} {{ __('produk') }}
                    </span>
                    @if ($store->jam_buka)
                        <span class="inline-flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $store->jam_buka }}
                        </span>
                    @endif
                    @if ($store->no_hp)
                        <span class="inline-flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            {{ $store->no_hp }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @if ($store->deskripsi)
            <p class="mt-6 text-sm text-[#52525b] leading-relaxed max-w-3xl">{{ $store->deskripsi }}</p>
        @endif
    </div>
</section>

{{-- Daftar produk toko --}}
<section class="w-full bg-white">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

        <div class="flex items-end justify-between gap-4 mb-8">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#6d2857] tracking-tight">{{ __('Produk Toko') }}</h2>
            <a href="{{ route('shop', ['store' => $store->id]) }}"
               class="text-[13px] font-medium text-[#8b5cf6] underline underline-offset-2 hover:text-[#7c3aed] shrink-0">
                {{ __('Lihat di Shop') }}
            </a>
        </div>

        <div class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8">
            @forelse ($products as $p)
                @php $thumb = $p->images->firstWhere('urutan', 0) ?? $p->images->first(); @endphp
                <a href="{{ route('product.detail', $p->id) }}" class="group flex flex-col">
                    <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-[#f5f5f5]">
                        @if ($thumb)
                            <img src="{{ Storage::url($thumb->url) }}" alt="{{ $p->nama }}"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"/>
                        @else
                            <div class="flex h-full w-full items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#d4d4d4]" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 flex flex-col gap-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#a1a1aa]">{{ $p->category?->nama ?? '' }}</p>
                        <h3 class="line-clamp-2 text-[15px] font-medium leading-snug text-[#3b1a4a]">{{ $p->nama }}</h3>
                        <p class="mt-1 text-[14px] text-[#52525b]">@currency($p->harga)</p>
                    </div>
                </a>
            @empty
                <div class="col-span-2 sm:col-span-3 lg:col-span-4 py-16 flex flex-col items-center text-[#a89588]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mb-3 text-[#ddd6fe]" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                    <p class="text-sm font-medium">{{ __('Toko ini belum memiliki produk yang tersedia.') }}</p>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="w-full flex items-center justify-center gap-2 sm:gap-3 mt-12">
                @if ($products->onFirstPage())
                    <span class="w-10 h-10 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="w-10 h-10 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </a>
                @endif

                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page == $products->currentPage())
                        <span class="w-10 h-10 inline-flex items-center justify-center rounded-full text-sm font-bold bg-[#8b5cf6] text-white shadow-lg scale-105">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-10 h-10 inline-flex items-center justify-center rounded-full text-sm font-bold bg-white text-[#6d2857] hover:bg-[#f5f3ff] transition-all">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="w-10 h-10 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                @else
                    <span class="w-10 h-10 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </span>
                @endif
            </div>
        @endif

    </div>
</section>

<x-footer />

</body>
</html>
