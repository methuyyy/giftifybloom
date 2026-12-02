
<?php $__env->startSection('title', 'Detail User — ' . $user->nama); ?>

<?php $__env->startSection('content'); ?>

<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('super_admin.users.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div class="flex-1">
        <h1 class="text-lg font-bold text-gray-800">Detail User / Pelanggan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($user->nama); ?> &bull; <?php echo e($user->username); ?></p>
    </div>
    <a href="<?php echo e(route('super_admin.users.edit', $user)); ?>"
       class="inline-flex items-center gap-2 bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors shadow-xs">
        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
        </svg>
        Edit User
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5">

    
    <div class="flex flex-col gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#93c5fd] to-[#3b82f6] flex items-center justify-center text-white text-xl font-bold shadow-sm shrink-0">
                    <?php echo e(strtoupper(substr($user->nama ?? $user->username, 0, 2))); ?>

                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-lg font-bold text-gray-800"><?php echo e($user->nama ?? '—'); ?></p>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#ede9fe] text-[#5b21b6]">
                            <?php echo e(ucfirst($user->role)); ?>

                        </span>
                    </div>
                    <p class="text-sm text-[#a18bb5]"><?php echo e($user->username); ?></p>
                    <div class="mt-1">
                        <?php if($user->is_verified): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                Terverifikasi
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Belum Verifikasi</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                    $fields = [
                        ['label' => 'Email',       'value' => $user->email],
                        ['label' => 'No. HP',      'value' => $user->no_hp ?? '—'],
                        ['label' => 'Bergabung',   'value' => $user->created_at ? $user->created_at->format('d M Y, H:i') : '—'],
                        ['label' => 'Terakhir Update', 'value' => $user->updated_at ? $user->updated_at->format('d M Y, H:i') : '—'],
                    ];
                ?>
                <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-[#faf5ff] rounded-xl p-3 border border-[#ede9fe]">
                        <p class="text-[11px] text-[#a18bb5] font-semibold"><?php echo e($f['label']); ?></p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5 break-all"><?php echo e($f['value']); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <h2 class="text-sm font-bold text-gray-800 mb-4 flex items-center justify-between">
                <span>Riwayat Pesanan Pelanggan</span>
                <span class="text-xs text-[#a18bb5] font-normal">Total <?php echo e($totalOrders); ?> pesanan</span>
            </h2>

            <?php if($user->orders->isEmpty()): ?>
                <div class="py-8 text-center text-xs text-[#a18bb5]">
                    Pelanggan ini belum pernah melakukan pemesanan.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#f5f0ff]">
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Invoice</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Tanggal</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Total</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Status Bayar</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Status Order</th>
                                <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#faf5ff]">
                            <?php $__currentLoopData = $user->orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-[#faf8ff]">
                                    <td class="py-3 pr-4 font-semibold text-gray-800"><?php echo e($order->kode_order); ?></td>
                                    <td class="py-3 pr-4 text-xs text-gray-500"><?php echo e($order->created_at ? $order->created_at->format('d M Y') : '—'); ?></td>
                                    <td class="py-3 pr-4 font-bold text-[#5b21b6]">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold
                                            <?php echo e($order->status_pembayaran === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'); ?>">
                                            <?php echo e(ucfirst($order->status_pembayaran ?? 'pending')); ?>

                                        </span>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-purple-100 text-purple-700">
                                            <?php echo e(ucfirst($order->status ?? 'pending')); ?>

                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <a href="<?php echo e(route('super_admin.orders.show', $order)); ?>"
                                           class="text-xs font-bold text-[#7c3aed] hover:underline">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <h2 class="text-sm font-bold text-gray-800 mb-3">Daftar Alamat Tersimpan</h2>
            <?php if($user->addresses->isEmpty()): ?>
                <p class="text-xs text-[#a18bb5]">Belum ada alamat tersimpan untuk user ini.</p>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php $__currentLoopData = $user->addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                            <p class="text-xs font-bold text-gray-800"><?php echo e($addr->label ?? 'Alamat'); ?></p>
                            <p class="text-xs text-gray-600 mt-1"><?php echo e($addr->alamat ?? $addr->alamat_lengkap ?? $addr->address); ?></p>
                            <p class="text-[11px] text-[#a18bb5] mt-1"><?php echo e($addr->kota ?? ''); ?> <?php echo e($addr->provinsi ?? ''); ?> <?php echo e($addr->kode_pos ?? ''); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    
    <div class="flex flex-col gap-4">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <p class="text-xs text-[#a18bb5] font-semibold mb-1">Total Pengeluaran Belanja</p>
            <p class="text-2xl font-extrabold text-[#7c3aed]">
                Rp <?php echo e(number_format($totalSpending, 0, ',', '.')); ?>

            </p>
            <p class="text-xs text-gray-500 mt-1">Akumulasi seluruh pesanan</p>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <p class="text-xs text-[#a18bb5] font-semibold mb-1">Total Transaksi Selesai</p>
            <p class="text-2xl font-extrabold text-gray-800"><?php echo e($totalOrders); ?> Pesanan</p>
        </div>

        
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
            <h3 class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2">Aksi Khusus</h3>
            <p class="text-xs text-[#8b7aa0] mb-4">Menghapus akun akan menghapus data user dari sistem.</p>
            <form method="POST" action="<?php echo e(route('super_admin.users.destroy', $user)); ?>"
                  data-ajax
                  data-confirm="Apakah Anda yakin ingin menghapus akun <?php echo e($user->nama); ?>?"
                  data-ajax-success="redirect">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit"
                        class="w-full py-2 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition-colors">
                    Hapus Akun User Ini
                </button>
            </form>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('SUPER_ADMIN.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\SUPER_ADMIN\users\show.blade.php ENDPATH**/ ?>