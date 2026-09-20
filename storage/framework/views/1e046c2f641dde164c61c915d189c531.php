<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($product->nama); ?> — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="bg-gradient-to-br from-[#f7efff] via-[#fbf6ff] to-[#fff5f0] antialiased min-h-screen w-full overflow-x-hidden">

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

    <style>
        .thumb-active { border-color: #8b5cf6 !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>

    
    <?php
        $inWishlist = Auth::check()
            ? \App\Models\Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
            : false;
    ?>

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

    
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16 py-3">
        <nav class="flex items-center gap-1.5 text-xs sm:text-sm text-gray-500">
            <a href="<?php echo e(url('/')); ?>" class="hover:text-[#8b5cf6] transition-colors">Home</a>
            <span>/</span>
            <a href="<?php echo e(route('shop')); ?>" class="hover:text-[#8b5cf6] transition-colors">Shop</a>
            <span>/</span>
            <?php if($product->category): ?>
                <a href="<?php echo e(route('shop', ['category' => $product->category_id])); ?>"
                   class="hover:text-[#8b5cf6] transition-colors"><?php echo e($product->category->nama); ?></a>
                <span>/</span>
            <?php endif; ?>
            <span class="text-gray-800 font-medium truncate max-w-[200px]"><?php echo e($product->nama); ?></span>
        </nav>
    </div>

    
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16 pb-12 sm:pb-16">
        <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-start">

            
            <?php
                $images    = $product->images;
                $mainImage = $images->firstWhere('urutan', 0) ?? $images->first();
            ?>
            <div class="w-full flex flex-col gap-4">
                
                <div class="w-full aspect-square rounded-3xl overflow-hidden bg-white border border-[#ede9fe]
                            shadow-[0_16px_48px_rgba(139,92,246,0.10)] flex items-center justify-center">
                    <?php if($mainImage): ?>
                        <img id="main-img"
                             src="<?php echo e(Storage::url($mainImage->url)); ?>"
                             alt="<?php echo e($product->nama); ?>"
                             class="w-full h-full object-cover transition-all duration-300"/>
                    <?php else: ?>
                        <div id="main-img" class="w-full h-full flex items-center justify-center bg-[#f5f0ff]">
                            <svg class="h-24 w-24 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>

                
                <?php if($images->count() > 1): ?>
                    <div class="flex items-center gap-3 overflow-x-auto pb-1 no-scrollbar"
                         style="-webkit-overflow-scrolling:touch;">
                        <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button"
                                    onclick="setMainImg('<?php echo e(Storage::url($img->url)); ?>', this)"
                                    class="thumb w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 rounded-2xl overflow-hidden
                                           border-2 border-transparent hover:border-[#8b5cf6] transition-all
                                           duration-200 bg-white shadow-sm shrink-0
                                           <?php echo e($i === 0 ? 'thumb-active' : ''); ?>">
                                <img src="<?php echo e(Storage::url($img->url)); ?>"
                                     alt="Foto <?php echo e($i + 1); ?>"
                                     class="w-full h-full object-cover"/>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="w-full flex flex-col gap-4 pt-2">

                
                <div class="flex items-center gap-2 flex-wrap">
                    <?php if($product->category): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#f3e9ff] text-[#6d2857] text-xs font-bold tracking-wide">
                            <?php echo e($product->category->icon ?? '✦'); ?> <?php echo e($product->category->nama); ?>

                        </span>
                    <?php endif; ?>
                    <?php if($product->stok > 0): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#dcfce7] text-[#16a34a] text-xs font-bold tracking-wide">
                            ✓ Tersedia
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-600 text-xs font-bold tracking-wide">
                            Stok Habis
                        </span>
                    <?php endif; ?>
                </div>

                
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#6d2857] tracking-tight leading-tight">
                    <?php echo e($product->nama); ?>

                </h1>

                
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-2xl sm:text-3xl font-extrabold text-[#6d2857]">
                        Rp <?php echo e(number_format($product->harga, 0, ',', '.')); ?>

                    </span>
                    <?php if(!empty($product->harga_coret) && $product->harga_coret > $product->harga): ?>
                        <span class="text-base sm:text-lg text-gray-400 line-through font-medium">
                            Rp <?php echo e(number_format($product->harga_coret, 0, ',', '.')); ?>

                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-[#fef3c7] text-[#d97706] text-xs font-bold">
                            Hemat <?php echo e(round((1 - $product->harga / $product->harga_coret) * 100)); ?>%
                        </span>
                    <?php endif; ?>
                </div>

                
                <p class="text-sm font-semibold <?php echo e($product->stok > 0 ? 'text-[#16a34a]' : 'text-red-500'); ?>">
                    <?php echo e($product->stok > 0 ? $product->stok . ' unit tersedia' : 'Stok habis'); ?>

                </p>

                
                <?php if($product->deskripsi): ?>
                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed border-t border-[#ede9fe] pt-4">
                        <?php echo e($product->deskripsi); ?>

                    </p>
                <?php endif; ?>

                
                <div class="flex flex-col gap-2 pt-1">
                    <span class="text-sm font-bold text-gray-800 tracking-wide">Jumlah</span>
                    <div class="flex items-center">
                        <div class="flex items-center border-2 border-[#d9c7ee] rounded-full overflow-hidden bg-white shadow-sm">
                            <button id="detail-minus" type="button" onclick="changeQty(-1)" disabled
                                    class="w-10 h-10 sm:w-11 sm:h-11 inline-flex items-center justify-center
                                           text-[#8b5cf6] hover:bg-[#f5edff] transition-colors text-xl font-bold
                                           disabled:opacity-40 disabled:cursor-not-allowed"
                                    aria-label="Kurang">&minus;</button>
                            <span id="detail-qty"
                                  class="w-10 sm:w-12 h-10 sm:h-11 inline-flex items-center justify-center
                                         text-base font-bold text-gray-900 tabular-nums select-none">1</span>
                            <button id="detail-plus" type="button" onclick="changeQty(1)"
                                    class="w-10 h-10 sm:w-11 sm:h-11 inline-flex items-center justify-center
                                           text-[#8b5cf6] hover:bg-[#f5edff] transition-colors text-xl font-bold"
                                    aria-label="Tambah">+</button>
                        </div>
                    </div>
                </div>

                
                <div class="flex flex-col gap-3 pt-2">

                    
                    <form method="POST" action="<?php echo e(route('cart.add')); ?>" id="form-add-cart">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id"    value="<?php echo e($product->id); ?>">
                        <input type="hidden" name="product_name"  value="<?php echo e($product->nama); ?>">
                        <input type="hidden" name="product_img"   value="<?php echo e($mainImage ? Storage::url($mainImage->url) : ''); ?>">
                        <input type="hidden" name="product_tag"   value="<?php echo e($product->category?->nama ?? ''); ?>">
                        <input type="hidden" name="product_price" value="<?php echo e($product->harga); ?>">
                        <input type="hidden" name="qty" id="hidden-qty" value="1">
                        <button type="submit" id="btn-add-cart"
                                <?php if($product->stok <= 0): ?> disabled <?php endif; ?>
                                class="w-full inline-flex items-center justify-center gap-2 rounded-full
                                       bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#6d2857]
                                       hover:from-[#8b5cf6] hover:via-[#7c3aed] hover:to-[#55234a]
                                       text-white font-bold text-base sm:text-lg tracking-wide
                                       py-4 px-8 shadow-[0_8px_24px_rgba(139,92,246,0.35)]
                                       hover:shadow-[0_12px_30px_rgba(109,40,87,0.45)]
                                       hover:-translate-y-0.5 active:translate-y-0
                                       transition-all duration-200
                                       disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                            </svg>
                            Add to Cart
                        </button>
                    </form>

                    
                    <form method="POST" action="<?php echo e(route('cart.buy-now')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id"    value="<?php echo e($product->id); ?>">
                        <input type="hidden" name="product_name"  value="<?php echo e($product->nama); ?>">
                        <input type="hidden" name="product_img"   value="<?php echo e($mainImage ? Storage::url($mainImage->url) : ''); ?>">
                        <input type="hidden" name="product_tag"   value="<?php echo e($product->category?->nama ?? ''); ?>">
                        <input type="hidden" name="product_price" value="<?php echo e($product->harga); ?>">
                        <input type="hidden" name="qty" id="hidden-qty-buy" value="1">
                        <button type="submit"
                                <?php if($product->stok <= 0): ?> disabled <?php endif; ?>
                                class="w-full inline-flex items-center justify-center gap-2 rounded-full
                                       bg-[#f59e0b] hover:bg-[#d97706] text-white font-bold text-base sm:text-lg
                                       tracking-wide py-4 px-8 shadow-[0_8px_24px_rgba(245,158,11,0.30)]
                                       hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200
                                       disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                            Beli Sekarang
                        </button>
                    </form>

                    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
                    <button type="button"
                            id="btn-wishlist"
                            data-product-id="<?php echo e($product->id); ?>"
                            data-in-wishlist="<?php echo e($inWishlist ? '1' : '0'); ?>"
                            <?php if(auth()->guard()->guest()): ?> onclick="window.location.href='<?php echo e(route('login')); ?>'" <?php endif; ?>
                            class="flex items-center justify-center gap-1.5 text-sm transition-colors mx-auto
                                   <?php echo e($inWishlist ? 'text-[#e11d48] font-semibold' : 'text-gray-500 hover:text-[#e11d48]'); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" id="wishlist-icon"
                             fill="<?php echo e($inWishlist ? 'currentColor' : 'none'); ?>" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                        <span id="wishlist-text"><?php echo e($inWishlist ? 'Tersimpan di Wishlist' : 'Tambah ke Wishlist'); ?></span>
                    </button>
                </div>

            </div>
        </div>
    </section>

    
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16 pb-12 sm:pb-16">
        <div class="w-full grid grid-cols-1 sm:grid-cols-3 gap-5">
            <?php
                $features = [
                    ['icon' => '🎁', 'title' => 'Gift Wrapping',   'desc' => 'Setiap pesanan dikemas cantik dengan pita dan kartu tulis tangan.'],
                    ['icon' => '🚚', 'title' => 'Pengiriman Cepat', 'desc' => 'Dikirim segar ke pintumu dalam 1–3 hari dengan pelacakan real-time.'],
                    ['icon' => '💚', 'title' => 'Pelanggan Bahagia','desc' => 'Rating 4.9 dari 1.000+ pelanggan yang sudah puas.'],
                ];
            ?>
            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex flex-col items-center text-center bg-white/80 rounded-3xl border border-[#ede9fe] shadow-sm px-6 py-7">
                    <span class="text-3xl mb-3"><?php echo e($f['icon']); ?></span>
                    <h3 class="text-sm sm:text-base font-extrabold text-gray-800 mb-2"><?php echo e($f['title']); ?></h3>
                    <p class="text-xs sm:text-sm text-gray-500 leading-relaxed"><?php echo e($f['desc']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16 pb-14 sm:pb-20">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#6d2857] mb-6 flex items-center gap-2">
            Tentang Produk Ini <span>🌹</span>
        </h2>
        <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white/80 rounded-3xl border border-[#ede9fe] shadow-sm px-6 sm:px-8 py-7">
                <?php if($product->deskripsi): ?>
                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        <?php echo e($product->deskripsi); ?>

                    </p>
                <?php else: ?>
                    <p class="text-sm text-gray-400 italic">Belum ada deskripsi untuk produk ini.</p>
                <?php endif; ?>

                <?php if(!empty($product->berat_gram)): ?>
                    <p class="mt-4 text-xs text-[#a18bb5]">
                        Berat: <?php echo e(number_format($product->berat_gram)); ?> gram
                    </p>
                <?php endif; ?>
            </div>

            
            <div class="bg-[#f0fdf4] rounded-3xl border border-[#bbf7d0] shadow-sm px-6 sm:px-8 py-7">
                <h3 class="text-base sm:text-lg font-extrabold text-[#16a34a] mb-5 flex items-center gap-2">
                    🌿 Tips Perawatan
                </h3>
                <?php
                    $tips = [
                        'Ganti air setiap 2 hari sekali',
                        'Simpan di tempat tidak terkena sinar matahari langsung',
                        'Potong pangkal batang miring setiap 3 hari',
                        'Simpan di tempat sejuk dan berventilasi',
                        'Bersihkan vas secara rutin agar tidak berlumut',
                    ];
                ?>
                <ul class="flex flex-col gap-3">
                    <?php $__currentLoopData = $tips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 w-5 h-5 rounded-full flex items-center justify-center shrink-0 bg-amber-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            <span class="text-sm text-gray-700"><?php echo e($tip); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </section>

    
    <?php if($related->count()): ?>
        <section class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16 pb-16 sm:pb-24">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#6d2857] flex items-center gap-2">
                        Mungkin Kamu Suka <span>🌹</span>
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Dipilihkan spesial untukmu</p>
                </div>
                <a href="<?php echo e(route('shop')); ?>"
                   class="hidden sm:inline-flex items-center gap-1.5 text-sm font-bold text-[#8b5cf6]
                          hover:text-[#6d2857] border border-[#8b5cf6] rounded-full px-4 py-2
                          hover:bg-[#f5edff] transition-colors">
                    Lihat Semua
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            </div>

            <div class="w-full grid grid-cols-2 sm:grid-cols-4 gap-5 sm:gap-6">
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $rThumb = $r->images->firstWhere('urutan', 0) ?? $r->images->first();
                    ?>
                    <a href="<?php echo e(route('product.detail', $r->id)); ?>"
                       class="group flex flex-col items-center text-center hover:-translate-y-1 transition-transform duration-300">
                        <div class="w-full aspect-square rounded-2xl overflow-hidden bg-white border border-[#ede9fe]
                                    shadow-[0_8px_24px_rgba(139,92,246,0.08)]
                                    group-hover:shadow-[0_12px_32px_rgba(139,92,246,0.16)] transition-all
                                    flex items-center justify-center">
                            <?php if($rThumb): ?>
                                <img src="<?php echo e(Storage::url($rThumb->url)); ?>"
                                     alt="<?php echo e($r->nama); ?>"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
                            <?php else: ?>
                                <svg class="h-12 w-12 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <h3 class="mt-3 text-sm sm:text-base font-bold text-gray-800 leading-tight"><?php echo e($r->nama); ?></h3>
                        <p class="text-xs text-gray-500 mt-0.5"><?php echo e($r->category?->nama ?? ''); ?></p>
                        <p class="text-sm font-extrabold text-[#6d2857] mt-1">
                            Rp <?php echo e(number_format($r->harga, 0, ',', '.')); ?>

                        </p>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

    <script>
        function setMainImg(src, btn) {
            var mainImg = document.getElementById('main-img');
            if (mainImg.tagName === 'IMG') {
                mainImg.src = src;
            } else {
                // Replace placeholder div dengan img
                var img = document.createElement('img');
                img.id = 'main-img';
                img.src = src;
                img.alt = '';
                img.className = 'w-full h-full object-cover transition-all duration-300';
                mainImg.parentNode.replaceChild(img, mainImg);
            }
            document.querySelectorAll('.thumb').forEach(function(t) {
                t.classList.remove('thumb-active');
                t.style.borderColor = '';
            });
            btn.classList.add('thumb-active');
        }

        function changeQty(delta) {
            var el    = document.getElementById('detail-qty');
            var minus = document.getElementById('detail-minus');
            var qty   = parseInt(el.textContent, 10) + delta;
            if (qty < 1) qty = 1;
            el.textContent = qty;
            minus.disabled = qty <= 1;
            var hq  = document.getElementById('hidden-qty');
            var hqb = document.getElementById('hidden-qty-buy');
            if (hq)  hq.value  = qty;
            if (hqb) hqb.value = qty;
        }

        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('form-add-cart');
            var btn  = document.getElementById('btn-add-cart');
            if (!form || !btn || btn.disabled) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                btn.disabled = true;
                btn.style.background = '#16a34a';
                btn.style.boxShadow  = '0 8px 24px rgba(22,163,74,0.35)';
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> Ditambahkan!';
                setTimeout(function () { form.submit(); }, 1500);
            });

            // ── Wishlist toggle ────────────────────────────────────────
            var btnWl   = document.getElementById('btn-wishlist');
            if (btnWl) {
                btnWl.addEventListener('click', function () {
                    var productId  = btnWl.dataset.productId;
                    var inWishlist = btnWl.dataset.inWishlist === '1';
                    var icon       = document.getElementById('wishlist-icon');
                    var text       = document.getElementById('wishlist-text');
                    var csrf       = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    fetch('<?php echo e(route("wishlist.toggle")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type' : 'application/json',
                            'X-CSRF-TOKEN' : csrf,
                            'Accept'       : 'application/json',
                        },
                        body: JSON.stringify({ product_id: productId }),
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        inWishlist = data.in_wishlist;
                        btnWl.dataset.inWishlist = inWishlist ? '1' : '0';
                        icon.setAttribute('fill', inWishlist ? 'currentColor' : 'none');
                        text.textContent = inWishlist ? 'Tersimpan di Wishlist' : 'Tambah ke Wishlist';
                        btnWl.classList.toggle('text-[#e11d48]', inWishlist);
                        btnWl.classList.toggle('font-semibold', inWishlist);
                        btnWl.classList.toggle('text-gray-500', !inWishlist);
                    })
                    .catch(function() {
                        alert('Gagal mengubah wishlist. Silakan coba lagi.');
                    });
                });
            }
        });
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/product-detail.blade.php ENDPATH**/ ?>