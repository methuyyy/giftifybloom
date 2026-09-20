<?php $__env->startSection('title', 'Pesanan'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pesanan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola semua pesanan pelanggan.</p>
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


<?php
    $tabs = [
        'semua'      => ['label' => 'Semua',      'count' => $counts['semua']],
        'pending'    => ['label' => 'Pending',     'count' => $counts['pending']],
        'processing' => ['label' => 'Diproses',    'count' => $counts['processing']],
        'shipping'   => ['label' => 'Dikirim',     'count' => $counts['shipping']],
        'completed'  => ['label' => 'Selesai',     'count' => $counts['completed']],
        'cancelled'  => ['label' => 'Dibatalkan',  'count' => $counts['cancelled']],
    ];
    $activeStatus = request('status', 'semua');
?>
<div class="flex items-center gap-2 mb-4 overflow-x-auto pb-1">
    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.orders', array_merge(request()->except('status','page'), $key !== 'semua' ? ['status' => $key] : []))); ?>"
           class="shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all
                  <?php echo e($activeStatus === $key ? 'bg-[#8b5cf6] text-white shadow-sm' : 'bg-white text-[#8b7aa0] border border-[#f0e8ff] hover:bg-[#f5f0ff]'); ?>">
            <?php echo e($tab['label']); ?>

            <span class="ml-1 <?php echo e($activeStatus === $key ? 'bg-white/30 text-white' : 'bg-[#f0e8ff] text-[#8b7aa0]'); ?> text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                <?php echo e($tab['count']); ?>

            </span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">

    
    <form method="GET" action="<?php echo e(route('admin.orders')); ?>" class="flex flex-wrap items-center gap-3 mb-5">
        <?php if($activeStatus !== 'semua'): ?>
            <input type="hidden" name="status" value="<?php echo e($activeStatus); ?>"/>
        <?php endif; ?>

        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   placeholder="Cari no. order / nama pelanggan..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>

        <select name="date"
                class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#6d2857]
                       focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option value="">Semua Tanggal</option>
            <option value="today"  <?php echo e(request('date') === 'today'  ? 'selected' : ''); ?>>Hari Ini</option>
            <option value="7days"  <?php echo e(request('date') === '7days'  ? 'selected' : ''); ?>>7 Hari Terakhir</option>
            <option value="30days" <?php echo e(request('date') === '30days' ? 'selected' : ''); ?>>30 Hari Terakhir</option>
        </select>

        <button type="submit"
                class="px-4 py-2 bg-[#8b5cf6] text-white text-sm font-semibold rounded-xl hover:bg-[#7c3aed] transition-colors">
            Cari
        </button>
        <?php if(request()->hasAny(['search','date'])): ?>
            <a href="<?php echo e(route('admin.orders', $activeStatus !== 'semua' ? ['status' => $activeStatus] : [])); ?>"
               class="px-4 py-2 bg-[#f5f0ff] text-[#8b7aa0] text-sm font-semibold rounded-xl hover:bg-[#ede9fe] transition-colors">
                Reset
            </a>
        <?php endif; ?>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">No. Pesanan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Item</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Total</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status Order</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pembayaran</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Tanggal</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusCfg = match($order->status) {
                            'pending'    => 'bg-amber-100 text-amber-700',
                            'processing' => 'bg-blue-100 text-blue-700',
                            'shipping'   => 'bg-purple-100 text-purple-700',
                            'completed'  => 'bg-emerald-100 text-emerald-700',
                            'cancelled'  => 'bg-red-100 text-red-600',
                            default      => 'bg-gray-100 text-gray-600',
                        };
                        $statusLabel = match($order->status) {
                            'pending'    => 'Pending',
                            'processing' => 'Diproses',
                            'shipping'   => 'Dikirim',
                            'completed'  => 'Selesai',
                            'cancelled'  => 'Dibatalkan',
                            default      => ucfirst($order->status),
                        };
                        $payCfg = match($order->payment?->status ?? 'pending') {
                            'sukses' => 'bg-emerald-100 text-emerald-700',
                            'gagal'  => 'bg-red-100 text-red-600',
                            'refund' => 'bg-orange-100 text-orange-700',
                            default  => 'bg-amber-100 text-amber-700',
                        };
                        $payLabel = match($order->payment?->status ?? 'pending') {
                            'sukses' => 'Lunas',
                            'gagal'  => 'Gagal',
                            'refund' => 'Refund',
                            default  => 'Belum Lunas',
                        };
                        $firstItem = $order->items->first();
                    ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 font-bold text-[#7c3aed] text-xs"><?php echo e($order->kode_order); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                                    <span class="text-[9px] font-bold text-white">
                                        <?php echo e(strtoupper(substr($order->user?->nama ?? 'U', 0, 1))); ?>

                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-700 text-xs"><?php echo e($order->user?->nama ?? '—'); ?></p>
                                    <p class="text-[10px] text-[#b3a7c2]"><?php echo e($order->user?->email ?? ''); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-500 text-xs">
                            <?php echo e($firstItem?->nama_produk ?? '—'); ?>

                            <?php if($order->items->count() > 1): ?>
                                <span class="text-[#a18bb5]">+<?php echo e($order->items->count() - 1); ?> lainnya</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 pr-4 font-semibold text-gray-800 text-xs">
                            Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?php echo e($statusCfg); ?>">
                                <?php echo e($statusLabel); ?>

                            </span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?php echo e($payCfg); ?>">
                                <?php echo e($payLabel); ?>

                            </span>
                        </td>
                        <td class="py-3 pr-4 text-xs text-[#b3a7c2]">
                            <?php echo e($order->created_at->format('d M Y H:i')); ?>

                        </td>
                        <td class="py-3">
                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>"
                               class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors"
                               title="Detail">
                                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="py-12 text-center text-[#b3a7c2] text-sm">
                            <svg class="h-10 w-10 mx-auto mb-3 text-[#e9d5ff]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Belum ada pesanan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($orders->hasPages()): ?>
        <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">
                Menampilkan <?php echo e($orders->firstItem()); ?>–<?php echo e($orders->lastItem()); ?> dari <?php echo e($orders->total()); ?> pesanan
            </p>
            <div class="flex items-center gap-1">
                <?php if($orders->onFirstPage()): ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">‹</span>
                <?php else: ?>
                    <a href="<?php echo e($orders->previousPageUrl()); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">‹</a>
                <?php endif; ?>
                <?php $__currentLoopData = $orders->getUrlRange(1, $orders->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $orders->currentPage()): ?>
                        <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#8b5cf6] text-white flex items-center justify-center"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($orders->hasMorePages()): ?>
                    <a href="<?php echo e($orders->nextPageUrl()); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">›</a>
                <?php else: ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">›</span>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">Total <?php echo e($orders->total()); ?> pesanan</p>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>