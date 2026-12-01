
<?php $__env->startSection('title', 'Pemesanan'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pemesanan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola pesanan, pembayaran, dan pengiriman dalam satu halaman.</p>
    </div>
</div>


<?php if(session('success')): ?>
    <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>


<?php
    $section = request('section', 'orders');
?>
<div class="flex items-center gap-1 mb-5 bg-white border border-[#f0e8ff] rounded-2xl p-1 w-fit">
    <?php $__currentLoopData = [
        ['key'=>'orders',   'icon'=>'receipt_long',   'label'=>'Daftar Pesanan'],
        ['key'=>'payments', 'icon'=>'payments',        'label'=>'Pembayaran'],
        ['key'=>'delivery', 'icon'=>'local_shipping',  'label'=>'Pengiriman'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.orders', array_merge(request()->except('section','page'), ['section'=>$tab['key']]))); ?>"
           class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all
                  <?php echo e($section === $tab['key'] ? 'bg-[#8b5cf6] text-white shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f5f0ff]'); ?>">
            <span class="material-symbols-rounded" style="font-size:17px;"><?php echo e($tab['icon']); ?></span>
            <?php echo e($tab['label']); ?>

        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<?php if($section === 'orders'): ?>

    <?php
        $tabs = [
            'semua'      => ['label'=>'Semua',     'count'=>$counts['semua']],
            'pending'    => ['label'=>'Pending',   'count'=>$counts['pending']],
            'processing' => ['label'=>'Diproses',  'count'=>$counts['processing']],
            'shipping'   => ['label'=>'Dikirim',   'count'=>$counts['shipping']],
            'completed'  => ['label'=>'Selesai',   'count'=>$counts['completed']],
            'cancelled'  => ['label'=>'Dibatalkan','count'=>$counts['cancelled']],
        ];
        $activeStatus = request('status', 'semua');
    ?>
    <div class="flex items-center gap-2 mb-4 overflow-x-auto pb-1">
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin.orders', array_merge(request()->except('status','page'), ['section'=>'orders'], $key !== 'semua' ? ['status'=>$key] : []))); ?>"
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
        <form method="GET" action="<?php echo e(route('admin.orders')); ?>" data-live-search data-live-target="#orders-results" class="flex flex-wrap items-center gap-3 mb-5">
            <input type="hidden" name="section" value="orders">
            <?php if($activeStatus !== 'semua'): ?> <input type="hidden" name="status" value="<?php echo e($activeStatus); ?>"> <?php endif; ?>
            <div class="relative flex-1 min-w-[200px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari no. order / nama pelanggan..."
                       class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <button type="submit" class="px-4 py-2 bg-[#8b5cf6] text-white text-sm font-semibold rounded-xl hover:bg-[#7c3aed] transition-colors">Cari</button>
            <?php if(request()->hasAny(['search','date'])): ?> <a href="<?php echo e(route('admin.orders', ['section'=>'orders', $activeStatus !== 'semua' ? 'status='.$activeStatus : ''])); ?>" class="px-4 py-2 bg-[#f5f0ff] text-[#8b7aa0] text-sm font-semibold rounded-xl hover:bg-[#ede9fe] transition-colors">Reset</a> <?php endif; ?>
        </form>

        <div id="orders-results">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#f5f0ff]">
                        <?php $__currentLoopData = ['No. Pesanan','Pelanggan','Item','Total','Status','Pembayaran','Tanggal','Aksi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="text-left pb-3 pr-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide last:pr-0"><?php echo e($h); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#faf5ff]">
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $sCfg = match($order->status) {
                                'pending'=>'bg-amber-100 text-amber-700', 'processing'=>'bg-blue-100 text-blue-700',
                                'shipping'=>'bg-purple-100 text-purple-700', 'completed'=>'bg-emerald-100 text-emerald-700',
                                'cancelled'=>'bg-red-100 text-red-600', default=>'bg-gray-100 text-gray-600' };
                            $sLabel = match($order->status) {
                                'pending'=>'Pending','processing'=>'Diproses','shipping'=>'Dikirim',
                                'completed'=>'Selesai','cancelled'=>'Dibatalkan', default=>ucfirst($order->status) };
                            $pCfg = match($order->payment?->status ?? '') {
                                'sukses'=>'bg-emerald-100 text-emerald-700','gagal'=>'bg-red-100 text-red-600',
                                'refund'=>'bg-orange-100 text-orange-700', default=>'bg-amber-100 text-amber-700' };
                            $pLabel = match($order->payment?->status ?? '') {
                                'sukses'=>'Lunas','gagal'=>'Gagal','refund'=>'Refund', default=>'Belum Lunas' };
                        ?>
                        <tr class="hover:bg-[#faf8ff] transition-colors">
                            <td class="py-2.5 pr-3 font-bold text-[#7c3aed] text-xs"><?php echo e($order->kode_order); ?></td>
                            <td class="py-2.5 pr-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                                        <span class="text-[9px] font-bold text-white"><?php echo e(strtoupper(substr($order->user?->nama ?? 'U', 0, 1))); ?></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-700 text-xs"><?php echo e($order->user?->nama ?? '—'); ?></p>
                                        <p class="text-[10px] text-[#b3a7c2]"><?php echo e($order->user?->email ?? ''); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2.5 pr-3 text-gray-500 text-xs">
                                <?php echo e($order->items->first()?->nama_produk ?? '—'); ?>

                                <?php if($order->items->count() > 1): ?> <span class="text-[#a18bb5]">+<?php echo e($order->items->count()-1); ?></span> <?php endif; ?>
                            </td>
                            <td class="py-2.5 pr-3 font-semibold text-gray-800 text-xs">Rp<?php echo e(number_format($order->total,0,',','.')); ?></td>
                            <td class="py-2.5 pr-3">
                                
                                <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>" data-ajax>
                                    <?php echo csrf_field(); ?>
                                    <select name="status" onchange="this.form.requestSubmit()"
                                            class="text-[11px] font-bold rounded-full px-2 py-0.5 border-0 cursor-pointer focus:ring-0 <?php echo e($sCfg); ?>">
                                        <?php $__currentLoopData = ['pending'=>'Pending','processing'=>'Diproses','shipping'=>'Dikirim','completed'=>'Selesai','cancelled'=>'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($v); ?>" <?php echo e($order->status === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </form>
                            </td>
                            <td class="py-2.5 pr-3"><span class="px-2 py-0.5 rounded-full text-[11px] font-bold <?php echo e($pCfg); ?>"><?php echo e($pLabel); ?></span></td>
                            <td class="py-2.5 pr-3 text-xs text-[#b3a7c2]"><?php echo e($order->created_at->format('d M Y')); ?></td>
                            <td class="py-2.5">
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors" title="Detail">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="py-10 text-center text-[#b3a7c2] text-sm">Belum ada pesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($orders->hasPages()): ?>
            <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
                <p class="text-xs text-[#b3a7c2]"><?php echo e($orders->firstItem()); ?>–<?php echo e($orders->lastItem()); ?> dari <?php echo e($orders->total()); ?> pesanan</p>
                <div class="flex items-center gap-1">
                    <?php if($orders->onFirstPage()): ?> <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">‹</span>
                    <?php else: ?> <a href="<?php echo e($orders->previousPageUrl()); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center">‹</a> <?php endif; ?>
                    <?php $__currentLoopData = $orders->getUrlRange(1,$orders->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pg => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($pg == $orders->currentPage()): ?> <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#8b5cf6] text-white flex items-center justify-center"><?php echo e($pg); ?></span>
                        <?php else: ?> <a href="<?php echo e($url); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center"><?php echo e($pg); ?></a> <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($orders->hasMorePages()): ?> <a href="<?php echo e($orders->nextPageUrl()); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center">›</a>
                    <?php else: ?> <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">›</span> <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="mt-4 pt-4 border-t border-[#f5f0ff]"><p class="text-xs text-[#b3a7c2]">Total <?php echo e($orders->total()); ?> pesanan</p></div>
        <?php endif; ?>
        </div>
    </div>


<?php elseif($section === 'payments'): ?>
    <?php
        $totalRev   = \App\Models\Payment::where('status','sukses')->sum('jumlah');
        $sukses     = \App\Models\Payment::where('status','sukses')->sum('jumlah');
        $pending    = \App\Models\Payment::where('status','pending')->sum('jumlah');
        $gagal      = \App\Models\Payment::where('status','gagal')->sum('jumlah');
        $payments   = \App\Models\Payment::with(['order','user'])->latest()->paginate(15)->withQueryString();
        $rupiah = fn($n) => 'Rp '.number_format((float)$n,0,',','.');
    ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <?php $__currentLoopData = [
            ['label'=>'Total Pendapatan',   'val'=>$rupiah($totalRev),'icon'=>'💰','bg'=>'bg-[#ede9fe]'],
            ['label'=>'Transaksi Sukses',   'val'=>$rupiah($sukses),  'icon'=>'✅','bg'=>'bg-[#dcfce7]'],
            ['label'=>'Menunggu',           'val'=>$rupiah($pending), 'icon'=>'⏳','bg'=>'bg-[#fef3c7]'],
            ['label'=>'Gagal',              'val'=>$rupiah($gagal),   'icon'=>'❌','bg'=>'bg-[#fee2e2]'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl <?php echo e($s['bg']); ?> flex items-center justify-center text-xl shrink-0"><?php echo e($s['icon']); ?></div>
                <div><p class="text-[10px] text-[#a18bb5] leading-tight"><?php echo e($s['label']); ?></p><p class="text-sm font-extrabold text-gray-800 mt-0.5"><?php echo e($s['val']); ?></p></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#f5f0ff]">
                        <?php $__currentLoopData = ['No. Order','Pelanggan','Total','Metode','Status','Bukti Bayar','Konfirmasi','Tanggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide"><?php echo e($h); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#faf5ff]">
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $pCfg = match($pay->status) {
                                'sukses'=>'bg-emerald-100 text-emerald-700','gagal'=>'bg-red-100 text-red-600',
                                'refund'=>'bg-orange-100 text-orange-700', default=>'bg-amber-100 text-amber-700' };
                            $pLabel = match($pay->status) {
                                'sukses'=>'Lunas','gagal'=>'Gagal','refund'=>'Refund', default=>'Pending' };
                        ?>
                        <tr class="hover:bg-[#faf8ff] transition-colors">
                            <td class="py-2.5 pr-4 font-bold text-[#7c3aed] text-xs"><?php echo e($pay->order?->kode_order ?? '#'.$pay->order_id); ?></td>
                            <td class="py-2.5 pr-4 text-xs text-gray-700"><?php echo e($pay->user?->nama ?? $pay->order?->user?->nama ?? '—'); ?></td>
                            <td class="py-2.5 pr-4 font-semibold text-xs text-gray-800">Rp<?php echo e(number_format($pay->jumlah,0,',','.')); ?></td>
                            <td class="py-2.5 pr-4"><span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#f5f0ff] text-[#7c3aed]"><?php echo e($pay->metode ?: '—'); ?></span></td>
                            <td class="py-2.5 pr-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?php echo e($pCfg); ?>"><?php echo e($pLabel); ?></span></td>

                            
                            <td class="py-2.5 pr-4">
                                <?php if($pay->bukti_bayar): ?>
                                    <a href="<?php echo e(Storage::url($pay->bukti_bayar)); ?>" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#ede9fe] text-[#7c3aed] text-[11px] font-bold hover:bg-[#ddd6fe] transition-colors">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        Lihat
                                    </a>
                                    <p class="text-[10px] text-[#a18bb5] mt-0.5"><?php echo e($pay->bukti_dikirim_at?->diffForHumans()); ?></p>
                                <?php else: ?>
                                    <span class="text-[11px] text-[#b3a7c2]">—</span>
                                <?php endif; ?>
                            </td>

                            
                            <td class="py-2.5 pr-4">
                                <?php if($pay->status === 'pending'): ?>
                                    <div class="flex items-center gap-1.5">
                                        <form method="POST" action="<?php echo e(route('admin.payments.confirm', $pay)); ?>" data-ajax data-ajax-success="reload">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-full bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-[11px] font-bold transition-colors"
                                                    onclick="return confirm('Konfirmasi pembayaran ini?')">
                                                ✓ Konfirmasi
                                            </button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('admin.payments.reject', $pay)); ?>" data-ajax data-ajax-success="reload">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-full bg-red-50 hover:bg-red-100 text-red-500 text-[11px] font-bold transition-colors"
                                                    onclick="return confirm('Tolak pembayaran ini?')">
                                                ✕ Tolak
                                            </button>
                                        </form>
                                    </div>
                                <?php elseif($pay->status === 'sukses'): ?>
                                    <span class="text-[11px] text-emerald-600 font-semibold">Sudah dikonfirmasi</span>
                                <?php else: ?>
                                    <span class="text-[11px] text-[#b3a7c2]">—</span>
                                <?php endif; ?>
                            </td>

                            <td class="py-2.5 text-xs text-[#b3a7c2]"><?php echo e(optional($pay->created_at)->format('d M Y H:i')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="py-10 text-center text-[#b3a7c2] text-sm">Belum ada data pembayaran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($payments->hasPages()): ?>
            <div class="mt-4 pt-4 border-t border-[#f5f0ff] flex justify-end"><?php echo e($payments->appends(request()->all())->links()); ?></div>
        <?php endif; ?>
    </div>


<?php elseif($section === 'delivery'): ?>
    <?php
        $shippingOrders = \App\Models\Order::with(['user','items','payment'])
            ->whereIn('status', ['processing','shipping','completed'])
            ->latest()->paginate(15)->withQueryString();
    ?>

    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#f5f0ff]">
                        <?php $__currentLoopData = ['No. Order','Pelanggan','Item','Total','Status','Kurir','No. Resi','Aksi Pengiriman']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="text-left pb-3 pr-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide last:pr-0"><?php echo e($h); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#faf5ff]">
                    <?php $__empty_1 = true; $__currentLoopData = $shippingOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $sCfg = match($order->status) {
                                'processing'=>'bg-blue-100 text-blue-700','shipping'=>'bg-purple-100 text-purple-700',
                                'completed'=>'bg-emerald-100 text-emerald-700', default=>'bg-gray-100 text-gray-600' };
                            $sLabel = match($order->status) {
                                'processing'=>'Diproses','shipping'=>'Dikirim','completed'=>'Selesai', default=>ucfirst($order->status) };
                        ?>
                        <tr class="hover:bg-[#faf8ff] transition-colors align-top">
                            <td class="py-3 pr-3 font-bold text-[#7c3aed] text-xs"><?php echo e($order->kode_order); ?></td>
                            <td class="py-3 pr-3 text-xs text-gray-700"><?php echo e($order->user?->nama ?? '—'); ?></td>
                            <td class="py-3 pr-3 text-gray-500 text-xs">
                                <?php echo e($order->items->first()?->nama_produk ?? '—'); ?>

                                <?php if($order->items->count()>1): ?> <span class="text-[#a18bb5]">+<?php echo e($order->items->count()-1); ?></span> <?php endif; ?>
                            </td>
                            <td class="py-3 pr-3 font-semibold text-xs text-gray-800">Rp<?php echo e(number_format($order->total,0,',','.')); ?></td>
                            <td class="py-3 pr-3"><span class="px-2 py-0.5 rounded-full text-[11px] font-bold <?php echo e($sCfg); ?>"><?php echo e($sLabel); ?></span></td>

                            
                            <td class="py-3 pr-3">
                                <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>" id="ship-<?php echo e($order->id); ?>" class="hidden" data-ajax data-ajax-success="reload"></form>
                                <input form="ship-<?php echo e($order->id); ?>" type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                <input form="ship-<?php echo e($order->id); ?>" type="hidden" name="status" value="<?php echo e($order->status === 'processing' ? 'shipping' : $order->status); ?>">
                                <input type="text" form="ship-<?php echo e($order->id); ?>" name="kurir"
                                       value="<?php echo e($order->kurir); ?>"
                                       placeholder="GoSend"
                                       class="w-24 px-2 py-1 text-xs rounded-lg border border-[#f0d9e3] focus:outline-none focus:border-[#7c3aed] bg-[#fffaf9]"/>
                            </td>
                            <td class="py-3 pr-3">
                                <input type="text" form="ship-<?php echo e($order->id); ?>" name="resi"
                                       value="<?php echo e($order->resi); ?>"
                                       placeholder="No. resi"
                                       class="w-28 px-2 py-1 text-xs rounded-lg border border-[#f0d9e3] focus:outline-none focus:border-[#7c3aed] bg-[#fffaf9]"/>
                            </td>

                            
                            <td class="py-3">
                                <div class="flex items-center gap-1.5">
                                    <?php if($order->status === 'processing'): ?>
                                        <button form="ship-<?php echo e($order->id); ?>" type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-purple-100 hover:bg-purple-200 text-purple-700 text-[11px] font-bold transition-colors">
                                            🚚 Kirim
                                        </button>
                                    <?php elseif($order->status === 'shipping'): ?>
                                        <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>" class="inline" data-ajax data-ajax-success="reload">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="completed">
                                            <input type="hidden" name="kurir" value="<?php echo e($order->kurir); ?>">
                                            <input type="hidden" name="resi" value="<?php echo e($order->resi); ?>">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-[11px] font-bold transition-colors">
                                                ✓ Tiba
                                            </button>
                                        </form>
                                        <button form="ship-<?php echo e($order->id); ?>" type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 text-[11px] font-bold transition-colors">
                                            💾 Simpan
                                        </button>
                                    <?php else: ?>
                                        <span class="text-[11px] text-[#b3a7c2]">Selesai</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="py-10 text-center text-[#b3a7c2] text-sm">Belum ada pesanan dalam proses pengiriman.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($shippingOrders->hasPages()): ?>
            <div class="mt-4 pt-4 border-t border-[#f5f0ff] flex justify-end"><?php echo e($shippingOrders->appends(request()->all())->links()); ?></div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>