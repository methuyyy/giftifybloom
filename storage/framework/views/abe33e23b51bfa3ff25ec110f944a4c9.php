﻿<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Giftify Bloom Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
    <style>
        [x-cloak] { display: none !important; }
        /* Sembunyikan scrollbar — elemen tetap bisa digulir */
        .no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 14px;
            background: #faf9ff;
        }
        .font-brand {
            font-family: 'Dancing Script', cursive;
        }
        h1, h2, h3 { letter-spacing: -.01em; }
        /* Smooth hover transitions site-wide */
        a, button { transition-property: color, background-color, border-color, opacity, transform, box-shadow; transition-duration: 150ms; }

        /* Modal overlay — harus di atas semua elemen termasuk sidebar */
        .admin-modal-overlay {
            position: fixed !important;
            inset: 0 !important;
            z-index: 9999 !important;
        }

        /* Di desktop, sidebar tidak pakai transform aktif agar tidak membuat stacking context.
           Stacking context terjadi ketika elemen fixed/absolute memiliki transform selain none. */
        @media (min-width: 1024px) {
            aside.fixed {
                transform: none !important;
            }
        }
    </style>
</head>
<body class="antialiased h-dvh overflow-hidden"
      x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    
    <?php if (isset($component)) { $__componentOriginal6b6d0c1f962daeeab5dee6375e85a711 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b6d0c1f962daeeab5dee6375e85a711 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.panel-sidebar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('panel-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6b6d0c1f962daeeab5dee6375e85a711)): ?>
<?php $attributes = $__attributesOriginal6b6d0c1f962daeeab5dee6375e85a711; ?>
<?php unset($__attributesOriginal6b6d0c1f962daeeab5dee6375e85a711); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6b6d0c1f962daeeab5dee6375e85a711)): ?>
<?php $component = $__componentOriginal6b6d0c1f962daeeab5dee6375e85a711; ?>
<?php unset($__componentOriginal6b6d0c1f962daeeab5dee6375e85a711); ?>
<?php endif; ?>

    
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/40 lg:hidden"
         x-cloak></div>

    
    <div class="fixed inset-0 lg:pl-[260px] flex h-dvh min-h-0 flex-col">

        
        <?php if (isset($component)) { $__componentOriginalc4bcc6d8fda517d4a6d70cc419912e1a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc4bcc6d8fda517d4a6d70cc419912e1a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.panel-topbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('panel-topbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc4bcc6d8fda517d4a6d70cc419912e1a)): ?>
<?php $attributes = $__attributesOriginalc4bcc6d8fda517d4a6d70cc419912e1a; ?>
<?php unset($__attributesOriginalc4bcc6d8fda517d4a6d70cc419912e1a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc4bcc6d8fda517d4a6d70cc419912e1a)): ?>
<?php $component = $__componentOriginalc4bcc6d8fda517d4a6d70cc419912e1a; ?>
<?php unset($__componentOriginalc4bcc6d8fda517d4a6d70cc419912e1a); ?>
<?php endif; ?>

        
        <main class="min-h-0 flex-1 overflow-y-auto overscroll-y-contain p-5 sm:p-6">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

    </div>

    
    <?php echo $__env->yieldContent('body-modals'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\layouts\app.blade.php ENDPATH**/ ?>