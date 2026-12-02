<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['bouquet']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['bouquet']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php use \App\Models\BouquetFlower; ?>
<?php use \App\Models\DigitalBouquet; ?>

<?php
    $flowerMap = BouquetFlower::imageUrlMap();
    $greeneryMap = [
        'leafy' => 'leafy.png',
        'ferm' => 'ferm.png',
        'eucalyptus' => 'eucalyptus.png',
        'willow' => 'willow.png',
    ];
    $flowers = $bouquet->flowers ?: ($bouquet->flower ? [$bouquet->flower] : []);
    $greenery = collect(explode(',', (string) $bouquet->greenery))
        ->map(fn (string $item): string => trim($item))
        ->filter()
        ->take(2);
    $positions = [
        ['left' => '12%', 'top' => '34%', 'size' => '32%', 'rotate' => '-18deg', 'z' => 2],
        ['left' => '31%', 'top' => '16%', 'size' => '35%', 'rotate' => '-7deg', 'z' => 4],
        ['left' => '54%', 'top' => '34%', 'size' => '32%', 'rotate' => '18deg', 'z' => 3],
        ['left' => '3%', 'top' => '51%', 'size' => '29%', 'rotate' => '-27deg', 'z' => 5],
        ['left' => '68%', 'top' => '51%', 'size' => '29%', 'rotate' => '27deg', 'z' => 5],
        ['left' => '38%', 'top' => '47%', 'size' => '31%', 'rotate' => '4deg', 'z' => 6],
        ['left' => '23%', 'top' => '55%', 'size' => '27%', 'rotate' => '-10deg', 'z' => 7],
        ['left' => '55%', 'top' => '55%', 'size' => '27%', 'rotate' => '10deg', 'z' => 7],
    ];
    $themeBackground = DigitalBouquet::themeBackground($bouquet->theme);
    $isWatercolor = $bouquet->card_style === 'style-watercolor';
?>

<div <?php echo e($attributes->merge(['class' => 'relative isolate overflow-hidden'])); ?>>
    
    <div class="absolute inset-0" style="background: <?php echo e($themeBackground); ?>;"></div>

    <?php $__empty_1 = true; $__currentLoopData = $greenery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $greeneryKey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php if(isset($greeneryMap[$greeneryKey])): ?>
            <img src="<?php echo e('/images/grocery/' . $greeneryMap[$greeneryKey]); ?>" alt=""
                 class="absolute inset-0 h-full w-full object-contain opacity-90"
                 style="transform: translateX(<?php echo e($index ? '8%' : '-8%'); ?>) rotate(<?php echo e($index ? '8deg' : '-8deg'); ?>);">
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <img src="<?php echo e('/images/grocery/leafy.png'); ?>" alt=""
             class="absolute inset-0 h-full w-full object-contain opacity-90"
             style="transform: translateX(-8%) rotate(-8deg);">
    <?php endif; ?>

    <?php $__currentLoopData = $flowers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $flowerKey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($position = $positions[$index % count($positions)]); ?>
        <?php if(isset($flowerMap[$flowerKey])): ?>
            <img src="<?php echo e($flowerMap[$flowerKey]); ?>" alt="<?php echo e($flowerKey); ?> flower"
                 class="absolute object-contain drop-shadow-md"
                 style="left: <?php echo e($position['left']); ?>; top: <?php echo e($position['top']); ?>; width: <?php echo e($position['size']); ?>; height: <?php echo e($position['size']); ?>; transform: rotate(<?php echo e($position['rotate']); ?>); z-index: <?php echo e($position['z']); ?>;">
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <div class="absolute bottom-[5%] left-1/2 w-[48%] -translate-x-1/2 rounded-lg px-3 py-2 text-center shadow-[0_8px_18px_rgba(0,0,0,0.18)]"
         style="background: linear-gradient(135deg,#fce4ec,#f8bbd0); color:#880e4f; border: 2px solid rgba(255,255,255,.5); z-index: 30;">
        <?php if($isWatercolor): ?>
            <span class="pointer-events-none absolute left-1 top-1 h-2 w-2 border-l border-t border-current opacity-40"></span>
            <span class="pointer-events-none absolute right-1 top-1 h-2 w-2 border-r border-t border-current opacity-40"></span>
            <span class="pointer-events-none absolute bottom-1 left-1 h-2 w-2 border-b border-l border-current opacity-40"></span>
            <span class="pointer-events-none absolute bottom-1 right-1 h-2 w-2 border-b border-r border-current opacity-40"></span>
        <?php endif; ?>
        <p class="truncate text-[10px] font-semibold" style="font-family:'Brush Script MT','Segoe Script',cursive;">
            <?php echo e(__('To:')); ?> <?php echo e($bouquet->recipient ?: __('Someone special')); ?>

        </p>
        <p class="overflow-hidden text-[8px] leading-tight opacity-75" style="max-height: 22px;">
            <?php echo e($bouquet->message ?: __('A bouquet made with love.')); ?>

        </p>
    </div>
</div>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\components\bouquet-arrangement.blade.php ENDPATH**/ ?>