﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('Pick Your Theme')); ?> — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <style>
        /* Swatch background preview */
        .theme-swatch { width: 100%; aspect-ratio: 1/1; border-radius: 12px; transition: transform .3s; }
        .theme-card:hover .theme-swatch { transform: scale(1.04); }
        .theme-card.selected { border-color: #8b5cf6 !important; box-shadow: 0 0 0 3px rgba(139,92,246,.25); }
        .theme-card.selected .check-badge { display: flex !important; }

        /* Animated gradient */
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animated-bg {
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite;
        }
    </style>
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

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
    <div class="mt-[74px]"></div>
    <?php if (isset($component)) { $__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.step-indicator','data' => ['current' => 5]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('step-indicator'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['current' => 5]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd)): ?>
<?php $attributes = $__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd; ?>
<?php unset($__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd)): ?>
<?php $component = $__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd; ?>
<?php unset($__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd); ?>
<?php endif; ?>

    <section class="relative w-full py-6 sm:py-8 lg:py-10">
        <div class="w-full max-w-5xl mx-auto px-4 sm:px-8 lg:px-16">

            <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-12">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#6d2857] mb-3"
                    style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                    <?php echo e(__('Set the Mood')); ?>

                </h2>
                <p class="text-sm sm:text-base text-[#6d2857] font-medium">
                    <?php echo e(__('Choose a background theme for your bouquet')); ?>

                </p>
            </div>

            <?php
                $themes = [
                    [
                        'key'      => 'soft-blush',
                        'label'    => __('Soft Blush'),
                        'bg'       => 'linear-gradient(135deg, #fce4ec, #f8bbd0, #fce4ec)',
                        'animated' => false,
                        'body_bg'  => '#fce4ec',
                    ],
                    [
                        'key'      => 'midnight-garden',
                        'label'    => __('Midnight Garden'),
                        'bg'       => 'linear-gradient(135deg, #1a1a2e, #16213e, #0f3460)',
                        'animated' => true,
                        'body_bg'  => '#1a1a2e',
                    ],
                    [
                        'key'      => 'golden-hour',
                        'label'    => __('Golden Hour'),
                        'bg'       => 'linear-gradient(135deg, #fff8e1, #ffe082, #ffcc02)',
                        'animated' => false,
                        'body_bg'  => '#fff8e1',
                    ],
                    [
                        'key'      => 'lavender-dream',
                        'label'    => __('Lavender Dream'),
                        'bg'       => 'linear-gradient(135deg, #ede7f6, #d1c4e9, #b39ddb)',
                        'animated' => false,
                        'body_bg'  => '#ede7f6',
                    ],
                    [
                        'key'      => 'spring-meadow',
                        'label'    => __('Spring Meadow'),
                        'bg'       => 'linear-gradient(135deg, #e8f5e9, #c8e6c9, #a5d6a7)',
                        'animated' => true,
                        'body_bg'  => '#e8f5e9',
                    ],
                    [
                        'key'      => 'starlit-night',
                        'label'    => __('Starlit Night'),
                        'bg'       => 'linear-gradient(135deg, #0d1b2a, #1b2838, #2d3a4a)',
                        'animated' => true,
                        'body_bg'  => '#0d1b2a',
                    ],
                    [
                        'key'      => 'rose-mist',
                        'label'    => __('Rose Mist'),
                        'bg'       => 'linear-gradient(135deg, #fce4ec, #f48fb1, #e91e8c)',
                        'animated' => true,
                        'body_bg'  => '#fce4ec',
                    ],
                    [
                        'key'      => 'ocean-breeze',
                        'label'    => __('Ocean Breeze'),
                        'bg'       => 'linear-gradient(135deg, #e0f7fa, #80deea, #26c6da)',
                        'animated' => true,
                        'body_bg'  => '#e0f7fa',
                    ],
                    [
                        'key'      => 'sunset-glow',
                        'label'    => __('Sunset Glow'),
                        'bg'       => 'linear-gradient(135deg, #fff3e0, #ffcc80, #ff8a65)',
                        'animated' => false,
                        'body_bg'  => '#fff3e0',
                    ],
                    [
                        'key'      => 'cherry-blossom',
                        'label'    => __('Cherry Blossom'),
                        'bg'       => 'linear-gradient(135deg, #fce4ec, #f8bbd0, #f48fb1)',
                        'animated' => true,
                        'body_bg'  => '#fce4ec',
                    ],
                ];
            ?>

            <div id="theme-grid"
                 class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5 mb-12 max-w-4xl mx-auto">
                <?php $__currentLoopData = $themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $theme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button"
                            class="theme-card group relative rounded-2xl border-2 border-[#ddd6fe]
                                   bg-white p-2.5 cursor-pointer transition-all duration-300
                                   hover:border-[#8b5cf6] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40"
                            data-theme="<?php echo e($theme['key']); ?>"
                            data-bg="<?php echo e($theme['bg']); ?>"
                            data-body="<?php echo e($theme['body_bg']); ?>"
                            data-label="<?php echo e($theme['label']); ?>"
                            aria-label="<?php echo e(__('Pilih tema')); ?> <?php echo e($theme['label']); ?>">

                        
                        <div class="check-badge absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-[#8b5cf6]
                                    items-center justify-center shadow-md z-20" style="display:none;">
                            <svg class="h-3.5 w-3.5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.42 0l-3.5-3.5a1 1 0 111.42-1.42L8.5 12.08l6.79-6.79a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>

                        
                        <div class="theme-swatch <?php echo e($theme['animated'] ? 'animated-bg' : ''); ?> overflow-hidden"
                             style="background: <?php echo e($theme['bg']); ?>;"></div>

                        
                        <div class="pt-2 pb-0.5 text-center">
                            <p class="text-xs font-bold text-[#6d2857] leading-tight"><?php echo e($theme['label']); ?></p>
                            <?php if($theme['animated']): ?>
                                <p class="text-[9px] text-[#8b5cf6] font-medium mt-0.5"><?php echo e(__('Animated ✨')); ?></p>
                            <?php endif; ?>
                        </div>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="w-full flex items-center justify-center gap-6">
                <a href="<?php echo e(route('pick.message')); ?>"
                   class="inline-flex items-center gap-2 px-8 py-3 rounded-full text-sm font-semibold text-[#8b5cf6]
                          bg-white border-2 border-[#c4b5fd] hover:bg-[#f5f3ff] shadow-md transition-all">
                    <?php echo e(__('← Back')); ?>

                </a>
                <button id="btn-next" type="button"
                        class="inline-flex items-center gap-2 px-8 py-3 rounded-full text-sm font-semibold text-white
                               bg-[#8b5cf6] hover:bg-[#7c3aed] shadow-[0_8px_20px_rgba(139,92,246,0.28)]
                               hover:-translate-y-0.5 transition-all">
                    <?php echo e(__('Next →')); ?>

                </button>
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

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var cards   = document.querySelectorAll('.theme-card');
        var btnNext = document.getElementById('btn-next');
        var selected = sessionStorage.getItem('gb_theme') || null;

        // Restore pilihan sebelumnya
        if (selected) {
            var prev = document.querySelector('[data-theme="' + selected + '"]');
            if (prev) prev.classList.add('selected');
        }

        cards.forEach(function (card) {
            card.addEventListener('click', function () {
                cards.forEach(function (c) { c.classList.remove('selected'); });
                card.classList.add('selected');
                selected = card.dataset.theme;

                sessionStorage.setItem('gb_theme',       selected);
                sessionStorage.setItem('gb_theme_bg',    card.dataset.bg);
                sessionStorage.setItem('gb_theme_body',  card.dataset.body);
                sessionStorage.setItem('gb_theme_label', card.dataset.label);
            });
        });

        btnNext.addEventListener('click', function () {
            if (!selected) {
                document.getElementById('theme-grid').classList.add('ring-2','ring-red-300','rounded-2xl');
                setTimeout(function () {
                    document.getElementById('theme-grid').classList.remove('ring-2','ring-red-300','rounded-2xl');
                }, 1500);
                return;
            }
            window.location.href = '<?php echo e(route("bouquet.preview")); ?>';
        });
    });
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\user\pick-theme.blade.php ENDPATH**/ ?>