<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Bouquet is Ready — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <style>
        @keyframes floatUp {
            0%   { opacity:0; transform: translateY(30px) scale(0.95); }
            100% { opacity:1; transform: translateY(0) scale(1); }
        }
        .animate-float-up { animation: floatUp 0.7s ease forwards; }
        .animate-float-up-delay { animation: floatUp 0.7s ease 0.2s forwards; opacity:0; }
        .animate-float-up-delay2 { animation: floatUp 0.7s ease 0.4s forwards; opacity:0; }
    </style>
</head>
<body class="bg-gradient-to-b from-[#f0e9ff] via-[#f5eeff] to-[#ede4ff]
             antialiased min-h-screen w-full overflow-x-hidden">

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

    <div class="mt-40">
</div>

    <section class="w-full py-10 sm:py-14 lg:py-20">
        <div class="w-full max-w-lg mx-auto px-4 flex flex-col items-center text-center gap-6">

            
            <div class="animate-float-up">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#6d2857]"
                    style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                    Your Bouquet is Ready
                </h1>
                <p class="text-sm sm:text-base text-[#8b7aa0] mt-2 font-medium">
                    Here's your beautiful creation
                </p>
            </div>

            
            <div class="animate-float-up-delay">
                <img src="<?php echo e(asset('images/landing/buket_2.png')); ?>"
                     alt="Your Bouquet"
                     id="bouquet-img"
                     class="w-48 sm:w-56 lg:w-64 h-auto object-contain drop-shadow-xl"/>
            </div>

            
            <div class="animate-float-up-delay2 w-full max-w-[300px] sm:max-w-[340px]">
                <div class="w-full rounded-2xl border-2 border-[#e0d0f0] bg-white
                            shadow-[0_16px_40px_rgba(109,40,87,0.15)] p-6 sm:p-8
                            flex flex-col gap-4 text-left">
                    
                    <p class="text-base text-[#6d2857] italic"
                       style="font-family:'Brush Script MT','Segoe Script',cursive; font-size:20px;">
                        To <span id="preview-to" class="font-semibold">Someone</span>
                    </p>

                    
                    <p id="preview-message"
                       class="text-sm text-[#8b5cf6] leading-relaxed text-center italic min-h-[60px]">
                        Your message will appear here...
                    </p>

                    
                    <p id="preview-from"
                       class="text-right text-[#c08565] italic"
                       style="font-family:'Brush Script MT','Segoe Script',cursive; font-size:20px;">
                        My Love
                    </p>
                </div>
            </div>

            
            <div class="w-full max-w-[340px] border-t border-[#ddd0ee]"></div>

            
            <div class="w-full max-w-[340px] flex flex-col items-center gap-3">
                <p class="text-sm text-[#6d2857] font-medium">
                    Share this link with your special someone
                </p>
                <div class="w-full flex items-center gap-2 rounded-full border-2 border-[#d8c8f0]
                            bg-white px-4 py-2.5 shadow-sm">
                    <input id="share-link"
                           type="text"
                           readonly
                           value="<?php echo e(url('/bouquet/preview')); ?>"
                           class="flex-1 text-xs text-[#8b7aa0] bg-transparent outline-none truncate cursor-default"/>
                    <button onclick="copyLink()"
                            title="Copy link"
                            class="shrink-0 text-[#8b5cf6] hover:text-[#6d2857] transition-colors">
                        <svg id="icon-copy" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"/>
                        </svg>
                        <svg id="icon-check" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden text-emerald-500"
                             fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </button>
                </div>
            </div>

            
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full max-w-[340px] mt-2">
                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="w-full inline-flex items-center justify-center gap-2 px-8 py-3 rounded-full
                          text-sm font-semibold text-white
                          bg-[#6d2857] hover:bg-[#8b3a6e]
                          shadow-[0_8px_20px_rgba(109,40,87,0.30)]
                          hover:-translate-y-0.5 transition-all duration-200">
                    Create Another Bouquet
                </a>
                <a href="<?php echo e(route('cart')); ?>"
                   class="w-full inline-flex items-center justify-center gap-2 px-8 py-3 rounded-full
                          text-sm font-semibold text-[#6d2857]
                          bg-white border-2 border-[#8b5cf6] hover:bg-[#ede9fe]
                          shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    Add to Cart 🛒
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
        // Retrieve saved selections from sessionStorage / localStorage
        (function () {
            const toEl      = document.getElementById('preview-to');
            const msgEl     = document.getElementById('preview-message');
            const fromEl    = document.getElementById('preview-from');
            const imgEl     = document.getElementById('bouquet-img');

            // Read from sessionStorage keys set by earlier steps
            const recipient = sessionStorage.getItem('gb_recipient') || 'Someone';
            const message   = sessionStorage.getItem('gb_message')   || 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis';
            const sender    = sessionStorage.getItem('gb_sender')    || 'My Love';
            const flower    = sessionStorage.getItem('gb_flower');

            toEl.textContent   = recipient;
            msgEl.textContent  = message;
            fromEl.textContent = sender;

            // Map flower key to image
            const flowerMap = {
                'rose':      'mawar.png',
                'lily':      'lily.png',
                'tulip':     'buket_6.png',
                'matahari':  'buket_5.png',
                'anyelir':   'buket_1.png',
                'hydrangea': 'buket_2.png',
                'orchid':    'buket_3.png',
                'daisy':     'buket_4.png',
            };
            if (flower && flowerMap[flower]) {
                imgEl.src = '<?php echo e(asset("images/landing/")); ?>' + flowerMap[flower];
            }
        })();

        function copyLink() {
            const input = document.getElementById('share-link');
            navigator.clipboard.writeText(input.value).then(function () {
                document.getElementById('icon-copy').classList.add('hidden');
                document.getElementById('icon-check').classList.remove('hidden');
                setTimeout(function () {
                    document.getElementById('icon-copy').classList.remove('hidden');
                    document.getElementById('icon-check').classList.add('hidden');
                }, 2000);
            }).catch(function () {
                input.select();
                document.execCommand('copy');
            });
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/bouquet-preview.blade.php ENDPATH**/ ?>