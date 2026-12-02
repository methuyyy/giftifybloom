
<?php
    $isSuperAdmin = auth()->user()?->role === 'super_admin';
    $userName = auth()->user()?->nama ?? auth()->user()?->name ?? 'Admin';
    $initials  = strtoupper(substr($userName, 0, 2));
    $store = $isSuperAdmin ? null : auth()->user()?->store;
?>

<style>
    .topbar-btn {
        display:flex; align-items:center; justify-content:center;
        padding:8px; border-radius:10px; border:none; background:transparent;
        color:#6b7280; cursor:pointer; transition:background 0.15s;
        position:relative;
    }
    .topbar-btn:hover { background:#f3f4f6; }
    .topbar-search {
        width:100%; padding:8px 12px 8px 38px; font-size:13.5px;
        border-radius:12px; border:1.5px solid #e8e3ff; background:#f8f7ff;
        color:#374151; outline:none; transition:border-color 0.15s, box-shadow 0.15s;
        font-family: inherit;
    }
    .topbar-search:focus {
        border-color:#a78bfa;
        box-shadow:0 0 0 3px rgba(167,139,250,0.15);
    }
    .topbar-search::placeholder { color:#b3a7c2; }
</style>

<header class="sticky top-0 z-30 flex shrink-0 items-center gap-4 px-5 py-3"
        style="background:rgba(255,255,255,0.93); backdrop-filter:blur(14px); -webkit-backdrop-filter:blur(14px);
               border-bottom:1px solid rgba(0,0,0,0.07); box-shadow:0 1px 16px rgba(0,0,0,0.04);">

    
    <button @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden topbar-btn">
        <span class="material-symbols-rounded" style="font-size:22px;">menu</span>
    </button>

    
    <div style="flex:1; max-width:380px; position:relative;">
        <span class="material-symbols-rounded"
              style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#b3a7c2; font-size:18px; pointer-events:none;">
            search
        </span>
        <input type="text"
               class="topbar-search"
               placeholder="<?php echo e($isSuperAdmin ? 'Cari admin, user, produk, pesanan...' : 'Cari produk, pesanan, pelanggan...'); ?>"/>
    </div>

    
    <div style="display:flex; align-items:center; gap:10px; margin-left:auto;">

        
        <?php if($isSuperAdmin): ?>
            <div class="hidden md:inline-flex"
                 style="align-items:center; gap:6px; padding:6px 12px; border-radius:10px;
                        background:linear-gradient(90deg,rgba(251,191,36,.08),rgba(167,139,250,.08));
                        border:1px solid rgba(251,191,36,.28);">
                <span class="material-symbols-rounded"
                      style="font-size:15px; color:#d97706; font-variation-settings:'FILL' 1,'wght' 500,'OPSZ' 20;">
                    shield_person
                </span>
                <span style="font-size:12px; font-weight:700; color:#d97706;">Super Admin</span>
            </div>
        <?php else: ?>
            <div class="hidden md:inline-flex"
                 style="align-items:center; gap:6px; padding:6px 12px; border-radius:10px;
                        background:rgba(124,58,237,.06); border:1px solid rgba(124,58,237,.2); max-width:220px;">
                <span class="material-symbols-rounded"
                      style="font-size:15px; color:#7c3aed; font-variation-settings:'FILL' 1,'wght' 500,'OPSZ' 20;">
                    storefront
                </span>
                <span style="font-size:12px; font-weight:700; color:#7c3aed; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                    <?php echo e($store?->nama ?? 'Toko Saya'); ?>

                </span>
            </div>
        <?php endif; ?>

        
        <button class="topbar-btn">
            <span class="material-symbols-rounded" style="font-size:22px;">notifications</span>
            <span style="position:absolute; top:6px; right:6px; width:8px; height:8px;
                         border-radius:50%; background:#ef4444; border:2px solid #fff;"></span>
        </button>

        
        <div style="display:flex; align-items:center; gap:10px; padding-left:12px; border-left:1.5px solid #f0e8ff;">
            <div style="width:36px; height:36px; border-radius:50%; display:flex; align-items:center;
                        justify-content:center; font-size:13px; font-weight:700; color:#fff; flex-shrink:0;
                        background:linear-gradient(135deg,#7c3aed,#a855f7); box-shadow:0 2px 8px rgba(124,58,237,.3);">
                <?php echo e($initials); ?>

            </div>
            <div class="hidden sm:block">
                <p style="font-size:13.5px; font-weight:600; color:#111827; line-height:1.3;"><?php echo e($userName); ?></p>
                <p style="font-size:10.5px; font-weight:500; color:<?php echo e($isSuperAdmin ? '#7c3aed' : '#9ca3af'); ?>; line-height:1.2;
                          white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:160px;">
                    <?php echo e($isSuperAdmin ? 'Super Administrator' : ($store?->nama ?? 'Administrator')); ?>

                </p>
            </div>
        </div>

    </div>

</header>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\components\panel-topbar.blade.php ENDPATH**/ ?>