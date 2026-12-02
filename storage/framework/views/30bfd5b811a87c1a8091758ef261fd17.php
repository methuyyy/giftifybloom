<?php $__env->startSection('title', 'Promo & Event'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Promo &amp; Event</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola event berdiskon (mis. Valentine, Anniversary) dengan periode berlaku.</p>
    </div>
    <a href="<?php echo e(route('admin.promotions.create')); ?>"
       class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
        <span>＋</span> Tambah Promo
    </a>
</div>

<?php if(session('success')): ?>
    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">✓ <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm font-medium px-4 py-3 rounded-xl">⚠ <?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Nama Event</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Diskon</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Kode</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Periode</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-right py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        if ($p->isOngoing()) { $status = ['Berlangsung', 'bg-emerald-100 text-emerald-700']; }
                        elseif ($p->tanggal_selesai?->lt(now())) { $status = ['Selesai', 'bg-gray-100 text-gray-500']; }
                        elseif (! $p->is_aktif) { $status = ['Nonaktif', 'bg-gray-100 text-gray-400']; }
                        else { $status = ['Terjadwal', 'bg-amber-100 text-amber-700']; }
                    ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 px-4 font-semibold text-gray-800"><?php echo e($p->nama); ?></td>
                        <td class="py-3 px-4"><span class="font-bold text-[#7c3aed]"><?php echo e($p->diskon); ?>%</span></td>
                        <td class="py-3 px-4 text-gray-500"><?php echo e($p->kode_voucher ?: '—'); ?></td>
                        <td class="py-3 px-4 text-gray-500 text-xs"><?php echo e($p->tanggal_mulai?->format('d M Y')); ?> – <?php echo e($p->tanggal_selesai?->format('d M Y')); ?></td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded-full text-[11px] font-bold <?php echo e($status[1]); ?>"><?php echo e($status[0]); ?></span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <a href="<?php echo e(route('admin.promotions.edit', $p)); ?>" class="text-[#7c3aed] hover:underline text-xs font-semibold">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.promotions.destroy', $p)); ?>" class="inline" data-ajax data-confirm="Hapus promo ini?" data-ajax-remove="tr">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="text-red-400 hover:underline text-xs font-semibold ml-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="py-10 text-center text-[#b3a7c2]">Belum ada promo/event. Klik "Tambah Promo" untuk membuat (mis. Valentine diskon 15%).</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\promotions\index.blade.php ENDPATH**/ ?>