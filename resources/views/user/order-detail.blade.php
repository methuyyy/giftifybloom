<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pesanan {{ $order->kode_order }} — {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <x-navbar />
    <div class="h-[126px]"></div>

    @php
        $statusConfig = match ($order->status) {
            'pending'    => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => __('Menunggu Bayar')],
            'processing' => ['bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'label' => __('Diproses')],
            'shipping'   => ['bg' => 'bg-purple-100',  'text' => 'text-purple-700',  'label' => __('Dikirim')],
            'completed'  => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => __('Selesai')],
            'cancelled'  => ['bg' => 'bg-red-100',     'text' => 'text-red-600',     'label' => __('Dibatalkan')],
            default      => ['bg' => 'bg-gray-100',    'text' => 'text-gray-600',    'label' => ucfirst($order->status)],
        };

        $payStatus = $order->payment?->status ?? 'pending';
        $payConfig = match ($payStatus) {
            'sukses' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'label' => __('Lunas')],
            'gagal'  => ['bg' => 'bg-red-50',     'text' => 'text-red-500',     'label' => __('Gagal')],
            'refund' => ['bg' => 'bg-orange-50',  'text' => 'text-orange-600',  'label' => __('Refund')],
            default  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600',   'label' => __('Belum Lunas')],
        };

        $methodLabel = match ($order->metode_pembayaran) {
            'qris' => 'QRIS',
            'transfer' => __('Transfer Bank'),
            'gopay' => 'GoPay',
            'ovo' => 'OVO',
            'dana' => 'DANA',
            'shopeepay' => 'ShopeePay',
            'cod' => __('Bayar di Tempat (COD)'),
            default => strtoupper((string) $order->metode_pembayaran),
        };

        $isCancelled = $order->status === 'cancelled';
        $statusOrder = ['pending' => 0, 'processing' => 1, 'shipping' => 2, 'completed' => 3];
        $currentIndex = $statusOrder[$order->status] ?? 0;

        $steps = [
            ['label' => __('Pesanan Dibuat'), 'desc' => $order->created_at->translatedFormat('d M Y, H:i')],
            ['label' => __('Diproses'), 'desc' => $order->paid_at
                ? __('Pembayaran dikonfirmasi ').$order->paid_at->translatedFormat('d M Y, H:i')
                : __('Menunggu konfirmasi pembayaran')],
            ['label' => __('Dikirim'), 'desc' => $order->resi
                ? (strtoupper((string) $order->kurir).' • '.$order->resi)
                : __('Menunggu pengiriman')],
            ['label' => __('Selesai'), 'desc' => __('Pesanan diterima')],
        ];

        $trackUrl = null;
        if ($order->resi && $order->kurir) {
            $trackUrl = match (strtolower($order->kurir)) {
                'jne'        => 'https://www.jne.co.id/id/tracking/trace?from=&to=&awbNo='.$order->resi,
                'jnt', 'j&t' => 'https://www.jet.co.id/track?awb='.$order->resi,
                'sicepat'    => 'https://www.sicepat.com/checkAwb?awb='.$order->resi,
                'anteraja'   => 'https://anteraja.id/tracking/'.$order->resi,
                default      => null,
            };
        }
    @endphp

    <section class="w-full py-8 sm:py-10 lg:py-14 z-10 relative">
        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-10">

            <a href="{{ route('account') }}#pesanan"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#7c3aed] hover:text-[#6d2857] transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
                {{ __('Kembali ke Pesanan Saya') }}
            </a>

            {{-- Header --}}
            <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7 mb-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-[#a89588] font-medium">{{ __('Kode Pesanan') }}</p>
                        <h1 class="text-2xl font-extrabold text-[#2d1532] tracking-tight">{{ $order->kode_order }}</h1>
                        <p class="text-xs text-[#8b7aa0] mt-1">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }}">
                            {{ $statusConfig['label'] }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $payConfig['bg'] }} {{ $payConfig['text'] }}">
                            {{ $payConfig['label'] }}
                        </span>
                    </div>
                </div>

                @if ($order->status === 'pending' && $order->payment?->snap_token)
                    <button type="button"
                            onclick="bayarSekarang('{{ $order->payment->snap_token }}', '{{ $order->kode_order }}')"
                            class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-3 px-7 shadow-[0_10px_25px_rgba(139,92,246,0.3)] transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                        </svg>
                        {{ __('Bayar Sekarang') }}
                    </button>
                @endif
            </div>

            {{-- Timeline / pelacakan --}}
            <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7 mb-5">
                <h2 class="text-lg font-extrabold text-[#2d1532] mb-5">{{ __('Lacak Pesanan') }}</h2>

                @if ($isCancelled)
                    <div class="flex items-start gap-3 bg-red-50 border border-red-200 rounded-2xl p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-bold text-red-600">{{ __('Pesanan Dibatalkan') }}</p>
                            <p class="text-xs text-red-500 mt-0.5">{{ __('Pesanan ini telah dibatalkan.') }}</p>
                        </div>
                    </div>
                @else
                    <ol class="relative">
                        @foreach ($steps as $i => $step)
                            @php
                                $done = $i < $currentIndex;
                                $active = $i === $currentIndex;
                                $reached = $i <= $currentIndex;
                            @endphp
                            <li class="flex gap-4 {{ $loop->last ? '' : 'pb-6' }}">
                                <div class="flex flex-col items-center">
                                    <span class="w-8 h-8 rounded-full inline-flex items-center justify-center shrink-0
                                                 {{ $reached ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f3ff] text-[#c4b5fd]' }}">
                                        @if ($done)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        @else
                                            <span class="text-xs font-bold">{{ $i + 1 }}</span>
                                        @endif
                                    </span>
                                    @if (! $loop->last)
                                        <span class="w-0.5 flex-1 mt-1 {{ $done ? 'bg-[#8b5cf6]' : 'bg-[#ede9fe]' }}"></span>
                                    @endif
                                </div>
                                <div class="pt-1">
                                    <p class="text-sm font-bold {{ $reached ? 'text-[#2d1532]' : 'text-[#a89588]' }}">
                                        {{ $step['label'] }}
                                        @if ($active)
                                            <span class="ml-1 text-[10px] font-bold text-[#7c3aed] bg-[#ede9fe] px-2 py-0.5 rounded-full">{{ __('Saat ini') }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-[#8b7aa0] mt-0.5">{{ $step['desc'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    @if ($trackUrl)
                        <a href="{{ $trackUrl }}" target="_blank" rel="noopener"
                           class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-[#7c3aed] hover:text-[#6d2857] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            {{ __('Lacak Paket di Situs Kurir →') }}
                        </a>
                    @endif

                    {{-- Upload bukti bayar bila masih pending manual --}}
                    @if ($order->payment && $order->payment->status === 'pending'
                        && in_array($order->payment->metode, ['transfer', 'cod', 'manual']))
                        <div class="mt-5 pt-5 border-t border-[#f5f3ff]">
                            @if ($order->payment->bukti_bayar)
                                <p class="text-xs text-emerald-600 font-semibold mb-2">
                                    {{ __('Bukti pembayaran sudah diunggah ') }}{{ $order->payment->bukti_dikirim_at?->diffForHumans() }}.
                                </p>
                            @endif
                            <form method="POST"
                                  action="{{ route('account.bukti-bayar', $order->kode_order) }}"
                                  enctype="multipart/form-data"
                                  data-ajax
                                  data-ajax-success="reload"
                                  data-ajax-message="{{ __('Bukti bayar berhasil diunggah.') }}"
                                  class="flex items-center gap-2">
                                @csrf
                                <label class="flex-1 flex items-center gap-2 px-3 py-2.5 rounded-xl border-2 border-dashed border-amber-300 bg-amber-50 cursor-pointer hover:border-amber-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                    <span class="text-xs text-amber-700 truncate" id="bukti-label">
                                        {{ $order->payment->bukti_bayar ? __('Ganti bukti...') : __('Pilih gambar bukti bayar...') }}
                                    </span>
                                    <input type="file" name="bukti_bayar"
                                           accept="image/jpeg,image/png,image/jpg,image/webp"
                                           class="hidden"
                                           onchange="document.getElementById('bukti-label').textContent = this.files[0]?.name || '{{ __("Pilih gambar bukti bayar...") }}'"/>
                                </label>
                                <button type="submit"
                                        class="shrink-0 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition-colors">
                                    {{ __('Kirim') }}
                                </button>
                            </form>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Produk --}}
            <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6 sm:p-7 mb-5">
                <h2 class="text-lg font-extrabold text-[#2d1532] mb-4">{{ __('Produk Dipesan') }}</h2>
                <div class="flex flex-col gap-3">
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-b from-[#8b5cf6] to-[#8b5cf6] p-1.5 shrink-0 overflow-hidden">
                                @if ($item->gambar)
                                    <img src="{{ $item->gambar }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-contain"/>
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
                            <p class="text-sm font-bold text-[#6d2857] shrink-0">@currency($item->subtotal)</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Alamat & pembayaran --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6">
                    <h2 class="text-base font-extrabold text-[#2d1532] mb-3">{{ __('Alamat Pengiriman') }}</h2>
                    @if ($order->address)
                        <p class="text-sm font-bold text-[#504068]">{{ $order->address->nama_penerima }}</p>
                        <p class="text-sm text-[#8b7aa0]">{{ $order->address->no_hp }}</p>
                        <p class="text-sm text-[#8b7aa0] mt-1 leading-relaxed">
                            {{ $order->address->alamat }},
                            {{ $order->address->kota }}, {{ $order->address->provinsi }}
                            {{ $order->address->kode_pos }}
                        </p>
                    @else
                        <p class="text-sm text-[#8b7aa0]">{{ __('Data alamat tidak tersedia.') }}</p>
                    @endif

                    @if ($order->catatan)
                        <div class="mt-3 pt-3 border-t border-[#f5f3ff]">
                            <p class="text-xs font-bold text-[#504068]">{{ __('Catatan') }}</p>
                            <p class="text-xs text-[#8b7aa0] mt-0.5">{{ $order->catatan }}</p>
                        </div>
                    @endif
                </div>

                <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-6">
                    <h2 class="text-base font-extrabold text-[#2d1532] mb-3">{{ __('Rincian Pembayaran') }}</h2>
                    <div class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between text-[#8b7aa0]">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-semibold text-[#504068]">@currency($order->subtotal)</span>
                        </div>
                        <div class="flex justify-between text-[#8b7aa0]">
                            <span>{{ __('Ongkir') }}</span>
                            <span class="font-semibold text-[#504068]">@currency($order->ongkir)</span>
                        </div>
                        @if ($order->diskon > 0)
                            <div class="flex justify-between text-emerald-600">
                                <span>{{ __('Diskon Voucher') }}</span>
                                <span class="font-semibold">- @currency($order->diskon)</span>
                            </div>
                        @endif
                        <div class="flex justify-between pt-2 mt-1 border-t border-[#f5f3ff]">
                            <span class="font-bold text-[#2d1532]">{{ __('Total') }}</span>
                            <span class="font-extrabold text-[#6d2857]">@currency($order->total)</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-[#f5f3ff] text-sm">
                        <div class="flex justify-between text-[#8b7aa0]">
                            <span>{{ __('Metode') }}</span>
                            <span class="font-semibold text-[#504068]">{{ $methodLabel }}</span>
                        </div>
                        <div class="flex justify-between mt-1.5 text-[#8b7aa0]">
                            <span>{{ __('Status Bayar') }}</span>
                            <span class="font-semibold {{ $payConfig['text'] }}">{{ $payConfig['label'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script src="{{ config('midtrans.snap_url') }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        function bayarSekarang(snapToken, kodeOrder) {
            window.snap.pay(snapToken, {
                onSuccess: function() {
                    window.location.href = '{{ route("payment.finish") }}?order_id=' + kodeOrder;
                },
                onPending: function() {
                    window.location.href = '{{ route("payment.finish") }}?order_id=' + kodeOrder;
                },
                onError: function() {
                    alert('{{ __("Pembayaran gagal. Silakan coba lagi.") }}');
                },
                onClose: function() {}
            });
        }
    </script>

</body>
</html>
