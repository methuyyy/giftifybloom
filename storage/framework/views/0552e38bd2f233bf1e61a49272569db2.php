<?php $__env->startSection('title', 'Kategori'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Kategori</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola kategori produk di Giftify Bloom.</p>
    </div>
    <a href="<?php echo e(route('admin.categories.create')); ?>"
       class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Kategori
    </a>
</div>


<?php if(session('success')): ?>
    <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-600 text-sm font-medium px-4 py-3 rounded-xl">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
        </svg>
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">

    
    <form method="GET" action="<?php echo e(route('admin.categories.index')); ?>" class="flex items-center gap-3 mb-5">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   placeholder="Cari nama kategori..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>
        <button type="submit"
                class="px-4 py-2 bg-[#8b5cf6] text-white text-sm font-semibold rounded-xl hover:bg-[#7c3aed] transition-colors">
            Cari
        </button>
        <?php if(request('search')): ?>
            <a href="<?php echo e(route('admin.categories.index')); ?>"
               class="px-4 py-2 bg-[#f5f0ff] text-[#8b7aa0] text-sm font-semibold rounded-xl hover:bg-[#ede9fe] transition-colors">
                Reset
            </a>
        <?php endif; ?>
    </form>

    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide w-8">#</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Nama Kategori</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Slug</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Jumlah Produk</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 text-[#b3a7c2] text-xs">
                            <?php echo e($categories->firstItem() + $i); ?>

                        </td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#f5f0ff] flex items-center justify-center text-lg shrink-0 select-none">
                                    <?php echo e($cat->icon ?: '📦'); ?>

                                </div>
                                <span class="font-semibold text-gray-800"><?php echo e($cat->nama); ?></span>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-[#a18bb5] text-xs font-mono"><?php echo e($cat->slug); ?></td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#ede9fe] text-[#7c3aed]">
                                <?php echo e($cat->products_count); ?> produk
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('admin.categories.edit', $cat)); ?>"
                                   class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors"
                                   title="Edit">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                    </svg>
                                </a>

                                <form method="POST"
                                      action="<?php echo e(route('admin.categories.destroy', $cat)); ?>"
                                      onsubmit="return confirm('Hapus kategori \'<?php echo e(addslashes($cat->nama)); ?>\'?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="w-7 h-7 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-400 transition-colors"
                                            title="Hapus">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-[#b3a7c2] text-sm">
                            <svg class="h-10 w-10 mx-auto mb-3 text-[#e9d5ff]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            Belum ada kategori.
                            <a href="<?php echo e(route('admin.categories.create')); ?>" class="text-[#8b5cf6] font-semibold hover:underline ml-1">Tambah sekarang →</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($categories->hasPages()): ?>
        <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">
                Menampilkan <?php echo e($categories->firstItem()); ?>–<?php echo e($categories->lastItem()); ?> dari <?php echo e($categories->total()); ?> kategori
            </p>
            <div class="flex items-center gap-1">
                <?php if($categories->onFirstPage()): ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">‹</span>
                <?php else: ?>
                    <a href="<?php echo e($categories->previousPageUrl()); ?>"
                       class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">‹</a>
                <?php endif; ?>

                <?php $__currentLoopData = $categories->getUrlRange(1, $categories->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $categories->currentPage()): ?>
                        <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#8b5cf6] text-white flex items-center justify-center"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>"
                           class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($categories->hasMorePages()): ?>
                    <a href="<?php echo e($categories->nextPageUrl()); ?>"
                       class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">›</a>
                <?php else: ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">›</span>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">Menampilkan <?php echo e($categories->total()); ?> kategori</p>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>