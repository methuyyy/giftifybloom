﻿﻿﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('Digital Flowers')); ?> — Giftify Bloom</title>
    <link rel="icon" href="<?php echo e(asset('images/admin/sidebar/Group 113.png')); ?>" type="image/png" sizes="1000x1000">
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

<?php if (isset($component)) { $__componentOriginal21f8ac65befe3e3dae514985f0957285 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal21f8ac65befe3e3dae514985f0957285 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.marquee-ticker','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('marquee-ticker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal21f8ac65befe3e3dae514985f0957285)): ?>
<?php $attributes = $__attributesOriginal21f8ac65befe3e3dae514985f0957285; ?>
<?php unset($__attributesOriginal21f8ac65befe3e3dae514985f0957285); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal21f8ac65befe3e3dae514985f0957285)): ?>
<?php $component = $__componentOriginal21f8ac65befe3e3dae514985f0957285; ?>
<?php unset($__componentOriginal21f8ac65befe3e3dae514985f0957285); ?>
<?php endif; ?>

<?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

<div class="mt-[126px]"></div>

<section class="relative w-full py-12 sm:py-16 lg:py-20 overflow-hidden"
         style="background: linear-gradient(180deg, #fffdf5 0%, #ffffff 60%);">

    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-8 lg:px-16">

        
        <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-14">
            <a href="<?php echo e(route('shop')); ?>"
               class="mb-5 inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#8b5cf6] hover:text-[#6d2857] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
                <?php echo e(__('Kembali ke Shop')); ?>

            </a>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857]"
                style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                <?php echo e(__('Digital Flowers')); ?>

            </h1>
            <p class="mt-3 text-sm sm:text-base text-gray-500 max-w-xl leading-relaxed">
                <?php echo e(__('Choose your favorite flowers for every special moment.')); ?>

            </p>
        </div>

        
        <div class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7 lg:gap-8">
            <?php $__empty_1 = true; $__currentLoopData = $flowers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flower): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="group flex flex-col items-center text-center bg-white rounded-2xl
                          border-2 border-[#e7e59d] hover:border-[#c4b5fd] hover:shadow-lg
                          px-4 py-6 sm:px-5 sm:py-7 transition-all duration-300 hover:scale-[1.03]">
                    <div class="w-full flex-1 flex items-center justify-center mb-4" style="min-height: 120px;">
                        <img src="<?php echo e($flower->imageUrl()); ?>"
                             alt="<?php echo e($flower->label); ?>"
                             class="w-[65%] h-auto max-h-[130px] object-contain drop-shadow-sm
                                    group-hover:scale-105 transition-transform duration-300"/>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-[#8b5cf6] leading-tight">
                        <?php echo e(__($flower->label)); ?>

                    </h3>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="col-span-2 sm:col-span-3 lg:col-span-4 text-center text-gray-400 text-sm py-10">
                    <?php echo e(__('Belum ada bunga digital yang tersedia.')); ?>

                </p>
            <?php endif; ?>
        </div>

        
        <div class="flex justify-center mt-12 sm:mt-16">
            <a href="<?php echo e(route('pick.flowers')); ?>"
               class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full
                      bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm
                      shadow-[0_8px_24px_rgba(139,92,246,0.30)] hover:-translate-y-0.5
                      transition-all duration-200">
                <?php echo e(__('Buat Buket Digital Sekarang')); ?>

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

    </div>
</section>

<?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/digital-flowers.blade.php ENDPATH**/ ?>