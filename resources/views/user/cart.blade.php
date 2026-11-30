﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        .material-symbols-rounded { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; user-select: none; }
        .icon-filled { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden" data-ongkir="{{ $ongkir }}">

    <x-navbar />
    <div class="mt-[74px]"></div>


{{-- Beri padding atas yang cukup agar teks "Keranjang Belanja" tidak tertutup --}}
<main class="mx-auto max-w-6xl px-4 pt-28 pb-16">
</main>

    @if (session('success'))
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-10 mb-4">
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
                <span class="material-symbols-rounded icon-filled text-xl shrink-0">check_circle</span>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @guest
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-10 mb-4">
            <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-700 text-sm font-medium px-4 py-3 rounded-xl">
                <span class="material-symbols-rounded icon-filled text-xl shrink-0">warning</span>
                <span>
                    {{ __('Kamu belum login. Keranjang ini hanya tersimpan sementara.') }}
                    <a href="{{ route('login') }}" class="underline font-bold hover:text-amber-900">{{ __('Login') }}</a>
                    {{ __('agar keranjang tersimpan permanen.') }}
                </span>
            </div>
        </div>
    @endguest

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-10 pb-20">

        {{-- Page Header --}}
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('shop') }}" class="w-9 h-9 inline-flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 transition-colors shrink-0">
                <span class="material-symbols-rounded text-xl">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">{{ __('Keranjang Belanja') }}</h1>
                <p class="text-sm text-gray-400 mt-0.5">{{ $items->sum('qty') }} {{ __('item dalam keranjang') }}</p>
            </div>
        </div>

        <div class="w-full grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6 items-start">

            {{-- LEFT: Item list --}}
            <div id="cart-items" class="w-full flex flex-col gap-3">

                @forelse ($items as $item)
                    <article
                        class="cart-item w-full bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5 transition-all hover:shadow-md"
                        data-id="{{ $item['id'] }}"
                        data-price="{{ $item['price'] }}"
                    >
                        <div class="flex items-start gap-4">

                            {{-- Image --}}
                            <div class="w-20 h-20 sm:w-24 sm:h-24 shrink-0 rounded-xl bg-[#f5f3ff] overflow-hidden flex items-center justify-center">
                                @if ($item['img'])
                                    <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-contain p-2"/>
                                @else
                                    <span class="material-symbols-rounded text-4xl text-[#c4b5fd]">local_florist</span>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="text-base sm:text-lg font-semibold text-gray-900 leading-tight truncate">{{ $item['name'] }}</h3>
                                        @if ($item['tag'])
                                            <p class="text-sm text-[#8b5cf6] font-medium mt-0.5">{{ $item['tag'] }}</p>
                                        @endif
                                        <p class="text-base font-bold text-gray-900 mt-2">@currency($item['price'])</p>
                                    </div>

                                    {{-- Delete --}}
                                    <form method="POST" action="{{ route('cart.remove', $item['id']) }}" class="shrink-0"
                                          data-ajax
                                          data-cart-remove
                                          data-ajax-message="{{ __('Item dihapus dari keranjang.') }}"
                                          data-confirm="{{ __('Hapus item ini dari keranjang?') }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-8 h-8 rounded-full inline-flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 transition-all"
                                                aria-label="{{ __('Hapus item') }}">
                                            <span class="material-symbols-rounded text-lg">close</span>
                                        </button>
                                    </form>
                                </div>

                                {{-- Bottom: subtotal + qty --}}
                                <div class="flex items-center justify-between gap-3 mt-3 pt-3 border-t border-gray-50">
                                    <div>
                                        <p class="text-xs text-gray-400 font-medium mb-0.5">{{ __('Subtotal') }}</p>
                                        <p class="item-estimate text-sm font-bold text-[#8b5cf6]">@currency($item['price'] * $item['qty'])</p>
                                    </div>

                                    <form method="POST" action="{{ route('cart.update', $item['id']) }}" class="qty-form" data-ajax>
                                        @csrf
                                        <input type="hidden" name="qty" class="qty-hidden" value="{{ $item['qty'] }}"/>
                                        <div class="qty-control flex items-center gap-1 bg-gray-50 border border-gray-200 rounded-full p-1">
                                            <button type="button"
                                                    class="qty-minus w-8 h-8 inline-flex items-center justify-center rounded-full text-gray-500 hover:bg-white hover:text-gray-900 hover:shadow-sm transition-all disabled:opacity-30 disabled:cursor-not-allowed"
                                                    aria-label="{{ __('Kurang') }}"
                                                    {{ $item['qty'] <= 1 ? 'disabled' : '' }}>
                                                <span class="material-symbols-rounded text-lg">remove</span>
                                            </button>
                                            <span class="qty-value w-9 text-center text-sm font-bold text-gray-900 tabular-nums select-none">{{ $item['qty'] }}</span>
                                            <button type="button"
                                                    class="qty-plus w-8 h-8 inline-flex items-center justify-center rounded-full text-gray-500 hover:bg-white hover:text-gray-900 hover:shadow-sm transition-all"
                                                    aria-label="{{ __('Tambah') }}">
                                                <span class="material-symbols-rounded text-lg">add</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>

                @empty
                    <div class="w-full bg-white rounded-2xl border border-gray-100 p-16 flex flex-col items-center justify-center text-center gap-4">
                        <div class="w-20 h-20 rounded-full bg-gray-50 flex items-center justify-center">
                            <span class="material-symbols-rounded text-5xl text-gray-300">shopping_cart</span>
                        </div>
                        <div>
                            <p class="text-lg font-semibold text-gray-700">{{ __('Keranjang masih kosong') }}</p>
                            <p class="text-sm text-gray-400 mt-1">{{ __('Yuk pilih buket favoritmu!') }}</p>
                        </div>
                        <a href="{{ route('shop') }}"
                           class="mt-1 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-semibold text-sm px-6 py-2.5 transition-all shadow-sm">
                            <span class="material-symbols-rounded text-lg">storefront</span>
                            {{ __('Lihat Produk') }}
                        </a>
                    </div>
                @endforelse

            </div>

            {{-- RIGHT: Summary --}}
            <aside class="w-full flex flex-col gap-4 lg:sticky lg:top-24">

                <div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">

                    <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                        <span class="material-symbols-rounded text-xl text-[#8b5cf6]">receipt_long</span>
                        {{ __('Ringkasan Pesanan') }}
                    </h2>

                    <div class="space-y-3 pb-4 mb-4 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">{{ __('Subtotal') }} (<span id="count-items">{{ $items->sum('qty') }}</span> {{ __('item') }})</span>
                            <span id="subtotal" class="text-sm font-semibold text-gray-900">@currency($subtotal)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">{{ __('Ongkos Kirim GoSend') }}</span>
                            <span id="shipping-cost" class="text-right text-sm font-semibold {{ $items->isEmpty() ? 'text-gray-400' : 'text-amber-600' }}">
                                {{ $items->isEmpty() ? '—' : __('Dibayar terpisah') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <span class="text-sm font-bold text-gray-900">{{ __('Total Produk') }}</span>
                        <span id="grand-total" class="text-xl font-bold text-[#8b5cf6] tabular-nums">@currency($grand)</span>
                    </div>

                    {{-- Catatan --}}
                    <form method="POST" action="{{ route('cart.catatan') }}" id="form-catatan" class="mb-5">
                        @csrf
                        <label class="text-xs font-semibold text-gray-600 flex items-center gap-1.5 mb-2">
                            <span class="material-symbols-rounded text-base text-gray-400">notes</span>
                            {{ __('Catatan Pesanan') }}
                        </label>
                        <textarea name="catatan" id="catatan" rows="3" maxlength="500"
                                  placeholder="{{ __('Tulis catatan untuk pesanan ini...') }}"
                                  class="w-full px-3 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/30 focus:border-[#8b5cf6] transition-all resize-none leading-relaxed">{{ $catatan }}</textarea>
                        <p id="catatan-status" class="text-[11px] text-gray-400 mt-1 h-4"></p>
                    </form>

                    {{-- Metode Pembayaran --}}
                    <div class="mb-5">
                        <p class="text-xs font-semibold text-gray-600 flex items-center gap-1.5 mb-3">
                            <span class="material-symbols-rounded text-base text-gray-400">credit_card</span>
                            {{ __('Metode Pembayaran') }}
                        </p>
                        <div class="flex flex-col gap-2">
                            @foreach ([
                                ['value' => 'voucher',  'label' => __('Voucher'),       'icon' => 'confirmation_number'],
                                ['value' => 'transfer', 'label' => __('Transfer Bank'), 'icon' => 'account_balance'],
                                ['value' => 'ewallet',  'label' => __('E-Wallet'),      'icon' => 'account_balance_wallet'],
                            ] as $i => $pm)
                                <label class="payment-label flex items-center gap-3 rounded-xl border px-3.5 py-2.5 cursor-pointer transition-all
                                              {{ $i === 0 ? 'border-[#8b5cf6] bg-[#f5f3ff]' : 'border-gray-200 bg-white hover:border-[#c4b5fd] hover:bg-[#fffaf2]' }}">
                                    <input type="radio" name="payment" value="{{ $pm['value'] }}" class="payment-radio sr-only" {{ $i === 0 ? 'checked' : '' }}/>
                                    <span class="pay-ring w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 transition-all {{ $i === 0 ? 'border-[#8b5cf6]' : 'border-gray-300' }}">
                                        <span class="pay-dot w-2 h-2 rounded-full transition-all {{ $i === 0 ? 'bg-[#8b5cf6]' : 'bg-transparent' }}"></span>
                                    </span>
                                    <span class="pay-icon material-symbols-rounded text-lg {{ $i === 0 ? 'text-[#8b5cf6]' : 'text-gray-400' }}">{{ $pm['icon'] }}</span>
                                    <span class="pay-text text-sm font-medium {{ $i === 0 ? 'text-[#6d2857]' : 'text-gray-600' }}">{{ $pm['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- CTA Button --}}
                    @if ($items->isNotEmpty())
                        @auth
                            <a href="{{ route('checkout') }}"
                               class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#8b5cf6] hover:bg-[#7c3aed] active:scale-[0.98] text-white font-semibold text-sm py-3.5 px-6 shadow-[0_8px_20px_rgba(139,92,246,0.3)] hover:shadow-[0_10px_24px_rgba(139,92,246,0.4)] transition-all duration-200">
                                <span class="material-symbols-rounded text-lg">shopping_bag</span>
                                {{ __('Lanjut ke Checkout') }}
                                <span class="material-symbols-rounded text-base ml-auto opacity-70">chevron_right</span>
                            </a>
                        @else
                            <div class="w-full flex flex-col gap-2">
                                <a href="{{ route('login') }}?redirect={{ urlencode(route('checkout')) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#8b5cf6] hover:bg-[#7c3aed] active:scale-[0.98] text-white font-semibold text-sm py-3.5 px-6 shadow-[0_8px_20px_rgba(139,92,246,0.3)] hover:shadow-[0_10px_24px_rgba(139,92,246,0.4)] transition-all duration-200">
                                    <span class="material-symbols-rounded text-lg">login</span>
                                    {{ __('Login untuk Checkout') }}
                                    <span class="material-symbols-rounded text-base ml-auto opacity-70">chevron_right</span>
                                </a>
                                <p class="text-center text-xs text-[#a89588]">
                                    {{ __('Belum punya akun?') }}
                                    <a href="{{ route('register') }}" class="text-[#8b5cf6] font-semibold hover:underline">{{ __('Daftar gratis') }}</a>
                                </p>
                            </div>
                        @endauth
                    @else
                        <button disabled class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gray-200 text-gray-400 font-semibold text-sm py-3.5 px-6 cursor-not-allowed">
                            <span class="material-symbols-rounded text-lg">shopping_bag</span>
                            {{ __('Lanjut ke Checkout') }}
                        </button>
                    @endif

                </div>

                {{-- Trust badges --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded icon-filled text-xl text-[#8b5cf6]">verified_user</span>
                        <div>
                            <p class="text-xs font-semibold text-gray-700">{{ __('Transaksi Aman') }}</p>
                            <p class="text-[11px] text-gray-400">{{ __('Data Anda dilindungi') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded icon-filled text-xl text-[#8b5cf6]">local_shipping</span>
                        <div>
                            <p class="text-xs font-semibold text-gray-700">{{ __('Pengiriman Cepat') }}</p>
                            <p class="text-[11px] text-gray-400">{{ __('GoSend & Pickup tersedia') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded icon-filled text-xl text-[#8b5cf6]">support_agent</span>
                        <div>
                            <p class="text-xs font-semibold text-gray-700">{{ __('Customer Support') }}</p>
                            <p class="text-[11px] text-gray-400">{{ __('Siap membantu Anda') }}</p>
                        </div>
                    </div>
                </div>

            </aside>

        </div>
    </div>

    <x-footer />

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const ongkir       = Number(document.body.dataset.ongkir) || 0;
        const cartWrap     = document.getElementById('cart-items');
        const countItemsEl = document.getElementById('count-items');
        const subtotalEl   = document.getElementById('subtotal');
        const grandEl      = document.getElementById('grand-total');

        function formatCurrency(v) {
            return new Intl.NumberFormat('{{ app()->getLocale() === "en" ? "en-US" : "id-ID" }}', {
                style: 'currency', currency: 'IDR', maximumFractionDigits: 0,
            }).format(v);
        }

        function recompute() {
            let subtotal = 0, totalQty = 0;
            cartWrap.querySelectorAll('.cart-item').forEach(function (art) {
                const price = Number(art.dataset.price) || 0;
                const qtyEl = art.querySelector('.qty-value');
                const estEl = art.querySelector('.item-estimate');
                const qty   = parseInt(qtyEl.textContent.trim(), 10) || 1;
                estEl.textContent = formatCurrency(price * qty);
                subtotal += price * qty;
                totalQty += qty;
            });
            if (countItemsEl) countItemsEl.textContent = totalQty;
            if (subtotalEl)   subtotalEl.textContent   = formatCurrency(subtotal);
            if (grandEl)      grandEl.textContent      = formatCurrency(subtotal);
        }

        cartWrap.addEventListener('click', function (e) {
            const art      = e.target.closest('.cart-item');
            if (!art) return;
            const minusBtn = e.target.closest('.qty-minus');
            const plusBtn  = e.target.closest('.qty-plus');
            if (!minusBtn && !plusBtn) return;

            const qtyEl    = art.querySelector('.qty-value');
            const minusEl  = art.querySelector('.qty-minus');
            const hiddenEl = art.querySelector('.qty-hidden');
            const form     = art.querySelector('.qty-form');
            let qty = parseInt(qtyEl.textContent.trim(), 10) || 1;
            qty = minusBtn ? Math.max(1, qty - 1) : qty + 1;
            qtyEl.textContent = qty;
            hiddenEl.value    = qty;
            minusEl.disabled  = qty <= 1;
            recompute();
            clearTimeout(art._debounce);
            art._debounce = setTimeout(function () { form.requestSubmit(); }, 600);
        });

        // Sinkronisasi ringkasan setelah aksi AJAX (ubah qty / hapus item) berhasil.
        cartWrap.addEventListener('ajax:success', function (e) {
            const data = e.detail && e.detail.data;
            if (data && data.success === false) { return; }

            const form = e.target;
            if (form.hasAttribute('data-cart-remove')) {
                const art = form.closest('.cart-item');
                if (art) { art.remove(); }
            }
            recompute();
            if (!cartWrap.querySelector('.cart-item')) {
                window.location.reload();
            }
        });

        recompute();

        document.querySelectorAll('.payment-radio').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.querySelectorAll('.payment-label').forEach(function (lbl) {
                    const r    = lbl.querySelector('.payment-radio');
                    const ring = lbl.querySelector('.pay-ring');
                    const dot  = lbl.querySelector('.pay-dot');
                    const icon = lbl.querySelector('.pay-icon');
                    const txt  = lbl.querySelector('.pay-text');
                    if (r.checked) {
                        lbl.classList.remove('border-gray-200','bg-white'); lbl.classList.add('border-[#8b5cf6]','bg-[#f5f3ff]');
                        ring.classList.remove('border-gray-300'); ring.classList.add('border-[#8b5cf6]');
                        dot.classList.remove('bg-transparent');   dot.classList.add('bg-[#8b5cf6]');
                        icon.classList.remove('text-gray-400');   icon.classList.add('text-[#8b5cf6]');
                        txt.classList.remove('text-gray-600');    txt.classList.add('text-[#6d2857]');
                    } else {
                        lbl.classList.remove('border-[#8b5cf6]','bg-[#f5f3ff]'); lbl.classList.add('border-gray-200','bg-white');
                        ring.classList.remove('border-[#8b5cf6]'); ring.classList.add('border-gray-300');
                        dot.classList.remove('bg-[#8b5cf6]');      dot.classList.add('bg-transparent');
                        icon.classList.remove('text-[#8b5cf6]');   icon.classList.add('text-gray-400');
                        txt.classList.remove('text-[#6d2857]');    txt.classList.add('text-gray-600');
                    }
                });
            });
        });

        const catatanEl     = document.getElementById('catatan');
        const catatanStatus = document.getElementById('catatan-status');
        if (catatanEl) {
            catatanEl.addEventListener('input', function () {
                clearTimeout(catatanEl._save);
                catatanStatus.textContent = '{{ __("Mengetik...") }}';
                catatanEl._save = setTimeout(function () {
                    const form = document.getElementById('form-catatan');
                    const data = new FormData(form);
                    fetch(form.action, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(r => r.json())
                        .then(() => { catatanStatus.textContent = '{{ __("✓ Tersimpan") }}'; })
                        .catch(() => { catatanStatus.textContent = ''; });
                }, 1000);
            });
        }
    });
    </script>

</body>
</html>
