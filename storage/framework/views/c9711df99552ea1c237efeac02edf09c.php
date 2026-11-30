
<?php $__env->startSection('title', 'Edit Pelanggan'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.customers.show', $customer)); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Pelanggan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($customer->nama); ?></p>
    </div>
</div>

<div class="max-w-xl">
    <form method="POST" action="<?php echo e(route('admin.customers.update', $customer)); ?>" data-ajax data-ajax-success="redirect">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6 flex flex-col gap-4">

            <h2 class="text-sm font-bold text-gray-800">Informasi Akun</h2>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama" value="<?php echo e(old('nama', $customer->nama)); ?>"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              <?php echo e($errors->has('nama') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Username <span class="text-red-400">*</span>
                </label>
                <input type="text" name="username" value="<?php echo e(old('username', $customer->username)); ?>"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              <?php echo e($errors->has('username') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Email <span class="text-red-400">*</span>
                </label>
                <input type="email" name="email" value="<?php echo e(old('email', $customer->email)); ?>"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              <?php echo e($errors->has('email') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    No. HP <span class="text-[#b3a7c2] font-normal ml-1">(opsional)</span>
                </label>
                <input type="text" name="no_hp" value="<?php echo e(old('no_hp', $customer->no_hp)); ?>"
                       placeholder="08123456789"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="flex items-center justify-between p-4 bg-[#faf5ff] rounded-xl border border-[#ede9fe]">
                <div>
                    <p class="text-sm font-semibold text-gray-700">Status Verifikasi</p>
                    <p class="text-xs text-[#a18bb5] mt-0.5">Tandai akun sebagai sudah diverifikasi</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="is_verified" value="0"/>
                    <input type="checkbox" name="is_verified" value="1"
                           class="sr-only peer"
                           <?php echo e(old('is_verified', $customer->is_verified) ? 'checked' : ''); ?>/>
                    <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer
                                peer-checked:after:translate-x-5 peer-checked:bg-[#8b5cf6]
                                after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                after:bg-white after:rounded-full after:h-4 after:w-4
                                after:transition-all transition-colors"></div>
                </label>
            </div>

            <hr class="border-[#f0e8ff]"/>

            <div>
                <p class="text-sm font-bold text-gray-800 mb-1">Ganti Password</p>
                <p class="text-xs text-[#a18bb5] mb-3">Kosongkan jika tidak ingin mengubah password.</p>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">Password Baru</label>
                <input type="password" name="password"
                       placeholder="Minimal 8 karakter"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border
                              <?php echo e($errors->has('password') ? 'border-red-400' : 'border-[#ede9fe]'); ?>

                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>

            
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                    Simpan Perubahan
                </button>
                <a href="<?php echo e(route('admin.customers.show', $customer)); ?>"
                   class="flex-1 bg-[#f5f0ff] hover:bg-[#ede9fe] text-[#7c3aed] text-sm font-semibold py-2.5 rounded-xl transition-colors text-center">
                    Batal
                </a>
            </div>

        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\customers\edit.blade.php ENDPATH**/ ?>