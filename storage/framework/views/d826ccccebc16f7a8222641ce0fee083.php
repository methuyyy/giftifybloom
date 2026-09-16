<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<nav
    class="mb-10  w-full px-4 sm:px-8 lg:px-16 pt-3 sm:pt-4 pb-1
           fixed left-0 right-0 z-[9999]
           bg-transparent transition-all duration-300"
    x-data="{
        mobileOpen: false,
        scrolled: false
    }"
    @scroll.window="scrolled = window.scrollY > 20"
    :class="scrolled ? 'top-0' : 'top-[15px]'"
>
```

    <div class="w-full max-w-7xl mx-auto">
        <div class="w-full bg-white rounded-full shadow-lg border border-gray-100
                    px-6 sm:px-10 lg:px-16 py-1 sm:py-1.5
                    flex items-center justify-between gap-6">

            
            <div class="hidden md:flex items-center gap-5 lg:gap-6">
                <a href="<?php echo e(route('shop')); ?>"
                   class="text-base lg:text-lg font-medium text-gray-800 hover:text-[#8b5cf6] transition-colors duration-200">
                    Shop all
                </a>

                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="text-base lg:text-lg font-medium text-gray-800 hover:text-[#8b5cf6] transition-colors duration-200">
                    Digital Bouquet
                </a>

                <a href="<?php echo e(route('about')); ?>"
                   class="text-base lg:text-lg font-medium text-gray-800 hover:text-[#8b5cf6] transition-colors duration-200">
                    About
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

            
            <div class="flex items-center justify-center flex-shrink-0">
                <a href="<?php echo e(url('/')); ?>" class="flex items-center">
                    <img
                        src="<?php echo e(asset('images/logo.png')); ?>"
                        alt="Giftify Bloom Logo"
                        class="h-12 w-auto sm:h-16 lg:h-20
                               max-w-[120px] sm:max-w-[160px]
                               object-contain"
                    />
                </a>
            </div>

            
            <div class="flex items-center gap-1">

                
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

                            <span class="hidden sm:inline text-sm font-semibold
                                         text-gray-800 max-w-[80px] truncate">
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
                                   shadow-xl border border-gray-100 py-2 z-[10000]"
                            style="display:none;"
                        >
                            <a href="<?php echo e(route('account')); ?>"
                               class="flex items-center gap-2 px-4 py-2 text-sm
                                      text-gray-700 hover:bg-[#f5f3ff]
                                      hover:text-[#6d2857] transition-colors">
                                My Account
                            </a>

                            <div class="my-1 border-t border-gray-100"></div>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button
                                    type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2
                                           text-sm text-red-500 hover:bg-red-50
                                           transition-colors"
                                >
                                    Logout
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

                
                <?php
                    $cartCount = session('cart')
                        ? array_sum(array_column(session('cart'), 'qty'))
                        : 0;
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

                    <?php if($cartCount > 0): ?>
                        <span
                            class="absolute -top-0.5 -right-0 sm:-top-1 sm:-right-0.5
                                   inline-flex items-center justify-center
                                   min-w-[18px] h-[18px] sm:min-w-[20px] sm:h-[20px]
                                   px-1 rounded-full bg-[#8b5cf6]
                                   text-white text-[11px] sm:text-xs font-bold
                                   leading-none shadow border border-white"
                        >
                            <?php echo e($cartCount > 99 ? '99+' : $cartCount); ?>

                        </span>
                    <?php endif; ?>
                </a>

                
                <div class="hidden sm:flex items-center gap-2 pl-2 sm:pl-4
                            border-l border-gray-200 cursor-pointer
                            hover:bg-gray-50 px-2 py-1.5 rounded-full
                            transition-colors">

                    <div class="w-8 h-6 rounded-sm overflow-hidden
                                flex-shrink-0 border border-gray-200">
                        <div class="w-full h-1/2 bg-red-600"></div>
                        <div class="w-full h-1/2 bg-white"></div>
                    </div>

                    <span class="text-sm font-semibold text-gray-800">
                        IND
                    </span>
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
                    Home
                </a>

                <a href="<?php echo e(route('shop')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    Shop All
                </a>

                <a href="<?php echo e(route('pick.flowers')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    Digital Bouquet
                </a>

                <a href="<?php echo e(route('about')); ?>"
                   class="px-4 py-3 rounded-2xl text-gray-800
                          hover:bg-[#f5f3ff] hover:text-[#6d2857]
                          font-medium transition-colors">
                    About
                </a>

            </nav>
        </div>
    </div>
</nav><?php /**PATH C:\laragon\www\giftifybloom\resources\views/components/navbar.blade.php ENDPATH**/ ?>