<?php $__env->startSection('title', 'Bunga Buket'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $oldFormMode = old('_form') === 'edit' ? 'edit' : 'create';
    $oldFlowerId = (int) old('_flower_id', 0);
    $initialFormAction = $oldFormMode === 'edit' && $oldFlowerId > 0
        ? route('admin.bouquet-flowers.update', $oldFlowerId)
        : route('admin.bouquet-flowers.store');
?>

<div
    x-data="bouquetFlowerManager()"
    @keydown.escape.window="closeForm()"
>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-1 text-xs font-semibold uppercase tracking-[0.18em] text-violet-500">Digital bouquet</p>
            <h1 class="text-2xl font-bold text-slate-900">Bunga Buket</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola bunga yang bisa dipilih pelanggan saat merangkai buket digital.</p>
        </div>
        <button
            type="button"
            @click="openCreate()"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-200"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
            </svg>
            Tambah bunga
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
            <p class="text-xs font-medium text-slate-500">Total bunga</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo e($totalFlowers); ?></p>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Tampil di bouquet</p>
            <p class="mt-2 text-2xl font-bold text-emerald-700"><?php echo e($activeFlowers); ?></p>
        </div>
        <div class="rounded-2xl border border-amber-100 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Disembunyikan</p>
            <p class="mt-2 text-2xl font-bold text-amber-700"><?php echo e($totalFlowers - $activeFlowers); ?></p>
        </div>
    </div>

    <section class="rounded-2xl border border-violet-100 bg-white p-4 shadow-sm sm:p-5">
        <div class="mb-4">
            <h2 class="font-semibold text-slate-900">Daftar bunga</h2>
            <p class="mt-0.5 text-xs text-slate-500"><?php echo e($totalFlowers); ?> bunga tersedia</p>
        </div>

        <?php if($flowers->isNotEmpty()): ?>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <?php $__currentLoopData = $flowers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flower): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-lg hover:shadow-violet-100/60">
                        <div class="relative mb-3 flex h-28 items-center justify-center rounded-xl bg-violet-50/60 ring-1 ring-violet-100">
                            <img src="<?php echo e($flower->imageUrl()); ?>" alt="<?php echo e($flower->label); ?>"
                                 class="h-20 w-20 object-contain transition-transform duration-300 group-hover:scale-110">
                            <span class="absolute right-2 top-2 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($flower->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'); ?>">
                                <?php echo e($flower->is_aktif ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </div>

                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-slate-900"><?php echo e($flower->label); ?></h3>
                            <p class="truncate text-xs text-slate-400">key: <?php echo e($flower->key); ?></p>
                        </div>

                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3">
                            <span class="text-xs text-slate-500">Urutan <?php echo e($flower->urutan); ?></span>
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    data-flower="<?php echo e(json_encode([
                                        'id' => $flower->id,
                                        'label' => $flower->label,
                                        'image' => $flower->imageUrl(),
                                        'urutan' => $flower->urutan,
                                        'is_aktif' => $flower->is_aktif,
                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)); ?>"
                                    @click="openEdit(JSON.parse($event.currentTarget.dataset.flower))"
                                    class="rounded-lg border border-violet-100 px-3 py-2 text-xs font-semibold text-violet-700 transition hover:border-violet-300 hover:bg-violet-50"
                                    aria-label="Edit bunga <?php echo e($flower->label); ?>"
                                >
                                    Edit
                                </button>
                                <form method="POST" action="<?php echo e(route('admin.bouquet-flowers.destroy', $flower)); ?>" data-ajax data-confirm="Hapus bunga ini?" data-ajax-remove="article">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button
                                        type="submit"
                                        class="rounded-lg border border-rose-100 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:border-rose-300 hover:bg-rose-50"
                                        aria-label="Hapus bunga <?php echo e($flower->label); ?>"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">
                    <i class="fas fa-spa text-violet-400"></i>
                </div>
                <h3 class="mt-4 font-semibold text-slate-900">Belum ada bunga</h3>
                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">Tambahkan bunga pertama agar pelanggan bisa merangkai buket digital.</p>
                <button type="button" @click="openCreate()" class="mt-5 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-700">
                    Tambah bunga
                </button>
            </div>
        <?php endif; ?>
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
            aria-labelledby="flower-form-title"
            class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto no-scrollbar rounded-3xl bg-white shadow-2xl shadow-slate-950/20"
            @click.stop
        >
            <header class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white/95 px-5 py-4 backdrop-blur sm:px-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-violet-600">Katalog bunga</p>
                    <h2 id="flower-form-title" class="mt-1 text-lg font-bold text-slate-900" x-text="formMode === 'edit' ? 'Edit bunga' : 'Tambah bunga'"></h2>
                </div>
                <button type="button" @click="closeForm()" class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup form">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </header>

            <form method="POST" :action="formAction" enctype="multipart/form-data" class="space-y-5 px-5 py-5 sm:px-6" data-ajax data-ajax-success="reload">
                <?php echo csrf_field(); ?>
                <template x-if="formMode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="_form" :value="formMode">
                <input type="hidden" name="_flower_id" :value="formMode === 'edit' ? flowerId : ''">

                <div class="flex items-center gap-4 rounded-2xl bg-violet-50/70 p-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-violet-100">
                        <template x-if="imagePreview">
                            <img :src="imagePreview" alt="Pratinjau bunga" class="h-14 w-14 object-contain">
                        </template>
                        <template x-if="!imagePreview">
                            <i class="fas fa-spa text-xl text-violet-300"></i>
                        </template>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-violet-700">Pratinjau bunga</p>
                        <p class="mt-1 truncate font-semibold text-slate-900" x-text="form.label || 'Nama bunga'"></p>
                    </div>
                </div>

                <div>
                    <label for="flower-label" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama bunga <span class="text-rose-500">*</span></label>
                    <input
                        id="flower-label"
                        type="text"
                        name="label"
                        x-model="form.label"
                        maxlength="80"
                        required
                        placeholder="Contoh: Sunflower"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                    >
                    <p data-error-for="label" class="mt-1.5 hidden text-xs font-medium text-rose-600"></p>
                    <?php $__errorArgs = ['label'];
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
                    <label for="flower-image" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Gambar bunga <span x-show="formMode === 'create'" class="text-rose-500">*</span>
                        <span x-show="formMode === 'edit'" class="font-normal text-slate-400">(biarkan kosong bila tidak diganti)</span>
                    </label>
                    <input
                        id="flower-image"
                        type="file"
                        name="image"
                        accept="image/png,image/jpeg,image/webp"
                        @change="onImageChange($event)"
                        :required="formMode === 'create'"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600 outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-violet-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-violet-700 hover:file:bg-violet-100 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                    >
                    <p class="mt-1 text-xs text-slate-400">PNG transparan disarankan, maksimal 2&nbsp;MB.</p>
                    <p data-error-for="image" class="mt-1.5 hidden text-xs font-medium text-rose-600"></p>
                    <?php $__errorArgs = ['image'];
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
                    <label for="flower-order" class="mb-1.5 block text-sm font-semibold text-slate-700">Urutan tampil <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input
                        id="flower-order"
                        type="number"
                        name="urutan"
                        x-model="form.urutan"
                        min="0"
                        placeholder="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
                    >
                    <p class="mt-1 text-xs text-slate-400">Angka lebih kecil tampil lebih dulu.</p>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Tampilkan di bouquet</p>
                        <p class="mt-0.5 text-xs text-slate-500">Bunga nonaktif tidak bisa dipilih pelanggan.</p>
                    </div>
                    <input type="hidden" name="is_aktif" value="0">
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="checkbox" name="is_aktif" value="1" x-model="form.is_aktif" class="peer sr-only">
                        <span class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-violet-600 peer-focus:ring-4 peer-focus:ring-violet-100"></span>
                        <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                        <span class="sr-only">Status bunga aktif</span>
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
                        <span x-text="formMode === 'edit' ? 'Simpan perubahan' : 'Simpan bunga'"></span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
    function bouquetFlowerManager() {
        return {
            formOpen: <?php echo \Illuminate\Support\Js::from($errors->any())->toHtml() ?>,
            formMode: <?php echo \Illuminate\Support\Js::from($oldFormMode)->toHtml() ?>,
            formAction: <?php echo \Illuminate\Support\Js::from($initialFormAction)->toHtml() ?>,
            flowerId: <?php echo \Illuminate\Support\Js::from((string) $oldFlowerId)->toHtml() ?>,
            createAction: <?php echo \Illuminate\Support\Js::from(route('admin.bouquet-flowers.store'))->toHtml() ?>,
            editActionTemplate: <?php echo \Illuminate\Support\Js::from(route('admin.bouquet-flowers.update', ['bouquetFlower' => '__flower__']))->toHtml() ?>,
            imagePreview: null,
            form: {
                label: <?php echo \Illuminate\Support\Js::from(old('label', ''))->toHtml() ?>,
                urutan: <?php echo \Illuminate\Support\Js::from(old('urutan', ''))->toHtml() ?>,
                is_aktif: <?php echo \Illuminate\Support\Js::from((bool) old('is_aktif', true))->toHtml() ?>,
            },
            openCreate() {
                this.formMode = 'create';
                this.formAction = this.createAction;
                this.flowerId = '';
                this.imagePreview = null;
                this.form = { label: '', urutan: '', is_aktif: true };
                this.formOpen = true;
                this.$nextTick(() => document.getElementById('flower-label')?.focus());
            },
            openEdit(flower) {
                this.formMode = 'edit';
                this.flowerId = String(flower.id);
                this.formAction = this.editActionTemplate.replace('__flower__', this.flowerId);
                this.imagePreview = flower.image || null;
                this.form = {
                    label: flower.label || '',
                    urutan: flower.urutan ?? '',
                    is_aktif: Boolean(flower.is_aktif),
                };
                this.formOpen = true;
                this.$nextTick(() => document.getElementById('flower-label')?.focus());
            },
            onImageChange(event) {
                const file = event.target.files && event.target.files[0];
                this.imagePreview = file ? URL.createObjectURL(file) : this.imagePreview;
            },
            closeForm() {
                this.formOpen = false;
            },
        };
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/bouquet-flowers/manage.blade.php ENDPATH**/ ?>