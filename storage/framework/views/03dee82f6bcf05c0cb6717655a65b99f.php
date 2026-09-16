<?php $__env->startSection('title', 'Pesanan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $orders = [
        ['id'=>'#GB1024','customer'=>'Aretha Putri', 'product'=>'Sweet Bloom Bouquet','total'=>150000,'status'=>'Paid',      'sc'=>'bg-emerald-100 text-emerald-700','date'=>'11 Sep 2025 10:24'],
        ['id'=>'#GB1023','customer'=>'Salsa Amelia', 'product'=>'Gift Box Couple',    'total'=>230000,'status'=>'Processing','sc'=>'bg-amber-100 text-amber-700',   'date'=>'11 Sep 2025 09:12'],
        ['id'=>'#GB1022','customer'=>'Nabila Zahra', 'product'=>'Lavender Love',      'total'=>180000,'status'=>'Shipping',  'sc'=>'bg-blue-100 text-blue-700',     'date'=>'10 Sep 2025 21:30'],
        ['id'=>'#GB1021','customer'=>'Citra Dewi',   'product'=>'Sunshine Bouquet',   'total'=>250000,'status'=>'Completed', 'sc'=>'bg-purple-100 text-purple-700', 'date'=>'10 Sep 2025 14:32'],
        ['id'=>'#GB1020','customer'=>'Rani Lestari', 'product'=>'Couple Package',     'total'=>320000,'status'=>'Paid',      'sc'=>'bg-emerald-100 text-emerald-700','date'=>'10 Sep 2025 11:17'],
        ['id'=>'#GB1019','customer'=>'Dewi Sartika', 'product'=>'Dreamy Box',         'total'=>290000,'status'=>'Cancelled', 'sc'=>'bg-red-100 text-red-600',       'date'=>'09 Sep 2025 16:45'],
    ];
    $tabs = ['Semua'=>6,'Pending'=>2,'Processing'=>1,'Shipping'=>1,'Completed'=>1,'Cancelled'=>1];
?>

<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pesanan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola semua pesanan pelanggan.</p>
    </div>
</div>


<div class="flex items-center gap-2 mb-4 overflow-x-auto pb-1">
    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button class="shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all
                       <?php echo e($tab === 'Semua' ? 'bg-[#8b5cf6] text-white shadow-sm' : 'bg-white text-[#8b7aa0] border border-[#f0e8ff] hover:bg-[#f5f0ff]'); ?>">
            <?php echo e($tab); ?>

            <span class="ml-1 <?php echo e($tab === 'Semua' ? 'bg-white/30' : 'bg-[#f0e8ff]'); ?> text-[10px] font-bold px-1.5 py-0.5 rounded-full"><?php echo e($count); ?></span>
        </button>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    
    <div class="flex items-center gap-3 mb-5">
        <div class="relative flex-1 max-w-xs">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" placeholder="Cari no. order / pelanggan..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50">
            <option>Filter Tanggal</option>
            <option>Hari ini</option>
            <option>7 hari</option>
            <option>30 hari</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">No. Pesanan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Produk</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Total</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors cursor-pointer">
                        <td class="py-3 pr-4 font-bold text-[#7c3aed]"><?php echo e($o['id']); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                                    <span class="text-[9px] font-bold text-white"><?php echo e(substr($o['customer'],0,1)); ?></span>
                                </div>
                                <span class="font-medium text-gray-700"><?php echo e($o['customer']); ?></span>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-500"><?php echo e($o['product']); ?></td>
                        <td class="py-3 pr-4 font-semibold text-gray-800">Rp<?php echo e(number_format($o['total'],0,',','.')); ?></td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?php echo e($o['sc']); ?>"><?php echo e($o['status']); ?></span>
                        </td>
                        <td class="py-3 text-xs text-[#b3a7c2]"><?php echo e($o['date']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
        <p class="text-xs text-[#b3a7c2]">Menampilkan 1–<?php echo e(count($orders)); ?> dari <?php echo e(count($orders)); ?> pesanan</p>
        <div class="flex items-center gap-1">
            <?php $__currentLoopData = [1,2,3,4,5]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="w-7 h-7 rounded-lg text-xs font-bold <?php echo e($pg === 1 ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe]'); ?> transition-colors"><?php echo e($pg); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\orders\index.blade.php ENDPATH**/ ?>