﻿
<?php $__env->startSection('title', 'Produk'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Produk</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola produk buket, gift, dan lainnya.</p>
    </div>
    <a href="<?php echo e(route('admin.products.create')); ?>"
       class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Produk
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
<?php if(session('warning')): ?>
    <div class="mb-4 flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-800 text-sm font-medium px-4 py-3 rounded-xl" role="status">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008zM10.29 3.86L1.82 18a1.5 1.5 0 001.28 2.25h17.8a1.5 1.5 0 001.28-2.25L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <?php echo e(session('warning')); ?>

    </div>
<?php endif; ?>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">

    
    <form method="GET" action="<?php echo e(route('admin.products.index')); ?>" data-live-search data-live-target="#products-results" class="flex flex-wrap items-center gap-3 mb-5">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   placeholder="Cari nama produk..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>

        <select name="category"
                class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#5b21b6] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option value="">Semua Kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>>
                    <?php echo e($cat->nama); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select name="status"
                class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#5b21b6] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option value="">Semua Status</option>
            <option value="aktif"  <?php echo e(request('status') === 'aktif'  ? 'selected' : ''); ?>>Aktif</option>
            <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>Pending</option>
            <option value="habis"  <?php echo e(request('status') === 'habis'  ? 'selected' : ''); ?>>Habis</option>
            <option value="nonaktif" <?php echo e(request('status') === 'nonaktif' ? 'selected' : ''); ?>>Diarsipkan</option>
        </select>

        <button type="submit"
                class="px-4 py-2 bg-[#8b5cf6] text-white text-sm font-semibold rounded-xl hover:bg-[#7c3aed] transition-colors">
            Cari
        </button>
        <?php if(request()->hasAny(['search','category','status'])): ?>
            <a href="<?php echo e(route('admin.products.index')); ?>"
               class="px-4 py-2 bg-[#f5f0ff] text-[#8b7aa0] text-sm font-semibold rounded-xl hover:bg-[#ede9fe] transition-colors">
                Reset
            </a>
        <?php endif; ?>
    </form>

    <div id="products-results">
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide w-8">#</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Nama Produk</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Kategori</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Harga</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Stok</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $thumb = $product->images->firstWhere('urutan', 0) ?? $product->images->first();
                    ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 text-[#b3a7c2] text-xs">
                            <?php echo e($products->firstItem() + $i); ?>

                        </td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#f5f0ff] overflow-hidden shrink-0 flex items-center justify-center">
                                    <?php if($thumb): ?>
                                        <img src="<?php echo e(Storage::url($thumb->url)); ?>"
                                             alt="<?php echo e($product->nama); ?>"
                                             class="w-full h-full object-cover"/>
                                    <?php else: ?>
                                        <svg class="h-5 w-5 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 leading-tight"><?php echo e($product->nama); ?></p>
                                    <p class="text-[10px] text-[#b3a7c2] mt-0.5"><?php echo e($product->images->count()); ?> foto</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-500">
                            <?php echo e($product->category?->nama ?? '—'); ?>

                        </td>
                        <td class="py-3 pr-4 font-semibold text-gray-800">
                            Rp <?php echo e(number_format($product->harga, 0, ',', '.')); ?>

                        </td>
                        <td class="py-3 pr-4 text-gray-600"><?php echo e($product->stok); ?></td>
                        <td class="py-3 pr-4">
                            <?php
                                $statusStyles = [
                                    'aktif' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'nonaktif' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    'habis' => 'bg-red-100 text-red-600 border-red-200',
                                ];
                            ?>
                            <form method="POST" action="<?php echo e(route('admin.products.status', $product)); ?>" data-ajax>
                                <?php echo csrf_field(); ?>
                                <select name="status"
                                        onchange="this.form.requestSubmit()"
                                        class="text-[11px] font-bold rounded-lg px-2.5 py-1 border cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-colors <?php echo e($statusStyles[$product->status] ?? 'bg-slate-100 text-slate-600 border-slate-200'); ?>">
                                    <option value="aktif" <?php echo e($product->status === 'aktif' ? 'selected' : ''); ?>>Aktif</option>
                                    <option value="pending" <?php echo e($product->status === 'pending' ? 'selected' : ''); ?>>Pending</option>
                                    <option value="nonaktif" <?php echo e($product->status === 'nonaktif' ? 'selected' : ''); ?>>Diarsipkan</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('admin.products.edit', $product)); ?>"
                                   class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors"
                                   title="Edit">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                    </svg>
                                </a>

                                <form method="POST"
                                      action="<?php echo e(route('admin.products.destroy', $product)); ?>"
                                      data-ajax
                                      data-confirm="Produk dengan riwayat pesanan atau ulasan akan diarsipkan. Produk lainnya dihapus beserta fotonya. Lanjutkan?"
                                      data-ajax-remove="tr">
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
                        <td colspan="7" class="py-12 text-center text-[#b3a7c2] text-sm">
                            <svg class="h-10 w-10 mx-auto mb-3 text-[#e9d5ff]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Belum ada produk.
                            <a href="<?php echo e(route('admin.products.create')); ?>" class="text-[#8b5cf6] font-semibold hover:underline ml-1">Tambah sekarang →</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($products->hasPages()): ?>
        <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">
                Menampilkan <?php echo e($products->firstItem()); ?>–<?php echo e($products->lastItem()); ?> dari <?php echo e($products->total()); ?> produk
            </p>
            <div class="flex items-center gap-1">
                
                <?php if($products->onFirstPage()): ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">‹</span>
                <?php else: ?>
                    <a href="<?php echo e($products->previousPageUrl()); ?>"
                       class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">‹</a>
                <?php endif; ?>

                <?php $__currentLoopData = $products->getUrlRange(1, $products->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $products->currentPage()): ?>
                        <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#8b5cf6] text-white flex items-center justify-center"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>"
                           class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php if($products->hasMorePages()): ?>
                    <a href="<?php echo e($products->nextPageUrl()); ?>"
                       class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">›</a>
                <?php else: ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">›</span>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">Menampilkan <?php echo e($products->total()); ?> produk</p>
        </div>
    <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/products/index.blade.php ENDPATH**/ ?>