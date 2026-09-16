<?php $__env->startSection('title', 'Tambah Kategori'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.categories.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Tambah Kategori</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Isi detail kategori baru.</p>
    </div>
</div>

<div class="max-w-lg">
    <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6 flex flex-col gap-5">

            
            <div class="flex items-center gap-4 p-4 bg-[#faf5ff] rounded-xl border border-[#ede9fe]">
                <div id="iconPreview"
                     class="w-14 h-14 rounded-2xl bg-[#ede9fe] flex items-center justify-center text-3xl shrink-0 select-none transition-all">
                    📦
                </div>
                <div>
                    <p id="namaPreview" class="font-bold text-gray-800 text-base leading-tight">Nama Kategori</p>
                    <p class="text-xs text-[#a18bb5] mt-0.5">Preview tampilan kategori</p>
                </div>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#6d2857] mb-1.5">
                    Nama Kategori <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama" id="namaInput" value="<?php echo e(old('nama')); ?>"
                       placeholder="Contoh: Bouquet, Gift Box, Romantic Set..."
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              <?php echo e($errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-[#ede9fe]'); ?>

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
                    Icon Emoji
                    <span class="text-[#b3a7c2] font-normal ml-1">(opsional)</span>
                </label>
                <input type="text" name="icon" id="iconInput" value="<?php echo e(old('icon')); ?>"
                       placeholder="💐"
                       maxlength="10"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <p class="text-[11px] text-[#b3a7c2] mt-1">Ketik atau paste emoji, misal: 💐 🎁 🌸 📦 💜</p>
                <?php $__errorArgs = ['icon'];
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
                <p class="text-xs font-semibold text-[#6d2857] mb-2">Pilih Cepat</p>
                <div class="flex flex-wrap gap-2">
                    <?php $__currentLoopData = ['💐','🎁','🌸','📦','💜','✨','🌷','🌹','💝','🎀','🌺','🧸']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emoji): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button"
                                onclick="setEmoji('<?php echo e($emoji); ?>')"
                                class="w-9 h-9 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] text-lg flex items-center justify-center transition-colors border-2 border-transparent hover:border-[#c4b5fd]">
                            <?php echo e($emoji); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="flex gap-3 pt-1">
                <button type="submit"
                        class="flex-1 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Kategori
                </button>
                <a href="<?php echo e(route('admin.categories.index')); ?>"
                   class="flex-1 bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                    Batal
                </a>
            </div>

        </div>
    </form>
</div>

<script>
function setEmoji(emoji) {
    document.getElementById('iconInput').value = emoji;
    document.getElementById('iconPreview').textContent = emoji;
}

document.getElementById('iconInput').addEventListener('input', function () {
    const val = this.value.trim();
    document.getElementById('iconPreview').textContent = val || '📦';
});

document.getElementById('namaInput').addEventListener('input', function () {
    const val = this.value.trim();
    document.getElementById('namaPreview').textContent = val || 'Nama Kategori';
});

// Init from old() values on page load
(function () {
    const nama = document.getElementById('namaInput').value.trim();
    const icon = document.getElementById('iconInput').value.trim();
    if (nama) document.getElementById('namaPreview').textContent = nama;
    if (icon) document.getElementById('iconPreview').textContent = icon;
})();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/categories/create.blade.php ENDPATH**/ ?>