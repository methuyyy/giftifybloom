﻿﻿﻿<?php
    // Teks marquee dapat dikustomisasi lewat Pengaturan Admin (satu kalimat per baris).
    $custom = \App\Models\Setting::get('marquee_text');

    $tickers = [];
    if (filled($custom)) {
        $tickers = array_values(array_filter(array_map('trim', explode("\n", $custom))));
    }

    if (empty($tickers)) {
        $tickers = [
            __('Where Every Gift Blooms with Joy! 🌸'),
            __('Send Joy to the Blooms of Every Heart 🌼'),
            __("Who's a Fancy Gift Blooms with Joy! 🌷"),
            __('Unwrap the Beauty of Every Bloom 🌺'),
            __('Where Every Gift Blooms with Joy 🌸'),
            __("It's a the Beauty of Place to Bloom 🌻"),
        ];
    }
?>


<div class="fixed top-0 left-0 right-0 z-[10001] w-full overflow-hidden border-b border-[#eee9f7] bg-[#faf8ff] py-2 text-[#6d2857]">
    <div class="flex animate-marquee gap-12 whitespace-nowrap text-xs font-medium sm:gap-16 sm:text-sm">
        <?php $__currentLoopData = $tickers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="px-6"><?php echo e($t); ?></span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $tickers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="px-6"><?php echo e($t); ?></span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<style>
    @keyframes marquee {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee { animation: marquee 30s linear infinite; }
</style>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\components\marquee-ticker.blade.php ENDPATH**/ ?>