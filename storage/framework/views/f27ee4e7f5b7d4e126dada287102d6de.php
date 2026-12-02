<?php $__env->startSection('title', 'Edit Produk'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .has-error { border-color: #f87171 !important; }
</style>


<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.products.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Produk</h1>
        <p id="productNameSubtitle" class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($product->nama); ?></p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-5">

    
    <form id="productForm" method="POST" action="<?php echo e(route('admin.products.update', $product)); ?>" class="flex flex-col gap-5">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Informasi Produk</h2>

            <div class="flex flex-col gap-4">
                
                <div>
                    <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                        Nama Produk <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="nama" value="<?php echo e(old('nama', $product->nama)); ?>"
                           placeholder="Contoh: Sweet Bloom Bouquet"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                  placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                    <p class="field-error hidden text-red-500 text-xs mt-1" data-error-for="nama"></p>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                        Kategori <span class="text-red-400">*</span>
                    </label>
                    <select name="category_id"
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                   text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all">
                        <option value="">— Pilih Kategori —</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>"
                                <?php echo e(old('category_id', $product->category_id) == $cat->id ? 'selected' : ''); ?>>
                                <?php echo e($cat->nama); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="field-error hidden text-red-500 text-xs mt-1" data-error-for="category_id"></p>
                </div>

                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                            Harga (Rp) <span class="text-red-400">*</span>
                        </label>
                        <input type="number" name="harga" value="<?php echo e(old('harga', $product->harga)); ?>"
                               min="0" step="500"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                      placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                        <p class="field-error hidden text-red-500 text-xs mt-1" data-error-for="harga"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                            Stok <span class="text-red-400">*</span>
                        </label>
                        <input type="number" name="stok" value="<?php echo e(old('stok', $product->stok)); ?>"
                               min="0"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                      placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                        <p class="field-error hidden text-red-500 text-xs mt-1" data-error-for="stok"></p>
                    </div>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              placeholder="Tuliskan deskripsi produk..."
                              class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                     placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all resize-none"><?php echo e(old('deskripsi', $product->deskripsi)); ?></textarea>
                    <p class="field-error hidden text-red-500 text-xs mt-1" data-error-for="deskripsi"></p>
                </div>
            </div>
        </div>
    </form>

    
    <div class="flex flex-col gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-1">Foto Saat Ini</h2>
            <p class="text-xs text-[#a18bb5] mb-4">Klik ikon bintang untuk jadikan utama, ikon putar untuk ganti, ikon sampah untuk hapus.</p>

            <p id="photoEmpty"
               class="<?php echo e($product->images->count() ? 'hidden' : ''); ?> text-xs text-[#b3a7c2] py-6 text-center border-2 border-dashed border-[#ede9fe] rounded-xl">
                Belum ada foto.
            </p>

            <div id="photoGrid" class="grid grid-cols-3 gap-2">
                <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="photo-card group relative rounded-xl overflow-hidden bg-[#f5f0ff] border-2 <?php echo e($img->urutan == 0 ? 'border-[#8b5cf6]' : 'border-transparent'); ?>"
                         data-image-id="<?php echo e($img->id); ?>">
                        <img src="<?php echo e(Storage::url($img->url)); ?>" alt="Foto produk" class="w-full aspect-square object-cover"/>

                        <div class="photo-badge absolute top-1 left-1 bg-[#8b5cf6] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md <?php echo e($img->urutan == 0 ? '' : 'hidden'); ?>">Utama</div>

                        <div class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1 p-1 bg-black/45">
                            <button type="button" data-action="thumbnail" title="Jadikan foto utama"
                                    class="w-7 h-7 rounded-lg bg-white/95 text-[#8b5cf6] hover:bg-white flex items-center justify-center text-[11px] shadow-sm">
                                <i class="fa-solid fa-star"></i>
                            </button>
                            <button type="button" data-action="replace" title="Ganti foto"
                                    class="w-7 h-7 rounded-lg bg-white/95 text-[#7c3aed] hover:bg-white flex items-center justify-center text-[11px] shadow-sm">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                            <button type="button" data-action="delete" title="Hapus foto"
                                    class="w-7 h-7 rounded-lg bg-white/95 text-red-500 hover:bg-white flex items-center justify-center text-[11px] shadow-sm">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <p class="text-[11px] text-[#a18bb5] mt-3">Perubahan foto tersimpan otomatis, tanpa memuat ulang halaman.</p>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-800 mb-1">Tambah Foto Baru</h2>
            <p class="text-xs text-[#a18bb5] mb-4">Maksimal 5 foto. Format JPG, PNG, atau WebP. Maks. 2 MB per foto. Setiap foto akan dipotong 1:1 (1000 × 1000 px).</p>

            <div id="dropzone"
                 class="border-2 border-dashed border-[#d4b8ff] rounded-xl p-5 text-center cursor-pointer hover:border-[#8b5cf6] hover:bg-[#faf5ff] transition-all"
                 onclick="document.getElementById('addInput').click()">
                <svg class="h-8 w-8 mx-auto mb-2 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                </svg>
                <p class="text-sm text-[#8b7aa0] font-medium">Klik atau seret foto ke sini</p>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col gap-2">
            <button type="submit" form="productForm" id="saveButton"
                    class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                Simpan Perubahan
            </button>
            <a href="<?php echo e(route('admin.products.index')); ?>"
               class="w-full bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                Batal
            </a>
        </div>

    </div>
</div>


<input type="file" id="addInput" multiple accept="image/*" class="hidden"/>
<input type="file" id="replaceInput" accept="image/*" class="hidden"/>


<div id="toastContainer" class="fixed top-4 right-4 z-[10000] flex flex-col gap-2 pointer-events-none"></div>

<script>
(function () {
    const form         = document.getElementById('productForm');
    const grid         = document.getElementById('photoGrid');
    const emptyEl      = document.getElementById('photoEmpty');
    const toastBox     = document.getElementById('toastContainer');
    const addInput     = document.getElementById('addInput');
    const replaceInput = document.getElementById('replaceInput');
    const saveButton   = document.getElementById('saveButton');

    const CSRF       = <?php echo json_encode(csrf_token(), 15, 512) ?>;
    const IMAGES_URL = <?php echo json_encode(route('admin.products.images.store', $product), 512) ?>;
    const MAX        = 5;

    let replaceTargetId = null;

    /* ---------- Toast ---------- */
    function showToast(message, type) {
        const palette = {
            success: 'bg-emerald-50 border-emerald-200 text-emerald-700',
            error: 'bg-red-50 border-red-200 text-red-600',
        };
        const el = document.createElement('div');
        el.className = 'pointer-events-auto flex items-center gap-2 px-4 py-3 rounded-xl border text-sm font-medium shadow-lg transition-all duration-300 translate-x-4 opacity-0 ' + (palette[type] || palette.success);
        el.textContent = message;
        toastBox.appendChild(el);
        requestAnimationFrame(function () { el.classList.remove('translate-x-4', 'opacity-0'); });
        setTimeout(function () {
            el.classList.add('translate-x-4', 'opacity-0');
            setTimeout(function () { el.remove(); }, 300);
        }, 3000);
    }

    /* ---------- Validasi form ---------- */
    function clearFieldErrors() {
        document.querySelectorAll('[data-error-for]').forEach(function (el) {
            el.textContent = '';
            el.classList.add('hidden');
        });
        form.querySelectorAll('.has-error').forEach(function (el) { el.classList.remove('has-error'); });
    }

    function showFieldErrors(errors) {
        Object.keys(errors).forEach(function (field) {
            const target = document.querySelector('[data-error-for="' + field + '"]');
            if (target) {
                target.textContent = errors[field][0];
                target.classList.remove('hidden');
            }
            const input = form.querySelector('[name="' + field + '"]');
            if (input) { input.classList.add('has-error'); }
        });
    }

    /* ---------- Kartu foto ---------- */
    function buildCard(image) {
        const card = document.createElement('div');
        card.className = 'photo-card group relative rounded-xl overflow-hidden bg-[#f5f0ff] border-2 ' + (image.is_thumbnail ? 'border-[#8b5cf6]' : 'border-transparent');
        card.dataset.imageId = image.id;
        card.innerHTML =
            '<img src="' + image.url + '" alt="Foto produk" class="w-full aspect-square object-cover"/>' +
            '<div class="photo-badge absolute top-1 left-1 bg-[#8b5cf6] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md ' + (image.is_thumbnail ? '' : 'hidden') + '">Utama</div>' +
            '<div class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1 p-1 bg-black/45">' +
                '<button type="button" data-action="thumbnail" title="Jadikan foto utama" class="w-7 h-7 rounded-lg bg-white/95 text-[#8b5cf6] hover:bg-white flex items-center justify-center text-[11px] shadow-sm"><i class="fa-solid fa-star"></i></button>' +
                '<button type="button" data-action="replace" title="Ganti foto" class="w-7 h-7 rounded-lg bg-white/95 text-[#7c3aed] hover:bg-white flex items-center justify-center text-[11px] shadow-sm"><i class="fa-solid fa-arrows-rotate"></i></button>' +
                '<button type="button" data-action="delete" title="Hapus foto" class="w-7 h-7 rounded-lg bg-white/95 text-red-500 hover:bg-white flex items-center justify-center text-[11px] shadow-sm"><i class="fa-solid fa-trash"></i></button>' +
            '</div>';
        return card;
    }

    function syncThumbnail(thumbnailId) {
        grid.querySelectorAll('.photo-card').forEach(function (card) {
            const isThumbnail = String(card.dataset.imageId) === String(thumbnailId);
            card.classList.toggle('border-[#8b5cf6]', isThumbnail);
            card.classList.toggle('border-transparent', !isThumbnail);
            const badge = card.querySelector('.photo-badge');
            if (badge) { badge.classList.toggle('hidden', !isThumbnail); }
        });
    }

    function updateEmptyState() {
        emptyEl.classList.toggle('hidden', grid.querySelectorAll('.photo-card').length > 0);
    }

    function cardCount() {
        return grid.querySelectorAll('.photo-card').length;
    }

    /* ---------- Aksi foto (delegasi klik) ---------- */
    grid.addEventListener('click', function (event) {
        const button = event.target.closest('[data-action]');
        if (!button) { return; }

        const card = button.closest('.photo-card');
        const id = card.dataset.imageId;

        if (button.dataset.action === 'thumbnail') { setThumbnail(card, id); }
        if (button.dataset.action === 'replace') { triggerReplace(id); }
        if (button.dataset.action === 'delete') { deleteImage(card, id); }
    });

    async function setThumbnail(card, id) {
        if (!card.querySelector('.photo-badge').classList.contains('hidden')) { return; }

        const response = await fetch(IMAGES_URL + '/' + id + '/thumbnail', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        });

        if (!response.ok) { showToast('Gagal mengubah foto utama.', 'error'); return; }
        syncThumbnail(id);
        showToast('Foto utama diperbarui.', 'success');
    }

    async function deleteImage(card, id) {
        if (!window.confirm('Hapus foto ini?')) { return; }

        const response = await fetch(IMAGES_URL + '/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        });

        if (!response.ok) { showToast('Gagal menghapus foto.', 'error'); return; }

        const data = await response.json();
        card.remove();
        updateEmptyState();
        if (data.thumbnail_id) { syncThumbnail(data.thumbnail_id); }
        showToast('Foto dihapus.', 'success');
    }

    function triggerReplace(id) {
        replaceTargetId = id;
        replaceInput.value = '';
        replaceInput.click();
    }

    replaceInput.addEventListener('change', async function () {
        const file = this.files[0];
        this.value = '';
        if (!file || !replaceTargetId) { return; }

        const cropped = window.GiftifyCropper ? await window.GiftifyCropper.crop(file, 0, 1) : file;
        if (!cropped) { return; }

        const body = new FormData();
        body.append('image', cropped);

        const response = await fetch(IMAGES_URL + '/' + replaceTargetId + '/replace', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: body,
        });

        if (!response.ok) { showToast('Gagal mengganti foto.', 'error'); return; }

        const data = await response.json();
        const card = grid.querySelector('.photo-card[data-image-id="' + replaceTargetId + '"]');
        if (card) { card.querySelector('img').src = data.image.url; }
        showToast('Foto berhasil diganti.', 'success');
    });

    addInput.addEventListener('change', async function () {
        const selected = Array.from(this.files);
        this.value = '';

        for (let i = 0; i < selected.length; i++) {
            if (cardCount() >= MAX) {
                showToast('Maksimal ' + MAX + ' foto per produk.', 'error');
                break;
            }
            const cropped = window.GiftifyCropper ? await window.GiftifyCropper.crop(selected[i], i, selected.length) : selected[i];
            if (!cropped) { continue; }
            await uploadImage(cropped);
        }
    });

    async function uploadImage(file) {
        const body = new FormData();
        body.append('image', file);

        const response = await fetch(IMAGES_URL, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: body,
        });

        if (!response.ok) {
            const data = await response.json().catch(function () { return {}; });
            showToast(data.message || 'Gagal mengunggah foto.', 'error');
            return;
        }

        const data = await response.json();
        grid.appendChild(buildCard(data.image));
        updateEmptyState();
        showToast('Foto ditambahkan.', 'success');
    }

    /* ---------- Simpan produk (AJAX) ---------- */
    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const originalLabel = saveButton.textContent;
        clearFieldErrors();
        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: new FormData(form),
            });

            if (response.status === 422) {
                const data = await response.json();
                showFieldErrors(data.errors || {});
                showToast('Periksa kembali data produk.', 'error');
                return;
            }

            if (!response.ok) {
                showToast('Gagal menyimpan perubahan.', 'error');
                return;
            }

            const data = await response.json();
            document.getElementById('productNameSubtitle').textContent = form.querySelector('[name="nama"]').value;
            showToast(data.message || 'Perubahan disimpan.', 'success');
        } catch (error) {
            showToast('Terjadi kesalahan jaringan.', 'error');
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = originalLabel;
        }
    });

    updateEmptyState();
})();
</script>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('body-modals'); ?>
    <?php if (isset($component)) { $__componentOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.image-cropper','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('image-cropper'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2)): ?>
<?php $attributes = $__attributesOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2; ?>
<?php unset($__attributesOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2)): ?>
<?php $component = $__componentOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2; ?>
<?php unset($__componentOriginal3ae8a02d7b7cb5dfa32a315c51bfb0b2); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\products\edit.blade.php ENDPATH**/ ?>