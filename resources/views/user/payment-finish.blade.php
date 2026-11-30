﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Berhasil — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-gradient-to-br from-[#f7efff] via-[#fbf6ff] to-[#fff5f0] antialiased min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl border border-[#ede9fe] shadow-[0_20px_60px_rgba(91,33,182,0.12)] p-8 text-center">

            @if ($order->status === 'processing' || $order->status === 'paid')
                {{-- Sukses --}}
                <div class="w-20 h-20 rounded-full bg-[#dcfce7] flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#16a34a]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-[#6d2857] mb-2">{{ __('Pembayaran Berhasil! 🌸') }}</h1>
                <p class="text-sm text-gray-500 mb-1">{{ __('Terima kasih sudah berbelanja di Giftify Bloom.') }}</p>
                <p class="text-xs text-[#a89588] mb-6">{{ __('Pesananmu sedang diproses dan akan segera dikirim.') }}</p>

            @elseif ($order->status === 'cancelled')
                {{-- Gagal --}}
                <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-red-600 mb-2">{{ __('Pembayaran Gagal') }}</h1>
                <p class="text-sm text-gray-500 mb-6">{{ __('Transaksi dibatalkan atau expired. Silakan coba lagi.') }}</p>

            @else
                {{-- Pending --}}
                <div class="w-20 h-20 rounded-full bg-amber-50 flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-amber-600 mb-2">{{ __('Menunggu Pembayaran') }}</h1>
                <p class="text-sm text-gray-500 mb-6">{{ __('Selesaikan pembayaran sesuai instruksi yang diberikan.') }}</p>
            @endif

            {{-- Detail Order --}}
            <div class="bg-[#faf5ff] rounded-2xl p-4 mb-6 text-left">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-[#a89588] font-medium">{{ __('Kode Pesanan') }}</span>
                    <span class="text-sm font-bold text-[#6d2857]">{{ $order->kode_order }}</span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-[#a89588] font-medium">{{ __('Status') }}</span>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full
                        {{ $order->status === 'processing' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'cancelled' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700') }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-[#a89588] font-medium">{{ __('Subtotal Produk') }}</span>
                    <span class="text-sm font-semibold text-gray-800">@currency($order->subtotal)</span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-[#a89588] font-medium">{{ __('Ongkos Kirim') }}</span>
                    <span class="text-sm font-semibold {{ $order->ongkir > 0 ? 'text-gray-800' : 'text-emerald-600' }}">
                        {{ $order->ongkir > 0 ? 'Rp ' . number_format($order->ongkir, 0, ',', '.') : __('Gratis (Ambil di Toko)') }}
                    </span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-[#ede9fe]">
                    <span class="text-xs text-[#a89588] font-semibold">{{ __('Total Pembayaran') }}</span>
                    <span class="text-base font-extrabold text-[#6d2857]">@currency($order->total)</span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <a href="{{ route('shop') }}"
                   class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed]
                          text-white font-bold text-sm py-3 transition-colors">
                    {{ __('Lanjut Belanja') }}
                </a>
                <a href="{{ url('/') }}"
                   class="w-full inline-flex items-center justify-center rounded-full bg-[#f5f0ff] hover:bg-[#ede9fe]
                          text-[#7c3aed] font-semibold text-sm py-3 transition-colors">
                    {{ __('Kembali ke Beranda') }}
                </a>
            </div>

        </div>
    </div>

</body>
</html>
