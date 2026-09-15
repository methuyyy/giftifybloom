<?php $__env->startSection('title', 'Users'); ?>
<?php $__env->startSection('page-title', 'Users'); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
    <h2 class="text-base font-bold text-gray-800 mb-6">All Users</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase border-b border-gray-100">
                <tr>
                    <th class="pb-3 pr-6">Name</th>
                    <th class="pb-3 pr-6">Email</th>
                    <th class="pb-3 pr-6">Role</th>
                    <th class="pb-3 pr-6">Joined</th>
                    <th class="pb-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $__empty_1 = true; $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 pr-6 font-medium text-gray-800"><?php echo e($user->nama); ?></td>
                        <td class="py-3 pr-6 text-gray-600"><?php echo e($user->email); ?></td>
                        <td class="py-3 pr-6">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                <?php echo e($user->role === 'admin' ? 'bg-[#f3e9ff] text-[#6d2857]' : 'bg-gray-100 text-gray-600'); ?>">
                                <?php echo e(ucfirst($user->role)); ?>

                            </span>
                        </td>
                        <td class="py-3 pr-6 text-gray-500"><?php echo e($user->created_at->format('d M Y')); ?></td>
                        <td class="py-3">
                            <a href="#" class="text-[#8b5cf6] hover:text-[#6d2857] text-xs font-medium transition-colors">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-400 text-sm">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\users\index.blade.php ENDPATH**/ ?>