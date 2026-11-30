<?php $__env->startSection('title', 'Edit Promo'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Edit Promo / Event</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($promotion->nama); ?></p>
</div>

<?php echo $__env->make('admin.promotions._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\promotions\edit.blade.php ENDPATH**/ ?>