<?php $__env->startSection('title', 'Promosi'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $promos = [
        ['code'=>'VALENTINE15','desc'=>'Diskon Valentine','disc'=>'15%', 'type'=>'Persen','used'=>38,'total'=>100,'status'=>'Aktif',  'exp'=>'14 Feb 2026'],
        ['code'=>'BIRTHDAY10', 'desc'=>'Diskon Ulang Tahun','disc'=>'10%','type'=>'Persen','used'=>22,'total'=>50, 'status'=>'Aktif',  'exp'=>'31 Des 2025'],
        ['code'=>'FREESHIP',   'desc'=>'Gratis Ongkir',   'disc'=>'100%','type'=>'Ongkir','used'=>15,'total'=>30, 'status'=>'Aktif',  'exp'=>'30 Nov 2025'],
        ['code'=>'WEDDING20',  'desc'=>'Diskon Pernikahan','disc'=>'20%','type'=>'Persen','used'=>50,'total'=>50, 'status'=>'Habis',  'exp'=>'30 Sep 2025'],
    ];
?>

<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Promosi</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola kode promo dan diskon.</p>
    </div>
    <button class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah Promo
    </button>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Kode</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Deskripsi</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Diskon</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Penggunaan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Kadaluarsa</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__currentLoopData = $promos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-lg bg-[#f5f0ff] text-[#7c3aed] text-xs font-bold font-mono"><?php echo e($p['code']); ?></span>
                        </td>
                        <td class="py-3 pr-4 text-gray-600 text-xs"><?php echo e($p['desc']); ?></td>
                        <td class="py-3 pr-4 font-bold text-[#6d2857]"><?php echo e($p['disc']); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-1.5 rounded-full bg-[#f0e8ff] w-16 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#8b5cf6]"
                                         style="width:<?php echo e(round($p['used']/$p['total']*100)); ?>%"></div>
                                </div>
                                <span class="text-xs text-[#b3a7c2]"><?php echo e($p['used']); ?>/<?php echo e($p['total']); ?></span>
                            </div>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                <?php echo e($p['status'] === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600'); ?>">
                                <?php echo e($p['status']); ?>

                            </span>
                        </td>
                        <td class="py-3 pr-4 text-xs text-[#b3a7c2]"><?php echo e($p['exp']); ?></td>
                        <td class="py-3">
                            <div class="flex gap-2">
                                <button class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                <button class="w-7 h-7 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-400 transition-colors">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/promotions/index.blade.php ENDPATH**/ ?>