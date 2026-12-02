
<?php $__env->startSection('title', 'Edit Kategori'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.categories.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Kategori</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($category->nama); ?></p>
    </div>
</div>

<div class="max-w-lg">
    <form method="POST" action="<?php echo e(route('admin.categories.update', $category)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6 flex flex-col gap-5">

            
            <div class="flex items-center gap-4 p-4 bg-[#faf5ff] rounded-xl border border-[#ede9fe]">
                <div id="iconPreview"
                     class="w-14 h-14 rounded-2xl bg-[#ede9fe] flex items-center justify-center shrink-0 transition-all">
                    <i id="iconPreviewEl" class="fas <?php echo e(old('icon', $category->icon) ?: 'fa-tag'); ?> text-2xl text-[#8b5cf6]"></i>
                </div>
                <div>
                    <p id="namaPreview" class="font-bold text-gray-800 text-base leading-tight">
                        <?php echo e(old('nama', $category->nama)); ?>

                    </p>
                    <p class="text-xs text-[#a18bb5] mt-0.5">
                        <?php echo e($category->products_count ?? $category->products()->count()); ?> produk dalam kategori ini
                    </p>
                </div>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Nama Kategori <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama" id="namaInput"
                       value="<?php echo e(old('nama', $category->nama)); ?>"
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
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">Icon</label>
                <div class="flex gap-2">
                    <div class="w-10 h-10 rounded-xl bg-[#ede9fe] flex items-center justify-center shrink-0">
                        <i id="iconInputPreviewEl" class="fas <?php echo e(old('icon', $category->icon) ?: 'fa-tag'); ?> text-[#8b5cf6]"></i>
                    </div>
                    <input type="text" name="icon" id="iconInput"
                           value="<?php echo e(old('icon', $category->icon) ?: 'fa-tag'); ?>"
                           placeholder="fa-tag"
                           class="flex-1 px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                  placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all font-mono"/>
                    <button type="button" onclick="openIconPicker()"
                            class="px-3.5 py-2.5 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-xs font-bold rounded-xl transition-colors whitespace-nowrap">
                        Pilih Icon
                    </button>
                </div>
                <p class="text-[11px] text-[#b3a7c2] mt-1">Klik "Pilih Icon" untuk membuka picker, atau ketik class FA seperti <span class="font-mono">fa-heart</span></p>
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
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Deskripsi <span class="text-[#b3a7c2] font-normal">(opsional)</span>
                </label>
                <textarea name="deskripsi" rows="3"
                          placeholder="Deskripsi singkat kategori..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                                 placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all resize-none"><?php echo e(old('deskripsi', $category->deskripsi)); ?></textarea>
            </div>

            
            <div class="flex items-center gap-2 bg-[#faf5ff] rounded-xl px-3.5 py-2.5 border border-[#ede9fe]">
                <svg class="h-3.5 w-3.5 text-[#c4b5fd] shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/>
                </svg>
                <p class="text-xs text-[#a18bb5]">Slug: <span class="font-mono text-[#7c3aed]"><?php echo e($category->slug); ?></span></p>
            </div>

            
            <div class="flex gap-3 pt-1">
                <button type="submit"
                        class="flex-1 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
                <a href="<?php echo e(route('admin.categories.index')); ?>"
                   class="flex-1 bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                    Batal
                </a>
            </div>

        </div>
    </form>
</div>


<div id="iconPickerModal"
     style="display:none; position:fixed; inset:0; z-index:99999; align-items:center; justify-content:center; background:rgba(0,0,0,.55); backdrop-filter:blur(2px);"
     onclick="if(event.target===this) closeIconPicker()">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <i class="fas fa-icons text-[#8b5cf6]"></i>
                <h2 class="font-bold text-gray-800">Pilih Icon</h2>
            </div>
            <button type="button" onclick="closeIconPicker()"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold transition-colors">
                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Tutup
            </button>
        </div>
        <div class="px-5 py-3 border-b border-gray-100">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" id="iconSearch" placeholder="Cari icon..."
                       oninput="filterIcons(this.value)"
                       class="w-full pl-9 pr-4 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-gray-400
                              focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
        </div>
        <div id="iconGrid" class="p-4 overflow-y-auto no-scrollbar grid grid-cols-4 sm:grid-cols-4 gap-2"></div>
    </div>
</div>

<script>
const FA_ICONS = [
    'fa-star','fa-heart','fa-home','fa-user','fa-bell','fa-camera','fa-music','fa-film',
    'fa-gamepad','fa-shopping-bag','fa-book','fa-pen','fa-palette','fa-masks-theater',
    'fa-leaf','fa-fire','fa-sun','fa-moon','fa-cloud','fa-umbrella','fa-globe','fa-plane',
    'fa-car','fa-train','fa-gift','fa-crown','fa-gem','fa-diamond','fa-trophy','fa-medal',
    'fa-award','fa-bolt','fa-magic','fa-wand-magic-sparkles','fa-sparkles','fa-rainbow',
    'fa-seedling','fa-tree','fa-apple-alt','fa-lemon','fa-carrot',
    'fa-birthday-cake','fa-mug-hot','fa-ice-cream','fa-pizza-slice','fa-candy-cane',
    'fa-shopping-cart','fa-bag-shopping','fa-tags','fa-tag','fa-ticket',
    'fa-envelope','fa-phone','fa-comment','fa-comments','fa-paper-plane',
    'fa-image','fa-images','fa-video','fa-headphones','fa-microphone',
    'fa-paint-brush','fa-scissors','fa-hammer','fa-wrench','fa-tools',
    'fa-map-marker-alt','fa-map','fa-compass','fa-flag','fa-bookmark',
    'fa-lock','fa-unlock','fa-shield-alt','fa-eye','fa-search',
    'fa-clock','fa-calendar','fa-chart-bar','fa-chart-pie','fa-chart-line',
    'fa-graduation-cap','fa-briefcase','fa-building','fa-hospital','fa-church',
    'fa-baby','fa-child','fa-female','fa-male','fa-users','fa-user-friends',
    'fa-dog','fa-cat','fa-dove','fa-fish','fa-dragon',
    'fa-shirt','fa-hat-wizard','fa-glasses','fa-ring','fa-socks',
    'fa-spa','fa-hand-holding-heart','fa-hands-holding','fa-infinity',
    'fa-yin-yang','fa-peace','fa-smile','fa-laugh','fa-kiss',
];

let selectedIcon = '<?php echo e(old('icon', $category->icon) ?: 'fa-tag'); ?>';

function renderIcons(query = '') {
    const grid = document.getElementById('iconGrid');
    const q = query.toLowerCase().replace(/^fa-?/, 'fa-');
    const filtered = q ? FA_ICONS.filter(ic => ic.includes(q)) : FA_ICONS;

    grid.innerHTML = filtered.map(ic => `
        <button type="button"
                onclick="selectIcon('${ic}')"
                data-icon="${ic}"
                class="icon-btn flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 transition-all hover:scale-105
                       ${ic === selectedIcon ? 'border-[#8b5cf6] bg-[#ede9fe]' : 'border-transparent bg-[#faf5ff] hover:bg-[#ede9fe] hover:border-[#c4b5fd]'}">
            <i class="fas ${ic} text-xl text-[#8b5cf6]"></i>
            <span class="text-[10px] text-gray-500 leading-tight text-center break-all">${ic}</span>
        </button>
    `).join('');
}

function filterIcons(val) { renderIcons(val); }

function selectIcon(icon) {
    selectedIcon = icon;
    document.getElementById('iconInput').value = icon;
    document.getElementById('iconPreviewEl').className = `fas ${icon} text-2xl text-[#8b5cf6]`;
    document.getElementById('iconInputPreviewEl').className = `fas ${icon} text-[#8b5cf6]`;
    renderIcons(document.getElementById('iconSearch').value);
    closeIconPicker();
}

function openIconPicker() {
    document.getElementById('iconPickerModal').style.display = 'flex';
    document.getElementById('iconSearch').value = '';
    document.body.style.overflow = 'hidden';
    const main = document.querySelector('main');
    if (main) main.style.overflow = 'hidden';
    renderIcons();
    setTimeout(() => document.getElementById('iconSearch').focus(), 100);
}

function closeIconPicker() {
    document.getElementById('iconPickerModal').style.display = 'none';
    document.body.style.overflow = '';
    const main = document.querySelector('main');
    if (main) main.style.overflow = '';
}

document.getElementById('iconInput').addEventListener('input', function () {
    const val = this.value.trim();
    const faClass = val.startsWith('fa-') ? val : 'fa-tag';
    document.getElementById('iconPreviewEl').className = `fas ${faClass} text-2xl text-[#8b5cf6]`;
    document.getElementById('iconInputPreviewEl').className = `fas ${faClass} text-[#8b5cf6]`;
    selectedIcon = faClass;
});

document.getElementById('namaInput').addEventListener('input', function () {
    document.getElementById('namaPreview').textContent = this.value.trim() || 'Nama Kategori';
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\categories\edit.blade.php ENDPATH**/ ?>