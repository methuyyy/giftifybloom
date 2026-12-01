
<?php
    $isSuperAdmin = auth()->user()?->role === 'super_admin';
    $prefix = $isSuperAdmin ? 'super_admin' : 'admin';
    $is = fn(string ...$patterns) => collect($patterns)->some(fn($p) => request()->routeIs($p));
    $store = $isSuperAdmin ? null : auth()->user()?->store;
    $storeLogo = $store?->logoUrl();
?>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,300,0,0&display=swap" rel="stylesheet">
<style>
    .material-symbols-rounded {
        font-variation-settings: 'FILL' 0, 'wght' 300, 'OPSZ' 24;
        font-size: 20px;
        line-height: 1;
    }
    .nav-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 1px;
        text-decoration: none;
        color: #64748b;
        transition: background .15s, color .15s;
        font-family: 'Poppins', system-ui, sans-serif;
    }
    .nav-link:hover {
        background: #f1f0ff;
        color: #5b21b6;
    }
    .nav-link.active {
        background: #ede9fe;
        color: #5b21b6;
        font-weight: 600;
    }
    .nav-link.active .material-symbols-rounded {
        font-variation-settings: 'FILL' 1, 'wght' 500, 'OPSZ' 24;
        color: #7c3aed;
    }
    .section-label {
        display: block;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: #94a3b8;
        padding: 0 14px;
        margin-top: 20px;
        margin-bottom: 4px;
        font-family: 'Poppins', system-ui, sans-serif;
    }
    .sidebar-scrollbar::-webkit-scrollbar { width: 3px; }
    .sidebar-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .sidebar-scrollbar::-webkit-scrollbar-thumb { background: #ddd6fe; border-radius: 3px; }
    /* sub-link (pembayaran, pengiriman, laporan) */
    .nav-link-sub {
        padding-left: 36px;
        font-size: 12.5px;
        color: #94a3b8;
    }
    .nav-link-sub:hover { color: #5b21b6; background: #f8f7ff; }
    .nav-link-sub.active { color: #5b21b6; background: #ede9fe; font-weight: 600; }
</style>

<aside x-cloak
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 w-[260px] flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0"
       style="background: #ffffff; border-right: 1px solid #ede9fe; box-shadow: 4px 0 24px rgba(91,33,182,0.07);">

    
    <div class="flex items-center gap-3.5 px-5 py-[17px] shrink-0"
         style="border-bottom: 1px solid #f0e8ff;">
        <?php if($storeLogo): ?>
            <img src="<?php echo e($storeLogo); ?>"
                 alt="Logo <?php echo e($store->nama); ?>"
                 class="h-10 w-10 rounded-xl object-cover shrink-0 border border-[#ede9fe]"/>
        <?php else: ?>
            <img src="<?php echo e(asset('images/admin/sidebar/logo-bunga.png')); ?>"
                 alt="Giftify Bloom Logo"
                 class="h-10 w-9 object-contain shrink-0"/>
        <?php endif; ?>
        <div style="flex:1; min-width:0;">
            <?php if($isSuperAdmin): ?>
                <p style="font-family:'Dancing Script',cursive; font-size:20px; font-weight:700; line-height:1.2; color:#1e1b4b;">
                    <span style="color:#7c3aed;">Giftify</span><span style="color:#d97706;"> Bloom</span>
                </p>
                <div style="display:inline-flex; align-items:center; gap:4px; margin-top:5px;
                            padding:2px 8px; border-radius:20px;
                            background:linear-gradient(90deg,#fef3c7,#ede9fe); border:1px solid #fcd34d;">
                    <span class="material-symbols-rounded" style="font-size:11px; color:#d97706; font-variation-settings:'FILL' 1,'wght' 600,'OPSZ' 20;">shield_person</span>
                    <span style="font-size:9px; font-weight:800; color:#7c3aed; text-transform:uppercase; letter-spacing:.1em;">Super Admin</span>
                </div>
            <?php else: ?>
                <p style="font-family:'Poppins',system-ui,sans-serif; font-size:14px; font-weight:700; line-height:1.25; color:#1e1b4b;
                          white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                   title="<?php echo e($store?->nama ?? 'Toko Saya'); ?>">
                    <?php echo e($store?->nama ?? 'Toko Saya'); ?>

                </p>
                <div style="display:inline-flex; align-items:center; gap:4px; margin-top:5px;
                            padding:2px 8px; border-radius:20px;
                            background:#f3eeff; border:1px solid #ddd6fe;">
                    <span class="material-symbols-rounded" style="font-size:11px; color:#7c3aed; font-variation-settings:'FILL' 1,'wght' 600,'OPSZ' 20;">storefront</span>
                    <span style="font-size:9px; font-weight:800; color:#7c3aed; text-transform:uppercase; letter-spacing:.1em;">
                        <?php echo e($store?->username ?? 'Toko'); ?>

                    </span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <nav class="flex-1 px-3 py-2 overflow-y-auto sidebar-scrollbar">

        <span class="section-label" style="margin-top:8px;">Utama</span>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.dashboard' : 'admin.dashboard')); ?>"
           class="nav-link <?php echo e($is($prefix.'.dashboard') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">space_dashboard</span>
            Dashboard
        </a>

        
        <?php if($isSuperAdmin): ?>
            <div style="display:flex; align-items:center; justify-content:space-between; padding:0 14px; margin-top:20px; margin-bottom:4px;">
                <span style="font-size:10px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:#7c3aed;">Manajemen Akun</span>
                <span style="font-size:8.5px; font-weight:800; padding:1px 6px; border-radius:6px;
                             background:#ede9fe; color:#7c3aed; border:1px solid #ddd6fe; letter-spacing:.06em;">SUPER</span>
            </div>

            <a href="<?php echo e(route('super_admin.admins.index')); ?>"
               class="nav-link <?php echo e($is('super_admin.admins.*') ? 'active' : ''); ?>">
                <span class="material-symbols-rounded">admin_panel_settings</span>
                Kelola Admin
            </a>

            <a href="<?php echo e(route('super_admin.users.index')); ?>"
               class="nav-link <?php echo e($is('super_admin.users.*') ? 'active' : ''); ?>">
                <span class="material-symbols-rounded">group</span>
                Kelola User
            </a>
        <?php endif; ?>

        <span class="section-label">Kategori Produk</span>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.products.index' : 'admin.products.index')); ?>"
           class="nav-link <?php echo e($is($prefix.'.products.*') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">storefront</span>
            Produk
        </a>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.categories.index' : 'admin.categories.index')); ?>"
           class="nav-link <?php echo e($is($prefix.'.categories.*') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">category</span>
            Kategori
        </a>

        <?php if(! $isSuperAdmin): ?>
            <span class="section-label">Pelanggan Baru</span>

            <a href="<?php echo e(route('admin.customers.index')); ?>"
               class="nav-link <?php echo e($is('admin.customers.*') ? 'active' : ''); ?>">
                <span class="material-symbols-rounded">people</span>
                Pelanggan
            </a>

            <span class="section-label">Digital Buket</span>

            <a href="<?php echo e(route('admin.bouquet-flowers.index')); ?>"
               class="nav-link <?php echo e($is('admin.bouquet-flowers.*') ? 'active' : ''); ?>">
                <span class="material-symbols-rounded">local_florist</span>
                Bunga Buket
            </a>
        <?php endif; ?>

        <span class="section-label">Pemesanan</span>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.orders' : 'admin.orders')); ?>"
           class="nav-link <?php echo e($is($prefix.'.orders*') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">receipt_long</span>
            Daftar Pesanan
        </a>

        <span class="section-label">Interaksi &amp; Sistem</span>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.reviews' : 'admin.reviews')); ?>"
           class="nav-link <?php echo e($is($prefix.'.reviews') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">star</span>
            Ulasan
        </a>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.promotions' : 'admin.promotions.index')); ?>"
           class="nav-link <?php echo e($is($prefix.'.promotions*') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">local_offer</span>
            Promo &amp; Event
        </a>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.messages' : 'admin.messages')); ?>"
           class="nav-link <?php echo e($is($prefix.'.messages*') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">chat</span>
            Pesan
        </a>

        <a href="<?php echo e(route($isSuperAdmin ? 'super_admin.settings' : 'admin.settings')); ?>"
           class="nav-link <?php echo e($is($prefix.'.settings') ? 'active' : ''); ?>">
            <span class="material-symbols-rounded">settings</span>
            Pengaturan
        </a>

    </nav>

    
    <div class="px-3 pb-4 pt-2 shrink-0"
         style="border-top: 1px solid #f0e8ff;">

        
        <div style="display:flex; align-items:center; gap:10px; padding:10px 12px; margin-bottom:4px;
                    border-radius:12px; background:#faf7ff;">
            <div style="width:34px; height:34px; border-radius:50%; display:flex; align-items:center;
                        justify-content:center; font-size:13px; font-weight:700; color:#fff; flex-shrink:0;
                        background:linear-gradient(135deg,#7c3aed,#a855f7);">
                <?php echo e(strtoupper(substr(auth()->user()?->nama ?? auth()->user()?->name ?? 'A', 0, 2))); ?>

            </div>
            <div style="flex:1; min-width:0;">
                <p style="font-size:13px; font-weight:600; color:#1f2937; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; line-height:1.3;">
                    <?php echo e(auth()->user()?->nama ?? auth()->user()?->name ?? 'Admin'); ?>

                </p>
                <p style="font-size:10px; color:#b3a7c2; line-height:1.3;">
                    <?php echo e($isSuperAdmin ? 'Super Administrator' : 'Administrator'); ?>

                </p>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('admin.logout')); ?>" data-ajax data-ajax-success="redirect">
            <?php echo csrf_field(); ?>
            <button type="submit"
                    style="display:flex; align-items:center; gap:11px; width:100%; padding:9px 14px;
                           border-radius:12px; border:none; background:transparent; cursor:pointer;
                           font-size:13.5px; font-weight:500; color:#f87171; transition:background 0.15s;"
                    onmouseover="this.style.background='#fff1f2'"
                    onmouseout="this.style.background='transparent'">
                <span class="material-symbols-rounded" style="color:#f87171; font-size:20px;">logout</span>
                Keluar
            </button>
        </form>
    </div>

</aside>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/components/panel-sidebar.blade.php ENDPATH**/ ?>