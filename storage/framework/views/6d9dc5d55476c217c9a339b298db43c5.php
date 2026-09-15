<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $hour = (int) date('H');
    $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
    $greetEmoji = $hour < 12 ? '🌸' : ($hour < 17 ? '☀️' : '🌙');

    $stats = [
        ['label' => 'Total Pesanan',    'value' => '1.248', 'trend' => '+12,5%', 'sub' => 'dari bulan lalu', 'color' => 'from-white to-white', 'icon_bg' => 'bg-[#ede9fe]', 'icon_color' => 'text-[#7c3aed]', 'trend_color' => 'text-emerald-500',
         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
         'chart' => 'M2,18 C4,15 6,16 8,13 S12,10 14,12 S18,9 22,6'],
        ['label' => 'Total Pendapatan', 'value' => 'Rp 48.750.000', 'trend' => '+8,2%', 'sub' => 'dari bulan lalu', 'color' => 'from-[#fef9ec] to-[#fef9ec]', 'icon_bg' => 'bg-[#fef3c7]', 'icon_color' => 'text-[#d97706]', 'trend_color' => 'text-emerald-500',
         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
         'chart' => 'M2,16 C5,14 7,15 9,11 S13,8 16,10 S19,7 22,5'],
        ['label' => 'Total Produk',     'value' => '86',   'trend' => '+6 new', 'sub' => 'produk ditambahkan', 'color' => 'from-white to-white', 'icon_bg' => 'bg-[#dbeafe]', 'icon_color' => 'text-[#2563eb]', 'trend_color' => 'text-blue-500',
         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
         'chart' => 'M2,14 C5,13 7,14 10,12 S14,11 17,12 S20,10 22,9'],
        ['label' => 'Total Pelanggan',  'value' => '932',  'trend' => '+15,4%', 'sub' => 'dari bulan lalu', 'color' => 'from-white to-white', 'icon_bg' => 'bg-[#dcfce7]', 'icon_color' => 'text-[#16a34a]', 'trend_color' => 'text-emerald-500',
         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
         'chart' => 'M2,16 C4,14 7,15 10,13 S14,11 17,13 S20,11 22,9'],
    ];

    $bestSelling = [
        ['name' => 'Sweet Bloom Bouquet', 'cat' => 'Bouquet',  'orders' => 82, 'pct' => 82, 'img' => 'buket_1.png'],
        ['name' => 'Lavender Love',       'cat' => 'Bouquet',  'orders' => 71, 'pct' => 71, 'img' => 'buket_2.png'],
        ['name' => 'Couple Gift Box',     'cat' => 'Gift',     'orders' => 56, 'pct' => 56, 'img' => 'buket_3.png'],
        ['name' => 'Sunshine Bouquet',    'cat' => 'Bouquet',  'orders' => 43, 'pct' => 43, 'img' => 'buket_5.png'],
    ];

    $recentOrders = [
        ['id' => '#GB1024', 'customer' => 'Aretha Putri',  'product' => 'Sweet Bloom Bouquet', 'total' => 'Rp150.000', 'status' => 'Paid',       'status_color' => 'bg-emerald-100 text-emerald-700', 'date' => '11 Sep 2025 10:24'],
        ['id' => '#GB1023', 'customer' => 'Salsa Amelia',  'product' => 'Gift Box Couple',     'total' => 'Rp230.000', 'status' => 'Processing', 'status_color' => 'bg-amber-100 text-amber-700',   'date' => '11 Sep 2025 09:12'],
        ['id' => '#GB1022', 'customer' => 'Nabila Zahra',  'product' => 'Lavender Love',       'total' => 'Rp180.000', 'status' => 'Shipping',   'status_color' => 'bg-blue-100 text-blue-700',     'date' => '10 Sep 2025 21:30'],
        ['id' => '#GB1021', 'customer' => 'Citra Dewi',    'product' => 'Sunshine Bouquet',    'total' => 'Rp250.000', 'status' => 'Completed',  'status_color' => 'bg-purple-100 text-purple-700', 'date' => '10 Sep 2025 14:32'],
        ['id' => '#GB1020', 'customer' => 'Rani Lestari',  'product' => 'Couple Package',      'total' => 'Rp320.000', 'status' => 'Paid',       'status_color' => 'bg-emerald-100 text-emerald-700','date' => '10 Sep 2025 11:17'],
    ];

    $topCustomers = [
        ['name' => 'Aretha Putri', 'orders' => 13, 'total' => 'Rp 1.200.000', 'initials' => 'AP', 'bg' => 'from-pink-400 to-rose-400'],
        ['name' => 'Salsa Amelia', 'orders' => 8,  'total' => 'Rp 850.000',   'initials' => 'SA', 'bg' => 'from-purple-400 to-violet-400'],
        ['name' => 'Nabila Zahra', 'orders' => 6,  'total' => 'Rp 620.000',   'initials' => 'NZ', 'bg' => 'from-blue-400 to-cyan-400'],
        ['name' => 'Citra Dewi',   'orders' => 5,  'total' => 'Rp 510.000',   'initials' => 'CD', 'bg' => 'from-amber-400 to-orange-400'],
        ['name' => 'Rani Lestari', 'orders' => 4,  'total' => 'Rp 420.000',   'initials' => 'RL', 'bg' => 'from-emerald-400 to-teal-400'],
    ];

    $orderStatus = [
        ['label' => 'Pending',    'count' => 12, 'color' => '#facc15', 'pct' => 15],
        ['label' => 'Dikirimi',   'count' => 18, 'color' => '#60a5fa', 'pct' => 22],
        ['label' => 'Diproses',   'count' => 15, 'color' => '#a78bfa', 'pct' => 18],
        ['label' => 'Selesai',    'count' => 37, 'color' => '#34d399', 'pct' => 45],
    ];
    $totalOrders = array_sum(array_column($orderStatus, 'count'));
?>


<div class="relative w-full rounded-3xl overflow-hidden mb-6"
     style="background: linear-gradient(135deg, #e9e0ff 0%, #d8cfff 40%, #ecdeff 70%, #e8d5ff 100%); min-height: 160px;">

    
    <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 800 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,60 C100,20 200,70 300,50 C400,30 500,65 600,45 C700,25 750,55 800,40 L800,80 L0,80 Z" fill="rgba(180,155,255,0.25)"/>
    </svg>

    
    <div class="absolute top-4 left-8 text-2xl pointer-events-none select-none opacity-80">🌷</div>
    <div class="absolute top-8 left-32 text-lg pointer-events-none select-none opacity-70">🌼</div>
    <div class="absolute bottom-6 left-20 text-xl pointer-events-none select-none opacity-80">🌿</div>
    <div class="absolute top-3 left-[45%] text-lg pointer-events-none select-none opacity-60">🌸</div>
    <div class="absolute bottom-4 left-[38%] text-base pointer-events-none select-none opacity-70">🦋</div>

    
    <div class="absolute top-6 right-[32%] text-base pointer-events-none select-none opacity-80">💜</div>
    <div class="absolute top-12 right-[28%] text-sm pointer-events-none select-none opacity-70">💕</div>
    <div class="absolute top-5 right-[24%] text-base pointer-events-none select-none opacity-80">💜</div>

    
    <div class="absolute bottom-3 right-6 text-xl pointer-events-none select-none opacity-80">🌻</div>
    <div class="absolute top-4 right-8 text-lg pointer-events-none select-none opacity-70">🌺</div>

    
    <div class="relative z-10 px-7 pt-8 pb-6 max-w-[55%]">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#6d2857] leading-tight mb-1">
            <?php echo e($greeting); ?>, Admin! <?php echo e($greetEmoji); ?>

        </h2>
        <p class="text-sm text-[#8b7aa0] font-medium mb-0.5">Semoga hari ini penuh dengan hal-hal baik.</p>
        <p class="text-xs text-[#a18bb5]">Berikut ringkasan aktivitas di Giftify Bloom.</p>

        
        <p class="mt-3 text-xs italic text-[#9d7fc0] font-semibold"
           style="font-family:'Brush Script MT',cursive; font-size:16px;">
            Keep Spreading Love 🌸
        </p>
    </div>

    
    <div class="absolute right-6 bottom-0 pointer-events-none select-none"
         style="width: clamp(130px, 20vw, 210px);">
        <img src="<?php echo e(asset('images/landing/koala.png')); ?>"
             alt="Koala mascot"
             class="w-full h-auto object-contain drop-shadow-lg"
             style="transform: scaleX(-1);"/>
    </div>

    
    <div class="absolute right-[22%] bottom-2 pointer-events-none select-none"
         style="width: clamp(50px, 8vw, 80px); opacity: 0.85;">
        <img src="<?php echo e(asset('images/landing/buket_5.png')); ?>"
             alt="bouquet"
             class="w-full h-auto object-contain drop-shadow-md"/>
    </div>
</div>


<div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-5 mb-5">

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="relative bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 overflow-hidden">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl <?php echo e($s['icon_bg']); ?> flex items-center justify-center shrink-0">
                        <svg class="h-5 w-5 <?php echo e($s['icon_color']); ?>" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <?php echo $s['icon']; ?>

                        </svg>
                    </div>
                </div>
                <p class="text-xs text-[#a18bb5] font-medium mb-1"><?php echo e($s['label']); ?></p>
                <p class="text-xl font-extrabold text-gray-800 leading-tight mb-2"><?php echo e($s['value']); ?></p>
                
                <svg class="w-full h-8" viewBox="0 0 100 30" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <polyline points="<?php echo e($s['chart']); ?>" fill="none" stroke="#c4b5fd" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p class="text-[11px] font-semibold <?php echo e($s['trend_color']); ?> mt-1">
                    ↑ <?php echo e($s['trend']); ?> <span class="text-[#b3a7c2] font-normal"><?php echo e($s['sub']); ?></span>
                </p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-gray-800">Status Pesanan</h3>
            <span class="text-xs text-[#b3a7c2]">Hari Ini</span>
        </div>

        
        <div class="flex justify-center mb-4">
            <div class="relative w-32 h-32">
                <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                    <?php
                        $cx = 18; $cy = 18; $r = 15.9;
                        $circumference = 2 * M_PI * $r;
                        $offset = 0;
                        $colors = ['#facc15','#60a5fa','#a78bfa','#34d399'];
                    ?>
                    <?php $__currentLoopData = $orderStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $os): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $dash = ($os['pct'] / 100) * $circumference;
                            $gap  = $circumference - $dash;
                        ?>
                        <circle cx="<?php echo e($cx); ?>" cy="<?php echo e($cy); ?>" r="<?php echo e($r); ?>"
                                fill="none"
                                stroke="<?php echo e($colors[$i]); ?>"
                                stroke-width="3.5"
                                stroke-dasharray="<?php echo e(number_format($dash, 2)); ?> <?php echo e(number_format($gap, 2)); ?>"
                                stroke-dashoffset="<?php echo e(number_format(-$offset, 2)); ?>"
                                stroke-linecap="round"/>
                        <?php $offset += $dash; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    
                    <circle cx="<?php echo e($cx); ?>" cy="<?php echo e($cy); ?>" r="10" fill="white"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <p class="text-[10px] text-[#b3a7c2]">Total Order</p>
                    <p class="text-lg font-extrabold text-gray-800"><?php echo e($totalOrders); ?></p>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-2 gap-x-3 gap-y-2">
            <?php $__currentLoopData = $orderStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $os): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:<?php echo e($colors[$i]); ?>;"></span>
                    <span class="text-[11px] text-[#8b7aa0]"><?php echo e($os['label']); ?> <?php echo e($os['count']); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

</div>


<div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-5 mb-5">

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center justify-between mb-1">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                </svg>
                <h3 class="text-sm font-bold text-gray-800">Sales Overview</h3>
            </div>
            <span class="text-xs text-[#8b5cf6] bg-[#f5f3ff] px-2.5 py-1 rounded-full font-medium">This Year ▾</span>
        </div>
        <p class="text-xs text-[#b3a7c2] mb-4">Rp 10 jt</p>

        
        <div class="relative w-full" style="height:160px;">
            <svg class="w-full h-full" viewBox="0 0 540 130" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                
                <?php $__currentLoopData = [0, 32, 65, 97, 130]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <line x1="0" y1="<?php echo e($y); ?>" x2="540" y2="<?php echo e($y); ?>" stroke="#f0e8ff" stroke-width="1"/>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <defs>
                    <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#c4b5fd" stop-opacity="0.3"/>
                        <stop offset="100%" stop-color="#c4b5fd" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0,110 C40,105 80,100 120,90 S160,95 200,85 S240,70 280,60 S320,65 360,50 S400,55 440,45 S480,35 540,30 L540,130 L0,130 Z"
                      fill="url(#areaGrad)"/>
                
                <polyline
                    points="0,110 45,105 90,98 135,90 180,94 225,84 270,60 315,65 360,50 405,54 450,44 495,36 540,30"
                    fill="none" stroke="#8b5cf6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                
                <circle cx="270" cy="60" r="5" fill="#6d2857" stroke="white" stroke-width="2"/>
                
                <rect x="240" y="38" width="80" height="18" rx="6" fill="#6d2857"/>
                <text x="280" y="51" text-anchor="middle" fill="white" font-size="8" font-weight="bold">Rp 8.200.000</text>
                <text x="280" y="62" text-anchor="middle" fill="#c4b5fd" font-size="6.5">Agu</text>
            </svg>
            
            <div class="absolute bottom-0 left-0 right-0 flex justify-between px-0 text-[10px] text-[#b3a7c2]">
                <?php $__currentLoopData = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span><?php echo e($m); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="flex flex-col gap-4">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="text-base">🏆</span>
                    <h3 class="text-sm font-bold text-gray-800">Produk Terlaris</h3>
                </div>
                <a href="<?php echo e(route('admin.products')); ?>" class="text-[11px] text-[#8b5cf6] hover:underline">Lihat Semua ›</a>
            </div>
            <div class="flex flex-col gap-3">
                <?php $__currentLoopData = $bestSelling; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl overflow-hidden bg-[#f5f0ff] shrink-0">
                            <img src="<?php echo e(asset('images/landing/'.$bs['img'])); ?>" alt="<?php echo e($bs['name']); ?>" class="w-full h-full object-contain"/>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-gray-700 truncate"><?php echo e($bs['name']); ?></p>
                            <div class="flex items-center gap-2 mt-1">
                                <div class="flex-1 h-1.5 rounded-full bg-[#f0e8ff] overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-[#a78bfa] to-[#8b5cf6]"
                                         style="width:<?php echo e($bs['pct']); ?>%"></div>
                                </div>
                                <span class="text-[10px] text-[#b3a7c2] shrink-0"><?php echo e($bs['orders']); ?> pesanan</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="relative rounded-2xl overflow-hidden p-5"
             style="background: linear-gradient(135deg, #7c3aed 0%, #9f7aea 50%, #c084fc 100%);">
            
            <div class="absolute top-2 right-3 text-2xl pointer-events-none opacity-80">🌷</div>
            <div class="absolute bottom-2 right-12 text-lg pointer-events-none opacity-70">🌸</div>
            <div class="absolute top-8 right-10 text-sm pointer-events-none opacity-60">🌼</div>
            <p class="text-[10px] font-bold text-white/70 uppercase tracking-wider mb-1">Penawaran spesial</p>
            <h3 class="text-xl font-extrabold text-white mb-1"
                style="font-family:'Brush Script MT',cursive; font-style:italic; font-size:22px;">
                Valentine's Day
            </h3>
            <p class="text-xs text-white/80 mb-3">Diskon hingga 15%<br>untuk semua bouquet!</p>
            <a href="#"
               class="inline-flex items-center gap-1.5 bg-white text-[#7c3aed] text-xs font-bold
                      px-4 py-2 rounded-full hover:bg-[#f5f3ff] transition-colors">
                Lihat Promo →
            </a>
        </div>

    </div>

</div>


<div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-5">

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-sm font-bold text-gray-800">Pesanan Terbaru</h3>
            </div>
            <a href="<?php echo e(route('admin.orders')); ?>" class="text-[11px] text-[#8b5cf6] hover:underline">Lihat Semua ›</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-[#f5f0ff]">
                        <th class="text-left pb-2.5 font-semibold text-[#b3a7c2] pr-4">No. Pesanan</th>
                        <th class="text-left pb-2.5 font-semibold text-[#b3a7c2] pr-4">Pelanggan</th>
                        <th class="text-left pb-2.5 font-semibold text-[#b3a7c2] pr-4">Produk</th>
                        <th class="text-left pb-2.5 font-semibold text-[#b3a7c2] pr-4">Total</th>
                        <th class="text-left pb-2.5 font-semibold text-[#b3a7c2] pr-4">Status</th>
                        <th class="text-left pb-2.5 font-semibold text-[#b3a7c2]">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#faf5ff]">
                    <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-[#faf8ff] transition-colors">
                            <td class="py-2.5 pr-4 font-bold text-[#7c3aed]"><?php echo e($o['id']); ?></td>
                            <td class="py-2.5 pr-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                                        <span class="text-[8px] font-bold text-white"><?php echo e(substr($o['customer'], 0, 1)); ?></span>
                                    </div>
                                    <span class="text-gray-700 font-medium"><?php echo e($o['customer']); ?></span>
                                </div>
                            </td>
                            <td class="py-2.5 pr-4 text-gray-600"><?php echo e($o['product']); ?></td>
                            <td class="py-2.5 pr-4 font-semibold text-gray-800"><?php echo e($o['total']); ?></td>
                            <td class="py-2.5 pr-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo e($o['status_color']); ?>">
                                    <?php echo e($o['status']); ?>

                                </span>
                            </td>
                            <td class="py-2.5 text-[#b3a7c2]"><?php echo e($o['date']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <span class="text-base">🏅</span>
                <h3 class="text-sm font-bold text-gray-800">Pelanggan Terbaik</h3>
            </div>
            <a href="<?php echo e(route('admin.users')); ?>" class="text-[11px] text-[#8b5cf6] hover:underline">Lihat Semua ›</a>
        </div>
        <div class="flex flex-col gap-3">
            <?php $__currentLoopData = $topCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br <?php echo e($tc['bg']); ?> flex items-center justify-center shrink-0 shadow-sm">
                        <span class="text-xs font-bold text-white"><?php echo e($tc['initials']); ?></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-gray-700 truncate"><?php echo e($tc['name']); ?></p>
                        <p class="text-[10px] text-[#b3a7c2]"><?php echo e($tc['orders']); ?> pesanan</p>
                    </div>
                    <p class="text-xs font-bold text-[#6d2857] shrink-0"><?php echo e($tc['total']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\dashboard.blade.php ENDPATH**/ ?>