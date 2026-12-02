
<?php $__env->startSection('title', 'Detail Pesanan'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $statusCfg = match($order->status) {
        'pending'    => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => 'Pending'],
        'processing' => ['bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'label' => 'Diproses'],
        'shipping'   => ['bg' => 'bg-purple-100',  'text' => 'text-purple-700',  'label' => 'Dikirim'],
        'completed'  => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Selesai'],
        'cancelled'  => ['bg' => 'bg-red-100',     'text' => 'text-red-600',     'label' => 'Dibatalkan'],
        default      => ['bg' => 'bg-gray-100',    'text' => 'text-gray-600',    'label' => ucfirst($order->status)],
    };
    $payCfg = match($order->payment?->status ?? 'pending') {
        'sukses' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Lunas'],
        'gagal'  => ['bg' => 'bg-red-100',     'text' => 'text-red-600',     'label' => 'Gagal'],
        'refund' => ['bg' => 'bg-orange-100',  'text' => 'text-orange-700',  'label' => 'Refund'],
        default  => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => 'Belum Lunas'],
    };
?>


<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.orders')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div class="flex-1">
        <h1 class="text-lg font-bold text-gray-800">Detail Pesanan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($order->kode_order); ?></p>
    </div>
    <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($statusCfg['bg']); ?> <?php echo e($statusCfg['text']); ?>">
            <?php echo e($statusCfg['label']); ?>

        </span>
        <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($payCfg['bg']); ?> <?php echo e($payCfg['text']); ?>">
            <?php echo e($payCfg['label']); ?>

        </span>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5">

    
    <div class="flex flex-col gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Item Pesanan</h2>
            <div class="flex flex-col gap-3">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-3 p-3 bg-[#faf5ff] rounded-xl">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-b from-[#8c52a5] to-[#6e3787] p-1.5 shrink-0 overflow-hidden">
                            <?php if($item->gambar): ?>
                                <img src="<?php echo e($item->gambar); ?>" alt="<?php echo e($item->nama_produk); ?>" class="w-full h-full object-contain"/>
                            <?php else: ?>
                                <svg class="w-full h-full text-white/50" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate"><?php echo e($item->nama_produk); ?></p>
                            <p class="text-xs text-[#a18bb5]"><?php echo e($item->qty); ?>× Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?></p>
                        </div>
                        <p class="text-sm font-bold text-[#5b21b6] shrink-0">
                            Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?>

                        </p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="mt-4 pt-4 border-t border-[#f0e8ff] flex flex-col gap-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium">Rp <?php echo e(number_format($order->subtotal, 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Ongkos Kirim</span>
                    <span class="font-medium"><?php echo e($order->ongkir > 0 ? 'Rp ' . number_format($order->ongkir, 0, ',', '.') : 'Gratis'); ?></span>
                </div>
                <?php if($order->diskon > 0): ?>
                    <div class="flex justify-between text-sm text-emerald-600">
                        <span>Diskon</span>
                        <span class="font-medium">- Rp <?php echo e(number_format($order->diskon, 0, ',', '.')); ?></span>
                    </div>
                <?php endif; ?>
                <div class="flex justify-between text-base font-extrabold text-[#5b21b6] pt-2 border-t border-[#f0e8ff]">
                    <span>Total</span>
                    <span>Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                </div>
            </div>
        </div>

        
        <?php if($order->payment): ?>
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <h2 class="text-sm font-bold text-gray-800 mb-4">Informasi Pembayaran</h2>
                <div class="grid grid-cols-2 gap-3">
                    <?php
                        $payFields = [
                            ['label' => 'Kode Payment',   'value' => $order->payment->kode_payment],
                            ['label' => 'Metode',         'value' => strtoupper($order->payment->metode ?? '—')],
                            ['label' => 'Status',         'value' => $payCfg['label']],
                            ['label' => 'Transaction ID', 'value' => $order->payment->transaction_id ?? '—'],
                            ['label' => 'Jumlah',         'value' => 'Rp ' . number_format($order->payment->jumlah, 0, ',', '.')],
                            ['label' => 'Dibayar Pada',   'value' => $order->payment->paid_at?->format('d M Y H:i') ?? '—'],
                        ];
                    ?>
                    <?php $__currentLoopData = $payFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-[#faf5ff] rounded-xl px-3 py-2.5">
                            <p class="text-[10px] font-semibold text-[#b3a7c2] uppercase tracking-wide mb-0.5"><?php echo e($f['label']); ?></p>
                            <p class="text-xs font-semibold text-gray-700"><?php echo e($f['value']); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    
    <div class="flex flex-col gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Pelanggan</h2>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                    <span class="text-sm font-bold text-white">
                        <?php echo e(strtoupper(substr($order->user?->nama ?? 'U', 0, 2))); ?>

                    </span>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800"><?php echo e($order->user?->nama ?? '—'); ?></p>
                    <p class="text-xs text-[#a18bb5]"><?php echo e($order->user?->email ?? ''); ?></p>
                    <p class="text-xs text-[#a18bb5]"><?php echo e($order->user?->no_hp ?? ''); ?></p>
                </div>
            </div>

            
            <?php if($order->address): ?>
                <div class="bg-[#faf5ff] rounded-xl p-3">
                    <p class="text-[10px] font-semibold text-[#b3a7c2] uppercase tracking-wide mb-1">Alamat Pengiriman</p>
                    <p class="text-xs text-gray-700 leading-relaxed">
                        <?php echo e($order->address->nama_penerima ?? $order->user?->nama); ?><br>
                        <?php echo e($order->address->no_hp ?? $order->user?->no_hp); ?><br>
                        <?php echo e($order->address->alamat); ?><br>
                        <?php echo e($order->address->kecamatan ? $order->address->kecamatan . ', ' : ''); ?><?php echo e($order->address->kota); ?><br>
                        <?php echo e($order->address->provinsi); ?> <?php echo e($order->address->kode_pos); ?>

                    </p>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-3">Info Pesanan</h2>
            <div class="flex flex-col gap-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-[#a18bb5]">Kode Order</span>
                    <span class="font-bold text-[#7c3aed]"><?php echo e($order->kode_order); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#a18bb5]">Tanggal Pesan</span>
                    <span class="font-medium text-gray-700"><?php echo e($order->created_at->format('d M Y H:i')); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#a18bb5]">Metode Bayar</span>
                    <span class="font-medium text-gray-700"><?php echo e(strtoupper($order->metode_pembayaran ?? '—')); ?></span>
                </div>
                <?php if($order->catatan): ?>
                    <div class="mt-1 pt-2 border-t border-[#f0e8ff]">
                        <p class="text-[#a18bb5] mb-1">Catatan</p>
                        <p class="text-gray-600 italic"><?php echo e($order->catatan); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-3">Update Status</h2>
            <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>" data-ajax data-ajax-success="reload">
                <?php echo csrf_field(); ?>
                <select name="status"
                        class="w-full px-3 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                               text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50
                               focus:border-[#c4b5fd] transition-all mb-3">
                    <?php $__currentLoopData = [
                        'pending'    => 'Pending',
                        'processing' => 'Diproses',
                        'shipping'   => 'Dikirim',
                        'completed'  => 'Selesai',
                        'cancelled'  => 'Dibatalkan',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>" <?php echo e($order->status === $val ? 'selected' : ''); ?>>
                            <?php echo e($lbl); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                
                <div class="flex flex-col gap-2 mb-3">
                    <input type="text" name="kurir" value="<?php echo e($order->kurir); ?>"
                           placeholder="Nama kurir (JNE, J&T, SiCepat…)"
                           class="w-full px-3 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                  text-gray-700 placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2
                                  focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                    <input type="text" name="resi" value="<?php echo e($order->resi); ?>"
                           placeholder="Nomor resi pengiriman"
                           class="w-full px-3 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                  text-gray-700 placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2
                                  focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all font-mono"/>
                </div>

                
                <?php if($order->resi && $order->kurir): ?>
                    <?php
                        $trackUrl = match(strtolower($order->kurir)) {
                            'jne'        => 'https://www.jne.co.id/id/tracking/trace?from=&to=&awbNo=' . $order->resi,
                            'jnt', 'j&t' => 'https://www.jet.co.id/track?awb=' . $order->resi,
                            'sicepat'    => 'https://www.sicepat.com/checkAwb?awb=' . $order->resi,
                            'anteraja'   => 'https://anteraja.id/tracking/' . $order->resi,
                            'pos'        => 'https://www.posindonesia.co.id/id/tracking',
                            default      => null,
                        };
                    ?>
                    <?php if($trackUrl): ?>
                        <a href="<?php echo e($trackUrl); ?>" target="_blank" rel="noopener"
                           class="flex items-center gap-2 text-xs font-semibold text-[#7c3aed] hover:text-[#5b21b6] mb-3 group">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            Lacak di <?php echo e(strtoupper($order->kurir)); ?>

                        </a>
                    <?php endif; ?>
                <?php endif; ?>

                <button type="submit"
                        class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Status
                </button>
            </form>
        </div>

        
        <?php if($order->payment?->bukti_bayar): ?>
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <h2 class="text-sm font-bold text-gray-800 mb-3">Bukti Pembayaran</h2>
                <a href="<?php echo e(Storage::url($order->payment->bukti_bayar)); ?>" target="_blank">
                    <img src="<?php echo e(Storage::url($order->payment->bukti_bayar)); ?>"
                         alt="Bukti Bayar"
                         class="w-full rounded-xl border border-[#f0e8ff] object-cover max-h-64 hover:opacity-90 transition-opacity"/>
                </a>
                <p class="text-[11px] text-[#a18bb5] mt-2">
                    Dikirim <?php echo e($order->payment->bukti_dikirim_at?->diffForHumans() ?? '—'); ?>

                </p>
                <?php if($order->payment->status === 'pending'): ?>
                    <div class="flex gap-2 mt-3">
                        <form method="POST" action="<?php echo e(route('admin.payments.confirm', $order->payment)); ?>" class="flex-1" data-ajax data-ajax-success="reload">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="w-full py-2 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-sm font-bold transition-colors"
                                    onclick="return confirm('Konfirmasi pembayaran ini?')">
                                ✓ Konfirmasi
                            </button>
                        </form>
                        <form method="POST" action="<?php echo e(route('admin.payments.reject', $order->payment)); ?>" class="flex-1" data-ajax data-ajax-success="reload">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="w-full py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-500 text-sm font-bold transition-colors"
                                    onclick="return confirm('Tolak pembayaran ini?')">
                                ✕ Tolak
                            </button>
                        </form>
                    </div>
                <?php elseif($order->payment->status === 'sukses'): ?>
                    <p class="mt-2 text-xs font-semibold text-emerald-600">✓ Sudah dikonfirmasi</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\orders\show.blade.php ENDPATH**/ ?>