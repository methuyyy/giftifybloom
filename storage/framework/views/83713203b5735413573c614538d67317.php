﻿﻿﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop All — Giftify Bloom</title>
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

    <section class="w-full relative bg-[#fdf5be] overflow-hidden">
        <div class="relative w-full overflow-hidden min-h-[360px] sm:min-h-[420px] lg:min-h-[480px] flex items-center justify-center">

            <!-- Hero background illustration -->
            <img
                src="<?php echo e(asset('images/shopall/heroshopall.png')); ?>"
                alt="<?php echo e(__('Shop All Bouquete Banner')); ?>"
                class="absolute inset-0 w-full h-full object-cover object-top select-none pointer-events-none"
            />

            <!-- Hero Center Content: Left Rose + Title + Right Rose -->
            <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center gap-3 sm:gap-6 lg:gap-10 pt-28 sm:pt-32 lg:pt-36 pb-16 sm:pb-20 lg:pb-24">
                <!-- Left Rose -->
                <div class="flex-shrink-0">
                    <img
                        src="<?php echo e(asset('images/shopall/Group 86.png')); ?>"
                        alt="<?php echo e(__('Rose Decoration')); ?>"
                        class="w-14 h-14 sm:w-24 sm:h-24 md:w-32 md:h-32 lg:w-36 lg:h-36 object-contain drop-shadow-sm select-none"
                    />
                </div>

                <!-- Center Title -->
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-[68px] font-normal text-[#8a3564] text-center tracking-normal leading-tight select-none sm:whitespace-nowrap"
                    style="font-family: 'Alex Brush', 'Great Vibes', 'Brush Script MT', 'Segoe Script', cursive;">
                    <?php echo e(__('Shop All Bouquete')); ?>

                </h1>

                <!-- Right Rose -->
                <div class="flex-shrink-0">
                    <img
                        src="<?php echo e(asset('images/shopall/Group 86.png')); ?>"
                        alt="<?php echo e(__('Rose Decoration')); ?>"
                        class="w-14 h-14 sm:w-24 sm:h-24 md:w-32 md:h-32 lg:w-36 lg:h-36 object-contain drop-shadow-sm select-none"
                    />
                </div>
            </div>

            <!-- Scalloped wave divider at the bottom -->
            <div class="absolute bottom-0 left-0 right-0 z-10 overflow-hidden leading-none pointer-events-none" aria-hidden="true">
                <svg class="w-full h-8 sm:h-12 lg:h-14 block" viewBox="0 0 1440 60" preserveAspectRatio="none">
                    <path
                        fill="#ffffff"
                        d="M0,45
                           A 60 38 0 0 1 120 45
                           A 60 38 0 0 1 240 45
                           A 60 38 0 0 1 360 45
                           A 60 38 0 0 1 480 45
                           A 60 38 0 0 1 600 45
                           A 60 38 0 0 1 720 45
                           A 60 38 0 0 1 840 45
                           A 60 38 0 0 1 960 45
                           A 60 38 0 0 1 1080 45
                           A 60 38 0 0 1 1200 45
                           A 60 38 0 0 1 1320 45
                           A 60 38 0 0 1 1440 45
                           L1440,60 L0,60 Z"
                    ></path>
                </svg>
            </div>
        </div>
    </section>

    <section class="w-full bg-white relative pt-14 sm:pt-20 pb-10 sm:pb-14">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">

            <div class="w-full flex flex-col items-center text-center mb-8 sm:mb-10">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857] mb-2 tracking-tight">
                    <?php echo e(__('Categories')); ?>

                </h2>
                <p class="text-xs sm:text-sm lg:text-base text-gray-600 max-w-2xl leading-relaxed">
                    <?php echo e(__('Explore our curated selection of flowers and personalized gifts for every special occasion. From fresh blooms to custom gift boxes, find the perfect way to make every moment memorable.')); ?>

                </p>
            </div>

            
            <div class="w-full overflow-x-auto pb-2 mb-12 sm:mb-16" style="-webkit-overflow-scrolling:touch; scrollbar-width:none;">
                <div class="flex items-start justify-center gap-5 sm:gap-8 min-w-max mx-auto px-2">

                    <?php
                        $activeCategory = request('category');
                        $catPalette = [
                            'birthday'    => ['#fef3c7', '#fcd34d', '#d97706'],
                            'valentine'   => ['#ffe4e6', '#fda4af', '#e11d48'],
                            'anniversary' => ['#ffe4e6', '#fda4af', '#e11d48'],
                            'wedding'     => ['#ede9fe', '#f9a8d4', '#db2777'],
                            'graduation'  => ['#d1fae5', '#6ee7b7', '#059669'],
                            'butterfly'   => ['#e0f2fe', '#7dd3fc', '#0284c7'],
                            'love'        => ['#ffe4e6', '#fda4af', '#e11d48'],
                        ];
                        $fallbackPalette = [
                            ['#fff7ed', '#fdba74', '#c2410c'],
                            ['#ecfccb', '#a3e635', '#65a30d'],
                            ['#fef9c3', '#fde047', '#a16207'],
                            ['#ffe4e6', '#fda4af', '#e11d48'],
                            ['#e0f2fe', '#7dd3fc', '#0284c7'],
                            ['#ede9fe', '#f9a8d4', '#db2777'],
                        ];
                        $catIndex = 0;
                    ?>

                    
                    <a href="<?php echo e(route('shop')); ?>"
                       class="group flex flex-col items-center gap-2 shrink-0">
                        <span class="w-16 h-16 sm:h-[72px] sm:w-[72px] rounded-full flex items-center justify-center
                                     border-2 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md
                                     <?php echo e(! $activeCategory ? 'ring-4 ring-[#f0b4cd] scale-110 shadow-md' : ''); ?>"
                              style="background-color: #f5f3ff; border-color: #c4b5fd;">
                            <span class="text-2xl sm:text-3xl leading-none select-none">🛍️</span>
                        </span>
                        <span class="text-[10px] sm:text-xs font-semibold text-center leading-tight max-w-[72px]
                                     <?php echo e(! $activeCategory ? 'text-[#8b5cf6] font-bold' : 'text-[#6d2857]'); ?>">
                            <?php echo e(__('Semua')); ?>

                        </span>
                    </a>

                    
                    <a href="<?php echo e(route('shop.digital')); ?>"
                       class="group flex flex-col items-center gap-2 shrink-0">
                        <span class="w-16 h-16 sm:h-[72px] sm:w-[72px] rounded-full flex items-center justify-center
                                     border-2 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md
                                     <?php echo e(request()->routeIs('shop.digital') ? 'ring-4 ring-[#f0b4cd] scale-110 shadow-md' : ''); ?>"
                              style="background-color: #fdf2f8; border-color: #f9a8d4;">
                            <span class="text-2xl sm:text-3xl leading-none select-none">💐</span>
                        </span>
                        <span class="text-[10px] sm:text-xs font-semibold text-center leading-tight max-w-[72px]
                                     <?php echo e(request()->routeIs('shop.digital') ? 'text-[#8b5cf6] font-bold' : 'text-[#6d2857]'); ?>">
                            <?php echo e(__('Digital')); ?>

                        </span>
                    </a>

                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $slugName = \Illuminate\Support\Str::slug($cat->nama);
                            $palette = $fallbackPalette[$catIndex % count($fallbackPalette)];
                            foreach ($catPalette as $key => $tone) {
                                if (str_contains($slugName, $key)) {
                                    $palette = $tone;
                                    break;
                                }
                            }
                            $catIndex++;
                            $isActive = $activeCategory == $cat->id;
                        ?>
                        <a href="<?php echo e(route('shop', ['category' => $cat->id])); ?>"
                           class="group flex flex-col items-center gap-2 shrink-0">
                            <span class="w-16 h-16 sm:h-[72px] sm:w-[72px] rounded-full flex items-center justify-center
                                         border-2 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md
                                         <?php echo e($isActive ? 'ring-4 ring-[#f0b4cd] scale-110 shadow-md' : ''); ?>"
                                  style="background-color: <?php echo e($palette[0]); ?>; border-color: <?php echo e($palette[1]); ?>;">
                                <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['icon' => $cat->icon,'color' => $palette[2],'size' => '1.5rem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cat->icon),'color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($palette[2]),'size' => '1.5rem']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $attributes = $__attributesOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__attributesOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $component = $__componentOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__componentOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
                            </span>
                            <span class="text-[10px] sm:text-xs font-semibold text-center leading-tight max-w-[72px]
                                         <?php echo e($isActive ? 'text-[#8b5cf6] font-bold' : 'text-[#6d2857]'); ?>">
                                <?php echo e(\Illuminate\Support\Str::title($cat->nama)); ?>

                            </span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <form method="GET" action="<?php echo e(route('shop')); ?>" data-live-search data-live-target="#shop-results"
                  class="flex flex-wrap items-center gap-3 mb-8">
                
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                           placeholder="<?php echo e(__('Cari produk...')); ?>"
                           class="w-full pl-9 pr-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all"/>
                </div>
                
                <select name="category"
                        class="px-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all">
                    <option value=""><?php echo e(__('Semua Kategori')); ?></option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                
                <select name="store"
                        class="px-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all">
                    <option value=""><?php echo e(__('Semua Toko')); ?></option>
                    <?php $__currentLoopData = $stores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st->id); ?>" <?php echo e(request('store') == $st->id ? 'selected' : ''); ?>>
                            <?php echo e($st->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                
                <select name="sort"
                        class="px-4 py-2.5 text-sm rounded-full border-2 border-[#ddd6fe] bg-white text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/40 focus:border-[#8b5cf6] transition-all">
                    <option value="newest"     <?php echo e(request('sort','newest') === 'newest'     ? 'selected' : ''); ?>><?php echo e(__('Terbaru')); ?></option>
                    <option value="price_asc"  <?php echo e(request('sort') === 'price_asc'           ? 'selected' : ''); ?>><?php echo e(__('Harga: Termurah')); ?></option>
                    <option value="price_desc" <?php echo e(request('sort') === 'price_desc'          ? 'selected' : ''); ?>><?php echo e(__('Harga: Termahal')); ?></option>
                </select>
                <button type="submit"
                        class="px-5 py-2.5 bg-[#8b5cf6] text-white text-sm font-semibold rounded-full hover:bg-[#5a1f46] transition-colors">
                    <?php echo e(__('Cari')); ?>

                </button>
                <?php if(request()->hasAny(['search','category','sort','store'])): ?>
                    <a href="<?php echo e(route('shop')); ?>"
                       class="px-5 py-2.5 bg-[#f5f3ff] text-[#8b5cf6] text-sm font-semibold rounded-full hover:bg-[#f7dce6] transition-colors">
                        <?php echo e(__('Reset')); ?>

                    </a>
                <?php endif; ?>
            </form>

            <div id="shop-results">
            
            <p class="text-xs text-[#a89588] mb-5">
                <?php echo e(__('Menampilkan')); ?> <?php echo e($products->firstItem() ?? 0); ?>–<?php echo e($products->lastItem() ?? 0); ?> <?php echo e(__('dari')); ?> <?php echo e($products->total()); ?> <?php echo e(__('produk')); ?>

            </p>

            <div
                id="products-grid"
                class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8 lg:gap-10 mb-12 sm:mb-16"
            >
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $thumb = $p->images->firstWhere('urutan', 0) ?? $p->images->first();
                    ?>
                    <a href="<?php echo e(route('product.detail', $p->id)); ?>"
                       class="group w-full flex flex-col items-center text-center cursor-pointer transition-transform duration-300 ease-out hover:scale-105">
                        <div class="relative w-full max-w-[224px] sm:max-w-[256px] aspect-square mx-auto flex items-center justify-center">
                            <div class="absolute inset-0 rounded-full"
                                 style="background: radial-gradient(ellipse at center, rgba(139,92,246,0.35) 0%, rgba(196,181,253,0.22) 50%, transparent 75%);"></div>
                            <?php if($thumb): ?>
                                <img src="<?php echo e(Storage::url($thumb->url)); ?>"
                                     alt="<?php echo e($p->nama); ?>"
                                     class="relative z-10 w-[85%] h-[85%] object-contain drop-shadow-lg"/>
                            <?php else: ?>
                                <div class="relative z-10 w-[75%] h-[75%] flex items-center justify-center bg-[#f5f0ff] rounded-full">
                                    <svg class="h-14 w-14 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h3 class="mt-3 text-sm sm:text-base lg:text-[17px] font-extrabold text-[#3b1a4a] tracking-tight leading-snug">
                            <?php echo e($p->nama); ?>

                        </h3>
                        <p class="text-[12px] sm:text-sm text-[#8b5cf6] mt-0.5 font-medium">
                            <?php echo e($p->category?->nama ?? ''); ?>

                        </p>
                        <?php if($p->store): ?>
                            <p class="text-[11px] sm:text-xs text-[#a18bb5] mt-0.5">
                                <?php echo e($p->store->nama); ?>

                            </p>
                        <?php endif; ?>
                        <p class="text-[12px] sm:text-sm text-[#3b1a4a] mt-0.5 font-medium">
                            <?php echo app(\App\Support\CurrencyFormatter::class)->format($p->harga); ?>
                        </p>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-4 py-16 flex flex-col items-center text-[#a89588]">
                        <svg class="h-14 w-14 mb-3 text-[#ddd6fe]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <p class="text-sm font-medium"><?php echo e(__('Belum ada produk yang tersedia.')); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            
            <?php if($products->hasPages()): ?>
                <div class="w-full flex items-center justify-center gap-2 sm:gap-3">
                    
                    <?php if($products->onFirstPage()): ?>
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </span>
                    <?php else: ?>
                        <a href="<?php echo e($products->previousPageUrl()); ?>" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </a>
                    <?php endif; ?>

                    <?php $__currentLoopData = $products->getUrlRange(1, $products->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $products->currentPage()): ?>
                            <span class="w-10 h-10 sm:w-11 sm:h-11 inline-flex items-center justify-center rounded-full text-sm font-bold bg-[#8b5cf6] text-white shadow-lg scale-105"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" class="w-10 h-10 sm:w-11 sm:h-11 inline-flex items-center justify-center rounded-full text-sm font-bold bg-white text-[#6d2857] hover:bg-[#f5f3ff] transition-all"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php if($products->hasMorePages()): ?>
                        <a href="<?php echo e($products->nextPageUrl()); ?>" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#8b5cf6] text-[#6d2857] bg-white flex items-center justify-center hover:bg-[#f5f3ff] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    <?php else: ?>
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border-2 border-[#ddd6fe] text-[#d4c5f0] bg-white flex items-center justify-center cursor-not-allowed" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            </div>

        </div>
    </section>

    <section class="w-full relative py-16 sm:py-24 pb-16 sm:pb-28 lg:pb-40 mb-10 sm:mb-20 overflow-hidden"
             style="background: #ffffff;">

        <!-- Daun kiri atas: besar, turun, masuk ke dalam halaman -->
        <div class="absolute left-0 top-0 w-48 sm:w-64 lg:w-80 pointer-events-none" aria-hidden="true">
            <img src="<?php echo e(asset('images/landing/daun_2.png')); ?>"
                 alt="<?php echo e(__('Leaf decoration')); ?>" class="w-full h-auto object-contain opacity-95 drop-shadow-lg"/>
        </div>

        <!-- Bear kanan bawah -->
        <div class="absolute right-3 bottom-4 w-14 sm:w-16 lg:w-20 pointer-events-none opacity-70" aria-hidden="true">
            <img src="<?php echo e(asset('images/landing/kupu.png')); ?>"
                 alt="<?php echo e(__('Bear decoration')); ?>" class="w-full h-auto object-contain drop-shadow-md"/>
        </div>

        <div class="w-full max-w-6xl mx-auto px-4 sm:px-8 lg:px-16 relative z-10">

            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857] mb-10 sm:mb-14 tracking-tight text-center">
                <?php echo e(__('Digital Flowers')); ?>

            </h2>

            <div class="w-full grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7 lg:gap-8">
                <?php $__empty_1 = true; $__currentLoopData = $digitalFlowers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flower): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('pick.flowers')); ?>"
                       class="group w-full bg-white rounded-2xl border-2 border-[#d4e157]
                              flex flex-col items-center text-center aspect-square justify-center p-4 sm:p-5
                              transition-transform duration-300 hover:scale-105">
                        <img
                            src="<?php echo e($flower->imageUrl()); ?>"
                            alt="<?php echo e($flower->label); ?>"
                            class="w-3/4 max-w-[128px] h-auto aspect-square object-contain drop-shadow-md mb-3"
                        />
                        <h3 class="text-sm sm:text-base font-extrabold text-[#4a1a5c] tracking-tight">
                            <?php echo e(__($flower->label)); ?>

                        </h3>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="col-span-2 sm:col-span-3 lg:col-span-4 text-center text-gray-400 text-sm py-8">
                        <?php echo e(__('Belum ada bunga digital yang tersedia.')); ?>

                    </p>
                <?php endif; ?>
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
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/shop.blade.php ENDPATH**/ ?>