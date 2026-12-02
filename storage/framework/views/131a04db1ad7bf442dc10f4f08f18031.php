<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($store->nama); ?> — Giftify Bloom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="icon" href="<?php echo e(asset('images/admin/sidebar/Group 113.png')); ?>" type="image/png" sizes="1000x1000">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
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


<section class="w-full bg-gradient-to-b from-[#f5f3ff] to-white border-b border-[#ede9fe]">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <nav class="flex flex-wrap items-center gap-2 text-[13px] text-[#a1a1aa] mb-6">
            <a href="<?php echo e(url('/')); ?>" class="transition-colors hover:text-[#7c3aed]"><?php echo e(__('Home')); ?></a>
            <span>/</span>
            <a href="<?php echo e(route('shop')); ?>" class="transition-colors hover:text-[#7c3aed]"><?php echo e(__('Shop')); ?></a>
            <span>/</span>
            <span class="text-[#52525b]"><?php echo e($store->nama); ?></span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center gap-5 sm:gap-7">
            <?php if($store->logoUrl()): ?>
                <img src="<?php echo e($store->logoUrl()); ?>" alt="Logo <?php echo e($store->nama); ?>"
                     class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl object-cover border border-[#ede9fe] shadow-sm shrink-0"/>
            <?php else: ?>
                <div class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl bg-[#ede9fe] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#7c3aed]" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 001.423-5.546A3 3 0 013 4.5a3 3 0 013-3h.008a3 3 0 013 3 3 3 0 01-2.173 2.803A3 3 0 0110.5 10.5h3a3 3 0 013-3 3 3 0 01-2.173-2.803A3 3 0 0117.335 3h.006a3 3 0 013 3 3 3 0 01-2.173 2.803A3.001 3.001 0 0119.5 9.349"/>
                    </svg>
                </div>
            <?php endif; ?>

            <div class="min-w-0">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3b1a4a] tracking-tight"><?php echo e($store->nama); ?></h1>
                <p class="text-sm text-[#8b5cf6] font-semibold mt-0.5">&#64;<?php echo e($store->username); ?></p>
                <?php if($store->tagline): ?>
                    <p class="text-sm text-[#52525b] mt-2 max-w-xl leading-relaxed"><?php echo e($store->tagline); ?></p>
                <?php endif; ?>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-3 text-[13px] text-[#71717a]">
                    <span class="inline-flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                        <?php echo e($totalProducts); ?> <?php echo e(__('produk')); ?>

                    </span>
                    <?php if($store->jam_buka): ?>
                        <span class="inline-flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <?php echo e($store->jam_buka); ?>

                        </span>
                    <?php endif; ?>
                    <?php if($store->no_hp): ?>
                        <span class="inline-flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            <?php echo e($store->no_hp); ?>

                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if($store->deskripsi): ?>
            <p class="mt-6 text-sm text-[#52525b] leading-relaxed max-w-3xl"><?php echo e($store->deskripsi); ?></p>
        <?php endif; ?>
    </div>
</section>


<section class="w-full bg-white">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

        <div class="flex items-end justify-between gap-4 mb-8">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#6d2857] tracking-tight"><?php echo e(__('Produk Toko')); ?></h2>
            <a href="<?php echo e(route('shop', ['store' => $store->id])); ?>"
               class="text-[13px] font-medium text-[#8b5cf6] underline underline-offset-2 hover:text-[#7c3aed] shrink-0">
                <?php echo e(__('Lihat di Shop')); ?>

            </a>
        </div>

        <div class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $thumb = $p->images->firstWhere('urutan', 0) ?? $p->images->first(); ?>
                <a href="<?php echo e(route('product.detail', $p->id)); ?>" class="group flex flex-col">
                    <div class="relative aspect-square w-full overflow-hidden rounded-2xl">
                        <?php if($thumb): ?>
                            <img src="<?php echo e(Storage::url($thumb->url)); ?>" alt="<?php echo e($p->nama); ?>"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"/>
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#d4d4d4]" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4 flex flex-col gap-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#a1a1aa]"><?php echo e($p->category?->nama ?? ''); ?></p>
                        <h3 class="line-clamp-2 text-[15px] font-medium leading-snug text-[#3b1a4a]"><?php echo e($p->nama); ?></h3>
                        <p class="mt-1 text-[14px] text-[#52525b]"><?php echo app(\App\Support\CurrencyFormatter::class)->format($p->harga); ?></p>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-2 sm:col-span-3 lg:col-span-4 py-16 flex flex-col items-center text-[#a89588]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mb-3 text-[#ddd6fe]" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                    <p class="text-sm font-medium"><?php echo e(__('Toko ini belum memiliki produk yang tersedia.')); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if($products->hasPages()): ?>
            <div class="w-full flex items-center justify-center gap-2 sm:gap-3 mt-12">
                <?php if($products->onFirstPage()): ?>
                    <span class="w-10 h-10 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </span>
                <?php else: ?>
                    <a href="<?php echo e($products->previousPageUrl()); ?>" class="w-10 h-10 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </a>
                <?php endif; ?>

                <?php $__currentLoopData = $products->getUrlRange(1, $products->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $products->currentPage()): ?>
                        <span class="w-10 h-10 inline-flex items-center justify-center rounded-full text-sm font-bold bg-[#8b5cf6] text-white shadow-lg scale-105"><?php echo e($page); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>" class="w-10 h-10 inline-flex items-center justify-center rounded-full text-sm font-bold bg-white text-[#6d2857] hover:bg-[#f5f3ff] transition-all"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($products->hasMorePages()): ?>
                    <a href="<?php echo e($products->nextPageUrl()); ?>" class="w-10 h-10 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                <?php else: ?>
                    <span class="w-10 h-10 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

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
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\user\store.blade.php ENDPATH**/ ?>