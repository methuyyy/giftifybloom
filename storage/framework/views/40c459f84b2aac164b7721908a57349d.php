<?php $__env->startSection('title', 'Kategori'); ?>

<?php $__env->startSection('content'); ?>
<?php
    // Ikon bunga & tanaman sebagai inline SVG (lihat App\Support\FlowerIconLibrary).
    $flowerIcons = [];
    foreach (\App\Support\FlowerIconLibrary::all() as $iconKey => $flowerIcon) {
        $flowerIcons[] = [
            'name' => \App\Support\FlowerIconLibrary::PREFIX.$iconKey,
            'label' => $flowerIcon['label'],
            'svg' => $flowerIcon['svg'],
        ];
    }

    // Pustaka ikon Font Awesome 6 Free Solid yang sudah diverifikasi tersedia.
    $faIcons = [
        ['name' => 'fa-spa', 'label' => 'Bunga & spa'],
        ['name' => 'fa-leaf', 'label' => 'Daun'],
        ['name' => 'fa-seedling', 'label' => 'Tunas'],
        ['name' => 'fa-tree', 'label' => 'Pohon'],
        ['name' => 'fa-clover', 'label' => 'Semanggi'],
        ['name' => 'fa-feather', 'label' => 'Bulu'],
        ['name' => 'fa-fan', 'label' => 'Kipas'],
        ['name' => 'fa-rainbow', 'label' => 'Pelangi'],
        ['name' => 'fa-sun', 'label' => 'Matahari'],
        ['name' => 'fa-moon', 'label' => 'Bulan'],
        ['name' => 'fa-snowflake', 'label' => 'Salju'],
        ['name' => 'fa-fire', 'label' => 'Api'],
        ['name' => 'fa-droplet', 'label' => 'Tetes air'],
        ['name' => 'fa-wind', 'label' => 'Angin'],
        ['name' => 'fa-gift', 'label' => 'Hadiah'],
        ['name' => 'fa-ribbon', 'label' => 'Pita'],
        ['name' => 'fa-box', 'label' => 'Kotak'],
        ['name' => 'fa-box-open', 'label' => 'Kotak terbuka'],
        ['name' => 'fa-box-archive', 'label' => 'Kotak arsip'],
        ['name' => 'fa-cake-candles', 'label' => 'Kue ulang tahun'],
        ['name' => 'fa-wand-magic-sparkles', 'label' => 'Sihir'],
        ['name' => 'fa-star', 'label' => 'Bintang'],
        ['name' => 'fa-crown', 'label' => 'Mahkota'],
        ['name' => 'fa-gem', 'label' => 'Permata'],
        ['name' => 'fa-trophy', 'label' => 'Trofi'],
        ['name' => 'fa-medal', 'label' => 'Medali'],
        ['name' => 'fa-award', 'label' => 'Penghargaan'],
        ['name' => 'fa-hand-sparkles', 'label' => 'Tangan berkilau'],
        ['name' => 'fa-heart', 'label' => 'Hati'],
        ['name' => 'fa-heart-crack', 'label' => 'Hati patah'],
        ['name' => 'fa-hand-holding-heart', 'label' => 'Kasih sayang'],
        ['name' => 'fa-dove', 'label' => 'Merpati'],
        ['name' => 'fa-handshake', 'label' => 'Jabat tangan'],
        ['name' => 'fa-carrot', 'label' => 'Wortel'],
        ['name' => 'fa-apple-whole', 'label' => 'Apel'],
        ['name' => 'fa-lemon', 'label' => 'Lemon'],
        ['name' => 'fa-cookie', 'label' => 'Kue kering'],
        ['name' => 'fa-ice-cream', 'label' => 'Es krim'],
        ['name' => 'fa-mug-hot', 'label' => 'Minuman hangat'],
        ['name' => 'fa-candy-cane', 'label' => 'Permen'],
        ['name' => 'fa-pizza-slice', 'label' => 'Pizza'],
        ['name' => 'fa-tag', 'label' => 'Label'],
        ['name' => 'fa-tags', 'label' => 'Label banyak'],
        ['name' => 'fa-bag-shopping', 'label' => 'Tas belanja'],
        ['name' => 'fa-cart-shopping', 'label' => 'Keranjang'],
        ['name' => 'fa-basket-shopping', 'label' => 'Keranjang belanja'],
        ['name' => 'fa-store', 'label' => 'Toko'],
        ['name' => 'fa-shop', 'label' => 'Kios'],
        ['name' => 'fa-truck', 'label' => 'Truk'],
        ['name' => 'fa-truck-fast', 'label' => 'Pengiriman cepat'],
        ['name' => 'fa-palette', 'label' => 'Palet'],
        ['name' => 'fa-scissors', 'label' => 'Gunting'],
        ['name' => 'fa-paperclip', 'label' => 'Klip'],
        ['name' => 'fa-pen-fancy', 'label' => 'Pena'],
        ['name' => 'fa-camera', 'label' => 'Kamera'],
        ['name' => 'fa-music', 'label' => 'Musik'],
        ['name' => 'fa-bell', 'label' => 'Lonceng'],
        ['name' => 'fa-shirt', 'label' => 'Kaos'],
        ['name' => 'fa-child', 'label' => 'Anak'],
        ['name' => 'fa-mitten', 'label' => 'Sarung tangan'],
        ['name' => 'fa-socks', 'label' => 'Kaus kaki'],
        ['name' => 'fa-glasses', 'label' => 'Kacamata'],
        ['name' => 'fa-cat', 'label' => 'Kucing'],
        ['name' => 'fa-dog', 'label' => 'Anjing'],
        ['name' => 'fa-paw', 'label' => 'Cakar'],
        ['name' => 'fa-hat-wizard', 'label' => 'Topi'],
    ];

    $iconLibrary = array_merge($flowerIcons, $faIcons);
    $oldFormMode = old('_form') === 'edit' ? 'edit' : 'create';
    $oldCategoryId = (int) old('_category_id', 0);
    $initialFormAction = $oldFormMode === 'edit' && $oldCategoryId > 0
        ? route('admin.categories.update', $oldCategoryId)
        : route('admin.categories.store');
?>

<div
    x-data="categoryManager()"
    @keydown.escape.window="closeForm()"
>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-1 text-xs font-semibold uppercase tracking-[0.18em] text-violet-500">Katalog produk</p>
            <h1 class="text-2xl font-bold text-slate-900">Kategori</h1>
            <p class="mt-1 text-sm text-slate-500">Atur kategori agar pelanggan mudah menemukan bunga favoritnya.</p>
        </div>
        <button
            type="button"
            @click="openCreate()"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-200"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
            </svg>
            Tambah kategori
        </button>
    </div>

    <?php if(session('success')): ?>
        <div role="status" class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="mt-0.5 text-base">✓</span>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div role="alert" class="mb-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <span class="mt-0.5 text-base">!</span>
            <span><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    <div class="mb-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-violet-100 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total kategori</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo e($totalCategories); ?></p>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Kategori aktif</p>
            <p class="mt-2 text-2xl font-bold text-emerald-700"><?php echo e($activeCategories); ?></p>
        </div>
        <div class="rounded-2xl border border-amber-100 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Tidak ditampilkan di toko</p>
            <p class="mt-2 text-2xl font-bold text-amber-700"><?php echo e($totalCategories - $activeCategories); ?></p>
        </div>
    </div>

    <section class="rounded-2xl border border-violet-100 bg-white p-4 shadow-sm sm:p-5">
        <form method="GET" action="<?php echo e(route('admin.categories.index')); ?>" data-live-search data-live-target="#categories-results" class="mb-5 grid gap-3 sm:grid-cols-[minmax(0,1fr)_190px_auto_auto]">
            <label class="relative block">
                <span class="sr-only">Cari kategori</span>
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.2-5.2m0 0A7.5 7.5 0 1 0 5.2 5.2a7.5 7.5 0 0 0 10.6 10.6Z"/>
                </svg>
                <input
                    type="search"
                    name="search"
                    value="<?php echo e(request('search')); ?>"
                    placeholder="Cari nama atau slug kategori"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100"
                >
            </label>
            <label>
                <span class="sr-only">Filter status</span>
                <select
                    name="status"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100"
                >
                    <option value="">Semua status</option>
                    <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="nonaktif" <?php if(request('status') === 'nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                </select>
            </label>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                Terapkan
            </button>
            <?php if(request()->filled('search') || request()->filled('status')): ?>
                <a href="<?php echo e(route('admin.categories.index')); ?>" class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        <div id="categories-results">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar kategori</h2>
                <p class="mt-0.5 text-xs text-slate-500"><?php echo e($categories->total()); ?> kategori ditemukan</p>
            </div>
            <?php if(request()->filled('search') || request()->filled('status')): ?>
                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-medium text-violet-700">Filter aktif</span>
            <?php endif; ?>
        </div>

        <?php if($categories->isNotEmpty()): ?>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="group flex min-h-52 flex-col rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-lg hover:shadow-violet-100/60">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-50 ring-1 ring-violet-100 transition group-hover:bg-violet-100">
                                    <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['icon' => $category->icon,'color' => '#7c3aed','size' => '1.5rem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category->icon),'color' => '#7c3aed','size' => '1.5rem']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $attributes = $__attributesOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__attributesOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $component = $__componentOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__componentOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-slate-900"><?php echo e($category->nama); ?></h3>
                                    <p class="truncate text-xs text-slate-400"><?php echo e($category->slug); ?></p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($category->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'); ?>">
                                <?php echo e($category->is_aktif ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </div>

                        <p class="mt-4 line-clamp-2 min-h-10 text-sm leading-5 text-slate-500">
                            <?php echo e($category->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.'); ?>

                        </p>

                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                                <svg class="h-4 w-4 text-violet-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6a2.25 2.25 0 0 1 2.25-2.25Z"/>
                                </svg>
                                <?php echo e($category->products_count); ?> produk
                            </span>
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    data-category="<?php echo e(json_encode([
                                        'id' => $category->id,
                                        'nama' => $category->nama,
                                        'icon' => $category->icon,
                                        'deskripsi' => $category->deskripsi,
                                        'is_aktif' => $category->is_aktif,
                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)); ?>"
                                    @click="openEdit(JSON.parse($event.currentTarget.dataset.category))"
                                    class="rounded-lg border border-violet-100 px-3 py-2 text-xs font-semibold text-violet-700 transition hover:border-violet-300 hover:bg-violet-50"
                                    aria-label="Edit kategori <?php echo e($category->nama); ?>"
                                >
                                    Edit
                                </button>
                                <form method="POST" action="<?php echo e(route('admin.categories.destroy', $category)); ?>" data-ajax data-confirm="Hapus kategori ini?" data-ajax-remove="article">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button
                                        type="submit"
                                        class="rounded-lg border border-rose-100 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:border-rose-300 hover:bg-rose-50"
                                        aria-label="Hapus kategori <?php echo e($category->nama); ?>"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($categories->hasPages()): ?>
                <div class="mt-6 border-t border-slate-100 pt-4">
                    <?php echo e($categories->onEachSide(1)->links()); ?>

                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">🌷</div>
                <h3 class="mt-4 font-semibold text-slate-900">
                    <?php echo e(request()->filled('search') || request()->filled('status') ? 'Kategori tidak ditemukan' : 'Belum ada kategori'); ?>

                </h3>
                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                    <?php echo e(request()->filled('search') || request()->filled('status') ? 'Coba ubah kata kunci atau filter, atau buat kategori baru.' : 'Tambahkan kategori pertama agar produk bisa dikelompokkan dengan rapi.'); ?>

                </p>
                <button type="button" @click="openCreate()" class="mt-5 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-700">
                    Tambah kategori
                </button>
            </div>
        <?php endif; ?>
        </div>
    </section>

    <div
        x-cloak
        x-show="formOpen"
        x-transition.opacity
        class="fixed inset-0 flex items-center justify-center p-4 sm:p-6"
        style="z-index:9999; background:rgba(15,10,30,0.6); backdrop-filter:blur(3px); -webkit-backdrop-filter:blur(3px);"
        @click.self="closeForm()"
    >
        <section
            x-transition
            role="dialog"
            aria-modal="true"
            aria-labelledby="category-form-title"
            class="relative max-h-[90vh] w-full max-w-xl overflow-y-auto no-scrollbar rounded-3xl bg-white shadow-2xl shadow-slate-950/20"
            @click.stop
        >
            <header class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white/95 px-5 py-4 backdrop-blur sm:px-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-violet-600">Kelola katalog</p>
                    <h2 id="category-form-title" class="mt-1 text-lg font-bold text-slate-900" x-text="formMode === 'edit' ? 'Edit kategori' : 'Tambah kategori'"></h2>
                </div>
                <button type="button" @click="closeForm()" class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup form">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </header>

            <form method="POST" :action="formAction" class="space-y-5 px-5 py-5 sm:px-6" data-ajax data-ajax-success="reload">
                <?php echo csrf_field(); ?>
                <template x-if="formMode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="_form" :value="formMode">
                <input type="hidden" name="_category_id" :value="formMode === 'edit' ? categoryId : ''">

                <div class="flex items-center gap-4 rounded-2xl bg-violet-50/70 p-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white text-3xl text-violet-600 shadow-sm ring-1 ring-violet-100">
                        <span x-show="selectedIconSvg" x-html="selectedIconSvg" class="inline-flex"></span>
                        <i x-show="!selectedIconSvg && isFaIcon" class="fas text-xl text-violet-600" :class="faClass"></i>
                        <span x-show="!selectedIconSvg && !isFaIcon" class="text-base text-slate-400" x-text="form.icon"></span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-violet-700">Pratinjau kategori</p>
                        <p class="mt-1 truncate font-semibold text-slate-900" x-text="form.nama || 'Nama kategori'"></p>
                    </div>
                </div>

                <div>
                    <label for="category-name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama kategori <span class="text-rose-500">*</span></label>
                    <input
                        id="category-name"
                        type="text"
                        name="nama"
                        x-model="form.nama"
                        maxlength="100"
                        required
                        placeholder="Contoh: Buket Bunga"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                    >
                    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-3">
                        <label for="category-icon" class="text-sm font-semibold text-slate-700">Ikon kategori</label>
                        <span class="text-xs text-slate-400">Pilih ikon dari pustaka</span>
                    </div>
                    <input
                        id="category-icon"
                        type="text"
                        name="icon"
                        x-model="form.icon"
                        maxlength="50"
                        placeholder="fa-heart"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                    >
                    <div class="mt-3 rounded-2xl border border-violet-100 bg-violet-50/50 p-3">
                        <div class="mb-2 flex items-center gap-3">
                            <label class="relative block flex-1">
                                <span class="sr-only">Cari ikon</span>
                                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.2-5.2m0 0A7.5 7.5 0 1 0 5.2 5.2a7.5 7.5 0 0 0 10.6 10.6Z"/>
                                </svg>
                                <input
                                    type="search"
                                    x-model="iconSearch"
                                    placeholder="Cari ikon, mis. bunga, hati, hadiah…"
                                    class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-9 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                                >
                            </label>
                            <p class="whitespace-nowrap text-[11px] text-slate-400" x-text="filteredIcons.length + ' ikon'"></p>
                        </div>
                        <div class="grid max-h-48 grid-cols-6 gap-2 overflow-y-auto no-scrollbar pr-1 sm:grid-cols-8">
                            <template x-for="icon in filteredIcons" :key="icon.name">
                                <button
                                    type="button"
                                    @click="form.icon = icon.name"
                                    :class="form.icon === icon.name ? 'border-violet-400 bg-violet-100 text-violet-700 ring-2 ring-violet-200' : 'border-transparent bg-white text-slate-500 hover:-translate-y-0.5 hover:border-violet-200 hover:bg-violet-50 hover:text-violet-600'"
                                    class="flex h-10 items-center justify-center rounded-xl border text-base transition"
                                    :title="icon.label"
                                    :aria-label="'Pilih ikon ' + icon.label"
                                    :aria-pressed="form.icon === icon.name"
                                >
                                    <span x-show="icon.svg" x-html="icon.svg" class="inline-flex"></span>
                                    <i x-show="!icon.svg" class="fas" :class="icon.name"></i>
                                </button>
                            </template>
                            <template x-if="filteredIcons.length === 0">
                                <p class="col-span-full py-4 text-center text-xs text-slate-400">Ikon tidak ditemukan.</p>
                            </template>
                        </div>
                    </div>
                    <?php $__errorArgs = ['icon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="category-description" class="mb-1.5 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea
                        id="category-description"
                        name="deskripsi"
                        x-model="form.deskripsi"
                        rows="3"
                        maxlength="500"
                        placeholder="Jelaskan kategori ini secara singkat..."
                        class="w-full resize-y rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                    ></textarea>
                    <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Tampilkan di toko</p>
                        <p class="mt-0.5 text-xs text-slate-500">Kategori nonaktif tidak terlihat oleh pelanggan.</p>
                    </div>
                    <input type="hidden" name="is_aktif" value="0">
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="checkbox" name="is_aktif" value="1" x-model="form.is_aktif" class="peer sr-only">
                        <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-violet-600 peer-focus:ring-4 peer-focus:ring-violet-100"></span>
                        <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                        <span class="sr-only">Status kategori aktif</span>
                    </label>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                    <button type="button" @click="closeForm()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span x-text="formMode === 'edit' ? 'Simpan perubahan' : 'Simpan kategori'"></span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
    function categoryManager() {
        return {
            formOpen: <?php echo \Illuminate\Support\Js::from($errors->any())->toHtml() ?>,
            formMode: <?php echo \Illuminate\Support\Js::from($oldFormMode)->toHtml() ?>,
            formAction: <?php echo \Illuminate\Support\Js::from($initialFormAction)->toHtml() ?>,
            categoryId: <?php echo \Illuminate\Support\Js::from((string) $oldCategoryId)->toHtml() ?>,
            createAction: <?php echo \Illuminate\Support\Js::from(route('admin.categories.store'))->toHtml() ?>,
            editActionTemplate: <?php echo \Illuminate\Support\Js::from(route('admin.categories.update', ['category' => '__category__']))->toHtml() ?>,
            icons: <?php echo \Illuminate\Support\Js::from($iconLibrary)->toHtml() ?>,
            defaultIconSvg: <?php echo \Illuminate\Support\Js::from(\App\Support\FlowerIconLibrary::resolve('flr:flower'))->toHtml() ?>,
            iconSearch: '',
            form: {
                nama: <?php echo \Illuminate\Support\Js::from(old('nama', ''))->toHtml() ?>,
                icon: <?php echo \Illuminate\Support\Js::from(old('icon', 'fa-tag'))->toHtml() ?>,
                deskripsi: <?php echo \Illuminate\Support\Js::from(old('deskripsi', ''))->toHtml() ?>,
                is_aktif: <?php echo \Illuminate\Support\Js::from((bool) old('is_aktif', true))->toHtml() ?>,
            },
            get selectedIconSvg() {
                const value = (this.form.icon || '').trim();

                if (value === '') {
                    return this.defaultIconSvg;
                }

                const icon = this.icons.find((item) => item.name === value);

                return icon && icon.svg ? icon.svg : '';
            },
            get faClass() {
                const value = (this.form.icon || '').trim();

                if (!value.includes('fa-')) {
                    return '';
                }

                return value.startsWith('fa-') ? 'fas ' + value : value;
            },
            get isFaIcon() {
                return this.faClass !== '';
            },
            get filteredIcons() {
                const query = (this.iconSearch || '').trim().toLowerCase();

                if (query === '') {
                    return this.icons;
                }

                return this.icons.filter((icon) => icon.name.toLowerCase().includes(query) || icon.label.toLowerCase().includes(query));
            },
            openCreate() {
                this.formMode = 'create';
                this.formAction = this.createAction;
                this.categoryId = '';
                this.iconSearch = '';
                this.form = { nama: '', icon: 'fa-tag', deskripsi: '', is_aktif: true };
                this.formOpen = true;
                this.$nextTick(() => document.getElementById('category-name')?.focus());
            },
            openEdit(category) {
                this.formMode = 'edit';
                this.categoryId = String(category.id);
                this.formAction = this.editActionTemplate.replace('__category__', this.categoryId);
                this.iconSearch = '';
                this.form = {
                    nama: category.nama || '',
                    icon: category.icon || 'fa-tag',
                    deskripsi: category.deskripsi || '',
                    is_aktif: Boolean(category.is_aktif),
                };
                this.formOpen = true;
                this.$nextTick(() => document.getElementById('category-name')?.focus());
            },
            closeForm() {
                this.formOpen = false;
            },
        };
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\categories\manage.blade.php ENDPATH**/ ?>