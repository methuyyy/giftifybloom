﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>My Bouquet Gallery — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="min-h-screen overflow-x-hidden bg-gradient-to-b from-[#f5edff] via-[#fffafd] to-white antialiased">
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

    <main class="w-full pt-36 sm:pt-44 pb-16 sm:pb-24">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-10 sm:mb-14">
                <div>
                    <p class="text-xs sm:text-sm font-semibold tracking-[0.2em] uppercase text-[#8b5cf6]"><?php echo e(__('Your creations')); ?></p>
                    <h1 class="mt-2 text-4xl sm:text-5xl font-bold text-[#6d2857]"
                        style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                        <?php echo e(__('Bouquet Gallery')); ?>

                    </h1>
                    <p class="mt-3 max-w-xl text-sm sm:text-base leading-relaxed text-[#806b80]">
                        <?php echo e(__('Simpan dan lihat kembali digital bouquet yang sudah kamu buat.')); ?>

                    </p>
                </div>
                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="inline-flex items-center justify-center rounded-full bg-[#5b21b6] px-6 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(91,33,182,0.25)] transition hover:-translate-y-0.5 hover:bg-[#7c3aed]">
                    <?php echo e(__('Create a Bouquet')); ?>

                </a>
            </div>

            <?php if($bouquets->isEmpty()): ?>
                <div class="rounded-3xl border border-[#ddd6fe] bg-white/90 px-6 py-14 text-center shadow-sm">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#ede9fe] text-3xl">🌷</div>
                    <h2 class="mt-5 text-xl font-bold text-[#6d2857]"><?php echo e(__('Gallery kamu masih kosong')); ?></h2>
                    <p class="mt-2 text-sm text-[#806b80]"><?php echo e(__('Buat digital bouquet pertamamu dan karya itu akan muncul di sini.')); ?></p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
                    <?php $__currentLoopData = $bouquets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bouquet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="group overflow-hidden rounded-3xl border border-[#ddd6fe] bg-white shadow-[0_10px_30px_rgba(91,33,182,0.08)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(91,33,182,0.15)]">
                            <div class="relative aspect-[5/4] overflow-hidden bg-gradient-to-br from-[#f8efff] via-[#fffafc] to-[#f7eafd] p-5">
                                <?php if (isset($component)) { $__componentOriginal163b2d7c45bf4dd2a60a647800e13199 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163b2d7c45bf4dd2a60a647800e13199 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bouquet-arrangement','data' => ['bouquet' => $bouquet,'class' => 'h-full w-full transition duration-300 group-hover:scale-105']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bouquet-arrangement'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['bouquet' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bouquet),'class' => 'h-full w-full transition duration-300 group-hover:scale-105']); ?>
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
                                <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#8b5cf6] shadow-sm">
                                    <?php echo e($bouquet->theme ?: __('Custom bouquet')); ?>

                                </span>
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-[#a087a0]"><?php echo e(__('For')); ?> <?php echo e($bouquet->recipient ?: __('Someone special')); ?></p>
                                <h2 class="mt-1 truncate text-lg font-bold text-[#6d2857]"><?php echo e(ucfirst($bouquet->flower)); ?> <?php echo e(__('Bouquet')); ?></h2>
                                <p class="mt-2 min-h-10 text-sm leading-relaxed text-[#806b80]">
                                    <?php echo e($bouquet->message ?: __('A bouquet made with love.')); ?>

                                </p>
                                <div class="mt-5 flex items-center justify-between gap-3 border-t border-[#f0e7f3] pt-4">
                                    <a href="<?php echo e(route('bouquet.show', $bouquet->slug)); ?>" class="text-sm font-semibold text-[#8b5cf6] hover:text-[#6d2857]"><?php echo e(__('View bouquet')); ?></a>
                                    <button type="button"
                                            data-ajax-action="<?php echo e(route('bouquet.destroy', $bouquet->slug)); ?>"
                                            data-method="DELETE"
                                            data-confirm="<?php echo e(__('Hapus bouquet ini dari galeri?')); ?>"
                                            data-ajax-remove="article"
                                            data-ajax-message="<?php echo e(__('Bouquet dihapus dari galeri.')); ?>"
                                            class="text-xs font-semibold text-[#7c3aed] transition hover:text-red-600">
                                        <?php echo e(__('Delete')); ?>

                                    </button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-10">
                    <?php echo e($bouquets->links()); ?>

                </div>
            <?php endif; ?>
        </div>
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
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\user\bouquet-gallery.blade.php ENDPATH**/ ?>