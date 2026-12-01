
<?php $__env->startSection('title', 'Dashboard Super Admin'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $hour = (int) date('H');
    $greeting = $hour < 12 ? 'Selamat Pagi' : ($hour < 17 ? 'Selamat Siang' : 'Selamat Malam');
    $greetEmoji = $hour < 12 ? '🌸' : ($hour < 17 ? '☀️' : '🌙');
?>


<div class="relative w-full rounded-3xl overflow-hidden mb-6 bg-gradient-to-r from-[#ede9fe] via-[#f5e8ff] to-[#fce7f3] border border-[#e9d5ff] shadow-sm p-7">
    <div class="relative z-10 max-w-2xl">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/80 border border-amber-300 shadow-xs mb-3">
            <span>👑</span>
            <span class="text-xs font-extrabold text-[#7c3aed] uppercase tracking-wider">Super Administrator Control Center</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#5d3d8a] leading-tight mb-2">
            <?php echo e($greeting); ?>, <?php echo e(auth()->user()->nama ?? 'Super Admin'); ?>! <?php echo e($greetEmoji); ?>

        </h2>
        <p class="text-sm text-[#8b7aa0] mb-5">
            Selamat datang di pusat kendali Giftify Bloom. Anda memiliki wewenang penuh untuk mengelola akun admin, akun pelanggan, dan memantau seluruh transaksi toko.
        </p>

        
        <div class="flex flex-wrap items-center gap-3">
            <a href="<?php echo e(route('super_admin.admins.create')); ?>"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-xs font-bold transition-all shadow-sm">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Admin Baru
            </a>

            <a href="<?php echo e(route('super_admin.users.create')); ?>"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#faf5ff] text-[#7c3aed] border border-[#ddd6fe] text-xs font-bold transition-all shadow-xs">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Tambah User Pelanggan
            </a>

            <a href="<?php echo e(route('super_admin.orders')); ?>"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#faf5ff] hover:bg-[#ede9fe] text-[#5b21b6] text-xs font-bold transition-all">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z"/>
                </svg>
                Kelola Pesanan
            </a>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    
    <a href="<?php echo e(route('super_admin.admins.index')); ?>"
       class="bg-white rounded-2xl border border-[#f0e8ff] hover:border-[#c4b5fd] shadow-sm p-5 transition-all group flex items-start justify-between">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-[#a18bb5] font-semibold mb-1">
                <span>Total Admin</span>
                <span class="text-[10px] bg-purple-100 text-purple-700 px-1.5 py-0.2 rounded font-bold">Akses Staf</span>
            </div>
            <p class="text-2xl font-extrabold text-gray-800"><?php echo e($totalAdmins); ?></p>
            <p class="text-[11px] text-[#7c3aed] mt-1 group-hover:underline flex items-center gap-1">
                Kelola akun admin
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-[#ede9fe] text-[#7c3aed] flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
            </svg>
        </div>
    </a>

    
    <a href="<?php echo e(route('super_admin.users.index')); ?>"
       class="bg-white rounded-2xl border border-[#f0e8ff] hover:border-[#93c5fd] shadow-sm p-5 transition-all group flex items-start justify-between">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-[#a18bb5] font-semibold mb-1">
                <span>Total User / Pelanggan</span>
            </div>
            <p class="text-2xl font-extrabold text-gray-800"><?php echo e($totalCustomers); ?></p>
            <p class="text-[11px] text-emerald-600 mt-1 flex items-center gap-1 font-medium">
                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                <?php echo e($verifiedCustomers); ?> terverifikasi
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-[#dbeafe] text-[#2563eb] flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
            </svg>
        </div>
    </a>

    
    <a href="<?php echo e(route('super_admin.orders')); ?>"
       class="bg-white rounded-2xl border border-[#f0e8ff] hover:border-[#fde68a] shadow-sm p-5 transition-all group flex items-start justify-between">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-[#a18bb5] font-semibold mb-1">
                <span>Total Pesanan</span>
            </div>
            <p class="text-2xl font-extrabold text-gray-800"><?php echo e($totalOrders); ?></p>
            <p class="text-[11px] text-[#d97706] mt-1 group-hover:underline flex items-center gap-1">
                Lihat transaksi pesanan
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-[#fef3c7] text-[#d97706] flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
    </a>

    
    <a href="<?php echo e(route('super_admin.products.index')); ?>"
       class="bg-white rounded-2xl border border-[#f0e8ff] hover:border-[#a7f3d0] shadow-sm p-5 transition-all group flex items-start justify-between">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-[#a18bb5] font-semibold mb-1">
                <span>Total Produk</span>
            </div>
            <p class="text-2xl font-extrabold text-gray-800"><?php echo e($totalProducts); ?></p>
            <p class="text-[11px] text-emerald-600 mt-1 group-hover:underline flex items-center gap-1">
                Katalog bunga & hadiah
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-[#dcfce7] text-[#16a34a] flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
    </a>

</div>


<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-[#ede9fe] text-[#7c3aed] flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Akun Admin Aktif</h3>
                    <p class="text-[11px] text-[#a18bb5]">Staf pengelola operasional Giftify Bloom</p>
                </div>
            </div>
            <a href="<?php echo e(route('super_admin.admins.index')); ?>"
               class="text-xs font-semibold text-[#7c3aed] hover:underline">
                Lihat Semua (<?php echo e($totalAdmins); ?>) &rarr;
            </a>
        </div>

        <div class="divide-y divide-[#faf5ff] flex-1">
            <?php $__empty_1 = true; $__currentLoopData = $latestAdmins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#8b5cf6] flex items-center justify-center text-white text-xs font-bold shrink-0">
                            <?php echo e(strtoupper(substr($adm->nama, 0, 2))); ?>

                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate"><?php echo e($adm->nama); ?></p>
                            <p class="text-[11px] text-[#a18bb5] truncate"><?php echo e($adm->email); ?> &bull; {{ $adm->username }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                            Aktif
                        </span>
                        <a href="<?php echo e(route('super_admin.admins.edit', $adm)); ?>"
                           class="p-1.5 rounded-lg text-[#8b7aa0] hover:bg-[#ede9fe] hover:text-[#7c3aed] transition-colors"
                           title="Edit Admin">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-6 text-center text-xs text-[#a18bb5]">
                    Belum ada admin tambahan.
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 pt-3 border-t border-[#f5f0ff]">
            <a href="<?php echo e(route('super_admin.admins.create')); ?>"
               class="w-full py-2 bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] rounded-xl text-xs font-bold transition-colors flex items-center justify-center gap-1.5">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Akun Admin Baru
            </a>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-[#dbeafe] text-[#2563eb] flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Pelanggan Terdaftar Terbaru</h3>
                    <p class="text-[11px] text-[#a18bb5]">Data user dari frontend & registrasi</p>
                </div>
            </div>
            <a href="<?php echo e(route('super_admin.users.index')); ?>"
               class="text-xs font-semibold text-[#2563eb] hover:underline">
                Lihat Semua (<?php echo e($totalCustomers); ?>) &rarr;
            </a>
        </div>

        <div class="divide-y divide-[#faf5ff] flex-1">
            <?php $__empty_1 = true; $__currentLoopData = $latestCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#93c5fd] to-[#3b82f6] flex items-center justify-center text-white text-xs font-bold shrink-0">
                            <?php echo e(strtoupper(substr($cust->nama ?? $cust->username, 0, 2))); ?>

                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate"><?php echo e($cust->nama); ?></p>
                            <p class="text-[11px] text-[#a18bb5] truncate"><?php echo e($cust->email); ?> &bull; {{ $cust->username }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <?php if($cust->is_verified): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                Terverifikasi
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">
                                Belum Verif
                            </span>
                        <?php endif; ?>
                        <a href="<?php echo e(route('super_admin.users.show', $cust)); ?>"
                           class="p-1.5 rounded-lg text-[#8b7aa0] hover:bg-[#dbeafe] hover:text-[#2563eb] transition-colors"
                           title="Lihat Profil">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-6 text-center text-xs text-[#a18bb5]">
                    Belum ada pelanggan terdaftar.
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 pt-3 border-t border-[#f5f0ff]">
            <a href="<?php echo e(route('super_admin.users.create')); ?>"
               class="w-full py-2 bg-[#f0f9ff] hover:bg-[#e0f2fe] text-[#0284c7] rounded-xl text-xs font-bold transition-colors flex items-center justify-center gap-1.5">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Akun User Baru
            </a>
        </div>
    </div>

</div>


<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-sm font-bold text-gray-800">Transaksi Pesanan Terbaru</h3>
            <p class="text-[11px] text-[#a18bb5]">Daftar pesanan pelanggan terakhir yang masuk ke toko</p>
        </div>
        <a href="<?php echo e(route('super_admin.orders')); ?>"
           class="text-xs font-semibold text-[#7c3aed] hover:underline">
            Semua Pesanan &rarr;
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Invoice</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Total</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Status Pembayaran</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Status Pesanan</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 font-semibold text-gray-800"><?php echo e($ro->kode_order); ?></td>
                        <td class="py-3 pr-4">
                            <span class="font-medium text-gray-700"><?php echo e($ro->user->nama ?? 'Tamu'); ?></span>
                        </td>
                        <td class="py-3 pr-4 font-bold text-[#5b21b6]">
                            Rp <?php echo e(number_format($ro->total, 0, ',', '.')); ?>

                        </td>
                        <td class="py-3 pr-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold
                                <?php echo e($ro->status_pembayaran === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'); ?>">
                                <?php echo e(ucfirst($ro->status_pembayaran)); ?>

                            </span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-purple-100 text-purple-700">
                                <?php echo e(ucfirst($ro->status)); ?>

                            </span>
                        </td>
                        <td class="py-3">
                            <a href="<?php echo e(route('super_admin.orders.show', $ro)); ?>"
                               class="text-xs font-bold text-[#7c3aed] hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="py-6 text-center text-xs text-[#a18bb5]">
                            Belum ada pesanan terbaru di sistem.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('SUPER_ADMIN.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/SUPER_ADMIN/dashboard.blade.php ENDPATH**/ ?>