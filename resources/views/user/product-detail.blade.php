<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->nama }} — Giftify Bloom</title>
    <link rel="icon" href="{{ asset('images/admin/sidebar/Group 113.png') }}" type="image/png" sizes="1000x1000">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen w-full overflow-x-hidden bg-white text-[#3b1a4a] antialiased">

@php
    $images    = $product->images;
    $mainImage = $images->firstWhere('urutan', 0) ?? $images->first();

    $inWishlist = Auth::check()
        ? \App\Models\Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
        : false;

    $hasDiscount = ! empty($product->harga_coret) && $product->harga_coret > $product->harga;
    $discount    = $hasDiscount ? round((1 - $product->harga / $product->harga_coret) * 100) : 0;
@endphp

<x-marquee-ticker />
<x-navbar />

<div class="mt-[126px]"></div>

<style>
    .thumb-active { border-color: #8b5cf6; }
    .no-scrollbar { scrollbar-width: none; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
</style>

{{-- Breadcrumb --}}
<div class="mx-auto w-full max-w-[1200px] px-6 lg:px-8 pt-2">
    <nav class="flex flex-wrap items-center gap-2 text-[13px] text-[#a1a1aa]">
        <a href="{{ url('/') }}" class="transition-colors hover:text-[#7c3aed]">{{ __('Home') }}</a>
        <span>/</span>
        <a href="{{ route('shop') }}" class="transition-colors hover:text-[#7c3aed]">{{ __('Shop') }}</a>
        @if ($product->store)
            <span>/</span>
            <a href="{{ route('store.show', $product->store->username) }}" class="transition-colors hover:text-[#7c3aed]">{{ $product->store->nama }}</a>
        @endif
        @if ($product->category)
            <span>/</span>
            <a href="{{ route('shop', ['category' => $product->category_id]) }}" class="transition-colors hover:text-[#7c3aed]">{{ $product->category->nama }}</a>
        @endif
        <span>/</span>
        <span class="max-w-[220px] truncate text-[#52525b]">{{ $product->nama }}</span>
    </nav>
</div>

{{-- Produk --}}
<section class="mx-auto w-full max-w-[1200px] px-6 pb-16 pt-8 sm:pb-20 lg:px-8">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-16">

        {{-- Galeri --}}
        <div class="flex w-full flex-col gap-4 lg:sticky lg:top-28 lg:self-start">
            <div class="relative aspect-square w-full overflow-hidden rounded-2xl">
                @if ($mainImage)
                    <img id="main-img" src="{{ Storage::url($mainImage->url) }}" alt="{{ $product->nama }}"
                         class="h-full w-full object-cover"/>
                @else
                    <div id="main-img" class="flex h-full w-full items-center justify-center">
                        <svg class="h-20 w-20 text-[#d4d4d4]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                        </svg>
                    </div>
                @endif

                @if ($hasDiscount)
                    <span class="absolute left-5 top-5 rounded-full bg-[#8b5cf6] px-3 py-1 text-[11px] font-semibold tracking-wide text-white">
                        -{{ $discount }}%
                    </span>
                @endif
            </div>

            @if ($images->count() > 1)
                <div class="no-scrollbar flex items-center gap-3 overflow-x-auto" style="-webkit-overflow-scrolling:touch;">
                    @foreach ($images as $i => $img)
                        <button type="button"
                                onclick="setMainImg('{{ Storage::url($img->url) }}', this)"
                                class="thumb h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-[#e4e4e7] transition-colors duration-200 sm:h-20 sm:w-20 {{ $i === 0 ? 'thumb-active' : '' }}">
                            <img src="{{ Storage::url($img->url) }}" alt="{{ __('Foto') }} {{ $i + 1 }}" class="h-full w-full object-cover"/>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Informasi --}}
        <div class="flex w-full flex-col">

            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]">
                {{ $product->category?->nama ?? __('Produk') }}
            </p>

            <h1 class="mt-3 text-[28px] font-semibold leading-[1.15] tracking-tight text-[#3b1a4a] sm:text-[34px] lg:text-[38px]">
                {{ $product->nama }}
            </h1>

            <div class="mt-4">
                @if ($product->stok > 0)
                    <span class="inline-flex items-center gap-1.5 text-[13px] text-[#16a34a]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#16a34a]"></span>{{ __('Tersedia') }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-[13px] text-[#e11d48]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e11d48]"></span>{{ __('Stok habis') }}
                    </span>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap items-baseline gap-3">
                <span class="text-[26px] font-semibold tracking-tight text-[#3b1a4a] sm:text-[30px]">@currency($product->harga)</span>
                @if ($hasDiscount)
                    <span class="text-[15px] text-[#a1a1aa] line-through">@currency($product->harga_coret)</span>
                    <span class="rounded-full bg-[#8b5cf6] px-2.5 py-1 text-[11px] font-semibold text-white">{{ __('Hemat') }} {{ $discount }}%</span>
                @endif
            </div>

            @if ($product->store)
                <a href="{{ route('store.show', $product->store->username) }}"
                   class="mt-6 flex items-center gap-3 rounded-2xl border border-[#ede9fe] bg-[#faf7ff] px-4 py-3 transition-colors hover:border-[#c4b5fd]">
                    @if ($product->store->logoUrl())
                        <img src="{{ $product->store->logoUrl() }}" alt="Logo {{ $product->store->nama }}"
                             class="h-11 w-11 rounded-xl object-cover border border-[#ede9fe] shrink-0"/>
                    @else
                        <span class="h-11 w-11 rounded-xl bg-[#ede9fe] flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#7c3aed]" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 001.423-5.546A3 3 0 013 4.5a3 3 0 013-3h.008a3 3 0 013 3 3 3 0 01-2.173 2.803A3 3 0 0110.5 10.5h3a3 3 0 013-3 3 3 0 01-2.173-2.803A3 3 0 0117.335 3h.006a3 3 0 013 3 3 3 0 01-2.173 2.803A3.001 3.001 0 0119.5 9.349"/>
                            </svg>
                        </span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] uppercase tracking-[0.16em] text-[#a1a1aa]">{{ __('Dijual oleh') }}</p>
                        <p class="text-[15px] font-semibold text-[#3b1a4a] truncate">{{ $product->store->nama }}</p>
                    </div>
                    <span class="text-[13px] font-medium text-[#8b5cf6] shrink-0">{{ __('Kunjungi Toko') }} &rarr;</span>
                </a>
            @endif

            @if ($product->deskripsi)
                <p class="mt-6 max-w-[52ch] text-[15px] leading-relaxed text-[#52525b]">{{ $product->deskripsi }}</p>
            @endif

            <div class="mt-8 h-px w-full bg-[#f0f0f0]"></div>

            {{-- Jumlah + Aksi --}}
            <div class="mt-8 flex flex-col gap-3">
                <div class="flex items-stretch gap-3">
                    <div class="flex h-12 shrink-0 items-center rounded-full border border-[#e4e4e7]">
                        <button id="detail-minus" type="button" onclick="changeQty(-1)"
                                class="flex h-full w-11 items-center justify-center text-lg text-[#8b5cf6] transition-colors hover:text-[#7c3aed] disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="{{ __('Kurang') }}">&minus;</button>
                        <span id="detail-qty" class="w-9 select-none text-center text-[15px] font-semibold tabular-nums text-[#3b1a4a]">1</span>
                        <button id="detail-plus" type="button" onclick="changeQty(1)"
                                class="flex h-full w-11 items-center justify-center text-lg text-[#8b5cf6] transition-colors hover:text-[#7c3aed] disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="{{ __('Tambah') }}">+</button>
                    </div>

                    <form method="POST" action="{{ route('cart.add') }}" id="form-add-cart" class="flex-1"
                          data-ajax data-ajax-message="{{ __('Produk ditambahkan ke keranjang.') }}">
                        @csrf
                        <input type="hidden" name="product_id"    value="{{ $product->id }}">
                        <input type="hidden" name="product_name"  value="{{ $product->nama }}">
                        <input type="hidden" name="product_img"   value="{{ $mainImage ? Storage::url($mainImage->url) : '' }}">
                        <input type="hidden" name="product_tag"   value="{{ $product->category?->nama ?? '' }}">
                        <input type="hidden" name="product_price" value="{{ $product->harga }}">
                        <input type="hidden" name="qty" id="hidden-qty" value="1">
                        <button type="submit" id="btn-add-cart" @if($product->stok <= 0) disabled @endif
                                class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#8b5cf6] px-6 text-[14px] font-semibold text-white transition-colors duration-200 hover:bg-[#7c3aed] disabled:cursor-not-allowed disabled:opacity-40">
                            {{ __('Tambah ke Keranjang') }}
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('cart.buy-now') }}"
                      data-ajax data-ajax-success="redirect"
                      data-ajax-message="{{ __('Mengarahkan ke halaman checkout...') }}">
                    @csrf
                    <input type="hidden" name="product_id"    value="{{ $product->id }}">
                    <input type="hidden" name="product_name"  value="{{ $product->nama }}">
                    <input type="hidden" name="product_img"   value="{{ $mainImage ? Storage::url($mainImage->url) : '' }}">
                    <input type="hidden" name="product_tag"   value="{{ $product->category?->nama ?? '' }}">
                    <input type="hidden" name="product_price" value="{{ $product->harga }}">
                    <input type="hidden" name="qty" id="hidden-qty-buy" value="1">
                    <button type="submit" @if($product->stok <= 0) disabled @endif
                            class="flex h-12 w-full items-center justify-center rounded-full border border-[#e4e4e7] bg-white px-6 text-[14px] font-semibold text-[#6d2857] transition-colors duration-200 hover:border-[#8b5cf6] hover:text-[#8b5cf6] disabled:cursor-not-allowed disabled:opacity-40">
                        {{ __('Beli Sekarang') }}
                    </button>
                </form>

                <button type="button" id="btn-wishlist"
                        data-product-id="{{ $product->id }}"
                        data-in-wishlist="{{ $inWishlist ? '1' : '0' }}"
                        @guest onclick="window.location.href='{{ route('login') }}'" @endguest
                        class="mt-2 inline-flex items-center gap-2 self-start text-[13px] transition-colors {{ $inWishlist ? 'font-semibold text-[#e11d48]' : 'text-[#71717a] hover:text-[#e11d48]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" id="wishlist-icon" class="h-4 w-4" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                    <span id="wishlist-text">{{ $inWishlist ? __('Tersimpan di Wishlist') : __('Tambah ke Wishlist') }}</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Jaminan --}}
    <div class="mt-16 grid grid-cols-1 divide-y divide-[#f0f0f0] border-y border-[#f0f0f0] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @php
            $guarantees = [
                ['title' => __('Pengemasan Rapi'), 'desc' => __('Dikemas aman dengan pita dan kartu ucapan.'),
                 'path' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
                ['title' => __('Pengiriman 1–3 Hari'), 'desc' => __('Dikirim cepat ke seluruh Indonesia.'),
                 'path' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                ['title' => __('Kualitas Terjamin'), 'desc' => __('Diperiksa sebelum dikirim ke tanganmu.'),
                 'path' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.745 3.745 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.745 3.745 0 013.296-1.043A3.745 3.745 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.745 3.745 0 013.296 1.043 3.745 3.745 0 011.043 3.296A3.745 3.745 0 0121 12z'],
            ];
        @endphp
        @foreach ($guarantees as $g)
            <div class="flex items-start gap-4 px-0 py-6 sm:px-8 sm:py-8 sm:first:pl-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-6 w-6 shrink-0 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $g['path'] }}"/>
                </svg>
                <div>
                    <h3 class="text-[14px] font-semibold text-[#3b1a4a]">{{ $g['title'] }}</h3>
                    <p class="mt-1 text-[13px] leading-relaxed text-[#a1a1aa]">{{ $g['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Detail Produk --}}
<section class="border-t border-[#f0f0f0]">
    <div class="mx-auto w-full max-w-[1200px] px-6 py-16 sm:py-20 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]">{{ __('Spesifikasi') }}</h2>
                <dl class="mt-6 divide-y divide-[#f0f0f0] border-t border-[#f0f0f0]">
                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-[14px] text-[#71717a]">{{ __('Kategori') }}</dt>
                        <dd class="text-[14px] font-medium text-[#3b1a4a]">{{ $product->category?->nama ?? '—' }}</dd>
                    </div>
                    @if ($product->store)
                        <div class="flex items-center justify-between gap-4 py-4">
                            <dt class="text-[14px] text-[#71717a]">{{ __('Toko') }}</dt>
                            <dd class="text-[14px] font-medium text-[#3b1a4a]">
                                <a href="{{ route('store.show', $product->store->username) }}" class="text-[#8b5cf6] hover:text-[#7c3aed] hover:underline">
                                    {{ $product->store->nama }}
                                </a>
                            </dd>
                        </div>
                    @endif
                    @if (! empty($product->berat_gram))
                        <div class="flex items-center justify-between gap-4 py-4">
                            <dt class="text-[14px] text-[#71717a]">{{ __('Berat') }}</dt>
                            <dd class="text-[14px] font-medium text-[#3b1a4a]">{{ number_format($product->berat_gram) }} {{ __('gram') }}</dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-[14px] text-[#71717a]">{{ __('Ketersediaan') }}</dt>
                        <dd class="text-[14px] font-medium {{ $product->stok > 0 ? 'text-[#16a34a]' : 'text-[#e11d48]' }}">
                            {{ $product->stok > 0 ? $product->stok . ' ' . __('unit tersedia') : __('Stok habis') }}
                        </dd>
                    </div>
                    @if ($hasDiscount)
                        <div class="flex items-center justify-between gap-4 py-4">
                            <dt class="text-[14px] text-[#71717a]">{{ __('Harga Normal') }}</dt>
                            <dd class="text-[14px] text-[#a1a1aa] line-through">@currency($product->harga_coret)</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]">{{ __('Panduan &amp; Perawatan') }}</h2>
                @php
                    $tips = [
                        __('Ganti air setiap 2 hari sekali agar tetap segar.'),
                        __('Jauhkan dari sinar matahari langsung dan ruangan panas.'),
                        __('Potong pangkal batang secara miring setiap 3 hari.'),
                        __('Simpan di tempat sejuk dengan sirkulasi udara baik.'),
                        __('Bersihkan vas secara rutin agar tidak berlumut.'),
                    ];
                @endphp
                <ul class="mt-6 flex flex-col gap-5">
                    @foreach ($tips as $idx => $tip)
                        <li class="flex items-start gap-4">
                            <span class="text-[12px] font-semibold tabular-nums text-[#d4d4d4]">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-[14px] leading-relaxed text-[#52525b]">{{ $tip }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Ulasan --}}
@php
    $reviews       = $product->reviews;
    $reviewCount   = $reviews->count();
    $averageRating = $reviewCount > 0 ? round($reviews->avg('rating'), 1) : 0;
    $distribution  = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($star) => [$star => $reviews->where('rating', $star)->count()]);
@endphp
<section class="border-t border-[#f0f0f0]">
    <div class="mx-auto w-full max-w-[1200px] px-6 py-16 sm:py-20 lg:px-8">
        <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]">{{ __('Ulasan & Rating') }}</h2>

        <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-[320px_1fr] lg:gap-16">
            {{-- Ringkasan rating --}}
            <div class="flex flex-col gap-6">
                <div class="rounded-2xl bg-[#faf5ff] px-6 py-7 text-center">
                    <p id="rating-average" class="text-4xl font-bold text-[#3b1a4a]">{{ number_format($averageRating, 1) }}</p>
                    <div class="mt-2 flex items-center justify-center gap-0.5 text-[15px] text-[#fbbf24]">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= round($averageRating) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                        @endfor
                    </div>
                    <p id="rating-count" class="mt-2 text-[13px] text-[#71717a]">{{ $reviewCount }} {{ __('ulasan') }}</p>
                </div>

                <div class="flex flex-col gap-2">
                    @foreach ($distribution as $star => $total)
                        @php $percent = $reviewCount > 0 ? round(($total / $reviewCount) * 100) : 0; @endphp
                        <div class="flex items-center gap-3">
                            <span class="flex w-6 items-center gap-1 text-[12px] text-[#71717a]">{{ $star }}<i class="fa-solid fa-star text-[9px] text-[#fbbf24]"></i></span>
                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#f0f0f0]">
                                <div class="h-full rounded-full bg-[#8b5cf6]" style="width: {{ $percent }}%"></div>
                            </div>
                            <span class="w-8 text-right text-[12px] tabular-nums text-[#a1a1aa]">{{ $total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Form / daftar ulasan --}}
            <div>
                <form id="review-form" action="{{ route('product.review', $product->id) }}" method="POST" data-ajax data-ajax-reset
                      class="rounded-2xl border border-[#f0f0f0] px-6 py-6">
                    @csrf
                    <p class="text-[14px] font-semibold text-[#3b1a4a]">{{ __('Beri rating produk ini') }}</p>

                    <input type="hidden" name="rating" id="review-rating" value="0">
                    <div id="rating-stars" class="mt-4 flex items-center gap-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button" class="rating-star text-2xl leading-none text-[#d4d4d4] transition-colors" data-value="{{ $i }}" aria-label="{{ $i }} {{ __('bintang') }}">
                                <i class="fa-solid fa-star"></i>
                            </button>
                        @endfor
                        <span id="rating-label" class="ml-2 text-[13px] text-[#71717a]">{{ __('Pilih rating') }}</span>
                    </div>
                    <p data-error-for="rating" class="mt-2 hidden text-[12px] text-[#e11d48]"></p>

                    <textarea name="komentar" rows="4" required minlength="10" maxlength="500"
                              placeholder="{{ __('Ceritakan pengalamanmu dengan produk ini...') }}"
                              class="mt-4 w-full resize-none rounded-xl border border-[#e4e4e7] px-4 py-3 text-[14px] text-[#3b1a4a] placeholder-[#a1a1aa] focus:border-[#8b5cf6] focus:outline-none focus:ring-1 focus:ring-[#8b5cf6]"></textarea>
                    <p data-error-for="komentar" class="mt-2 hidden text-[12px] text-[#e11d48]"></p>

                    <button type="submit" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] px-6 py-2.5 text-[14px] font-semibold text-white transition-colors hover:bg-[#7c3aed]">
                        {{ __('Kirim Ulasan') }}
                    </button>
                </form>

                <div id="review-list" class="mt-10 flex flex-col divide-y divide-[#f0f0f0] border-t border-[#f0f0f0]">
                    @forelse ($reviews as $review)
                        <article class="flex gap-4 py-6">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#f3e8ff] text-[15px] font-semibold text-[#8b5cf6]">
                                {{ strtoupper(mb_substr($review->user?->nama ?? $review->user?->username ?? 'P', 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[14px] font-semibold text-[#3b1a4a]">{{ $review->user?->nama ?? $review->user?->username ?? __('Pelanggan') }}</p>
                                        <div class="mt-0.5 flex items-center gap-0.5 text-[12px] text-[#fbbf24]">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="{{ $i <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <time class="text-[12px] text-[#a1a1aa]">{{ $review->created_at->format('d M Y') }}</time>
                                </div>
                                <p class="mt-3 text-[14px] leading-relaxed text-[#52525b]">{{ $review->komentar }}</p>
                                @if ($review->admin_reply)
                                    <div class="mt-3 rounded-xl bg-[#faf5ff] px-4 py-3">
                                        <p class="text-[12px] font-semibold text-[#8b5cf6]">{{ __('Balasan Toko') }}</p>
                                        <p class="mt-1 text-[13px] leading-relaxed text-[#52525b]">{{ $review->admin_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p id="no-reviews" class="py-10 text-center text-[14px] text-[#a1a1aa]">{{ __('Belum ada ulasan. Jadilah yang pertama!') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Produk Terkait --}}
@if ($related->isNotEmpty())
    <section class="border-t border-[#f0f0f0]">
        <div class="mx-auto w-full max-w-[1200px] px-6 py-16 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]">{{ __('Produk Terkait') }}</h2>
                <a href="{{ route('shop') }}" class="text-[13px] font-medium text-[#8b5cf6] underline underline-offset-2 hover:text-[#7c3aed]">{{ __('Lihat semua') }}</a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
                @foreach ($related as $p)
                    @php $thumb = $p->images->firstWhere('urutan', 0) ?? $p->images->first(); @endphp
                    <a href="{{ route('product.detail', $p->id) }}" class="group flex flex-col">
                        <div class="relative aspect-square w-full overflow-hidden rounded-2xl">
                            @if ($thumb)
                                <img src="{{ Storage::url($thumb->url) }}" alt="{{ $p->nama }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"/>
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <svg class="h-10 w-10 text-[#d4d4d4]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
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
                @endforeach
            </div>
        </div>
    </section>
@endif

<x-footer />

<script>
/* ── Galeri: ganti gambar utama ────────────────────────────── */
function setMainImg(url, btn) {
    var img = document.getElementById('main-img');
    if (img && img.tagName === 'IMG') { img.src = url; }

    document.querySelectorAll('.thumb').forEach(function (t) { t.classList.remove('thumb-active'); });
    if (btn) { btn.classList.add('thumb-active'); }
}

/* ── Jumlah: minus/plus + sinkronisasi input hidden ────────── */
(function () {
    var qtyEl = document.getElementById('detail-qty');
    var minus = document.getElementById('detail-minus');
    var plus  = document.getElementById('detail-plus');
    if (!qtyEl) return;

    var maxQty = {{ (int) $product->stok }};
    var qty    = 1;

    function sync() {
        qtyEl.textContent = qty;

        var hiddenCart = document.getElementById('hidden-qty');
        var hiddenBuy  = document.getElementById('hidden-qty-buy');
        if (hiddenCart) { hiddenCart.value = qty; }
        if (hiddenBuy) { hiddenBuy.value = qty; }

        if (minus) { minus.disabled = qty <= 1; }
        if (plus) { plus.disabled = maxQty <= 0 || qty >= maxQty; }
    }

    window.changeQty = function (delta) {
        if (maxQty <= 0) { return; }
        var next = qty + delta;
        if (next < 1) { next = 1; }
        if (next > maxQty) { next = maxQty; }
        qty = next;
        sync();
    };

    sync();
})();
</script>

@auth
<script>
/* ── Wishlist: toggle via AJAX ────────────────────────────── */
(function () {
    var btn = document.getElementById('btn-wishlist');
    if (!btn) { return; }

    var icon = document.getElementById('wishlist-icon');
    var text = document.getElementById('wishlist-text');

    btn.addEventListener('click', function () {
        if (btn.disabled) { return; }
        btn.disabled = true;

        var body = new FormData();
        body.append('product_id', btn.dataset.productId);
        body.append('_token', '{{ csrf_token() }}');

        fetch('{{ route('wishlist.toggle') }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: body,
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            var active = !!data.in_wishlist;
            btn.dataset.inWishlist = active ? '1' : '0';
            btn.classList.toggle('text-[#e11d48]', active);
            btn.classList.toggle('font-semibold', active);
            btn.classList.toggle('text-[#71717a]', !active);
            if (icon) { icon.setAttribute('fill', active ? 'currentColor' : 'none'); }
            if (text) { text.textContent = active ? '{{ __("Tersimpan di Wishlist") }}' : '{{ __("Tambah ke Wishlist") }}'; }
            window.GiftifyToast(active ? '{{ __("Ditambahkan ke wishlist.") }}' : '{{ __("Dihapus dari wishlist.") }}', active ? 'success' : 'info');
        })
        .catch(function () {
            window.GiftifyToast('{{ __("Gagal memperbarui wishlist.") }}', 'error');
        })
        .finally(function () { btn.disabled = false; });
    });
})();
</script>

<script>
/* ── Ulasan: pemilih bintang + tambah ulasan tanpa reload ──── */
(function () {
    var stars = document.querySelectorAll('.rating-star');
    var form  = document.getElementById('review-form');
    if (!stars.length || !form) { return; }

    var input = document.getElementById('review-rating');
    var label = document.getElementById('rating-label');
    var wrap  = document.getElementById('rating-stars');
    var labels = { 1: '{{ __("Sangat buruk") }}', 2: '{{ __("Buruk") }}', 3: '{{ __("Cukup") }}', 4: '{{ __("Bagus") }}', 5: '{{ __("Sangat bagus") }}' };

    function paint(value) {
        stars.forEach(function (star) {
            var on = Number(star.dataset.value) <= value;
            star.classList.toggle('text-[#fbbf24]', on);
            star.classList.toggle('text-[#d4d4d4]', !on);
        });
    }

    stars.forEach(function (star) {
        star.addEventListener('mouseenter', function () { paint(Number(star.dataset.value)); });
        star.addEventListener('click', function () {
            var value = Number(star.dataset.value);
            input.value = value;
            paint(value);
            if (label) { label.textContent = labels[value] || ''; }
        });
    });
    if (wrap) { wrap.addEventListener('mouseleave', function () { paint(Number(input.value) || 0); }); }

    form.addEventListener('ajax:success', function (event) {
        var review = event.detail && event.detail.data && event.detail.data.review;
        if (!review) { return; }

        input.value = 0;
        paint(0);
        if (label) { label.textContent = '{{ __("Pilih rating") }}'; }

        var list  = document.getElementById('review-list');
        var empty = document.getElementById('no-reviews');
        if (empty) { empty.remove(); }
        if (!list) { return; }

        var article = document.createElement('article');
        article.className = 'flex gap-4 py-6';

        var avatar = document.createElement('div');
        avatar.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#f3e8ff] text-[15px] font-semibold text-[#8b5cf6]';
        avatar.textContent = review.inisial;

        var body = document.createElement('div');
        body.className = 'flex-1';

        var head = document.createElement('div');
        head.className = 'flex flex-wrap items-center justify-between gap-2';

        var nameWrap = document.createElement('div');
        var name = document.createElement('p');
        name.className = 'text-[14px] font-semibold text-[#3b1a4a]';
        name.textContent = review.nama;

        var starsEl = document.createElement('div');
        starsEl.className = 'mt-0.5 flex items-center gap-0.5 text-[12px] text-[#fbbf24]';
        for (var i = 1; i <= 5; i++) {
            var ic = document.createElement('i');
            ic.className = (i <= review.rating ? 'fa-solid' : 'fa-regular') + ' fa-star';
            starsEl.appendChild(ic);
        }
        nameWrap.appendChild(name);
        nameWrap.appendChild(starsEl);

        var time = document.createElement('time');
        time.className = 'text-[12px] text-[#a1a1aa]';
        time.textContent = review.tanggal;

        head.appendChild(nameWrap);
        head.appendChild(time);

        var text = document.createElement('p');
        text.className = 'mt-3 text-[14px] leading-relaxed text-[#52525b]';
        text.textContent = review.komentar;

        body.appendChild(head);
        body.appendChild(text);
        article.appendChild(avatar);
        article.appendChild(body);
        list.insertBefore(article, list.firstChild);

        var countEl = document.getElementById('rating-count');
        if (countEl && review.total !== undefined) {
            countEl.textContent = review.total + ' {{ __("ulasan") }}';
        }
        var avgEl = document.getElementById('rating-average');
        if (avgEl && review.average !== undefined) {
            avgEl.textContent = Number(review.average).toFixed(1);
        }
    });
})();
</script>
@endauth

</body>
</html>
