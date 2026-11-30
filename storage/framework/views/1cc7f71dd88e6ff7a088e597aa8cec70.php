<?php
    $promotion ??= null;
    $action = $promotion ? route('admin.promotions.update', $promotion) : route('admin.promotions.store');
?>

<form method="POST" action="<?php echo e($action); ?>" data-ajax data-ajax-success="redirect">
    <?php echo csrf_field(); ?>
    <?php if($promotion): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col gap-4 max-w-2xl">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-bold text-[#504068]">Nama Event <span class="text-red-400">*</span></label>
            <input type="text" name="nama" value="<?php echo e(old('nama', $promotion?->nama)); ?>" required
                   placeholder="Valentine's Day"
                   class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Diskon (%) <span class="text-red-400">*</span></label>
                <input type="number" name="diskon" min="0" max="100" value="<?php echo e(old('diskon', $promotion?->diskon ?? 10)); ?>" required
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Kode Voucher <span class="text-[#a18bb5] font-normal">(opsional)</span></label>
                <input type="text" name="kode_voucher" value="<?php echo e(old('kode_voucher', $promotion?->kode_voucher)); ?>" placeholder="VALENTINE15"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Mulai <span class="text-red-400">*</span></label>
                <input type="date" name="tanggal_mulai" value="<?php echo e(old('tanggal_mulai', $promotion?->tanggal_mulai?->format('Y-m-d'))); ?>" required
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Selesai <span class="text-red-400">*</span></label>
                <input type="date" name="tanggal_selesai" value="<?php echo e(old('tanggal_selesai', $promotion?->tanggal_selesai?->format('Y-m-d'))); ?>" required
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-bold text-[#504068]">Deskripsi</label>
            <textarea name="deskripsi" rows="3" placeholder="Diskon hingga 15% untuk semua bouquet!"
                      class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"><?php echo e(old('deskripsi', $promotion?->deskripsi)); ?></textarea>
        </div>

        <label class="flex items-center gap-2.5 p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe] cursor-pointer w-fit">
            <input type="checkbox" name="is_aktif" value="1" <?php echo e(old('is_aktif', $promotion?->is_aktif ?? true) ? 'checked' : ''); ?>

                   class="w-4 h-4 rounded accent-[#8b5cf6]">
            <span class="text-xs font-bold text-gray-700">Aktif</span>
        </label>

        <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs font-medium px-4 py-3 rounded-xl">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($e); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                <?php echo e($promotion ? 'Simpan Perubahan' : 'Buat Promo'); ?>

            </button>
            <a href="<?php echo e(route('admin.promotions.index')); ?>" class="text-sm font-semibold text-[#8b7aa0] hover:text-[#5b21b6]">Batal</a>
        </div>
    </div>
</form>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\promotions\_form.blade.php ENDPATH**/ ?>