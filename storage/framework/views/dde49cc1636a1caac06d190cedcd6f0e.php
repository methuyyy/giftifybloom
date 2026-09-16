<?php $__env->startSection('title', 'Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $payStats = [
        ['label'=>'Total Pendapatan',  'value'=>'Rp 30.500.000', 'color'=>'bg-[#ede9fe] text-[#7c3aed]',  'icon'=>'💰'],
        ['label'=>'Transaksi Sukses',  'value'=>'Rp 4.350.000',  'color'=>'bg-[#dcfce7] text-emerald-700','icon'=>'✅'],
        ['label'=>'Menunggu Konfirmasi','value'=>'Rp 1.350.000', 'color'=>'bg-[#fef3c7] text-amber-700',  'icon'=>'⏳'],
        ['label'=>'Dibatalkan',        'value'=>'Rp 900.000',    'color'=>'bg-[#fee2e2] text-red-600',     'icon'=>'❌'],
    ];
    $payments = [
        ['id'=>'#PAY1025','customer'=>'Aretha Putri', 'total'=>150000,'method'=>'QRIS',  'status'=>'Sukses',  'sc'=>'bg-emerald-100 text-emerald-700','date'=>'11 Sep 2025 10:24'],
        ['id'=>'#PAY1024','customer'=>'Salsa Amelia', 'total'=>230000,'method'=>'Transfer','status'=>'Sukses','sc'=>'bg-emerald-100 text-emerald-700','date'=>'11 Sep 2025 09:12'],
        ['id'=>'#PAY1023','customer'=>'Nabila Zahra', 'total'=>180000,'method'=>'GoPay',  'status'=>'Pending', 'sc'=>'bg-amber-100 text-amber-700',   'date'=>'10 Sep 2025 21:30'],
        ['id'=>'#PAY1022','customer'=>'Citra Dewi',   'total'=>250000,'method'=>'QRIS',   'status'=>'Sukses',  'sc'=>'bg-emerald-100 text-emerald-700','date'=>'10 Sep 2025 14:32'],
        ['id'=>'#PAY1021','customer'=>'Rani Lestari', 'total'=>320000,'method'=>'OVO',    'status'=>'Gagal',   'sc'=>'bg-red-100 text-red-600',        'date'=>'10 Sep 2025 11:17'],
    ];
?>

<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Pembayaran</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Pantau status pembayaran dari pelanggan.</p>
</div>


<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <?php $__currentLoopData = $payStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl <?php echo e($s['color']); ?> flex items-center justify-center text-xl shrink-0"><?php echo e($s['icon']); ?></div>
            <div>
                <p class="text-xs text-[#a18bb5]"><?php echo e($s['label']); ?></p>
                <p class="text-sm font-extrabold text-gray-800 mt-0.5"><?php echo e($s['value']); ?></p>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    <h2 class="text-sm font-bold text-gray-800 mb-4">Riwayat Pembayaran</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">ID Pembayaran</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Total</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Metode</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 font-bold text-[#7c3aed]"><?php echo e($p['id']); ?></td>
                        <td class="py-3 pr-4 font-medium text-gray-700"><?php echo e($p['customer']); ?></td>
                        <td class="py-3 pr-4 font-semibold text-gray-800">Rp<?php echo e(number_format($p['total'],0,',','.')); ?></td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#f5f0ff] text-[#7c3aed]"><?php echo e($p['method']); ?></span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?php echo e($p['sc']); ?>"><?php echo e($p['status']); ?></span>
                        </td>
                        <td class="py-3 text-xs text-[#b3a7c2]"><?php echo e($p['date']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\reports\index.blade.php ENDPATH**/ ?>