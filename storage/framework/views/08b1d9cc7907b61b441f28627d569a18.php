﻿﻿﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(__('Your Bouquet is Ready')); ?> â€” Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <style>
        /* â”€â”€ Animated bg â”€â”€ */
        @keyframes bgShiftX {
            0%, 100% { background-position: 0% 50%; }
            50%      { background-position: 100% 50%; }
        }
        @keyframes bgShiftY {
            0%, 100% { background-position: 50% 0%; }
            50%      { background-position: 50% 100%; }
        }
        @keyframes bgLoop {
            0%   { background-position: 0% 0%; }
            25%  { background-position: 100% 0%; }
            50%  { background-position: 100% 100%; }
            75%  { background-position: 0% 100%; }
            100% { background-position: 0% 0%; }
        }
        @keyframes bgBreathe {
            0%, 100% { background-position: 25% 25%; }
            50%      { background-position: 75% 75%; }
        }
        @keyframes bgDiagonal {
            0%, 100% { background-position: 0% 100%; }
            50%      { background-position: 100% 0%; }
        }
        #preview-body {
            min-height: 100vh;
            transition: background .6s;
        }
        #preview-body.animated-theme {
            background-size: 300% 300% !important;
        }

        /* â”€â”€ Float-up animations â”€â”€ */
        @keyframes floatUp {
            from { opacity:0; transform:translateY(24px) scale(.97); }
            to   { opacity:1; transform:translateY(0) scale(1); }
        }
        .a1 { animation: floatUp .6s ease both; }
        .a2 { animation: floatUp .6s .12s ease both; }
        .a3 { animation: floatUp .6s .26s ease both; }
        .a4 { animation: floatUp .6s .40s ease both; }

        /* â”€â”€ Bouquet scene â”€â”€ */
        /*
         * Scene is a single absolutely-positioned canvas.
         * Total canvas: 480 Ã— 520 px (scaled on mobile).
         *
         * Layout from reference image:
         *   â€¢ Greenery: large fan of leaves arching across the top half
         *     â€” multiple overlapping leaves radiating from a low centre point
         *   â€¢ Flowers: arc along the bottom of the greenery layer
         *     â€” slightly raised centre flower, rest fan out left/right
         *   â€¢ Card:    partially peeking from beneath the bouquet
         */
        #bouquet-scene {
            position: relative;
            width: 480px;
            height: 520px;
            /* Scale down on small screens */
            transform-origin: top center;
        }
        @media (max-width: 520px) {
            #bouquet-scene { transform: scale(.72); margin-bottom: -150px; }
        }
        @media (min-width: 521px) and (max-width: 640px) {
            #bouquet-scene { transform: scale(.84); margin-bottom: -80px; }
        }

        #bouquet-scene img {
            position: absolute;
            object-fit: contain;
            pointer-events: none;
        }

        /* â”€â”€ Card â”€â”€ */
        #card-wrap {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            z-index: 30;
            filter: drop-shadow(0 18px 36px rgba(0,0,0,.22));
        }
        #card-inner {
            width: 100%;
            border-radius: 14px;
            padding: 16px 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            background: linear-gradient(135deg,#fce4ec,#f8bbd0);
            color: #880e4f;
            border: 4px solid rgba(255,255,255,.5);
            position: relative;
            overflow: hidden;
        }

        /* Corner brackets (watercolor style) */
        .corner { position:absolute; width:12px; height:12px; opacity:.4; display:none; }
        .c-tl { top:7px;    left:7px;    border-top:2px solid currentColor; border-left:2px solid currentColor; }
        .c-tr { top:7px;    right:7px;   border-top:2px solid currentColor; border-right:2px solid currentColor; }
        .c-bl { bottom:7px; left:7px;    border-bottom:2px solid currentColor; border-left:2px solid currentColor; }
        .c-br { bottom:7px; right:7px;   border-bottom:2px solid currentColor; border-right:2px solid currentColor; }

        #card-to-label { font-family:'Brush Script MT',cursive; font-size:1rem; opacity:.7; }
        #card-to-name  { font-size:.8rem; font-weight:600; opacity:.88; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        #card-msg      { font-size:.68rem; line-height:1.45; opacity:.72; text-align:center; white-space:pre-wrap; word-break:break-word; min-height:28px; max-height:60px; overflow:hidden; margin:3px 0; }
        #card-from     { font-family:'Brush Script MT',cursive; font-size:.95rem; text-align:right; opacity:.72; }
    </style>
</head>

<body id="preview-body"
      class="antialiased w-full overflow-x-hidden"
      style="background:#4dd0e1;">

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

    <section class="w-full py-6 sm:py-10">
        <div class="w-full flex flex-col items-center text-center px-4 gap-6 sm:gap-8">

            
            <div class="a1">
                <h1 id="page-title"
                    class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white drop-shadow"
                    style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                    <?php echo e(__('Your Bouquet is Ready!')); ?>

                </h1>
                <p id="page-subtitle" class="text-sm sm:text-base text-white/80 mt-2 font-medium drop-shadow-sm">
                    <?php echo e(__("Here's your beautiful creation")); ?>

                </p>
            </div>

            
            <div class="a2 flex justify-center">
                <div id="bouquet-scene">
                    
                    
                    
                    <div id="card-wrap">
                        <div id="card-inner">
                            <div class="corner c-tl" id="c-tl"></div>
                            <div class="corner c-tr" id="c-tr"></div>
                            <div class="corner c-bl" id="c-bl"></div>
                            <div class="corner c-br" id="c-br"></div>
                            <span id="card-to-label"><?php echo e(__('To:')); ?></span>
                            <p id="card-to-name">&nbsp;</p>
                            <p id="card-msg"></p>
                            <p id="card-from"><?php echo e(__('With love, ...')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="a3 w-full max-w-sm flex flex-col items-center gap-3">
                <p class="text-sm text-white/90 font-medium drop-shadow-sm"><?php echo e(__('Share this link with your special someone')); ?></p>
                <div class="w-full flex items-center gap-2 rounded-full border-2 border-white/50
                            bg-white/70 backdrop-blur-sm px-4 py-2.5 shadow-sm">
                    <input id="share-link" type="text" readonly
                           value="<?php echo e(url('/bouquet/preview')); ?>"
                           class="flex-1 text-xs text-[#6d4c5e] bg-transparent outline-none truncate cursor-default"/>
                    <button onclick="copyLink()" title="<?php echo e(__('Copy link')); ?>"
                            class="shrink-0 text-[#8b5cf6] hover:text-[#6d2857] transition-colors">
                        <svg id="icon-copy" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"/>
                        </svg>
                        <svg id="icon-check" class="h-4 w-4 hidden text-emerald-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </button>
                </div>
            </div>

            
            <div class="a4 w-full max-w-sm flex flex-col items-center gap-4">
                <div class="w-full flex items-center justify-between rounded-2xl bg-white/85 backdrop-blur-sm px-5 py-3 shadow-sm">
                    <span class="text-sm font-semibold text-[#6d4c5e]"><?php echo e(__('Total')); ?></span>
                    <span id="bouquet-price" class="text-lg font-bold text-[#8b5cf6] tabular-nums"></span>
                </div>
                <button type="button" onclick="buyNow()"
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full
                               text-sm font-semibold text-white bg-[#8b5cf6] hover:bg-[#7c3aed]
                               shadow-[0_8px_20px_rgba(139,92,246,0.3)] hover:-translate-y-0.5 transition-all">
                    <?php echo e(__('Buy Now')); ?>

                </button>
            </div>

            
            <div class="a4 flex flex-col sm:flex-row items-center gap-3 w-full max-w-sm">
                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full
                          text-sm font-semibold text-[#6d2857]
                          bg-white/90 border-2 border-white/60 hover:bg-white
                          shadow-md hover:-translate-y-0.5 transition-all">
                    <?php echo e(__('Create Another Bouquet')); ?>

                </a>
                <a href="<?php echo e(route('shop')); ?>"
                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full
                          text-sm font-semibold text-[#6d2857]
                          bg-white/90 border-2 border-white/60 hover:bg-white
                          shadow-md hover:-translate-y-0.5 transition-all">
                    <?php echo e(__('Shop Real Flowers')); ?> ðŸŒ¸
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
    (function () {
        var base = window.location.origin;
        var GP   = base + '/images/grocery/';

        var scene = document.getElementById('bouquet-scene');
        var CX = 240;   // horizontal centre of 480px canvas

        /* Peta key => URL gambar bunga aktif, dikelola admin toko. */
        var flowerMap = <?php echo json_encode($flowerImages, 15, 512) ?>;

        var flower   = sessionStorage.getItem('gb_flower');
        var flowers  = JSON.parse(sessionStorage.getItem('gb_flowers') || '[]');
        var greenery = sessionStorage.getItem('gb_greenery') || 'leafy';
        var arr      = flowers.length ? flowers : (flower ? [flower] : ['rose','lily','daisy']);

        /* â”€â”€ Helper â”€â”€ */
        function place(src, opt) {
            var img = new Image();
            img.src = src;
            var flip = opt.fx ? ' scaleX(-1)' : '';
            img.style.cssText = [
                'position:absolute',
                'width:'  + opt.w + 'px',
                'height:' + opt.h + 'px',
                'left:'   + (opt.x - opt.w / 2) + 'px',
                'top:'    + (opt.y - opt.h / 2) + 'px',
                'transform:rotate(' + (opt.r || 0) + 'deg)' + flip,
                'z-index:' + (opt.z || 1),
                'object-fit:contain',
                'filter:drop-shadow(0 4px 10px rgba(0,0,0,.15))',
            ].join(';');
            scene.insertBefore(img, document.getElementById('card-wrap'));
        }

        /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         * 1. GREENERY â€” tampak seperti referensi pink:
         *    - 1 greenery type â†’ 2 tangkai tegak (kiri+kanan, V-shape)
         *      + 1-2 tangkai rebah di bawah sebagai alas
         *    - 2+ types  â†’ tetap 2 tegak (dari type berbeda), alas dari type pertama
         *
         *    Semua greenery ada di BELAKANG bunga (z 1-5)
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

        var gKeys = greenery.split(',').map(function(k){ return k.trim(); }).filter(Boolean);
        if (!gKeys.length) gKeys = ['leafy'];

        /*
         * Posisi daun: anchor di "pangkal" bouquet ~y=295
         * Kiri tegak : cxâ‰ˆ175, cyâ‰ˆ145, rotate â‰ˆ -15Â° (miring sedikit ke kiri)
         * Kanan tegak: cxâ‰ˆ305, cyâ‰ˆ145, rotate â‰ˆ  15Â° (mirror)
         * Alas kiri  : cxâ‰ˆ155, cyâ‰ˆ255, rotate â‰ˆ -40Â° (rebah ke kiri)
         * Alas kanan : cxâ‰ˆ325, cyâ‰ˆ255, rotate â‰ˆ  40Â°
         *
         * Ukuran disesuaikan per jenis:
         *   leafy / ferm: tall and narrow â†’ w kecil, h besar
         *   eucalyptus  : lebih lebar
         *   willow      : droopy, putar lebih besar
         */
        // Each greenery asset already contains a complete foliage arrangement.
        var greeneryMap = {
            leafy: 'leafy.png',
            ferm: 'ferm.png',
            eucalyptus: 'eucalyptus.png',
            willow: 'willow.png',
        };
        var greeneryImage = greeneryMap[gKeys[0]] || greeneryMap.leafy;
        place(GP + greeneryImage, { x: CX, y: 175, w: 360, h: 360, z: 2 });


        /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         * 2. BUNGA â€” di DEPAN daun (z 10-18)
         *    Arc horizontal, bunga tengah paling besar + paling tinggi
         *    Jumlah bunga 1-8:
         *      1  â†’ tengah saja
         *      2  â†’ kiri-kanan sejajar
         *      3  â†’ kiri, tengah (naik), kanan
         *      4+ â†’ mirip referensi pink: bertumpuk organik
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

        var n = Math.min(arr.length, 8);

        /*
         * Preset posisi untuk tiap N bunga.
         * Semua koordinat relatif ke canvas 480Ã—520.
         * Bouquet "duduk" di yâ‰ˆ220-280, kartu mulai yâ‰ˆ300.
         *
         * Properti: x, y, w (size), r (rotate), z
         */
        var presets = {
            1: [
                { x: CX,  y: 230, w: 130, r:  0, z: 14 },
            ],
            2: [
                { x: 195, y: 240, w: 115, r: -8, z: 13 },
                { x: 285, y: 240, w: 115, r:  8, z: 13 },
            ],
            3: [
                { x: 160, y: 255, w: 105, r:-12, z: 12 },
                { x: CX,  y: 220, w: 128, r:  0, z: 14 },
                { x: 320, y: 255, w: 105, r: 12, z: 12 },
            ],
            4: [
                { x: 138, y: 258, w:  95, r:-18, z: 11 },
                { x: 200, y: 232, w: 115, r: -6, z: 13 },
                { x: 268, y: 232, w: 115, r:  6, z: 13 },
                { x: 332, y: 258, w:  95, r: 18, z: 11 },
            ],
            5: [
                { x: 118, y: 262, w:  88, r:-22, z: 10 },
                { x: 182, y: 240, w: 108, r: -8, z: 12 },
                { x: CX,  y: 218, w: 128, r:  0, z: 14 },
                { x: 298, y: 240, w: 108, r:  8, z: 12 },
                { x: 362, y: 262, w:  88, r: 22, z: 10 },
            ],
            6: [
                { x: 108, y: 265, w:  85, r:-25, z: 10 },
                { x: 168, y: 245, w: 100, r:-12, z: 12 },
                { x: 222, y: 225, w: 118, r: -4, z: 14 },
                { x: 278, y: 225, w: 118, r:  4, z: 14 },
                { x: 332, y: 245, w: 100, r: 12, z: 12 },
                { x: 390, y: 265, w:  85, r: 25, z: 10 },
            ],
            7: [
                { x:  95, y: 268, w:  80, r:-28, z:  9 },
                { x: 150, y: 250, w:  94, r:-16, z: 11 },
                { x: 200, y: 232, w: 108, r: -7, z: 13 },
                { x: CX,  y: 215, w: 126, r:  0, z: 15 },
                { x: 300, y: 232, w: 108, r:  7, z: 13 },
                { x: 352, y: 250, w:  94, r: 16, z: 11 },
                { x: 405, y: 268, w:  80, r: 28, z:  9 },
            ],
            8: [
                { x:  85, y: 270, w:  76, r:-30, z:  9 },
                { x: 135, y: 253, w:  88, r:-18, z: 11 },
                { x: 182, y: 237, w: 100, r: -9, z: 12 },
                { x: 224, y: 220, w: 116, r: -2, z: 14 },
                { x: 268, y: 220, w: 116, r:  2, z: 14 },
                { x: 310, y: 237, w: 100, r:  9, z: 12 },
                { x: 357, y: 253, w:  88, r: 18, z: 11 },
                { x: 408, y: 270, w:  76, r: 30, z:  9 },
            ],
        };

        var layout = presets[n] || presets[3];
        arr.slice(0, n).forEach(function(key, i) {
            if (!flowerMap[key]) return;
            var p = layout[i];
            place(flowerMap[key], { x: p.x, y: p.y, w: p.w, h: p.w, r: p.r, z: p.z });
        });

        /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         * 3. BACKGROUND THEME
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
        var body     = document.getElementById('preview-body');
        var themeBg  = sessionStorage.getItem('gb_theme_bg');
        var themeKey = sessionStorage.getItem('gb_theme') || '';

        /* Setiap tema punya pola gerak berbeda agar background terasa bervariasi */
        var themeAnim = {
            'soft-blush':      'bgShiftX 9s ease-in-out infinite',
            'midnight-garden': 'bgLoop 18s ease-in-out infinite',
            'golden-hour':     'bgDiagonal 10s ease-in-out infinite',
            'lavender-dream':  'bgBreathe 12s ease-in-out infinite',
            'spring-meadow':   'bgShiftY 13s ease-in-out infinite',
            'starlit-night':   'bgLoop 20s ease-in-out infinite',
            'rose-mist':       'bgBreathe 11s ease-in-out infinite',
            'ocean-breeze':    'bgShiftX 12s ease-in-out infinite',
            'sunset-glow':     'bgDiagonal 9s ease-in-out infinite',
            'cherry-blossom':  'bgShiftX 10s ease-in-out infinite',
        };

        if (themeBg) {
            body.style.background = themeBg;
            body.classList.add('animated-theme');
            body.style.animation = themeAnim[themeKey] || 'bgLoop 16s ease-in-out infinite';
        }

        /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         * 4. CARD STYLE
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
        var cardInner = document.getElementById('card-inner');
        var cardBg    = sessionStorage.getItem('gb_card_bg');
        var cardColor = sessionStorage.getItem('gb_card_color');
        var cardClass = sessionStorage.getItem('gb_card_class');

        if (cardBg && cardColor) {
            cardInner.style.background  = cardBg;
            cardInner.style.color       = cardColor;
            cardInner.style.borderColor = 'rgba(255,255,255,.5)';
        }
        if (cardClass === 'style-watercolor') {
            ['c-tl','c-tr','c-bl','c-br'].forEach(function(id) {
                document.getElementById(id).style.display = 'block';
            });
        }

        /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         * 5. CARD MESSAGE
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
        var recipient = sessionStorage.getItem('gb_recipient') || '<?php echo e(__("Someone")); ?>';
        var message   = sessionStorage.getItem('gb_message')   || '';
        var sender    = sessionStorage.getItem('gb_sender')    || '<?php echo e(__("My Love")); ?>';

        document.getElementById('card-to-name').textContent = recipient;
        var msgEl = document.getElementById('card-msg');
        if (message.indexOf('<') !== -1) {
            msgEl.innerHTML = message;
        } else {
            msgEl.textContent = message;
        }
        document.getElementById('card-from').textContent = '<?php echo e(__("With love,")); ?> ' + sender;

        /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         * 6. SAVE TO GALLERY
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
        <?php if(auth()->guard()->check()): ?>
        if (!sessionStorage.getItem('gb_bouquet_saved')) {
            fetch('<?php echo e(route("bouquet.save")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept':       'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    flower:     flower,
                    flowers:    arr,
                    flower_img: flowerMap[flower] || '',
                    greenery:   greenery,
                    card_style: sessionStorage.getItem('gb_card_style') || '',
                    theme:      themeKey,
                    recipient:  recipient,
                    message:    message,
                    sender:     sender,
                }),
            })
            .then(function(r){ return r.ok ? r.json() : null; })
            .then(function(d){
                if (d && d.saved) {
                    sessionStorage.setItem('gb_bouquet_saved', d.slug);
                    document.getElementById('share-link').value = d.share_url;
                }
            });
        }
        <?php endif; ?>

        /* Harga: Rp 4.000 / bunga, dibatasi maksimal Rp 25.000. */
        var flowerCount = arr.length || 1;
        var totalPrice  = Math.min(flowerCount * <?php echo e(\App\Models\DigitalBouquet::PRICE_PER_FLOWER); ?>, <?php echo e(\App\Models\DigitalBouquet::MAX_PRICE); ?>);
        var priceEl     = document.getElementById('bouquet-price');
        if (priceEl) {
            priceEl.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
        }

        /* Tombol "Beli Sekarang": kirim data buket lalu langsung ke checkout. */
        window.buyNow = function () {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route('bouquet.buy')); ?>';
            form.style.display = 'none';

            function addField(name, value) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = (value === null || value === undefined) ? '' : value;
                form.appendChild(input);
            }

            addField('_token', document.querySelector('meta[name="csrf-token"]').content);
            addField('slug', sessionStorage.getItem('gb_bouquet_saved') || '');
            addField('flower', flower);
            arr.forEach(function (key) { addField('flowers[]', key); });
            addField('flower_img', flowerMap[flower] || '');
            addField('greenery', greenery);
            addField('card_style', sessionStorage.getItem('gb_card_style') || '');
            addField('theme', themeKey);
            addField('recipient', recipient);
            addField('message', message);
            addField('sender', sender);

            document.body.appendChild(form);
            form.submit();
        };

    })();

    function copyLink() {
        var input = document.getElementById('share-link');
        navigator.clipboard.writeText(input.value).then(function() {
            document.getElementById('icon-copy').classList.add('hidden');
            document.getElementById('icon-check').classList.remove('hidden');
            setTimeout(function() {
                document.getElementById('icon-copy').classList.remove('hidden');
                document.getElementById('icon-check').classList.add('hidden');
            }, 2000);
        }).catch(function() {
            input.select();
            document.execCommand('copy');
        });
    }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/bouquet-preview.blade.php ENDPATH**/ ?>