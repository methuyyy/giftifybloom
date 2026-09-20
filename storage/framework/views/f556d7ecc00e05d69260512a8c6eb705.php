<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Berhasil — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="bg-gradient-to-br from-[#f7efff] via-[#fbf6ff] to-[#fff5f0] antialiased min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl border border-[#ede9fe] shadow-[0_20px_60px_rgba(109,40,87,0.12)] p-8 text-center">

            <?php if($order->status === 'processing' || $order->status === 'paid'): ?>
                
                <div class="w-20 h-20 rounded-full bg-[#dcfce7] flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#16a34a]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-[#6d2857] mb-2">Pembayaran Berhasil! 🌸</h1>
                <p class="text-sm text-gray-500 mb-1">Terima kasih sudah berbelanja di Giftify Bloom.</p>
                <p class="text-xs text-[#a18bb5] mb-6">Pesananmu sedang diproses dan akan segera dikirim.</p>

            <?php elseif($order->status === 'cancelled'): ?>
                
                <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-red-600 mb-2">Pembayaran Gagal</h1>
                <p class="text-sm text-gray-500 mb-6">Transaksi dibatalkan atau expired. Silakan coba lagi.</p>

            <?php else: ?>
                
                <div class="w-20 h-20 rounded-full bg-amber-50 flex items-center justify-center mx-auto mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-amber-600 mb-2">Menunggu Pembayaran</h1>
                <p class="text-sm text-gray-500 mb-6">Selesaikan pembayaran sesuai instruksi yang diberikan.</p>
            <?php endif; ?>

            
            <div class="bg-[#faf5ff] rounded-2xl p-4 mb-6 text-left">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-[#a18bb5] font-medium">Kode Pesanan</span>
                    <span class="text-sm font-bold text-[#6d2857]"><?php echo e($order->kode_order); ?></span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-[#a18bb5] font-medium">Status</span>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full
                        <?php echo e($order->status === 'processing' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'cancelled' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700')); ?>">
                        <?php echo e(ucfirst($order->status)); ?>

                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-[#a18bb5] font-medium">Total</span>
                    <span class="text-sm font-extrabold text-[#6d2857]">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <a href="<?php echo e(route('shop')); ?>"
                   class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed]
                          text-white font-bold text-sm py-3 transition-colors">
                    Lanjut Belanja
                </a>
                <a href="<?php echo e(url('/')); ?>"
                   class="w-full inline-flex items-center justify-center rounded-full bg-[#f5f0ff] hover:bg-[#ede9fe]
                          text-[#7c3aed] font-semibold text-sm py-3 transition-colors">
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/payment-finish.blade.php ENDPATH**/ ?>