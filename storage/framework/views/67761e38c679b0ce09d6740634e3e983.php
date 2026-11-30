
<?php $__env->startSection('title', 'Pesan'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pesan Masuk</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Pesan dari pelanggan melalui halaman About.</p>
    </div>
    <?php $unread = $messages->where('is_read', false)->count(); ?>
    <?php if($unread > 0): ?>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#8b5cf6] text-white">
            <?php echo e($unread); ?> belum dibaca
        </span>
    <?php endif; ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm overflow-hidden">
    <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('admin.messages.show', $msg)); ?>"
           class="flex items-start gap-4 px-5 py-4 border-b border-[#faf5ff] last:border-0
                  hover:bg-[#faf8ff] transition-colors <?php echo e(!$msg->is_read ? 'bg-[#f9f5ff]' : ''); ?>">

            
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa]
                        flex items-center justify-center shrink-0 shadow-sm">
                <span class="text-xs font-bold text-white"><?php echo e(strtoupper(substr($msg->name, 0, 2))); ?></span>
            </div>

            
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2 mb-0.5">
                    <p class="text-sm font-bold text-gray-800 truncate"><?php echo e($msg->name); ?></p>
                    <span class="text-[10px] text-[#b3a7c2] shrink-0">
                        <?php echo e($msg->created_at->diffForHumans()); ?>

                    </span>
                </div>
                <p class="text-xs text-[#8b7aa0] truncate mb-0.5"><?php echo e($msg->email); ?></p>
                <?php if($msg->subject): ?>
                    <p class="text-xs font-semibold text-[#5b21b6] truncate"><?php echo e($msg->subject); ?></p>
                <?php endif; ?>
                <p class="text-xs text-gray-500 truncate mt-0.5"><?php echo e($msg->message); ?></p>
            </div>

            
            <div class="flex flex-col items-end gap-1.5 shrink-0">
                <?php if(!$msg->is_read): ?>
                    <span class="w-2.5 h-2.5 rounded-full bg-[#8b5cf6]"></span>
                <?php endif; ?>
                <?php if($msg->isReplied()): ?>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold">
                        Dibalas
                    </span>
                <?php else: ?>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 font-bold">
                        Belum dibalas
                    </span>
                <?php endif; ?>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <svg class="h-12 w-12 text-[#ddd0ee] mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
            </svg>
            <p class="text-sm text-[#b3a7c2]">Belum ada pesan masuk</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\messages\index.blade.php ENDPATH**/ ?>