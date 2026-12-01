
<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $hour = (int) date('H');
    $greeting   = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
    $greetEmoji = $hour < 12 ? '🌸' : ($hour < 17 ? '☀️' : '🌙');

    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');

    // Peta warna badge per status pesanan
    $statusBadge = [
        'pending'    => ['Menunggu',   'bg-amber-100 text-amber-700'],
        'processing' => ['Diproses',    'bg-blue-100 text-blue-700'],
        'shipping'   => ['Dikirim',     'bg-pink-100 text-pink-700'],
        'completed'  => ['Selesai',     'bg-emerald-100 text-emerald-700'],
        'cancelled'  => ['Dibatalkan', 'bg-red-100 text-red-600'],
    ];

    // 4 kartu statistik inti (data nyata)
    $statCards = [
        [
            'label' => 'Total Pesanan', 'value' => $totalOrders, 'sub' => 'total tercatat',
            'icon_bg' => 'bg-[#ede9fe]', 'icon_color' => 'text-[#7c3aed]',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
        ],
        [
            'label' => 'Total Pendapatan', 'value' => $rupiah($totalRevenue), 'sub' => 'pembayaran sukses',
            'icon_bg' => 'bg-[#fef3c7]', 'icon_color' => 'text-[#d97706]',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        ],
        [
            'label' => 'Total Produk', 'value' => $totalProducts, 'sub' => 'terdaftar di katalog',
            'icon_bg' => 'bg-[#dbeafe]', 'icon_color' => 'text-[#2563eb]',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
        ],
        [
            'label' => 'Total Pelanggan', 'value' => $totalCustomers, 'sub' => 'akun pelanggan',
            'icon_bg' => 'bg-[#dcfce7]', 'icon_color' => 'text-[#16a34a]',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
        ],
    ];

    // Titik grafik penjualan tahun ini (12 bulan)
    $maxMonthly = max($monthly) ?: 1;
    $chartPoints = [];
    foreach ($monthly as $i => $val) {
        $x = round(($i - 1) * (540 / 11), 1);
        $y = 120 - round(($val / $maxMonthly) * 96, 1);
        $chartPoints[] = $x . ',' . $y;
    }
    $linePoints = implode(' ', $chartPoints);
    $areaPoints = implode(' ', $chartPoints) . ' 540,120 0,120';

    // Persentase produk terlaris relatif terhadap terlaris pertama
    $maxSold = $bestSelling->first()?->sold ?: 1;

    // Palet warna avatar pelanggan terbaik (rotasi)
    $avatarPalette = [
        'from-pink-400 to-rose-400',
        'from-blue-400 to-cyan-400',
        'from-amber-400 to-orange-400',
        'from-emerald-400 to-teal-400',
        'from-violet-400 to-fuchsia-400',
    ];
?>


<div class="relative w-full rounded-3xl overflow-hidden mb-6" style="min-height:165px;">
    <img src="<?php echo e(asset('images/admin/dashboard/hero.png')); ?>"
         alt="Hero Banner"
         class="absolute inset-0 w-full h-full object-cover object-center"/>
    <div class="relative z-10 px-7 pt-7 pb-6" style="max-width:55%;">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#5d3d8a] leading-tight mb-1 drop-shadow-sm">
            <?php echo e($greeting); ?>, Admin! <?php echo e($greetEmoji); ?>

        </h2>
        <p class="text-sm text-[#6b5a8e] font-medium mb-0.5">Semoga hari ini penuh dengan hal-hal baik.</p>
        <p class="text-xs text-[#8b7aa0]">Berikut ringkasan aktivitas nyata di Giftify Bloom.</p>
        <p class="mt-3 text-[#7c5cbf] font-semibold italic"
           style="font-family:'Brush Script MT',cursive;font-size:17px;">
            Keep Spreading Love 🌸
        </p>
    </div>
</div>


<div class="grid grid-cols-1 xl:grid-cols-[1fr_260px] gap-5 mb-5">

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <?php $__currentLoopData = $statCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex flex-col">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 rounded-xl <?php echo e($s['icon_bg']); ?> flex items-center justify-center shrink-0">
                        <svg class="h-4.5 w-4.5 <?php echo e($s['icon_color']); ?>" xmlns="http://www.w3.org/2000/svg"
                             fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <?php echo $s['icon']; ?>

                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-[11px] text-[#a18bb5] font-medium leading-tight mb-1"><?php echo e($s['label']); ?></p>
                    <p class="text-lg font-extrabold text-gray-800 leading-tight mb-1.5"><?php echo e($s['value']); ?></p>
                    <p class="text-[10px] text-[#b3a7c2]"><?php echo e($s['sub']); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-gray-800">Status Pesanan</h3>
            <span class="text-[10px] text-[#b3a7c2] bg-[#f5f0ff] px-2 py-0.5 rounded-full">Semua</span>
        </div>

        
        <div class="flex justify-center my-3">
            <div class="relative w-28 h-28">
                <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                    <?php $r = 15.9; $circum = 2 * M_PI * $r; $off = 0; ?>
                    <?php $__currentLoopData = $orderStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $os): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pct = $totalStatusOrders > 0 ? ($os['count'] / $totalStatusOrders) * 100 : 0;
                            $dash = ($pct / 100) * $circum;
                            $gap = $circum - $dash;
                        ?>
                        <circle cx="18" cy="18" r="<?php echo e($r); ?>" fill="none"
                                stroke="<?php echo e($os['color']); ?>" stroke-width="3.8"
                                stroke-dasharray="<?php echo e(number_format($dash, 2)); ?> <?php echo e(number_format($gap, 2)); ?>"
                                stroke-dashoffset="<?php echo e(number_format(-$off, 2)); ?>"
                                stroke-linecap="round"/>
                        <?php $off += $dash; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <circle cx="18" cy="18" r="10.5" fill="white"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <p class="text-[9px] text-[#b3a7c2]">Total Order</p>
                    <p class="text-base font-extrabold text-gray-800"><?php echo e($totalStatusOrders); ?></p>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 mt-auto">
            <?php $__currentLoopData = $orderStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $os): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full shrink-0" style="background:<?php echo e($os['color']); ?>;"></span>
                    <span class="text-[10px] text-[#8b7aa0]"><?php echo e($os['label']); ?> <?php echo e($os['count']); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

</div>


<?php if($lowStockProducts->isNotEmpty() || $outOfStockCount > 0): ?>
<div class="mb-5 bg-red-50 border border-red-200 rounded-2xl p-4">
    <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0 mt-0.5">
            <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2 mb-2">
                <h3 class="text-sm font-bold text-red-700">
                    ⚠️ Peringatan Stok
                    <?php if($outOfStockCount > 0): ?>
                        — <?php echo e($outOfStockCount); ?> produk habis
                    <?php endif; ?>
                </h3>
                <a href="<?php echo e(route('admin.products.index')); ?>"
                   class="text-xs text-red-600 hover:text-red-800 font-semibold underline whitespace-nowrap">
                    Kelola Produk →
                </a>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.products.edit', $lp)); ?>"
                       class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold
                              <?php echo e($lp->stok <= 2 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'); ?>

                              hover:opacity-80 transition-opacity">
                        <span class="font-bold"><?php echo e($lp->stok); ?></span>
                        <?php echo e(Str::limit($lp->nama, 25)); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($outOfStockCount > 0): ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-200 text-red-800">
                        🚫 <?php echo e($outOfStockCount); ?> stok habis
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<div class="grid grid-cols-1 xl:grid-cols-[1fr_240px_260px] gap-5 mb-5">

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center justify-between mb-1">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                </svg>
                <h3 class="text-sm font-bold text-gray-800">Sales Overview</h3>
            </div>
            <span class="text-[11px] text-[#8b5cf6] bg-[#f5f3ff] px-2.5 py-1 rounded-full font-medium">
                Tahun <?php echo e(now()->year); ?>

            </span>
        </div>
        <p class="text-[11px] text-[#b3a7c2] mb-3"><?php echo e($rupiah(array_sum($monthly))); ?> setahun</p>

        <div class="relative" style="height:155px;">
            <svg class="w-full h-full" viewBox="0 0 540 120" preserveAspectRatio="none">
                
                <?php $__currentLoopData = [0, 30, 60, 90, 120]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <line x1="0" y1="<?php echo e($y); ?>" x2="540" y2="<?php echo e($y); ?>" stroke="#f0e8ff" stroke-width="1"/>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                <defs>
                    <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#c4b5fd" stop-opacity="0.28"/>
                        <stop offset="100%" stop-color="#c4b5fd" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <polygon points="<?php echo e($areaPoints); ?>" fill="url(#areaGrad)"/>
                <polyline points="<?php echo e($linePoints); ?>" fill="none" stroke="#8b5cf6" stroke-width="2.2"
                          stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            
            <div class="absolute bottom-0 left-0 right-0 flex justify-between text-[9px] text-[#b3a7c2]">
                <?php $__currentLoopData = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span><?php echo e($m); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-1.5">
                <div class="w-6 h-6 rounded-lg bg-[#fef3c7] flex items-center justify-center shrink-0">
                    <svg class="h-3.5 w-3.5 text-[#d97706]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 003-3h-15a3 3 0 003 3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75A1.125 1.125 0 007.5 15.375V18.75m9 0h1.875A2.625 2.625 0 0021 16.125V9.75a2.625 2.625 0 00-2.625-2.625H5.625A2.625 2.625 0 003 9.75v6.375a2.625 2.625 0 002.625 2.625H7.5"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-gray-800">Produk Terlaris</h3>
            </div>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="text-[10px] text-[#8b5cf6] hover:underline shrink-0">
                Lihat Semua ›
            </a>
        </div>
        <div class="flex flex-col gap-3.5">
            <?php $__empty_1 = true; $__currentLoopData = $bestSelling; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $thumb = $bs->product?->images?->first();
                    $pct = $maxSold > 0 ? (int) round(($bs->sold / $maxSold) * 100) : 0;
                ?>
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl overflow-hidden bg-[#f5f0ff] shrink-0 flex items-center justify-center">
                        <?php if($thumb): ?>
                            <img src="<?php echo e(Storage::url($thumb->url)); ?>" alt="<?php echo e($bs->nama_produk); ?>"
                                 class="w-full h-full object-contain"/>
                        <?php else: ?>
                            <span class="text-xs">🌸</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-semibold text-gray-700 truncate"><?php echo e($bs->nama_produk ?: '(produk dihapus)'); ?></p>
                        <div class="flex items-center gap-1.5 mt-1">
                            <div class="flex-1 h-1.5 rounded-full bg-[#f0e8ff] overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#a78bfa] to-[#8b5cf6]"
                                     style="width:<?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                        <p class="text-[9px] text-[#b3a7c2] mt-0.5"><?php echo e((int) $bs->sold); ?> terjual</p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-[11px] text-[#b3a7c2] text-center py-6">Belum ada penjualan tercatat.</p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="flex flex-col gap-4">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 shrink-0">
            <h3 class="text-sm font-bold text-gray-800 mb-3">Akses Cepat</h3>
            <div class="grid grid-cols-2 gap-2.5">
                <a href="<?php echo e(route('admin.products.index')); ?>"
                   class="flex items-center gap-2 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] p-3 transition-colors">
                    <span class="text-lg">📦</span>
                    <span class="text-[11px] font-semibold text-[#5b21b6]">Produk</span>
                </a>
                <a href="<?php echo e(route('admin.orders')); ?>"
                   class="flex items-center gap-2 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] p-3 transition-colors">
                    <span class="text-lg">🧾</span>
                    <span class="text-[11px] font-semibold text-[#5b21b6]">Pesanan</span>
                </a>
                <a href="<?php echo e(route('admin.customers.index')); ?>"
                   class="flex items-center gap-2 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] p-3 transition-colors">
                    <span class="text-lg">👥</span>
                    <span class="text-[11px] font-semibold text-[#5b21b6]">Pelanggan</span>
                </a>
                <a href="<?php echo e(route('admin.settings')); ?>"
                   class="flex items-center gap-2 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] p-3 transition-colors">
                    <span class="text-lg">⚙️</span>
                    <span class="text-[11px] font-semibold text-[#5b21b6]">Pengaturan</span>
                </a>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex-1">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-1.5">
                    <div class="w-6 h-6 rounded-lg bg-[#ede9fe] flex items-center justify-center shrink-0">
                        <svg class="h-3.5 w-3.5 text-[#7c3aed]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Pelanggan Terbaik</h3>
                </div>
                <a href="<?php echo e(route('admin.customers.index')); ?>" class="text-[10px] text-[#8b5cf6] hover:underline">
                    Lihat Semua ›
                </a>
            </div>
            <div class="flex flex-col gap-2.5">
                <?php $__empty_1 = true; $__currentLoopData = $topCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $tc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $nama = $tc->user?->nama ?? $tc->user?->username ?? 'Pelanggan';
                        $initials = strtoupper(mb_substr(preg_replace('/\s+/', '', $nama), 0, 2));
                    ?>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br <?php echo e($avatarPalette[$i % count($avatarPalette)]); ?>

                                    flex items-center justify-center shrink-0 shadow-sm">
                            <span class="text-[10px] font-bold text-white"><?php echo e($initials); ?></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[11px] font-semibold text-gray-700 truncate"><?php echo e($nama); ?></p>
                            <p class="text-[9px] text-[#b3a7c2]"><?php echo e($tc->orders); ?> pesanan</p>
                        </div>
                        <p class="text-[10px] font-bold text-[#5b21b6] shrink-0"><?php echo e($rupiah($tc->spent)); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-[11px] text-[#b3a7c2] text-center py-6">Belum ada pelanggan tercatat.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>


<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <svg class="h-4 w-4 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none"
                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h3 class="text-sm font-bold text-gray-800">Pesanan Terbaru</h3>
        </div>
        <a href="<?php echo e(route('admin.orders')); ?>" class="text-[11px] text-[#8b5cf6] hover:underline">
            Lihat Semua ›
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <?php $__currentLoopData = ['No. Pesanan','Pelanggan','Produk','Total','Status','Tanggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="text-left pb-2.5 pr-4 font-semibold text-[#b3a7c2] uppercase tracking-wide text-[10px] last:pr-0">
                            <?php echo e($h); ?>

                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $badge = $statusBadge[$o->status] ?? [ucfirst($o->status), 'bg-gray-100 text-gray-600'];
                    ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-2.5 pr-4 font-bold text-[#7c3aed]"><?php echo e($o->kode_order ?: '#' . $o->id); ?></td>
                        <td class="py-2.5 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa]
                                            flex items-center justify-center shrink-0">
                                    <span class="text-[8px] font-bold text-white">
                                        <?php echo e(strtoupper(mb_substr($o->user?->nama ?? $o->user?->username ?? 'G', 0, 1))); ?>

                                    </span>
                                </div>
                                <span class="text-gray-700 font-medium"><?php echo e($o->user?->nama ?? ($o->user?->username ?? 'Guest')); ?></span>
                            </div>
                        </td>
                        <td class="py-2.5 pr-4 text-gray-500"><?php echo e($o->items->first()?->nama_produk ?? '-'); ?></td>
                        <td class="py-2.5 pr-4 font-semibold text-gray-800"><?php echo e($rupiah($o->total)); ?></td>
                        <td class="py-2.5 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo e($badge[1]); ?>">
                                <?php echo e($badge[0]); ?>

                            </span>
                        </td>
                        <td class="py-2.5 text-[#b3a7c2]"><?php echo e(optional($o->created_at)->format('d M Y H:i')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#b3a7c2]">Belum ada pesanan tercatat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>