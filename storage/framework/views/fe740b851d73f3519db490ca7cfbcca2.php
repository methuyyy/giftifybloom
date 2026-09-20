<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="bg-gradient-to-br from-[#f7efff] via-[#fbf6ff] to-[#fff5f0] antialiased min-h-screen w-full overflow-x-hidden relative"
      data-ongkir="<?php echo e($ongkir); ?>">

    
    <svg xmlns="http://www.w3.org/2000/svg"
         class="absolute top-24 left-2 w-16 sm:w-24 lg:w-36 opacity-30 pointer-events-none"
         viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.3"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 2c1.5 3.5 4 4 4 7a4 4 0 0 1-8 0c0-3 2.5-3.5 4-7z"/>
        <path d="M12 9v13"/>
        <path d="M5 12c1-1.5 2.5-1.5 3.5 0M19 12c-1-1.5-2.5-1.5-3.5 0"/>
        <path d="M7.5 14c1-1.5 2-1 2.5 0M16.5 14c-1-1.5-2-1-2.5 0"/>
    </svg>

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
    <div class="mt-40"></div>

    
    <?php if(session('success')): ?>
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 mb-4">
            <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        </div>
    <?php endif; ?>

    
    <?php if(auth()->guard()->guest()): ?>
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 mb-5">
            <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-700 text-sm font-medium px-4 py-3 rounded-xl">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
                <span>
                    Kamu belum login. Keranjang ini hanya tersimpan sementara.
                    <a href="<?php echo e(route('login')); ?>" class="underline font-bold hover:text-amber-900">Login</a>
                    agar keranjang tersimpan permanen.
                </span>
            </div>
        </div>
    <?php endif; ?>

    <section class="w-full relative py-8 sm:py-10 lg:py-14 z-10">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
            <div class="w-full grid grid-cols-1 lg:grid-cols-[1.4fr_0.9fr] gap-6 sm:gap-8 lg:gap-10 items-start">

                
                <div class="w-full flex flex-col gap-6">

                    <div id="cart-items" class="w-full flex flex-col gap-5 sm:gap-6">

                        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <article
                                class="cart-item group w-full bg-white/80 backdrop-blur-sm border border-[#ecdfff]
                                       rounded-3xl p-4 sm:p-5 lg:p-6
                                       shadow-[0_14px_36px_rgba(109,40,87,0.08)] transition-all duration-200"
                                data-id="<?php echo e($item['id']); ?>"
                                data-price="<?php echo e($item['price']); ?>"
                            >
                                <div class="w-full flex items-start gap-4 sm:gap-5 lg:gap-6">

                                    
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 lg:w-32 lg:h-32 shrink-0 rounded-2xl
                                                bg-gradient-to-b from-[#8c52a5] to-[#6e3787] p-2.5 sm:p-3
                                                shadow-[0_10px_22px_rgba(109,40,87,0.22)] overflow-hidden">
                                        <?php if($item['img']): ?>
                                            <img src="<?php echo e($item['img']); ?>"
                                                 alt="<?php echo e($item['name']); ?>"
                                                 class="w-full h-full object-contain drop-shadow-md"/>
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="h-10 w-10 text-white/60" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex-1 min-w-0 flex flex-col gap-3 sm:gap-4">
                                        <div class="w-full flex items-start justify-between gap-3">
                                            <div class="flex flex-col gap-1 min-w-0">
                                                <h3 class="text-xl sm:text-2xl font-extrabold text-[#6d2857] tracking-tight leading-tight">
                                                    <?php echo e($item['name']); ?>

                                                </h3>
                                                <?php if($item['tag']): ?>
                                                    <p class="text-sm sm:text-base text-[#8b5cf6] font-medium">
                                                        <?php echo e($item['tag']); ?>

                                                    </p>
                                                <?php endif; ?>
                                            </div>

                                            
                                            <form method="POST"
                                                  action="<?php echo e(route('cart.remove', $item['id'])); ?>"
                                                  class="shrink-0">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit"
                                                        class="mt-1 w-8 h-8 rounded-full inline-flex items-center justify-center
                                                               text-gray-400 hover:text-[#b91c1c] hover:bg-red-50 transition-colors"
                                                        aria-label="Hapus item">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                         stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>

                                        <div class="w-full flex flex-wrap items-center justify-between gap-4 sm:gap-5">
                                            <p class="text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#6d2857] tracking-wide leading-none">
                                                Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?>

                                            </p>

                                            
                                            <form method="POST"
                                                  action="<?php echo e(route('cart.update', $item['id'])); ?>"
                                                  class="qty-form">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="qty" class="qty-hidden" value="<?php echo e($item['qty']); ?>"/>
                                                <div class="qty-control flex items-center border-2 border-[#d9c7ee] rounded-full bg-white overflow-hidden shadow-sm">
                                                    <button type="button"
                                                            class="qty-minus w-11 h-10 sm:w-12 sm:h-11 inline-flex items-center justify-center
                                                                   text-[#6d2857] hover:bg-[#f5edff] transition-colors text-xl sm:text-2xl font-bold
                                                                   disabled:opacity-40 disabled:cursor-not-allowed"
                                                            aria-label="Kurang"
                                                            <?php echo e($item['qty'] <= 1 ? 'disabled' : ''); ?>>
                                                        &minus;
                                                    </button>
                                                    <span class="qty-value w-10 sm:w-12 h-10 sm:h-11 inline-flex items-center justify-center
                                                                  text-base sm:text-lg font-bold text-[#3d1f48] tabular-nums select-none">
                                                        <?php echo e($item['qty']); ?>

                                                    </span>
                                                    <button type="button"
                                                            class="qty-plus w-11 h-10 sm:w-12 sm:h-11 inline-flex items-center justify-center
                                                                   text-[#6d2857] hover:bg-[#f5edff] transition-colors text-xl sm:text-2xl font-bold"
                                                            aria-label="Tambah">
                                                        +
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 pt-4 border-t border-[#ecdfff] flex items-end justify-between">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs sm:text-sm font-semibold text-gray-700 tracking-wide">
                                            Estimasi Total
                                        </span>
                                        <p class="item-estimate text-xl sm:text-2xl font-extrabold text-[#6d2857] tracking-wide leading-none">
                                            Rp <?php echo e(number_format($item['price'] * $item['qty'], 0, ',', '.')); ?>

                                        </p>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="w-full flex flex-col items-center justify-center py-16 text-center gap-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-[#d9c7ee]" fill="none"
                                     stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                </svg>
                                <p class="text-lg font-bold text-[#6d2857]">Keranjangmu masih kosong 🌸</p>
                                <p class="text-sm text-gray-500">Yuk pilih buket favoritmu!</p>
                                <a href="<?php echo e(route('shop')); ?>"
                                   class="mt-2 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed]
                                          text-white font-bold text-sm px-6 py-3 transition-all">
                                    Shop Now
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>

                    
                    <?php if($items->isNotEmpty()): ?>
                        <footer class="w-full bg-white/60 backdrop-blur-sm rounded-3xl border border-[#ecdfff] px-4 sm:px-8 py-5 sm:py-6 mt-2">
                            <div class="w-full flex items-center justify-center gap-3 sm:gap-5 text-[#6d2857]">
                                <span class="h-px bg-[#d9c7ee] flex-1 max-w-[220px]"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 21s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 11c0 5.65-7 10-7 10z"/>
                                </svg>
                                <p class="text-base sm:text-xl lg:text-[26px] font-semibold italic leading-snug text-center"
                                   style="font-family:'Brush Script MT','Segoe Script',cursive;">
                                    Perfect Gift for Loved Ones
                                </p>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 21s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 11c0 5.65-7 10-7 10z"/>
                                </svg>
                                <span class="h-px bg-[#d9c7ee] flex-1 max-w-[220px]"></span>
                            </div>
                        </footer>
                    <?php endif; ?>

                </div>

                
                <aside class="w-full flex flex-col gap-6 lg:sticky lg:top-6">
                    <div class="w-full bg-[#f3e9ff]/80 backdrop-blur-sm rounded-3xl border border-[#eaddf9]
                                shadow-[0_14px_34px_rgba(109,40,87,0.08)] p-5 sm:p-6 lg:p-7">

                        <h2 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-[#6d2857] mb-5 tracking-tight">
                            Ringkasan Pesanan
                        </h2>

                        <div class="w-full space-y-4 border-b border-[#d9c7ee] pb-5">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm sm:text-base text-gray-700 font-medium">
                                    Subtotal (<span id="count-items"><?php echo e($items->sum('qty')); ?></span> item)
                                </span>
                                <span id="subtotal" class="text-sm sm:text-base font-bold text-[#6d2857] tabular-nums">
                                    Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?>

                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm sm:text-base text-gray-700 font-medium">Ongkos Kirim</span>
                                <span class="text-sm sm:text-base font-bold text-[#6d2857] tabular-nums">
                                    Rp <?php echo e(number_format($ongkir, 0, ',', '.')); ?>

                                </span>
                            </div>
                        </div>

                        <div class="flex items-end justify-between gap-4 mt-5 mb-7">
                            <span class="text-base sm:text-lg font-bold text-[#6d2857] tracking-wide">Total Estimasi</span>
                            <span id="grand-total" class="text-2xl sm:text-3xl lg:text-[36px] font-extrabold text-[#6d2857] tracking-wide leading-none tabular-nums">
                                Rp <?php echo e(number_format($grand, 0, ',', '.')); ?>

                            </span>
                        </div>

                        
                        <form method="POST" action="<?php echo e(route('cart.catatan')); ?>" id="form-catatan" class="mb-6">
                            <?php echo csrf_field(); ?>
                            <div class="flex items-center gap-2 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#6d2857]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                </svg>
                                <h3 class="text-base sm:text-lg font-bold text-[#6d2857]">Catatan Pesanan</h3>
                            </div>
                            <textarea name="catatan" id="catatan" rows="4" maxlength="500"
                                      placeholder="Tulis catatan untuk pesanan ini..."
                                      class="w-full px-4 sm:px-5 py-3.5 rounded-2xl bg-white/90 border border-[#eaddf9]
                                             text-[#2d1532] text-xs sm:text-sm placeholder:text-[#b3a7c2]
                                             focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/50 focus:border-[#8b5cf6]
                                             transition-all resize-y shadow-sm leading-relaxed"><?php echo e($catatan); ?></textarea>
                            <p id="catatan-status" class="text-[11px] text-[#a18bb5] mt-1 h-4"></p>
                        </form>

                        
                        <div class="w-full flex flex-col gap-3 mb-7">
                            <div class="flex items-center gap-2 mb-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#6d2857]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                                </svg>
                                <h3 class="text-base sm:text-lg font-bold text-[#6d2857]">Metode Pembayaran</h3>
                            </div>

                            <?php $__currentLoopData = [
                                ['value' => 'voucher',  'label' => 'Voucher'],
                                ['value' => 'transfer', 'label' => 'Transfer Bank'],
                                ['value' => 'ewallet',  'label' => 'E-Wallet'],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="payment-label w-full flex items-center gap-3 rounded-2xl border-2 px-4 sm:px-5 py-3.5 cursor-pointer transition-colors shadow-sm
                                              <?php echo e($i === 0 ? 'border-[#d9c7ee] bg-[#efe4ff]' : 'border-[#e8dff5] bg-white/60 hover:bg-[#f5edff]'); ?>">
                                    <input type="radio" name="payment" value="<?php echo e($pm['value']); ?>"
                                           class="payment-radio sr-only" <?php echo e($i === 0 ? 'checked' : ''); ?>/>
                                    <span class="relative inline-flex w-5 h-5 rounded-full border-2 items-center justify-center shrink-0
                                                  <?php echo e($i === 0 ? 'border-[#8b5cf6]' : 'border-[#c6b6e1]'); ?>">
                                        <span class="inline-block w-2.5 h-2.5 rounded-full transition-colors
                                                      <?php echo e($i === 0 ? 'bg-[#6d2857]' : 'bg-transparent'); ?>"></span>
                                    </span>
                                    <span class="text-sm sm:text-base font-semibold <?php echo e($i === 0 ? 'text-[#6d2857]' : 'text-[#6b5a76]'); ?>">
                                        <?php echo e($pm['label']); ?>

                                    </span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        
                        <?php if($items->isNotEmpty()): ?>
                            <a href="<?php echo e(route('checkout')); ?>"
                               class="w-full inline-flex items-center justify-center gap-2 rounded-full
                                      bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#7c50b3]
                                      text-white font-bold text-base sm:text-lg tracking-wide
                                      py-4 sm:py-[18px] px-6 sm:px-8
                                      shadow-[0_18px_38px_rgba(109,40,87,0.32)]
                                      hover:shadow-[0_22px_44px_rgba(109,40,87,0.42)]
                                      hover:-translate-y-0.5 active:translate-y-0
                                      transition-all duration-200">
                                <span>Check Out</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none"
                                     stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                            </a>
                        <?php else: ?>
                            <button disabled
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-full
                                           bg-[#d4c5f0] text-white font-bold text-base sm:text-lg tracking-wide
                                           py-4 sm:py-[18px] px-6 sm:px-8 cursor-not-allowed opacity-60">
                                <span>Check Out</span>
                            </button>
                        <?php endif; ?>

                    </div>
                </aside>

            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const ongkir       = Number(document.body.dataset.ongkir) || 0;
        const cartWrap     = document.getElementById('cart-items');
        const countItemsEl = document.getElementById('count-items');
        const subtotalEl   = document.getElementById('subtotal');
        const grandEl      = document.getElementById('grand-total');

        function formatRp(v) {
            return 'Rp ' + Number(v).toLocaleString('id-ID');
        }

        function recompute() {
            let subtotal = 0, totalQty = 0;
            cartWrap.querySelectorAll('.cart-item').forEach(function (art) {
                const price   = Number(art.dataset.price) || 0;
                const qtyEl   = art.querySelector('.qty-value');
                const estEl   = art.querySelector('.item-estimate');
                const qty     = parseInt(qtyEl.textContent.trim(), 10) || 1;
                estEl.textContent = formatRp(price * qty);
                subtotal  += price * qty;
                totalQty  += qty;
            });
            if (countItemsEl) countItemsEl.textContent = totalQty;
            if (subtotalEl)   subtotalEl.textContent   = formatRp(subtotal);
            if (grandEl)      grandEl.textContent      = formatRp(subtotal + ongkir);
        }

        // Qty +/- → update hidden input dan submit form
        cartWrap.addEventListener('click', function (e) {
            const art = e.target.closest('.cart-item');
            if (!art) return;

            const minusBtn = e.target.closest('.qty-minus');
            const plusBtn  = e.target.closest('.qty-plus');

            if (minusBtn || plusBtn) {
                const qtyEl    = art.querySelector('.qty-value');
                const minusEl  = art.querySelector('.qty-minus');
                const hiddenEl = art.querySelector('.qty-hidden');
                const form     = art.querySelector('.qty-form');

                let qty = parseInt(qtyEl.textContent.trim(), 10) || 1;
                qty = minusBtn ? Math.max(1, qty - 1) : qty + 1;

                qtyEl.textContent  = qty;
                hiddenEl.value     = qty;
                minusEl.disabled   = qty <= 1;

                recompute();

                // Debounce server update 600 ms
                clearTimeout(art._debounce);
                art._debounce = setTimeout(function () {
                    form.submit();
                }, 600);
            }
        });

        recompute();

        // Payment radio styling
        document.querySelectorAll('.payment-radio').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.querySelectorAll('.payment-label').forEach(function (lbl) {
                    const r   = lbl.querySelector('.payment-radio');
                    const dot = lbl.querySelector('span span');
                    const txt = lbl.querySelector('span:last-child');
                    if (r.checked) {
                        lbl.classList.replace('bg-white/60', 'bg-[#efe4ff]');
                        lbl.classList.replace('border-[#e8dff5]', 'border-[#d9c7ee]');
                        dot.classList.replace('bg-transparent', 'bg-[#6d2857]');
                        txt.classList.replace('text-[#6b5a76]', 'text-[#6d2857]');
                    } else {
                        lbl.classList.replace('bg-[#efe4ff]', 'bg-white/60');
                        lbl.classList.replace('border-[#d9c7ee]', 'border-[#e8dff5]');
                        dot.classList.replace('bg-[#6d2857]', 'bg-transparent');
                        txt.classList.replace('text-[#6d2857]', 'text-[#6b5a76]');
                    }
                });
            });
        });

        // Auto-save catatan (debounce 1s)
        const catatanEl = document.getElementById('catatan');
        const catatanStatus = document.getElementById('catatan-status');
        if (catatanEl) {
            catatanEl.addEventListener('input', function () {
                clearTimeout(catatanEl._save);
                catatanStatus.textContent = 'Mengetik...';
                catatanEl._save = setTimeout(function () {
                    const form = document.getElementById('form-catatan');
                    const data = new FormData(form);
                    fetch(form.action, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (r) { return r.json(); })
                        .then(function () { catatanStatus.textContent = '✓ Tersimpan'; })
                        .catch(function () { catatanStatus.textContent = ''; });
                }, 1000);
            });
        }
    });
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/cart.blade.php ENDPATH**/ ?>