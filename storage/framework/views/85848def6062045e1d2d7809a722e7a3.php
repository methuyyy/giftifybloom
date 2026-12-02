﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('A Digital Bouquet for')); ?> <?php echo e($bouquet->recipient ?: __('Someone Special')); ?> — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="min-h-screen overflow-x-hidden bg-gradient-to-b from-[#f3eaff] via-[#fff9fc] to-[#f5ecff] antialiased">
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

    <main class="flex min-h-screen items-center justify-center px-4 pt-32 pb-16 sm:pt-40">
        <section class="w-full max-w-xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#8b5cf6]"><?php echo e(__('A bouquet made especially for you')); ?></p>
            <h1 class="mt-3 text-4xl sm:text-5xl font-bold text-[#6d2857]"
                style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                <?php echo e(__('For')); ?> <?php echo e($bouquet->recipient ?: __('Someone Special')); ?>

            </h1>

            <?php if (isset($component)) { $__componentOriginal163b2d7c45bf4dd2a60a647800e13199 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163b2d7c45bf4dd2a60a647800e13199 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bouquet-arrangement','data' => ['bouquet' => $bouquet,'class' => 'mx-auto mt-8 h-56 w-full max-w-md rounded-3xl bg-gradient-to-br from-[#f8efff] via-[#fffafc] to-[#f7eafd] sm:h-64']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bouquet-arrangement'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['bouquet' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bouquet),'class' => 'mx-auto mt-8 h-56 w-full max-w-md rounded-3xl bg-gradient-to-br from-[#f8efff] via-[#fffafc] to-[#f7eafd] sm:h-64']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal163b2d7c45bf4dd2a60a647800e13199)): ?>
<?php $attributes = $__attributesOriginal163b2d7c45bf4dd2a60a647800e13199; ?>
<?php unset($__attributesOriginal163b2d7c45bf4dd2a60a647800e13199); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal163b2d7c45bf4dd2a60a647800e13199)): ?>
<?php $component = $__componentOriginal163b2d7c45bf4dd2a60a647800e13199; ?>
<?php unset($__componentOriginal163b2d7c45bf4dd2a60a647800e13199); ?>
<?php endif; ?>

            <article class="mt-6 rounded-3xl border-2 border-[#ddd6fe] bg-white/95 p-7 sm:p-9 text-left shadow-[0_18px_45px_rgba(91,33,182,0.15)]">
                <p class="text-xl italic text-[#6d2857]" style="font-family:'Brush Script MT','Segoe Script',cursive;"><?php echo e(__('To')); ?> <?php echo e($bouquet->recipient ?: __('You')); ?></p>
                <p class="my-6 whitespace-pre-line text-center text-sm sm:text-base leading-relaxed text-[#8b5cf6]"><?php echo e($bouquet->message ?: __('A bouquet made with love.')); ?></p>
                <p class="text-right text-xl italic text-[#6d2857]" style="font-family:'Brush Script MT','Segoe Script',cursive;"><?php echo e(__('From')); ?> <?php echo e($bouquet->sender ?: __('Someone who cares')); ?></p>
            </article>

            <a href="<?php echo e(route('pick.flowers')); ?>" class="mt-8 inline-flex rounded-full bg-[#5b21b6] px-7 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-[#7c3aed]">
                <?php echo e(__('Create Your Own Bouquet')); ?>

            </a>
        </section>
    </main>

    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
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
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/bouquet-view.blade.php ENDPATH**/ ?>