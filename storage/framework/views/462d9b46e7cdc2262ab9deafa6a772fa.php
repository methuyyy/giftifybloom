
<?php $__env->startSection('title', 'Pengiriman'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $stats = [
        ['label'=>'Total Pengiriman','value'=>'1.248','icon'=>'🚚','bg'=>'bg-[#ede9fe]'],
        ['label'=>'Dikirim',         'value'=>'34',   'icon'=>'📦','bg'=>'bg-[#dbeafe]'],
        ['label'=>'Dalam Perjalanan','value'=>'18',   'icon'=>'🛵','bg'=>'bg-[#fef3c7]'],
        ['label'=>'Selesai',         'value'=>'11',   'icon'=>'✅','bg'=>'bg-[#dcfce7]'],
    ];
    $deliveries = [
        ['id'=>'#DEL1024','customer'=>'Aretha Putri', 'order'=>'#GB1024','address'=>'Jl. Melati No.12, Malang',   'courier'=>'GoSend','status'=>'Dikirim',   'sc'=>'bg-blue-100 text-blue-700',      'date'=>'11 Sep 2025'],
        ['id'=>'#DEL1023','customer'=>'Salsa Amelia', 'order'=>'#GB1023','address'=>'Jl. Mawar No.5, Surabaya',   'courier'=>'JNE',   'status'=>'Tiba',      'sc'=>'bg-emerald-100 text-emerald-700','date'=>'11 Sep 2025'],
        ['id'=>'#DEL1022','customer'=>'Nabila Zahra', 'order'=>'#GB1022','address'=>'Jl. Kenanga No.8, Bandung',  'courier'=>'SiCepat','status'=>'Diproses', 'sc'=>'bg-amber-100 text-amber-700',   'date'=>'10 Sep 2025'],
        ['id'=>'#DEL1021','customer'=>'Citra Dewi',   'order'=>'#GB1021','address'=>'Jl. Dahlia No.3, Jakarta',   'courier'=>'GoSend','status'=>'Selesai',   'sc'=>'bg-purple-100 text-purple-700', 'date'=>'10 Sep 2025'],
        ['id'=>'#DEL1020','customer'=>'Rani Lestari', 'order'=>'#GB1020','address'=>'Jl. Anggrek No.7, Bali',    'courier'=>'Grab',  'status'=>'Dikirim',   'sc'=>'bg-blue-100 text-blue-700',     'date'=>'10 Sep 2025'],
        ['id'=>'#DEL1019','customer'=>'Dewi Sartika', 'order'=>'#GB1019','address'=>'Jl. Teratai No.2, Yogya',   'courier'=>'JNT',   'status'=>'Dibatalkan','sc'=>'bg-red-100 text-red-600',       'date'=>'09 Sep 2025'],
    ];
?>

<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Pengiriman</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Lacak dan kelola pengiriman pesanan pelanggan.</p>
</div>


<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl <?php echo e($s['bg']); ?> flex items-center justify-center text-xl shrink-0">
                <?php echo e($s['icon']); ?>

            </div>
            <div>
                <p class="text-[10px] text-[#a18bb5] leading-tight"><?php echo e($s['label']); ?></p>
                <p class="text-sm font-extrabold text-gray-800 mt-0.5"><?php echo e($s['value']); ?></p>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    
    <div class="flex flex-wrap items-center gap-3 mb-5">
        <div class="relative flex-1 min-w-[180px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]"
                 xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text" placeholder="Cari ID pengiriman / pelanggan..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50
                          focus:border-[#c4b5fd] transition-all"/>
        </div>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#5b21b6]
                       focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option>Semua Kurir</option>
            <option>GoSend</option>
            <option>JNE</option>
            <option>SiCepat</option>
            <option>Grab</option>
            <option>JNT</option>
        </select>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#5b21b6]
                       focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option>Semua Status</option>
            <option>Diproses</option>
            <option>Dikirim</option>
            <option>Tiba</option>
            <option>Selesai</option>
            <option>Dibatalkan</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <?php $__currentLoopData = ['ID Pengiriman','Pelanggan','No. Order','Alamat','Kurir','Status','Tanggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide last:pr-0">
                            <?php echo e($h); ?>

                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__currentLoopData = $deliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 font-bold text-[#7c3aed]"><?php echo e($d['id']); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa]
                                            flex items-center justify-center shrink-0">
                                    <span class="text-[9px] font-bold text-white"><?php echo e(substr($d['customer'],0,1)); ?></span>
                                </div>
                                <span class="font-medium text-gray-700"><?php echo e($d['customer']); ?></span>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-[#8b5cf6] font-medium"><?php echo e($d['order']); ?></td>
                        <td class="py-3 pr-4 text-gray-500 text-xs max-w-[160px] truncate"><?php echo e($d['address']); ?></td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#f5f0ff] text-[#7c3aed]">
                                <?php echo e($d['courier']); ?>

                            </span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?php echo e($d['sc']); ?>">
                                <?php echo e($d['status']); ?>

                            </span>
                        </td>
                        <td class="py-3 text-xs text-[#b3a7c2]"><?php echo e($d['date']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
        <p class="text-xs text-[#b3a7c2]">Menampilkan 1–<?php echo e(count($deliveries)); ?> dari <?php echo e(count($deliveries)); ?> pengiriman</p>
        <div class="flex items-center gap-1">
            <?php $__currentLoopData = [1,2,3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="w-7 h-7 rounded-lg text-xs font-bold transition-colors
                               <?php echo e($pg===1 ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe]'); ?>">
                    <?php echo e($pg); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <button class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] transition-colors">›</button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\delivery\index.blade.php ENDPATH**/ ?>