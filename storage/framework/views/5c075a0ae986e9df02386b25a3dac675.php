<?php $__env->startSection('title', 'Edit Produk'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.products.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Produk</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($product->nama); ?></p>
    </div>
</div>

<form method="POST" action="<?php echo e(route('admin.products.update', $product)); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-5">

        
        <div class="flex flex-col gap-5">

            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <h2 class="text-sm font-bold text-gray-800 mb-4">Informasi Produk</h2>

                <div class="flex flex-col gap-4">
                    
                    <div>
                        <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                            Nama Produk <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="nama" value="<?php echo e(old('nama', $product->nama)); ?>"
                               placeholder="Contoh: Sweet Bloom Bouquet"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                      <?php echo e($errors->has('nama') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                                      placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                        <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                            Kategori <span class="text-red-400">*</span>
                        </label>
                        <select name="category_id"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                       <?php echo e($errors->has('category_id') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                                       text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all">
                            <option value="">— Pilih Kategori —</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>"
                                    <?php echo e(old('category_id', $product->category_id) == $cat->id ? 'selected' : ''); ?>>
                                    <?php echo e($cat->nama); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                                Harga (Rp) <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="harga" value="<?php echo e(old('harga', $product->harga)); ?>"
                                   min="0" step="500"
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                          <?php echo e($errors->has('harga') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                            <?php $__errorArgs = ['harga'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                                Stok <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="stok" value="<?php echo e(old('stok', $product->stok)); ?>"
                                   min="0"
                                   class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                                          <?php echo e($errors->has('stok') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                            <?php $__errorArgs = ['stok'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    
                    <div>
                        <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="4"
                                  placeholder="Tuliskan deskripsi produk..."
                                  class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                         placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all resize-none"><?php echo e(old('deskripsi', $product->deskripsi)); ?></textarea>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="flex flex-col gap-5">

            
            <?php if($product->images->count()): ?>
                <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                    <h2 class="text-sm font-bold text-gray-800 mb-1">Foto Saat Ini</h2>
                    <p class="text-xs text-[#a18bb5] mb-4">Centang foto untuk dihapus. Klik bintang untuk jadikan thumbnail utama.</p>

                    <div class="grid grid-cols-3 gap-2">
                        <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative group rounded-xl overflow-hidden border-2
                                        <?php echo e($img->urutan == 0 ? 'border-[#8b5cf6]' : 'border-transparent'); ?>">
                                <img src="<?php echo e(Storage::url($img->url)); ?>"
                                     alt="Foto produk"
                                     class="w-full aspect-square object-cover"/>

                                
                                <?php if($img->urutan == 0): ?>
                                    <div class="absolute top-1 left-1 bg-[#8b5cf6] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md">
                                        Utama
                                    </div>
                                <?php endif; ?>

                                
                                <label class="absolute top-1 right-1 cursor-pointer" title="Jadikan thumbnail">
                                    <input type="radio" name="existing_thumbnail" value="<?php echo e($img->id); ?>"
                                           class="sr-only peer" <?php echo e($img->urutan == 0 ? 'checked' : ''); ?>/>
                                    <div class="w-5 h-5 rounded-full bg-white/80 flex items-center justify-center opacity-0 group-hover:opacity-100 peer-checked:opacity-100 transition-opacity shadow">
                                        <svg class="h-3 w-3 text-[#8b5cf6]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </div>
                                </label>

                                
                                <label class="absolute bottom-1 right-1 cursor-pointer" title="Hapus foto ini">
                                    <input type="checkbox" name="delete_images[]" value="<?php echo e($img->id); ?>"
                                           class="sr-only peer"/>
                                    <div class="w-5 h-5 rounded-full bg-white/80 peer-checked:bg-red-500 flex items-center justify-center opacity-0 group-hover:opacity-100 peer-checked:opacity-100 transition-all shadow">
                                        <svg class="h-3 w-3 text-gray-500 peer-checked:text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                </label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <p class="text-[11px] text-[#a18bb5] mt-3">
                        Perubahan foto akan disimpan setelah klik "Simpan Perubahan".
                    </p>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <h2 class="text-sm font-bold text-gray-800 mb-1">Tambah Foto Baru</h2>
                <p class="text-xs text-[#a18bb5] mb-4">Format JPG, PNG, atau WebP. Maks. 2 MB per foto.</p>

                <div id="dropzone"
                     class="border-2 border-dashed border-[#d4b8ff] rounded-xl p-5 text-center cursor-pointer hover:border-[#8b5cf6] hover:bg-[#faf5ff] transition-all"
                     onclick="document.getElementById('imageInput').click()">
                    <svg class="h-8 w-8 mx-auto mb-2 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                    </svg>
                    <p class="text-sm text-[#8b7aa0] font-medium">Klik atau seret foto ke sini</p>
                </div>
                <input type="file" id="imageInput" name="images[]" multiple accept="image/*" class="hidden"/>

                <div id="previewGrid" class="grid grid-cols-3 gap-2 mt-3 hidden"></div>

                <?php $__errorArgs = ['images.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-xs mt-2"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 flex flex-col gap-2">
                <button type="submit"
                        class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
                <a href="<?php echo e(route('admin.products.index')); ?>"
                   class="w-full bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                    Batal
                </a>
            </div>

        </div>
    </div>
</form>

<script>
(function () {
    const input = document.getElementById('imageInput');
    const grid  = document.getElementById('previewGrid');
    let files   = [];

    input.addEventListener('change', function () {
        const selected = Array.from(this.files).slice(0, 5 - files.length);
        files = files.concat(selected).slice(0, 5);
        renderPreviews();
        rebuildInput();
    });

    function renderPreviews() {
        grid.innerHTML = '';
        if (files.length === 0) { grid.classList.add('hidden'); return; }
        grid.classList.remove('hidden');

        files.forEach(function (file, i) {
            const url  = URL.createObjectURL(file);
            const wrap = document.createElement('div');
            wrap.className = 'relative group rounded-xl overflow-hidden border-2 border-transparent';
            wrap.innerHTML =
                '<img src="' + url + '" class="w-full aspect-square object-cover"/>' +
                '<button type="button" data-idx="' + i + '" class="remove-btn absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full text-xs font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">×</button>';

            wrap.querySelector('.remove-btn').addEventListener('click', function () {
                files.splice(i, 1);
                renderPreviews();
                rebuildInput();
            });

            grid.appendChild(wrap);
        });
    }

    function rebuildInput() {
        const dt = new DataTransfer();
        files.forEach(function (f) { dt.items.add(f); });
        input.files = dt.files;
    }
})();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>