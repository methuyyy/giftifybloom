<?php $__env->startSection('title', 'Ulasan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $reviews = [
        ['customer'=>'Aretha Putri', 'product'=>'Sweet Bloom Bouquet','rating'=>5,'comment'=>'Bunganya cantik banget! Suka sekali 🌸','date'=>'5 Sep 2025'],
        ['customer'=>'Salsa Amelia', 'product'=>'Gift Box Couple',    'rating'=>5,'comment'=>'"Paketnya rapi dan bunga segar banget!"','date'=>'4 Sep 2025'],
        ['customer'=>'Nabila Zahra', 'product'=>'Lavender Love',      'rating'=>4,'comment'=>'Bagus, tapi pengiriman sedikit lama.','date'=>'3 Sep 2025'],
        ['customer'=>'Citra Dewi',   'product'=>'Sunshine Bouquet',   'rating'=>5,'comment'=>'"Sangat puas! Recommended"','date'=>'2 Sep 2025'],
        ['customer'=>'Rani Lestari', 'product'=>'Couple Package',     'rating'=>4,'comment'=>'"Bunga indah, pasangan suka!"','date'=>'1 Sep 2025'],
    ];
?>

<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Ulasan</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Pantau ulasan pelanggan Giftify Bloom.</p>
</div>


<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
    <?php $__currentLoopData = [['Total Ulasan','248','⭐'],['Rating Rata-rata','4.8','🏆'],['Bintang 5','198','💜'],['Perlu Respon','12','💬']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
            <span class="text-2xl"><?php echo e($s[2]); ?></span>
            <div>
                <p class="text-xs text-[#a18bb5]"><?php echo e($s[0]); ?></p>
                <p class="text-sm font-extrabold text-gray-800"><?php echo e($s[1]); ?></p>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Produk</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Rating</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Komentar</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                                    <span class="text-[9px] font-bold text-white"><?php echo e(substr($r['customer'],0,1)); ?></span>
                                </div>
                                <span class="font-medium text-gray-700 text-xs"><?php echo e($r['customer']); ?></span>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-500 text-xs"><?php echo e($r['product']); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex gap-0.5">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <span class="text-sm <?php echo e($i <= $r['rating'] ? 'text-amber-400' : 'text-gray-200'); ?>">★</span>
                                <?php endfor; ?>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-600 text-xs max-w-[200px] truncate"><?php echo e($r['comment']); ?></td>
                        <td class="py-3 text-xs text-[#b3a7c2]"><?php echo e($r['date']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\reviews\index.blade.php ENDPATH**/ ?>