
<aside x-cloak
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 w-[235px] bg-white border-r border-[#ede9fe] flex flex-col
              shadow-[4px_0_24px_rgba(91,33,182,0.06)] transition-transform duration-300 lg:translate-x-0">

    
    <div class="flex items-center gap-3.5 px-5 py-4 border-b border-[#f0e8ff]">
        <img src="<?php echo e(asset('images/admin/sidebar/logo-bunga.png')); ?>"
             alt="Giftify Bloom Logo"
             class="h-10 w-9 object-contain shrink-0"/>
        <div>
            <p class="leading-tight" style="font-family:'Georgia',serif; font-style:italic; font-size:16px; line-height:1.2;">
                <span style="color:#7c3aed; font-weight:700;">Giftify</span>
                <span style="color:#d97706; font-weight:700;"> Bloom</span>
            </p>
            <div class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full bg-gradient-to-r from-amber-100 to-purple-100 border border-amber-200">
                <span class="text-[10px]">👑</span>
                <span class="text-[10px] font-extrabold text-[#7c3aed] uppercase tracking-wider">Super Admin</span>
            </div>
        </div>
    </div>

    
    <nav class="flex-1 px-3 py-3 overflow-y-auto">

        
        <p class="text-[10px] font-bold tracking-widest text-[#b3a7c2] uppercase px-4 mt-1 mb-1">Utama</p>

        <a href="<?php echo e(route('super_admin.dashboard')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.dashboard') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            Dashboard
        </a>

        
        <div class="mt-4 mb-1 px-4 flex items-center justify-between">
            <p class="text-[10px] font-bold tracking-widest text-[#7c3aed] uppercase">Manajemen Akun</p>
            <span class="text-[9px] font-bold bg-[#ede9fe] text-[#7c3aed] px-1.5 py-0.2 rounded-md">SUPER</span>
        </div>

        <a href="<?php echo e(route('super_admin.admins.index')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.admins.*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0 text-[#7c3aed]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
            </svg>
            <span>Kelola Admin</span>
        </a>

        
        <p class="text-[10px] font-bold tracking-widest text-[#b3a7c2] uppercase px-4 mt-4 mb-1">Kategori Produk</p>

        <a href="<?php echo e(route('super_admin.categories.index')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.categories.*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Kategori
        </a>

        <a href="<?php echo e(route('super_admin.products.index')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.products.*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Produk
        </a>

        <p class="text-[10px] font-bold tracking-widest text-[#b3a7c2] uppercase px-4 mt-4 mb-1">Pelanggan</p>

        <a href="<?php echo e(route('super_admin.users.index')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.users.*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0 text-[#2563eb]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
            </svg>
            <span>Pelanggan</span>
        </a>

        <p class="text-[10px] font-bold tracking-widest text-[#b3a7c2] uppercase px-4 mt-4 mb-1">Digital Buket</p>

        <a href="<?php echo e(route('super_admin.bouquet-flowers.index')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.bouquet-flowers.*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/>
            </svg>
            Bunga Buket
        </a>

        <p class="text-[10px] font-bold tracking-widest text-[#b3a7c2] uppercase px-4 mt-4 mb-1">Pemesanan</p>

        <a href="<?php echo e(route('super_admin.orders')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.orders*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Daftar Pesanan
        </a>

        <a href="<?php echo e(route('super_admin.payments')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.payments') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
            </svg>
            Pembayaran
        </a>

        <a href="<?php echo e(route('super_admin.delivery')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.delivery') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
            </svg>
            Pengiriman
        </a>

        <a href="<?php echo e(route('super_admin.reports')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.reports') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
            </svg>
            Laporan
        </a>

        
        <p class="text-[10px] font-bold tracking-widest text-[#b3a7c2] uppercase px-4 mt-4 mb-1">Interaksi & Sistem</p>

        <a href="<?php echo e(route('super_admin.reviews')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.reviews') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
            </svg>
            Ulasan
        </a>

        <a href="<?php echo e(route('super_admin.promotions')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.promotions') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
            </svg>
            Promo &amp; Event
        </a>

        <a href="<?php echo e(route('super_admin.messages')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.messages*') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
            </svg>
            Pesan
        </a>

        <a href="<?php echo e(route('super_admin.settings')); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all
                  <?php echo e(request()->routeIs('super_admin.settings') ? 'bg-[#ede9fe] text-[#6d2857] font-semibold shadow-sm' : 'text-[#8b7aa0] hover:bg-[#f3eeff] hover:text-[#6d2857]'); ?>">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Pengaturan
        </a>

    </nav>

    
    <div class="mx-3 mb-2 rounded-2xl bg-gradient-to-br from-[#ede9fe] via-[#f5e8ff] to-[#fce7f3] p-3.5 text-center border border-[#e9d5ff]">
        <div class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white text-[#7c3aed] shadow-xs mb-1.5">
            👑
        </div>
        <p class="text-xs font-bold text-[#6d2857] leading-tight">Super Admin Panel</p>
        <p class="text-[10px] text-[#8b7aa0] mt-0.5">Akses penuh ke seluruh kontrol sistem.</p>
    </div>

    
    <div class="px-3 pb-4 pt-1">
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                    class="w-full flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition-all">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M18 12H9m0 0l3-3m-3 3l3 3"/>
                </svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\components\superadmin-sidebar.blade.php ENDPATH**/ ?>