<?php $__env->startSection('title', 'Detail Pelanggan'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $acctStatus = $customer->is_blocked ? 'blocked' : ($customer->is_verified ? 'verified' : 'unverified');
    $statusCfg  = match($acctStatus) {
        'verified'   => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Terverifikasi'],
        'blocked'    => ['bg' => 'bg-red-100',     'text' => 'text-red-600',     'label' => 'Diblokir'],
        default      => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => 'Belum Verifikasi'],
    };
?>


<?php if(session('success')): ?>
    <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>


<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.customers.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div class="flex-1">
        <h1 class="text-lg font-bold text-gray-800">Detail Pelanggan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($customer->nama); ?></p>
    </div>
    <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($statusCfg['bg']); ?> <?php echo e($statusCfg['text']); ?>">
            <?php echo e($statusCfg['label']); ?>

        </span>
        <a href="<?php echo e(route('admin.customers.edit', $customer)); ?>"
           class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors">
            <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
            </svg>
            Edit
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-5">

    
    <div class="flex flex-col gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shadow-md shrink-0">
                    <span class="text-xl font-bold text-white">
                        <?php echo e(strtoupper(substr($customer->nama ?? $customer->username, 0, 2))); ?>

                    </span>
                </div>
                <div>
                    <p class="text-base font-bold text-gray-800"><?php echo e($customer->nama ?? '—'); ?></p>
                    <p class="text-sm text-[#a18bb5]">{{ $customer->username }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                    $fields = [
                        ['label' => 'Email',           'value' => $customer->email],
                        ['label' => 'No. HP',          'value' => $customer->no_hp ?? '—'],
                        ['label' => 'Bergabung',       'value' => $customer->created_at->format('d M Y, H:i')],
                        ['label' => 'Terakhir Update', 'value' => $customer->updated_at->format('d M Y, H:i')],
                    ];
                ?>
                <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-[#faf5ff] rounded-xl px-4 py-3">
                        <p class="text-[10px] font-semibold text-[#b3a7c2] uppercase tracking-wide mb-0.5"><?php echo e($field['label']); ?></p>
                        <p class="text-sm font-medium text-gray-700"><?php echo e($field['value']); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Alamat Tersimpan</h2>
            <?php $__empty_1 = true; $__currentLoopData = $customer->addresses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-3 p-3 bg-[#faf5ff] rounded-xl mb-2 last:mb-0">
                    <svg class="h-4 w-4 text-[#8b5cf6] mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    <p class="text-xs text-gray-600 leading-relaxed"><?php echo e($addr->alamat ?? json_encode($addr)); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-[#b3a7c2]">Belum ada alamat tersimpan.</p>
            <?php endif; ?>
        </div>

    </div>

    
    <div class="flex flex-col gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Statistik</h2>
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between p-3 bg-[#faf5ff] rounded-xl">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-[#ede9fe] flex items-center justify-center">
                            <svg class="h-3.5 w-3.5 text-[#7c3aed]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-600 font-medium">Total Pesanan</span>
                    </div>
                    <span class="text-sm font-bold text-[#7c3aed]"><?php echo e($totalOrders); ?></span>
                </div>
                <div class="flex items-center justify-between p-3 bg-[#faf5ff] rounded-xl">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-[#fef3c7] flex items-center justify-center">
                            <svg class="h-3.5 w-3.5 text-[#d97706]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-600 font-medium">Total Belanja</span>
                    </div>
                    <span class="text-sm font-bold text-[#d97706]">
                        Rp <?php echo e(number_format($totalSpending, 0, ',', '.')); ?>

                    </span>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Pesanan Terbaru</h2>
            <?php $__empty_1 = true; $__currentLoopData = $customer->orders->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-2 border-b border-[#faf5ff] last:border-0">
                    <div>
                        <p class="text-xs font-semibold text-[#7c3aed]">#<?php echo e($order->id); ?></p>
                        <p class="text-[10px] text-[#b3a7c2]"><?php echo e($order->created_at->format('d M Y')); ?></p>
                    </div>
                    <span class="text-xs font-bold text-gray-700">
                        Rp <?php echo e(number_format($order->total ?? 0, 0, ',', '.')); ?>

                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-[#b3a7c2]">Belum ada pesanan.</p>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-3">Update Status Akun</h2>
            <form method="POST" action="<?php echo e(route('admin.customers.status', $customer)); ?>" data-ajax>
                <?php echo csrf_field(); ?>
                <select name="account_status"
                        class="w-full px-3 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                               text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50
                               focus:border-[#c4b5fd] transition-all mb-3">
                    <option value="verified"   <?php echo e($acctStatus === 'verified'   ? 'selected' : ''); ?>>✓ Terverifikasi</option>
                    <option value="unverified" <?php echo e($acctStatus === 'unverified' ? 'selected' : ''); ?>>⏳ Belum Verifikasi</option>
                    <option value="blocked"    <?php echo e($acctStatus === 'blocked'    ? 'selected' : ''); ?>>🚫 Diblokir</option>
                </select>
                <button type="submit"
                        class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Status
                </button>
            </form>
        </div>

        
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
            <h2 class="text-sm font-bold text-red-500 mb-3">Zona Berbahaya</h2>
            <form method="POST" action="<?php echo e(route('admin.customers.destroy', $customer)); ?>"
                  data-ajax
                  data-confirm="Hapus akun pelanggan '<?php echo e($customer->nama); ?>'? Tindakan ini tidak bisa dibatalkan."
                  data-ajax-success="redirect">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit"
                        class="w-full bg-red-50 hover:bg-red-100 text-red-500 text-sm font-semibold py-2.5 rounded-xl transition-colors border border-red-200">
                    Hapus Akun Pelanggan
                </button>
            </form>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\customers\show.blade.php ENDPATH**/ ?>