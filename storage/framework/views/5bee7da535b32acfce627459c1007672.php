<?php $__env->startSection('title', 'Tambah Promo'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Tambah Promo / Event</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Buat event berdiskon dengan periode berlaku otomatis.</p>
</div>

<?php echo $__env->make('admin.promotions._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\promotions\create.blade.php ENDPATH**/ ?>