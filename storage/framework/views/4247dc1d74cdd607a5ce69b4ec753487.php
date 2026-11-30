﻿﻿﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Giftify Bloom — Bouquet & Personalized Gift</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
        <?php echo app('Illuminate\Foundation\Vite')->fonts(); ?>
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

    
    <div class="h-[126px]"></div>

        
        <section class="relative isolate w-full min-h-[680px] overflow-hidden bg-white sm:min-h-[720px]">
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-2/3 bg-[radial-gradient(ellipse_at_left_bottom,rgba(255,255,255,1),transparent_58%)]"></div>

            <div class="relative z-10 mx-auto flex w-full max-w-7xl flex-col items-center gap-10 px-6 pb-16 pt-36 sm:px-10 sm:pt-40 lg:min-h-[705px] lg:flex-row lg:gap-12 lg:px-16 lg:pb-12">
                <div class="flex w-full flex-col items-center text-center lg:w-[54%] lg:items-start lg:text-left">
                    <h1 class="max-w-2xl text-4xl leading-tight text-[#6d2857] sm:text-5xl lg:text-6xl"
                        style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                        <?php echo e($settings['hero_title'] ?? __('Spread Happiness With Each Arrangement')); ?>

                    </h1>

                    <p class="mt-6 max-w-xl text-sm leading-relaxed text-[#6d2857] sm:text-base">
                        <?php echo e($settings['hero_subtitle'] ?? __('Suprise your loved ones with our finest quality fresh flower collection. Every bouquet is designed with to create unforgettable precious moments. Order now!')); ?>

                    </p>

                    <div class="mt-9 flex flex-wrap justify-center gap-4 sm:gap-6 lg:justify-start">
                        <a href="<?php echo e(route('pick.flowers')); ?>"
                           class="inline-flex min-w-36 items-center justify-center rounded-full bg-[#8b5cf6] px-8 py-3 text-xs font-bold tracking-wide text-white shadow-[0_10px_24px_rgba(139,92,246,0.28)] transition hover:bg-[#7c3aed] hover:-translate-y-0.5">
                            <?php echo e($settings['hero_cta_text'] ?? __('CREATE BUKET')); ?>

                        </a>
                        <?php if(auth()->guard()->guest()): ?>
                            <a href="<?php echo e(route('login')); ?>"
                               class="inline-flex min-w-36 items-center justify-center rounded-full border-2 border-[#c4b5fd] bg-white px-8 py-3 text-xs font-bold tracking-wide text-[#8b5cf6] transition hover:bg-[#f5f3ff]">
                                <?php echo e(__('Login')); ?>

                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="relative flex w-full justify-center lg:w-[46%] lg:justify-end">
                    <img src="<?php echo e(asset('images/landing/hero-koala.png')); ?>"
                         alt="<?php echo e(__('Koala membawa buket bunga')); ?>"
                         class="h-auto w-full max-w-[320px] drop-shadow-[0_18px_20px_rgba(112,75,115,0.12)] sm:max-w-[400px] lg:max-w-[460px]" />
                </div>
            </div>
        </section>

        
        <section id="categories" class="relative w-full bg-white py-16 sm:py-20 lg:py-28 overflow-hidden">
            <div class="absolute -left-6 top-0 sm:-left-4 sm:top-10 lg:left-0 w-40 sm:w-56 lg:w-72 opacity-90 pointer-events-none z-0">
                <img src="<?php echo e(asset('images/landing/daun_1.png')); ?>" alt="" class="w-full h-auto" />
            </div>
            <div class="absolute right-2 top-24 sm:right-6 sm:top-20 lg:right-10 w-28 sm:w-36 lg:w-44 opacity-90 pointer-events-none z-0">
                <img src="<?php echo e(asset('images/landing/kupu.png')); ?>" alt="<?php echo e(__('Butterfly decoration')); ?>" class="w-full h-auto" />
            </div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">
                <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-14 lg:mb-20">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#6d2857]" style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                        <?php echo e(__('Categories')); ?>

                    </h2>
                    <p class="mt-4 max-w-2xl text-sm sm:text-base text-gray-600 leading-relaxed">
                        <?php echo e(__('Explore our curated selection of flowers and personalized gifts for your special occasion. From fresh blooms to custom gift boxes, find the perfect way to make every moment memorable.')); ?>

                    </p>

                    <?php if(($settings['show_categories'] ?? '1') === '1'): ?>
                    <div class="mt-8 sm:mt-10 flex flex-wrap items-center justify-center gap-6 sm:gap-8 lg:gap-12">
                        <?php
                            // Palet pastel hangat per nama kategori — fallback: rotasi warna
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
                            ?>
                            <a href="<?php echo e(route('shop', ['category' => $cat->id])); ?>"
                               class="group flex flex-col items-center gap-2">
                                <span class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-full flex items-center justify-center overflow-hidden
                                             border-2 shadow-md transition-all duration-200 group-hover:scale-110 group-hover:shadow-lg"
                                      style="background-color: <?php echo e($palette[0]); ?>; border-color: <?php echo e($palette[1]); ?>;">
                                    <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['icon' => $cat->icon,'color' => $palette[2],'size' => 'clamp(16px, 3.5vw, 24px)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cat->icon),'color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($palette[2]),'size' => 'clamp(16px, 3.5vw, 24px)']); ?>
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
                                <span class="text-xs sm:text-sm font-bold text-[#6d2857] max-w-[90px] text-center leading-tight">
                                    <?php echo e(\Illuminate\Support\Str::title($cat->nama)); ?>

                                </span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-10 lg:gap-12">
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $thumb = $product->images->firstWhere('urutan', 0) ?? $product->images->first();
                        ?>
                        <a href="<?php echo e(route('product.detail', $product->id)); ?>"
                           class="group flex flex-col items-center text-center cursor-pointer transition-transform duration-300 ease-out hover:scale-105">
                            <div class="relative w-full max-w-[224px] sm:max-w-[256px] aspect-square mx-auto flex items-center justify-center">
                                <div class="absolute inset-0 rounded-full" style="background: radial-gradient(ellipse at center, rgba(245,243,250,0.6) 0%, rgba(250,248,252,0.2) 60%, transparent 80%);"></div>
                                <?php if($thumb): ?>
                                    <img src="<?php echo e(Storage::url($thumb->url)); ?>"
                                         alt="<?php echo e($product->nama); ?>"
                                         class="relative z-10 w-[85%] h-[85%] object-contain drop-shadow-lg"/>
                                <?php else: ?>
                                    <div class="relative z-10 w-[85%] h-[85%] flex items-center justify-center bg-gray-50 rounded-full">
                                        <svg class="h-16 w-16 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h3 class="mt-4 text-base sm:text-lg font-extrabold text-[#3b1a4a] tracking-tight"><?php echo e($product->nama); ?></h3>
                            <p class="text-sm text-gray-400 font-medium mt-0.5"><?php echo e($product->category?->nama ?? ''); ?></p>
                            <p class="text-sm text-gray-600 mt-0.5"><?php echo app(\App\Support\CurrencyFormatter::class)->format($product->harga); ?></p>
                            <?php if(($product->total_terjual ?? 0) > 0): ?>
                                <p class="mt-1 text-xs font-semibold text-[#8b5cf6]"><?php echo e(__('Terjual')); ?> <?php echo e((int) $product->total_terjual); ?></p>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="col-span-4 text-center text-gray-400 text-sm py-8"><?php echo e(__('Belum ada produk tersedia.')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        
        <section class="relative w-full bg-white py-16 sm:py-20 lg:py-28 overflow-hidden">
            <div class="absolute -left-8 sm:-left-4 lg:top-100 sm:bottom-16 w-44 sm:w-60 lg:w-80 opacity-90 pointer-events-none z-0">
                <img src="<?php echo e(asset('images/landing/daun_2.png')); ?>" alt="" class="w-full h-auto" />
            </div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-20">

                    <div class="w-full lg:w-1/2 text-center lg:text-left">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#6d2857]" style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                        <?php echo e(__('Why Choose Giftify Bloom?')); ?>

                    </h2>
                        <p class="text-sm sm:text-base text-gray-700 leading-relaxed mb-4 sm:mb-5">
                            <?php echo e(__('Giftify Bloom is here to help you find the perfect bouquet or gift for someone special. Every piece is chosen to make your sweetest moments more meaningful.')); ?>

                        </p>
                        <p class="text-sm sm:text-base text-gray-700 leading-relaxed mb-4 sm:mb-5">
                            <?php echo e(__('With an easy ordering process and flexible pickup or delivery options, sending a little happiness has never been easier. 🌷')); ?>

                        </p>
                    </div>

                    <div class="w-full lg:w-1/2 relative">
                        <div class="relative w-full max-w-lg mx-auto" style="min-height: 480px;">
                            <div class="absolute top-0 left-0 w-[72%] aspect-square rounded-3xl border-4 border-[#f0e7b6] bg-white shadow-2xl p-4 sm:p-6 z-10">
                                <img src="<?php echo e(asset('images/landing/buket_5.png')); ?>" alt="<?php echo e(__('Lavender bouquet')); ?>" class="w-full h-full object-contain" />
                            </div>
                           <div class="absolute top-0 right-0 w-32 sm:w-36 lg:w-40 z-10 pointer-events-none"
                                style="transform: translate(18%, -18%);">
                                <img src="<?php echo e(asset('images/landing/matahari_hiasan.png')); ?>" alt="<?php echo e(__('Sun decoration')); ?>" class="w-full h-auto"/>
                            </div>
                            <div class="absolute bottom-0 right-0 w-[52%] aspect-square rounded-2xl border-4 border-[#c4b5fd] bg-white shadow-xl p-3 sm:p-5 z-20">
                                <img src="<?php echo e(asset('images/landing/buket_6.png')); ?>" alt="<?php echo e(__('Yellow bouquet')); ?>" class="w-full h-full object-contain" />
                            </div>
                            <div class="absolute z-30" style="bottom: 5%; left: 22%;">
                                <img src="<?php echo e(asset('images/landing/koala.png')); ?>" alt="<?php echo e(__('Koala mascot')); ?>" class="w-36 sm:w-44 lg:w-56 h-auto drop-shadow-xl max-w-full" />
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        
        <?php if(($settings['show_digital_flowers'] ?? '1') === '1'): ?>
        <section class="relative w-full bg-white py-16 sm:py-20 lg:py-24 overflow-hidden">
            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">

                
                <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-14">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857]">
                        <?php echo e(__('Digital Flowers')); ?>

                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-gray-500 max-w-xl leading-relaxed">
                        <?php echo e(__('Choose your favorite flowers for every special moment.')); ?>

                    </p>
                </div>

                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 sm:gap-6 lg:gap-7 mb-5 sm:mb-6 lg:mb-7">
                    <?php $__currentLoopData = [
                        ['img' => 'mawar.png',     'dir' => 'landing',    'name' => __('Mawar'),     'desc' => __('Simbol cinta yang abadi dan penuh makna')],
                        ['img' => 'lily.png',      'dir' => 'landing',    'name' => __('Lily'),      'desc' => __('Elegan & penuh keanggunan di setiap momen')],
                        ['img' => 'tulip.png',     'dir' => 'landing',    'name' => __('Tulip'),     'desc' => __('Warna-warni ceria untuk momen bahagia')],
                        ['img' => 'matahari.png',  'dir' => 'landing',    'name' => __('Matahari'),  'desc' => __('Cerah, hangat, dan penuh semangat')],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('pick.flowers')); ?>"
                           class="group flex flex-col items-center text-center bg-white rounded-2xl
                                  border-2 border-[#e7e59d] hover:border-[#c4b5fd] hover:shadow-lg
                                  px-4 py-6 sm:px-5 sm:py-7 transition-all duration-300 hover:scale-[1.03]">
                            <div class="w-full flex-1 flex items-center justify-center mb-4"
                                 style="min-height: 120px;">
                                <img src="<?php echo e(asset('images/' . $f['dir'] . '/' . $f['img'])); ?>"
                                     alt="<?php echo e($f['name']); ?>"
                                     class="w-[65%] h-auto max-h-[130px] object-contain drop-shadow-sm
                                            group-hover:scale-105 transition-transform duration-300"/>
                            </div>
                            <h3 class="text-sm sm:text-base font-extrabold text-[#8b5cf6] leading-tight mb-1.5">
                                <?php echo e($f['name']); ?>

                            </h3>
                            <p class="text-[11px] sm:text-xs text-gray-500 leading-relaxed">
                                <?php echo e($f['desc']); ?>

                            </p>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 sm:gap-6 lg:gap-7">
                    <?php $__currentLoopData = [
                        ['img' => 'anyelir.png',   'dir' => 'pickflower', 'name' => __('Anyelir'),      'desc' => __('Kekaguman dan kasih sayang yang tulus')],
                        ['img' => 'hydrangea.png', 'dir' => 'pickflower', 'name' => __('Hydrangea'),    'desc' => __('Pastel manis dengan sentuhan mewah')],
                        ['img' => 'daisy.png',     'dir' => 'pickflower', 'name' => __("Baby's Breath"), 'desc' => __('Kesederhanaan yang memikat hati')],
                        ['img' => 'daisy.png',     'dir' => 'pickflower', 'name' => __('Daisy'),        'desc' => __('Keceriaan yang murni dan menyenangkan')],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('pick.flowers')); ?>"
                           class="group flex flex-col items-center text-center bg-white rounded-2xl
                                  border-2 border-[#e7e59d] hover:border-[#c4b5fd] hover:shadow-lg
                                  px-4 py-6 sm:px-5 sm:py-7 transition-all duration-300 hover:scale-[1.03]">
                            <div class="w-full flex-1 flex items-center justify-center mb-4"
                                 style="min-height: 120px;">
                                <img src="<?php echo e(asset('images/' . $f['dir'] . '/' . $f['img'])); ?>"
                                     alt="<?php echo e($f['name']); ?>"
                                     class="w-[65%] h-auto max-h-[130px] object-contain drop-shadow-sm
                                            group-hover:scale-105 transition-transform duration-300"/>
                            </div>
                            <h3 class="text-sm sm:text-base font-extrabold text-[#8b5cf6] leading-tight mb-1.5">
                                <?php echo e($f['name']); ?>

                            </h3>
                            <p class="text-[11px] sm:text-xs text-gray-500 leading-relaxed">
                                <?php echo e($f['desc']); ?>

                            </p>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="flex justify-center mt-10 sm:mt-12">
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
        <?php endif; ?>

        

        
        <?php if(($settings['show_howitworks'] ?? '1') === '1'): ?>
        <section class="relative w-full bg-white py-16 sm:py-20 lg:py-28">
            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-10 lg:gap-12">
                    <?php
                        $steps = [
                            [
                                'step'  => '1',
                                'title' => __('Pick Your Flowers'),
                                'text'  => __('Choose from eight beautiful flowers including roses, peonies, tulips, daisies, lilies, orchids, camellias, and lotus. Select your favorites to build a unique arrangement.'),
                                'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3c0 1.5-1.5 3-1.5 3S9 4.5 9 3a3 3 0 016 0zm0 0c0 1.5 1.5 3 1.5 3M12 3v9m-4.5-4.5C6 8.5 4.5 10 4.5 12S6 15.5 7.5 15.5M16.5 7.5C18 8.5 19.5 10 19.5 12s-1.5 3.5-3 3.5M12 12c-1.5 1.5-1.5 3.5 0 5s3.5 1.5 5 0M12 12c1.5 1.5 1.5 3.5 0 5s-3.5 1.5-5 0"/>',
                            ],
                            [
                                'step'  => '2',
                                'title' => __('Write Your Card'),
                                'text'  => __('Pick a card style that suits the occasion, then write a personal message. Choose from elegant, vintage, midnight, botanical, and more card designs.'),
                                'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>',
                            ],
                            [
                                'step'  => '3',
                                'title' => __('Share the Link'),
                                'text'  => __('Get a unique link to your bouquet and send it through any messaging app, email, or social media. Your recipient opens it to a beautiful reveal experience.'),
                                'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/>',
                            ],
                        ];
                    ?>
                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="relative flex flex-col items-center text-center rounded-[2rem] bg-[#fff8ec] border-2 border-[#f0e7b6] p-8 sm:p-10 hover:shadow-xl transition-all duration-300">
                            <div class="absolute -top-5 w-10 h-10 rounded-full bg-[#f0e7b6] shadow-md flex items-center justify-center border-4 border-white">
                                <span class="text-sm font-bold text-[#6d2857]"><?php echo e($step['step']); ?></span>
                            </div>
                            <div class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-full bg-[#f0e7b6] mb-5 sm:mb-6
                                    flex items-center justify-center shadow-sm border border-[#e8d9a0]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 sm:h-8 sm:w-8 text-[#6d2857]"
                                     fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <?php echo $step['svg']; ?>

                                </svg>
                            </div>
                            <h3 class="text-lg sm:text-xl font-bold text-[#6d2857] mb-3"><?php echo e($step['title']); ?></h3>
                            <p class="text-sm text-gray-600 leading-relaxed"><?php echo e($step['text']); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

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
</html><?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/welcome.blade.php ENDPATH**/ ?>