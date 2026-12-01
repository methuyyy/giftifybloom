﻿﻿﻿﻿﻿<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<nav
    class="w-full px-3 sm:px-6 lg:px-12 pt-2.5 sm:pt-3.5 pb-1
           fixed top-[36px] left-0 right-0 z-[9999]
           bg-transparent transition-all duration-300"
    x-data="{
        mobileOpen: false,
        scrolled: false
    }"
    @scroll.window="scrolled = window.scrollY > 20"
>


    <div class="w-full max-w-7xl mx-auto">
        <div class="w-full bg-white/95 rounded-full shadow-[0_8px_28px_rgba(54,32,74,0.10)] border border-[#eee9f7]
                    px-5 sm:px-8 lg:px-12 py-1 sm:py-1.5
                    flex items-center justify-between gap-6">

            
            <div class="hidden md:flex items-center gap-4 lg:gap-5">
                <a href="<?php echo e(route('shop')); ?>"
                   aria-current="<?php echo e(request()->routeIs('shop', 'product.detail') ? 'page' : 'false'); ?>"
                   class="text-[15px] lg:text-base font-medium transition-colors duration-200 <?php echo e(request()->routeIs('shop', 'product.detail') ? 'text-[#7c3aed]' : 'text-[#3b1a4a] hover:text-[#7c3aed]'); ?>">
                    <?php echo e(__('Semua Produk')); ?>

                </a>

                <a href="<?php echo e(route('pick.flowers')); ?>"
                   aria-current="<?php echo e(request()->routeIs('pick.flowers') ? 'page' : 'false'); ?>"
                   class="text-[15px] lg:text-base font-medium transition-colors duration-200 <?php echo e(request()->routeIs('pick.flowers') ? 'text-[#7c3aed]' : 'text-[#3b1a4a] hover:text-[#7c3aed]'); ?>">
                    <?php echo e(__('Buket Digital')); ?>

                </a>

                <a href="<?php echo e(route('about')); ?>"
                   aria-current="<?php echo e(request()->routeIs('about') ? 'page' : 'false'); ?>"
                   class="text-[15px] lg:text-base font-medium transition-colors duration-200 <?php echo e(request()->routeIs('about') ? 'text-[#7c3aed]' : 'text-[#3b1a4a] hover:text-[#7c3aed]'); ?>">
                    <?php echo e(__('Tentang Kami')); ?>

                </a>
            </div>

            
            <div class="flex md:hidden items-center">
                <button
                    type="button"
                    @click="mobileOpen = true"
                    aria-label="Open menu"
                    class="p-2 text-gray-700 hover:text-[#8b5cf6] transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
            </div>

            
            <div class="flex shrink-0 items-center justify-center">
                <a href="<?php echo e(url('/')); ?>" class="flex items-center">
                    <img
                        src="<?php echo e(asset('images/logo.png')); ?>"
                        alt="Giftify Bloom Logo"
                        class="h-11 w-auto sm:h-14 lg:h-16
                               max-w-[120px] sm:max-w-[160px]
                               object-contain"
                    />
                </a>
            </div>

            
            <div class="flex items-center gap-1 sm:gap-2">

                
                <?php if(auth()->guard()->check()): ?>
                    <div
                        class="relative"
                        x-data="{ open: false }"
                        @click.outside="open = false"
                    >
                        <button
                            @click="open = !open"
                            aria-label="Account menu"
                            class="p-1 sm:p-2 text-[#8b5cf6]
                                   hover:text-[#6d2857]
                                   transition-colors flex items-center gap-1"
                        >
                            <?php if(Auth::user()->foto_profil): ?>
                                <img src="<?php echo e(Storage::url(Auth::user()->foto_profil)); ?>"
                                     alt="<?php echo e(Auth::user()->nama); ?>"
                                     class="h-8 w-8 sm:h-9 sm:w-9 rounded-full object-cover ring-2 ring-[#c4b5fd]"/>
                            <?php else: ?>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-7 w-7 sm:h-8 sm:w-8"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.6"
                                     viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                                </svg>
                            <?php endif; ?>

                            <span class="hidden sm:inline text-sm font-semibold
                                         text-[#3b1a4a] max-w-[96px] lg:max-w-[128px] truncate">
                                <?php echo e(auth()->user()->nama); ?>

                            </span>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-3.5 w-3.5 text-gray-500 hidden sm:inline"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.5"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>

                        <div
                            x-show="open"
                            x-transition
                            class="absolute right-0 mt-2 w-44 bg-white rounded-2xl
                                   shadow-lg border border-[#eee9f7] py-2 z-[10000]"
                            style="display:none;"
                        >
                            <a href="<?php echo e(route('account')); ?>"
                               class="flex items-center gap-2 px-4 py-2 text-sm
                                      text-gray-700 hover:bg-[#f5f3ff]
                                      hover:text-[#6d2857] transition-colors">
                                Akun Saya
                            </a>

                            <div class="my-1 border-t border-gray-100"></div>

                            <form method="POST" action="<?php echo e(route('logout')); ?>" data-ajax data-ajax-success="redirect">
                                <?php echo csrf_field(); ?>
                                <button
                                    type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2
                                           text-sm text-red-500 hover:bg-red-50
                                           transition-colors"
                                >
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a
                        href="<?php echo e(route('login')); ?>"
                        aria-label="Login"
                        class="p-1 sm:p-2 text-gray-700
                               hover:text-[#8b5cf6] transition-colors"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-7 w-7 sm:h-8 sm:w-8"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6"
                             viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                        </svg>
                    </a>
                <?php endif; ?>

                
                <?php if(auth()->guard()->check()): ?>
                    <?php
                        $navbarUnread = Auth::user()->unreadNotifications()->count();
                        $navbarNotifs = Auth::user()->notifications()->take(5)->get();
                    ?>
                    <div
                        class="relative"
                        x-data="{ notifOpen: false }"
                        @click.outside="notifOpen = false"
                    >
                        <button
                            type="button"
                            @click="notifOpen = !notifOpen"
                            aria-label="Notifikasi"
                            class="relative p-1 sm:p-2 text-gray-700
                                   hover:text-[#8b5cf6] transition-colors"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7 sm:h-8 sm:w-8"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.6"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                            </svg>

                            <span
                                class="<?php echo e($navbarUnread > 0 ? '' : 'hidden'); ?>

                                       absolute -top-0.5 -right-0 sm:-top-1 sm:-right-0.5
                                       inline-flex items-center justify-center
                                       min-w-[18px] h-[18px] sm:min-w-[20px] sm:h-[20px]
                                       px-1 rounded-full bg-[#8b5cf6]
                                       text-white text-[11px] sm:text-xs font-bold
                                       leading-none shadow border border-white"
                            >
                                <?php echo e($navbarUnread > 99 ? '99+' : $navbarUnread); ?>

                            </span>
                        </button>

                        <div
                            x-show="notifOpen"
                            x-transition
                            class="absolute right-0 mt-2 w-80 max-w-[85vw] bg-white rounded-2xl
                                   shadow-lg border border-[#eee9f7] py-2 z-[10000]"
                            style="display:none;"
                        >
                            <div class="flex items-center justify-between px-4 py-2 border-b border-gray-100">
                                <span class="text-sm font-bold text-[#2d1532]">Notifikasi</span>
                                <a href="<?php echo e(route('notifications.index')); ?>"
                                   class="text-xs font-semibold text-[#7c3aed] hover:text-[#6d2857] transition-colors">
                                    Lihat semua
                                </a>
                            </div>

                            <?php $__empty_1 = true; $__currentLoopData = $navbarNotifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <form method="POST" action="<?php echo e(route('notifications.read', $notif->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="w-full text-left px-4 py-2.5 hover:bg-[#f5f3ff] transition-colors
                                                   <?php echo e($notif->read_at === null ? 'bg-[#faf9ff]' : ''); ?>">
                                        <span class="flex items-start gap-2">
                                            <span class="mt-1.5 w-2 h-2 rounded-full shrink-0
                                                         <?php echo e($notif->read_at === null ? 'bg-[#8b5cf6]' : 'bg-transparent'); ?>"></span>
                                            <span class="flex-1 min-w-0">
                                                <span class="block text-xs font-semibold text-[#2d1532]"><?php echo e($notif->data['kode_order'] ?? ''); ?></span>
                                                <span class="block text-xs text-[#8b7aa0]"><?php echo e($notif->data['message'] ?? ''); ?></span>
                                                <span class="block text-[10px] text-[#a89588] mt-0.5"><?php echo e($notif->created_at->diffForHumans()); ?></span>
                                            </span>
                                        </span>
                                    </button>
                                </form>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="px-4 py-6 text-center text-xs text-[#8b7aa0]">Belum ada notifikasi.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                
                <?php
                    $cartCount = app(\App\Services\CartService::class)->totalQty();
                ?>

                <a
                    href="<?php echo e(route('cart')); ?>"
                    aria-label="Cart"
                    class="relative p-1 sm:p-2 text-gray-700
                           hover:text-[#8b5cf6] transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7 sm:h-8 sm:w-8"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.6"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                    </svg>

                    <span
                        data-cart-badge
                        class="<?php echo e($cartCount > 0 ? '' : 'hidden'); ?>

                               absolute -top-0.5 -right-0 sm:-top-1 sm:-right-0.5
                               inline-flex items-center justify-center
                               min-w-[18px] h-[18px] sm:min-w-[20px] sm:h-[20px]
                               px-1 rounded-full bg-[#8b5cf6]
                               text-white text-[11px] sm:text-xs font-bold
                               leading-none shadow border border-white"
                    >
                        <?php echo e($cartCount > 99 ? '99+' : $cartCount); ?>

                    </span>
                </a>

                
                <?php ($currentLocale = app()->getLocale()); ?>
                <div
                    class="relative"
                    x-data="{ langOpen: false }"
                    @click.outside="langOpen = false"
                >
                    <button
                        type="button"
                        @click="langOpen = !langOpen"
                        aria-label="<?php echo e(__('Ganti bahasa')); ?>"
                        class="flex items-center gap-1 p-1 sm:p-2 text-gray-700
                               hover:text-[#8b5cf6] transition-colors"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-7 w-7 sm:h-8 sm:w-8"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6"
                             viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3.6 9h16.8M3.6 15h16.8M12 3c2.5 2.4 3.75 5.6 3.75 9S14.5 18.6 12 21c-2.5-2.4-3.75-5.6-3.75-9S9.5 5.4 12 3z"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-semibold uppercase">
                            <?php echo e($currentLocale); ?>

                        </span>
                    </button>

                    <div
                        x-show="langOpen"
                        x-transition
                        class="absolute right-0 mt-2 w-36 bg-white rounded-2xl
                               shadow-lg border border-[#eee9f7] py-2 z-[10000]"
                        style="display:none;"
                    >
                        <a href="<?php echo e(route('lang.switch', 'id')); ?>"
                           class="flex items-center justify-between px-4 py-2 text-sm transition-colors
                                  <?php echo e($currentLocale === 'id' ? 'text-[#6d2857] font-semibold' : 'text-gray-700 hover:bg-[#f5f3ff]'); ?>">
                            Indonesia
                            <?php if($currentLocale === 'id'): ?> <span class="text-[#8b5cf6]">✓</span> <?php endif; ?>
                        </a>
                        <a href="<?php echo e(route('lang.switch', 'en')); ?>"
                           class="flex items-center justify-between px-4 py-2 text-sm transition-colors
                                  <?php echo e($currentLocale === 'en' ? 'text-[#6d2857] font-semibold' : 'text-gray-700 hover:bg-[#f5f3ff]'); ?>">
                            English
                            <?php if($currentLocale === 'en'): ?> <span class="text-[#8b5cf6]">✓</span> <?php endif; ?>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <div
        x-show="mobileOpen"
        class="fixed inset-0 z-[10000] flex md:hidden"
        style="display:none;"
        @click.self="mobileOpen = false"
    >

        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative w-72 max-w-[85vw] bg-white h-full
                    flex flex-col shadow-2xl z-10">

            <div class="flex items-center justify-between
                        px-6 py-5 border-b border-gray-100">

                <span class="text-xl font-bold text-[#6d2857]"
                      style="font-family:'Brush Script MT','Segoe Script',cursive;
                             font-style:italic;">
                    Giftify Bloom
                </span>

                <button
                    @click="mobileOpen = false"
                    aria-label="Close menu"
                    class="w-9 h-9 inline-flex items-center justify-center
                           rounded-full text-gray-500
                           hover:text-[#6d2857]
                           hover:bg-gray-100 transition-colors"
                >
                    ✕
                </button>
            </div>

            
            <nav class="flex flex-col gap-1 px-4 py-4 flex-1">

                <a href="<?php echo e(url('/')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    <?php echo e(__('Beranda')); ?>

                </a>

                <a href="<?php echo e(route('shop')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    <?php echo e(__('Semua Produk')); ?>

                </a>

                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    <?php echo e(__('Buket Digital')); ?>

                </a>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('account')); ?>"
                       class="px-4 py-3 rounded-2xl text-gray-800
                              hover:bg-[#f5f3ff] hover:text-[#6d2857]
                              font-medium transition-colors">
                        <?php echo e(__('Akun Saya')); ?>

                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('about')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    <?php echo e(__('Tentang Kami')); ?>

                </a>

                <div class="mt-auto flex gap-2 border-t border-gray-100 pt-4">
                    <a href="<?php echo e(route('lang.switch', 'id')); ?>"
                       class="flex-1 text-center px-4 py-2.5 rounded-2xl text-sm font-medium transition-colors
                              <?php echo e(app()->getLocale() === 'id' ? 'bg-[#f5f3ff] text-[#6d2857] font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                        Indonesia
                    </a>
                    <a href="<?php echo e(route('lang.switch', 'en')); ?>"
                       class="flex-1 text-center px-4 py-2.5 rounded-2xl text-sm font-medium transition-colors
                              <?php echo e(app()->getLocale() === 'en' ? 'bg-[#f5f3ff] text-[#6d2857] font-semibold' : 'text-gray-700 hover:bg-gray-100'); ?>">
                        English
                    </a>
                </div>

            </nav>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/components/navbar.blade.php ENDPATH**/ ?>