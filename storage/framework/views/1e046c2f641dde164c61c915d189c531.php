<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($product->nama); ?> — Giftify Bloom</title>
    <link rel="icon" href="<?php echo e(asset('images/admin/sidebar/Group 113.png')); ?>" type="image/png" sizes="1000x1000">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>
<body class="min-h-screen w-full overflow-x-hidden bg-white text-[#3b1a4a] antialiased">

<?php
    $images    = $product->images;
    $mainImage = $images->firstWhere('urutan', 0) ?? $images->first();

    $inWishlist = Auth::check()
        ? \App\Models\Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
        : false;

    $hasDiscount = ! empty($product->harga_coret) && $product->harga_coret > $product->harga;
    $discount    = $hasDiscount ? round((1 - $product->harga / $product->harga_coret) * 100) : 0;
?>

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

<style>
    .thumb-active { border-color: #8b5cf6; }
    .no-scrollbar { scrollbar-width: none; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
</style>


<div class="mx-auto w-full max-w-[1200px] px-6 lg:px-8 pt-2">
    <nav class="flex flex-wrap items-center gap-2 text-[13px] text-[#a1a1aa]">
        <a href="<?php echo e(url('/')); ?>" class="transition-colors hover:text-[#7c3aed]"><?php echo e(__('Home')); ?></a>
        <span>/</span>
        <a href="<?php echo e(route('shop')); ?>" class="transition-colors hover:text-[#7c3aed]"><?php echo e(__('Shop')); ?></a>
        <?php if($product->store): ?>
            <span>/</span>
            <a href="<?php echo e(route('store.show', $product->store->username)); ?>" class="transition-colors hover:text-[#7c3aed]"><?php echo e($product->store->nama); ?></a>
        <?php endif; ?>
        <?php if($product->category): ?>
            <span>/</span>
            <a href="<?php echo e(route('shop', ['category' => $product->category_id])); ?>" class="transition-colors hover:text-[#7c3aed]"><?php echo e($product->category->nama); ?></a>
        <?php endif; ?>
        <span>/</span>
        <span class="max-w-[220px] truncate text-[#52525b]"><?php echo e($product->nama); ?></span>
    </nav>
</div>


<section class="mx-auto w-full max-w-[1200px] px-6 pb-16 pt-8 sm:pb-20 lg:px-8">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-16">

        
        <div class="flex w-full flex-col gap-4 lg:sticky lg:top-28 lg:self-start">
            <div class="relative aspect-square w-full overflow-hidden rounded-2xl">
                <?php if($mainImage): ?>
                    <img id="main-img" src="<?php echo e(Storage::url($mainImage->url)); ?>" alt="<?php echo e($product->nama); ?>"
                         class="h-full w-full object-cover"/>
                <?php else: ?>
                    <div id="main-img" class="flex h-full w-full items-center justify-center">
                        <svg class="h-20 w-20 text-[#d4d4d4]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                        </svg>
                    </div>
                <?php endif; ?>

                <?php if($hasDiscount): ?>
                    <span class="absolute left-5 top-5 rounded-full bg-[#8b5cf6] px-3 py-1 text-[11px] font-semibold tracking-wide text-white">
                        -<?php echo e($discount); ?>%
                    </span>
                <?php endif; ?>
            </div>

            <?php if($images->count() > 1): ?>
                <div class="no-scrollbar flex items-center gap-3 overflow-x-auto" style="-webkit-overflow-scrolling:touch;">
                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button"
                                onclick="setMainImg('<?php echo e(Storage::url($img->url)); ?>', this)"
                                class="thumb h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-[#e4e4e7] transition-colors duration-200 sm:h-20 sm:w-20 <?php echo e($i === 0 ? 'thumb-active' : ''); ?>">
                            <img src="<?php echo e(Storage::url($img->url)); ?>" alt="<?php echo e(__('Foto')); ?> <?php echo e($i + 1); ?>" class="h-full w-full object-cover"/>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="flex w-full flex-col">

            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]">
                <?php echo e($product->category?->nama ?? __('Produk')); ?>

            </p>

            <h1 class="mt-3 text-[28px] font-semibold leading-[1.15] tracking-tight text-[#3b1a4a] sm:text-[34px] lg:text-[38px]">
                <?php echo e($product->nama); ?>

            </h1>

            <div class="mt-4">
                <?php if($product->stok > 0): ?>
                    <span class="inline-flex items-center gap-1.5 text-[13px] text-[#16a34a]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#16a34a]"></span><?php echo e(__('Tersedia')); ?>

                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 text-[13px] text-[#e11d48]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e11d48]"></span><?php echo e(__('Stok habis')); ?>

                    </span>
                <?php endif; ?>
            </div>

            <div class="mt-6 flex flex-wrap items-baseline gap-3">
                <span class="text-[26px] font-semibold tracking-tight text-[#3b1a4a] sm:text-[30px]"><?php echo app(\App\Support\CurrencyFormatter::class)->format($product->harga); ?></span>
                <?php if($hasDiscount): ?>
                    <span class="text-[15px] text-[#a1a1aa] line-through"><?php echo app(\App\Support\CurrencyFormatter::class)->format($product->harga_coret); ?></span>
                    <span class="rounded-full bg-[#8b5cf6] px-2.5 py-1 text-[11px] font-semibold text-white"><?php echo e(__('Hemat')); ?> <?php echo e($discount); ?>%</span>
                <?php endif; ?>
            </div>

            <?php if($product->store): ?>
                <a href="<?php echo e(route('store.show', $product->store->username)); ?>"
                   class="mt-6 flex items-center gap-3 rounded-2xl border border-[#ede9fe] bg-[#faf7ff] px-4 py-3 transition-colors hover:border-[#c4b5fd]">
                    <?php if($product->store->logoUrl()): ?>
                        <img src="<?php echo e($product->store->logoUrl()); ?>" alt="Logo <?php echo e($product->store->nama); ?>"
                             class="h-11 w-11 rounded-xl object-cover border border-[#ede9fe] shrink-0"/>
                    <?php else: ?>
                        <span class="h-11 w-11 rounded-xl bg-[#ede9fe] flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#7c3aed]" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 001.423-5.546A3 3 0 013 4.5a3 3 0 013-3h.008a3 3 0 013 3 3 3 0 01-2.173 2.803A3 3 0 0110.5 10.5h3a3 3 0 013-3 3 3 0 01-2.173-2.803A3 3 0 0117.335 3h.006a3 3 0 013 3 3 3 0 01-2.173 2.803A3.001 3.001 0 0119.5 9.349"/>
                            </svg>
                        </span>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] uppercase tracking-[0.16em] text-[#a1a1aa]"><?php echo e(__('Dijual oleh')); ?></p>
                        <p class="text-[15px] font-semibold text-[#3b1a4a] truncate"><?php echo e($product->store->nama); ?></p>
                    </div>
                    <span class="text-[13px] font-medium text-[#8b5cf6] shrink-0"><?php echo e(__('Kunjungi Toko')); ?> &rarr;</span>
                </a>
            <?php endif; ?>

            <?php if($product->deskripsi): ?>
                <p class="mt-6 max-w-[52ch] text-[15px] leading-relaxed text-[#52525b]"><?php echo e($product->deskripsi); ?></p>
            <?php endif; ?>

            <div class="mt-8 h-px w-full bg-[#f0f0f0]"></div>

            
            <div class="mt-8 flex flex-col gap-3">
                <div class="flex items-stretch gap-3">
                    <div class="flex h-12 shrink-0 items-center rounded-full border border-[#e4e4e7]">
                        <button id="detail-minus" type="button" onclick="changeQty(-1)"
                                class="flex h-full w-11 items-center justify-center text-lg text-[#8b5cf6] transition-colors hover:text-[#7c3aed] disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="<?php echo e(__('Kurang')); ?>">&minus;</button>
                        <span id="detail-qty" class="w-9 select-none text-center text-[15px] font-semibold tabular-nums text-[#3b1a4a]">1</span>
                        <button id="detail-plus" type="button" onclick="changeQty(1)"
                                class="flex h-full w-11 items-center justify-center text-lg text-[#8b5cf6] transition-colors hover:text-[#7c3aed] disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="<?php echo e(__('Tambah')); ?>">+</button>
                    </div>

                    <form method="POST" action="<?php echo e(route('cart.add')); ?>" id="form-add-cart" class="flex-1"
                          data-ajax data-ajax-message="<?php echo e(__('Produk ditambahkan ke keranjang.')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id"    value="<?php echo e($product->id); ?>">
                        <input type="hidden" name="product_name"  value="<?php echo e($product->nama); ?>">
                        <input type="hidden" name="product_img"   value="<?php echo e($mainImage ? Storage::url($mainImage->url) : ''); ?>">
                        <input type="hidden" name="product_tag"   value="<?php echo e($product->category?->nama ?? ''); ?>">
                        <input type="hidden" name="product_price" value="<?php echo e($product->harga); ?>">
                        <input type="hidden" name="qty" id="hidden-qty" value="1">
                        <button type="submit" id="btn-add-cart" <?php if($product->stok <= 0): ?> disabled <?php endif; ?>
                                class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#8b5cf6] px-6 text-[14px] font-semibold text-white transition-colors duration-200 hover:bg-[#7c3aed] disabled:cursor-not-allowed disabled:opacity-40">
                            <?php echo e(__('Tambah ke Keranjang')); ?>

                        </button>
                    </form>
                </div>

                <form method="POST" action="<?php echo e(route('cart.buy-now')); ?>"
                      data-ajax data-ajax-success="redirect"
                      data-ajax-message="<?php echo e(__('Mengarahkan ke halaman checkout...')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id"    value="<?php echo e($product->id); ?>">
                    <input type="hidden" name="product_name"  value="<?php echo e($product->nama); ?>">
                    <input type="hidden" name="product_img"   value="<?php echo e($mainImage ? Storage::url($mainImage->url) : ''); ?>">
                    <input type="hidden" name="product_tag"   value="<?php echo e($product->category?->nama ?? ''); ?>">
                    <input type="hidden" name="product_price" value="<?php echo e($product->harga); ?>">
                    <input type="hidden" name="qty" id="hidden-qty-buy" value="1">
                    <button type="submit" <?php if($product->stok <= 0): ?> disabled <?php endif; ?>
                            class="flex h-12 w-full items-center justify-center rounded-full border border-[#e4e4e7] bg-white px-6 text-[14px] font-semibold text-[#6d2857] transition-colors duration-200 hover:border-[#8b5cf6] hover:text-[#8b5cf6] disabled:cursor-not-allowed disabled:opacity-40">
                        <?php echo e(__('Beli Sekarang')); ?>

                    </button>
                </form>

                <button type="button" id="btn-wishlist"
                        data-product-id="<?php echo e($product->id); ?>"
                        data-in-wishlist="<?php echo e($inWishlist ? '1' : '0'); ?>"
                        <?php if(auth()->guard()->guest()): ?> onclick="window.location.href='<?php echo e(route('login')); ?>'" <?php endif; ?>
                        class="mt-2 inline-flex items-center gap-2 self-start text-[13px] transition-colors <?php echo e($inWishlist ? 'font-semibold text-[#e11d48]' : 'text-[#71717a] hover:text-[#e11d48]'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" id="wishlist-icon" class="h-4 w-4" fill="<?php echo e($inWishlist ? 'currentColor' : 'none'); ?>" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                    <span id="wishlist-text"><?php echo e($inWishlist ? __('Tersimpan di Wishlist') : __('Tambah ke Wishlist')); ?></span>
                </button>
            </div>
        </div>
    </div>

    
    <div class="mt-16 grid grid-cols-1 divide-y divide-[#f0f0f0] border-y border-[#f0f0f0] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        <?php
            $guarantees = [
                ['title' => __('Pengemasan Rapi'), 'desc' => __('Dikemas aman dengan pita dan kartu ucapan.'),
                 'path' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
                ['title' => __('Pengiriman 1–3 Hari'), 'desc' => __('Dikirim cepat ke seluruh Indonesia.'),
                 'path' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                ['title' => __('Kualitas Terjamin'), 'desc' => __('Diperiksa sebelum dikirim ke tanganmu.'),
                 'path' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.745 3.745 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.745 3.745 0 013.296-1.043A3.745 3.745 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.745 3.745 0 013.296 1.043 3.745 3.745 0 011.043 3.296A3.745 3.745 0 0121 12z'],
            ];
        ?>
        <?php $__currentLoopData = $guarantees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-start gap-4 px-0 py-6 sm:px-8 sm:py-8 sm:first:pl-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-6 w-6 shrink-0 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($g['path']); ?>"/>
                </svg>
                <div>
                    <h3 class="text-[14px] font-semibold text-[#3b1a4a]"><?php echo e($g['title']); ?></h3>
                    <p class="mt-1 text-[13px] leading-relaxed text-[#a1a1aa]"><?php echo e($g['desc']); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="border-t border-[#f0f0f0]">
    <div class="mx-auto w-full max-w-[1200px] px-6 py-16 sm:py-20 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]"><?php echo e(__('Spesifikasi')); ?></h2>
                <dl class="mt-6 divide-y divide-[#f0f0f0] border-t border-[#f0f0f0]">
                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-[14px] text-[#71717a]"><?php echo e(__('Kategori')); ?></dt>
                        <dd class="text-[14px] font-medium text-[#3b1a4a]"><?php echo e($product->category?->nama ?? '—'); ?></dd>
                    </div>
                    <?php if($product->store): ?>
                        <div class="flex items-center justify-between gap-4 py-4">
                            <dt class="text-[14px] text-[#71717a]"><?php echo e(__('Toko')); ?></dt>
                            <dd class="text-[14px] font-medium text-[#3b1a4a]">
                                <a href="<?php echo e(route('store.show', $product->store->username)); ?>" class="text-[#8b5cf6] hover:text-[#7c3aed] hover:underline">
                                    <?php echo e($product->store->nama); ?>

                                </a>
                            </dd>
                        </div>
                    <?php endif; ?>
                    <?php if(! empty($product->berat_gram)): ?>
                        <div class="flex items-center justify-between gap-4 py-4">
                            <dt class="text-[14px] text-[#71717a]"><?php echo e(__('Berat')); ?></dt>
                            <dd class="text-[14px] font-medium text-[#3b1a4a]"><?php echo e(number_format($product->berat_gram)); ?> <?php echo e(__('gram')); ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-[14px] text-[#71717a]"><?php echo e(__('Ketersediaan')); ?></dt>
                        <dd class="text-[14px] font-medium <?php echo e($product->stok > 0 ? 'text-[#16a34a]' : 'text-[#e11d48]'); ?>">
                            <?php echo e($product->stok > 0 ? $product->stok . ' ' . __('unit tersedia') : __('Stok habis')); ?>

                        </dd>
                    </div>
                    <?php if($hasDiscount): ?>
                        <div class="flex items-center justify-between gap-4 py-4">
                            <dt class="text-[14px] text-[#71717a]"><?php echo e(__('Harga Normal')); ?></dt>
                            <dd class="text-[14px] text-[#a1a1aa] line-through"><?php echo app(\App\Support\CurrencyFormatter::class)->format($product->harga_coret); ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </div>

            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]"><?php echo e(__('Panduan &amp; Perawatan')); ?></h2>
                <?php
                    $tips = [
                        __('Ganti air setiap 2 hari sekali agar tetap segar.'),
                        __('Jauhkan dari sinar matahari langsung dan ruangan panas.'),
                        __('Potong pangkal batang secara miring setiap 3 hari.'),
                        __('Simpan di tempat sejuk dengan sirkulasi udara baik.'),
                        __('Bersihkan vas secara rutin agar tidak berlumut.'),
                    ];
                ?>
                <ul class="mt-6 flex flex-col gap-5">
                    <?php $__currentLoopData = $tips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-start gap-4">
                            <span class="text-[12px] font-semibold tabular-nums text-[#d4d4d4]"><?php echo e(str_pad($idx + 1, 2, '0', STR_PAD_LEFT)); ?></span>
                            <span class="text-[14px] leading-relaxed text-[#52525b]"><?php echo e($tip); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
</section>


<?php
    $reviews       = $product->reviews;
    $reviewCount   = $reviews->count();
    $averageRating = $reviewCount > 0 ? round($reviews->avg('rating'), 1) : 0;
    $distribution  = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($star) => [$star => $reviews->where('rating', $star)->count()]);
?>
<section class="border-t border-[#f0f0f0]">
    <div class="mx-auto w-full max-w-[1200px] px-6 py-16 sm:py-20 lg:px-8">
        <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]"><?php echo e(__('Ulasan & Rating')); ?></h2>

        <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-[320px_1fr] lg:gap-16">
            
            <div class="flex flex-col gap-6">
                <div class="rounded-2xl bg-[#faf5ff] px-6 py-7 text-center">
                    <p id="rating-average" class="text-4xl font-bold text-[#3b1a4a]"><?php echo e(number_format($averageRating, 1)); ?></p>
                    <div class="mt-2 flex items-center justify-center gap-0.5 text-[15px] text-[#fbbf24]">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo e($i <= round($averageRating) ? 'fa-solid' : 'fa-regular'); ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p id="rating-count" class="mt-2 text-[13px] text-[#71717a]"><?php echo e($reviewCount); ?> <?php echo e(__('ulasan')); ?></p>
                </div>

                <div class="flex flex-col gap-2">
                    <?php $__currentLoopData = $distribution; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $percent = $reviewCount > 0 ? round(($total / $reviewCount) * 100) : 0; ?>
                        <div class="flex items-center gap-3">
                            <span class="flex w-6 items-center gap-1 text-[12px] text-[#71717a]"><?php echo e($star); ?><i class="fa-solid fa-star text-[9px] text-[#fbbf24]"></i></span>
                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#f0f0f0]">
                                <div class="h-full rounded-full bg-[#8b5cf6]" style="width: <?php echo e($percent); ?>%"></div>
                            </div>
                            <span class="w-8 text-right text-[12px] tabular-nums text-[#a1a1aa]"><?php echo e($total); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div>
                <form id="review-form" action="<?php echo e(route('product.review', $product->id)); ?>" method="POST" data-ajax data-ajax-reset
                      class="rounded-2xl border border-[#f0f0f0] px-6 py-6">
                    <?php echo csrf_field(); ?>
                    <p class="text-[14px] font-semibold text-[#3b1a4a]"><?php echo e(__('Beri rating produk ini')); ?></p>

                    <input type="hidden" name="rating" id="review-rating" value="0">
                    <div id="rating-stars" class="mt-4 flex items-center gap-1">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <button type="button" class="rating-star text-2xl leading-none text-[#d4d4d4] transition-colors" data-value="<?php echo e($i); ?>" aria-label="<?php echo e($i); ?> <?php echo e(__('bintang')); ?>">
                                <i class="fa-solid fa-star"></i>
                            </button>
                        <?php endfor; ?>
                        <span id="rating-label" class="ml-2 text-[13px] text-[#71717a]"><?php echo e(__('Pilih rating')); ?></span>
                    </div>
                    <p data-error-for="rating" class="mt-2 hidden text-[12px] text-[#e11d48]"></p>

                    <textarea name="komentar" rows="4" required minlength="10" maxlength="500"
                              placeholder="<?php echo e(__('Ceritakan pengalamanmu dengan produk ini...')); ?>"
                              class="mt-4 w-full resize-none rounded-xl border border-[#e4e4e7] px-4 py-3 text-[14px] text-[#3b1a4a] placeholder-[#a1a1aa] focus:border-[#8b5cf6] focus:outline-none focus:ring-1 focus:ring-[#8b5cf6]"></textarea>
                    <p data-error-for="komentar" class="mt-2 hidden text-[12px] text-[#e11d48]"></p>

                    <button type="submit" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] px-6 py-2.5 text-[14px] font-semibold text-white transition-colors hover:bg-[#7c3aed]">
                        <?php echo e(__('Kirim Ulasan')); ?>

                    </button>
                </form>

                <div id="review-list" class="mt-10 flex flex-col divide-y divide-[#f0f0f0] border-t border-[#f0f0f0]">
                    <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <article class="flex gap-4 py-6">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#f3e8ff] text-[15px] font-semibold text-[#8b5cf6]">
                                <?php echo e(strtoupper(mb_substr($review->user?->nama ?? $review->user?->username ?? 'P', 0, 1))); ?>

                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[14px] font-semibold text-[#3b1a4a]"><?php echo e($review->user?->nama ?? $review->user?->username ?? __('Pelanggan')); ?></p>
                                        <div class="mt-0.5 flex items-center gap-0.5 text-[12px] text-[#fbbf24]">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?php echo e($i <= $review->rating ? 'fa-solid' : 'fa-regular'); ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <time class="text-[12px] text-[#a1a1aa]"><?php echo e($review->created_at->format('d M Y')); ?></time>
                                </div>
                                <p class="mt-3 text-[14px] leading-relaxed text-[#52525b]"><?php echo e($review->komentar); ?></p>
                                <?php if($review->admin_reply): ?>
                                    <div class="mt-3 rounded-xl bg-[#faf5ff] px-4 py-3">
                                        <p class="text-[12px] font-semibold text-[#8b5cf6]"><?php echo e(__('Balasan Toko')); ?></p>
                                        <p class="mt-1 text-[13px] leading-relaxed text-[#52525b]"><?php echo e($review->admin_reply); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p id="no-reviews" class="py-10 text-center text-[14px] text-[#a1a1aa]"><?php echo e(__('Belum ada ulasan. Jadilah yang pertama!')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<?php if($related->isNotEmpty()): ?>
    <section class="border-t border-[#f0f0f0]">
        <div class="mx-auto w-full max-w-[1200px] px-6 py-16 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#a1a1aa]"><?php echo e(__('Produk Terkait')); ?></h2>
                <a href="<?php echo e(route('shop')); ?>" class="text-[13px] font-medium text-[#8b5cf6] underline underline-offset-2 hover:text-[#7c3aed]"><?php echo e(__('Lihat semua')); ?></a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $thumb = $p->images->firstWhere('urutan', 0) ?? $p->images->first(); ?>
                    <a href="<?php echo e(route('product.detail', $p->id)); ?>" class="group flex flex-col">
                        <div class="relative aspect-square w-full overflow-hidden rounded-2xl">
                            <?php if($thumb): ?>
                                <img src="<?php echo e(Storage::url($thumb->url)); ?>" alt="<?php echo e($p->nama); ?>" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"/>
                            <?php else: ?>
                                <div class="flex h-full w-full items-center justify-center">
                                    <svg class="h-10 w-10 text-[#d4d4d4]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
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

<script>
/* ── Galeri: ganti gambar utama ────────────────────────────── */
function setMainImg(url, btn) {
    var img = document.getElementById('main-img');
    if (img && img.tagName === 'IMG') { img.src = url; }

    document.querySelectorAll('.thumb').forEach(function (t) { t.classList.remove('thumb-active'); });
    if (btn) { btn.classList.add('thumb-active'); }
}

/* ── Jumlah: minus/plus + sinkronisasi input hidden ────────── */
(function () {
    var qtyEl = document.getElementById('detail-qty');
    var minus = document.getElementById('detail-minus');
    var plus  = document.getElementById('detail-plus');
    if (!qtyEl) return;

    var maxQty = <?php echo e((int) $product->stok); ?>;
    var qty    = 1;

    function sync() {
        qtyEl.textContent = qty;

        var hiddenCart = document.getElementById('hidden-qty');
        var hiddenBuy  = document.getElementById('hidden-qty-buy');
        if (hiddenCart) { hiddenCart.value = qty; }
        if (hiddenBuy) { hiddenBuy.value = qty; }

        if (minus) { minus.disabled = qty <= 1; }
        if (plus) { plus.disabled = maxQty <= 0 || qty >= maxQty; }
    }

    window.changeQty = function (delta) {
        if (maxQty <= 0) { return; }
        var next = qty + delta;
        if (next < 1) { next = 1; }
        if (next > maxQty) { next = maxQty; }
        qty = next;
        sync();
    };

    sync();
})();
</script>

<?php if(auth()->guard()->check()): ?>
<script>
/* ── Wishlist: toggle via AJAX ────────────────────────────── */
(function () {
    var btn = document.getElementById('btn-wishlist');
    if (!btn) { return; }

    var icon = document.getElementById('wishlist-icon');
    var text = document.getElementById('wishlist-text');

    btn.addEventListener('click', function () {
        if (btn.disabled) { return; }
        btn.disabled = true;

        var body = new FormData();
        body.append('product_id', btn.dataset.productId);
        body.append('_token', '<?php echo e(csrf_token()); ?>');

        fetch('<?php echo e(route('wishlist.toggle')); ?>', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: body,
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            var active = !!data.in_wishlist;
            btn.dataset.inWishlist = active ? '1' : '0';
            btn.classList.toggle('text-[#e11d48]', active);
            btn.classList.toggle('font-semibold', active);
            btn.classList.toggle('text-[#71717a]', !active);
            if (icon) { icon.setAttribute('fill', active ? 'currentColor' : 'none'); }
            if (text) { text.textContent = active ? '<?php echo e(__("Tersimpan di Wishlist")); ?>' : '<?php echo e(__("Tambah ke Wishlist")); ?>'; }
            window.GiftifyToast(active ? '<?php echo e(__("Ditambahkan ke wishlist.")); ?>' : '<?php echo e(__("Dihapus dari wishlist.")); ?>', active ? 'success' : 'info');
        })
        .catch(function () {
            window.GiftifyToast('<?php echo e(__("Gagal memperbarui wishlist.")); ?>', 'error');
        })
        .finally(function () { btn.disabled = false; });
    });
})();
</script>

<script>
/* ── Ulasan: pemilih bintang + tambah ulasan tanpa reload ──── */
(function () {
    var stars = document.querySelectorAll('.rating-star');
    var form  = document.getElementById('review-form');
    if (!stars.length || !form) { return; }

    var input = document.getElementById('review-rating');
    var label = document.getElementById('rating-label');
    var wrap  = document.getElementById('rating-stars');
    var labels = { 1: '<?php echo e(__("Sangat buruk")); ?>', 2: '<?php echo e(__("Buruk")); ?>', 3: '<?php echo e(__("Cukup")); ?>', 4: '<?php echo e(__("Bagus")); ?>', 5: '<?php echo e(__("Sangat bagus")); ?>' };

    function paint(value) {
        stars.forEach(function (star) {
            var on = Number(star.dataset.value) <= value;
            star.classList.toggle('text-[#fbbf24]', on);
            star.classList.toggle('text-[#d4d4d4]', !on);
        });
    }

    stars.forEach(function (star) {
        star.addEventListener('mouseenter', function () { paint(Number(star.dataset.value)); });
        star.addEventListener('click', function () {
            var value = Number(star.dataset.value);
            input.value = value;
            paint(value);
            if (label) { label.textContent = labels[value] || ''; }
        });
    });
    if (wrap) { wrap.addEventListener('mouseleave', function () { paint(Number(input.value) || 0); }); }

    form.addEventListener('ajax:success', function (event) {
        var review = event.detail && event.detail.data && event.detail.data.review;
        if (!review) { return; }

        input.value = 0;
        paint(0);
        if (label) { label.textContent = '<?php echo e(__("Pilih rating")); ?>'; }

        var list  = document.getElementById('review-list');
        var empty = document.getElementById('no-reviews');
        if (empty) { empty.remove(); }
        if (!list) { return; }

        var article = document.createElement('article');
        article.className = 'flex gap-4 py-6';

        var avatar = document.createElement('div');
        avatar.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#f3e8ff] text-[15px] font-semibold text-[#8b5cf6]';
        avatar.textContent = review.inisial;

        var body = document.createElement('div');
        body.className = 'flex-1';

        var head = document.createElement('div');
        head.className = 'flex flex-wrap items-center justify-between gap-2';

        var nameWrap = document.createElement('div');
        var name = document.createElement('p');
        name.className = 'text-[14px] font-semibold text-[#3b1a4a]';
        name.textContent = review.nama;

        var starsEl = document.createElement('div');
        starsEl.className = 'mt-0.5 flex items-center gap-0.5 text-[12px] text-[#fbbf24]';
        for (var i = 1; i <= 5; i++) {
            var ic = document.createElement('i');
            ic.className = (i <= review.rating ? 'fa-solid' : 'fa-regular') + ' fa-star';
            starsEl.appendChild(ic);
        }
        nameWrap.appendChild(name);
        nameWrap.appendChild(starsEl);

        var time = document.createElement('time');
        time.className = 'text-[12px] text-[#a1a1aa]';
        time.textContent = review.tanggal;

        head.appendChild(nameWrap);
        head.appendChild(time);

        var text = document.createElement('p');
        text.className = 'mt-3 text-[14px] leading-relaxed text-[#52525b]';
        text.textContent = review.komentar;

        body.appendChild(head);
        body.appendChild(text);
        article.appendChild(avatar);
        article.appendChild(body);
        list.insertBefore(article, list.firstChild);

        var countEl = document.getElementById('rating-count');
        if (countEl && review.total !== undefined) {
            countEl.textContent = review.total + ' <?php echo e(__("ulasan")); ?>';
        }
        var avgEl = document.getElementById('rating-average');
        if (avgEl && review.average !== undefined) {
            avgEl.textContent = Number(review.average).toFixed(1);
        }
    });
})();
</script>
<?php endif; ?>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/product-detail.blade.php ENDPATH**/ ?>