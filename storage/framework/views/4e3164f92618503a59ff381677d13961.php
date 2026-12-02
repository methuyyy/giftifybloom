
<?php $__env->startSection('title', 'Pelanggan'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pelanggan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola seluruh pelanggan di Giftify Bloom.</p>
    </div>
    <a href="<?php echo e(route('admin.customers.create')); ?>"
       class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Pelanggan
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


<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-5">
    <?php
        $stats = [
            ['label'=>'Total Pelanggan',  'value'=> $total,      'bg'=>'bg-[#ede9fe]', 'tc'=>'text-[#7c3aed]',  'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['label'=>'Baru Bulan Ini',   'value'=> $thisMonth,  'bg'=>'bg-[#dbeafe]', 'tc'=>'text-[#2563eb]',  'icon'=>'M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z'],
            ['label'=>'Terverifikasi',    'value'=> $verified,   'bg'=>'bg-[#dcfce7]', 'tc'=>'text-[#16a34a]',  'icon'=>'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Belum Verifikasi', 'value'=> $unverified, 'bg'=>'bg-[#fef3c7]', 'tc'=>'text-[#d97706]',  'icon'=>'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
            ['label'=>'Diblokir',         'value'=> $blocked,    'bg'=>'bg-[#fee2e2]', 'tc'=>'text-[#dc2626]',  'icon'=>'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636'],
        ];
    ?>
    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl <?php echo e($s['bg']); ?> flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 <?php echo e($s['tc']); ?>" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($s['icon']); ?>"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-[#a18bb5]"><?php echo e($s['label']); ?></p>
                <p class="text-base font-extrabold text-gray-800"><?php echo e($s['value']); ?></p>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">

    
    <form method="GET" action="<?php echo e(route('admin.customers.index')); ?>" data-live-search data-live-target="#customers-results" class="flex flex-wrap items-center gap-3 mb-5">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   placeholder="Cari nama, email, username, no HP..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>

        <select name="status"
                class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#5b21b6] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option value="">Semua Status</option>
            <option value="verified"   <?php echo e(request('status') === 'verified'   ? 'selected' : ''); ?>>Terverifikasi</option>
            <option value="unverified" <?php echo e(request('status') === 'unverified' ? 'selected' : ''); ?>>Belum Verifikasi</option>
            <option value="blocked"    <?php echo e(request('status') === 'blocked'    ? 'selected' : ''); ?>>Diblokir</option>
        </select>

        <button type="submit"
                class="px-4 py-2 bg-[#8b5cf6] text-white text-sm font-semibold rounded-xl hover:bg-[#7c3aed] transition-colors">
            Cari
        </button>
        <?php if(request()->hasAny(['search','status'])): ?>
            <a href="<?php echo e(route('admin.customers.index')); ?>"
               class="px-4 py-2 bg-[#f5f0ff] text-[#8b7aa0] text-sm font-semibold rounded-xl hover:bg-[#ede9fe] transition-colors">
                Reset
            </a>
        <?php endif; ?>
    </form>

    <div id="customers-results">
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide w-8">#</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Kontak</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Bergabung</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 text-[#b3a7c2] text-xs"><?php echo e($customers->firstItem() + $i); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0 shadow-sm">
                                    <span class="text-[11px] font-bold text-white">
                                        <?php echo e(strtoupper(substr($customer->nama ?? $customer->username, 0, 2))); ?>

                                    </span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 leading-tight"><?php echo e($customer->nama ?? '—'); ?></p>
                                    <p class="text-[10px] text-[#b3a7c2]"><?php echo e($customer->username ? '@'.$customer->username : ''); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 pr-4">
                            <p class="text-xs text-gray-600"><?php echo e($customer->email); ?></p>
                            <p class="text-[10px] text-[#b3a7c2] mt-0.5"><?php echo e($customer->no_hp ?? '—'); ?></p>
                        </td>
                        <td class="py-3 pr-4 text-xs text-[#a18bb5]">
                            <?php echo e($customer->created_at->format('d M Y')); ?>

                        </td>
                        <td class="py-3 pr-4">
                            <?php
                                $acctStatus = $customer->is_blocked ? 'blocked' : ($customer->is_verified ? 'verified' : 'unverified');
                            ?>
                            <form method="POST" action="<?php echo e(route('admin.customers.status', $customer)); ?>" class="flex items-center gap-1.5" data-ajax>
                                <?php echo csrf_field(); ?>
                                <select name="account_status"
                                        onchange="this.form.requestSubmit()"
                                        class="text-[11px] font-bold rounded-lg px-2 py-1 border focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 cursor-pointer transition-colors
                                            <?php echo e($acctStatus === 'verified'   ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ''); ?>

                                            <?php echo e($acctStatus === 'unverified' ? 'bg-amber-50 text-amber-700 border-amber-200' : ''); ?>

                                            <?php echo e($acctStatus === 'blocked'    ? 'bg-red-50 text-red-600 border-red-200' : ''); ?>">
                                    <option value="verified"   <?php echo e($acctStatus === 'verified'   ? 'selected' : ''); ?>>✓ Terverifikasi</option>
                                    <option value="unverified" <?php echo e($acctStatus === 'unverified' ? 'selected' : ''); ?>>⏳ Pending</option>
                                    <option value="blocked"    <?php echo e($acctStatus === 'blocked'    ? 'selected' : ''); ?>>🚫 Diblokir</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-3">
                            <div class="flex items-center gap-1.5">
                                
                                <a href="<?php echo e(route('admin.customers.show', $customer)); ?>"
                                   class="w-7 h-7 rounded-lg bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#8b5cf6] transition-colors"
                                   title="Detail">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </a>
                                
                                <a href="<?php echo e(route('admin.customers.edit', $customer)); ?>"
                                   class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors"
                                   title="Edit">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                    </svg>
                                </a>
                                
                                <form method="POST" action="<?php echo e(route('admin.customers.destroy', $customer)); ?>"
                                      data-ajax
                                      data-confirm="Hapus pelanggan '<?php echo e($customer->nama); ?>'?"
                                      data-ajax-remove="tr">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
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
                        <td colspan="6" class="py-12 text-center text-[#b3a7c2] text-sm">
                            <svg class="h-10 w-10 mx-auto mb-3 text-[#e9d5ff]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            Belum ada pelanggan.
                            <a href="<?php echo e(route('admin.customers.create')); ?>" class="text-[#8b5cf6] font-semibold hover:underline ml-1">Tambah sekarang →</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($customers->hasPages()): ?>
        <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">
                Menampilkan <?php echo e($customers->firstItem()); ?>–<?php echo e($customers->lastItem()); ?> dari <?php echo e($customers->total()); ?> pelanggan
            </p>
            <div class="flex items-center gap-1">
                <?php if($customers->onFirstPage()): ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">‹</span>
                <?php else: ?>
                    <a href="<?php echo e($customers->previousPageUrl()); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">‹</a>
                <?php endif; ?>
                <?php $__currentLoopData = $customers->getUrlRange(1, $customers->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $customers->currentPage()): ?>
                        <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#8b5cf6] text-white flex items-center justify-center"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($customers->hasMorePages()): ?>
                    <a href="<?php echo e($customers->nextPageUrl()); ?>" class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] flex items-center justify-center transition-colors">›</a>
                <?php else: ?>
                    <span class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#d4c5f0] flex items-center justify-center cursor-not-allowed">›</span>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="mt-5 pt-4 border-t border-[#f5f0ff]">
            <p class="text-xs text-[#b3a7c2]">Total <?php echo e($customers->total()); ?> pelanggan</p>
        </div>
    <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\customers\index.blade.php ENDPATH**/ ?>