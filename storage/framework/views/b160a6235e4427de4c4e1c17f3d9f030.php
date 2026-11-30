
<?php $__env->startSection('title', 'Edit User — ' . $user->nama); ?>

<?php $__env->startSection('content'); ?>

<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('super_admin.users.index')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-800">Edit Data User</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5"><?php echo e($user->nama); ?> &bull; <?php echo e($user->username); ?></p>
    </div>
</div>

<div class="max-w-xl">
    <form method="POST" action="<?php echo e(route('super_admin.users.update', $user)); ?>" data-ajax data-ajax-success="redirect">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6 flex flex-col gap-4">

            <div class="flex items-center gap-2 pb-2 border-b border-[#f0e8ff]">
                <span class="text-base">👤</span>
                <h2 class="text-sm font-bold text-gray-800">Perbarui Informasi User</h2>
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nama" value="<?php echo e(old('nama', $user->nama)); ?>"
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
                <input type="text" name="username" value="<?php echo e(old('username', $user->username)); ?>"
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
                <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>"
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
                    No. Handphone
                    <span class="text-[#b3a7c2] font-normal ml-1">(opsional)</span>
                </label>
                <input type="text" name="no_hp" value="<?php echo e(old('no_hp', $user->no_hp)); ?>"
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

            
            <div>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Peran Akun (Role) <span class="text-red-400">*</span>
                </label>
                <select name="role"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
                    <option value="customer" <?php echo e(old('role', $user->role) === 'customer' ? 'selected' : ''); ?>>Pelanggan (Customer)</option>
                    <option value="user" <?php echo e(old('role', $user->role) === 'user' ? 'selected' : ''); ?>>User Biasa</option>
                    <option value="admin" <?php echo e(old('role', $user->role) === 'admin' ? 'selected' : ''); ?>>Admin Toko</option>
                </select>
                <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="flex items-center gap-3 p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                <input type="checkbox" id="is_verified" name="is_verified" value="1"
                       <?php echo e(old('is_verified', $user->is_verified) ? 'checked' : ''); ?>

                       class="h-4 w-4 rounded text-[#7c3aed] focus:ring-[#7c3aed] border-gray-300"/>
                <label for="is_verified" class="text-xs font-semibold text-[#5b21b6] cursor-pointer">
                    Status Akun Terverifikasi
                </label>
            </div>

            <hr class="border-[#f0e8ff] my-1"/>

            
            <div>
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ganti Password (Kosongkan jika tidak diubah)</h3>
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Password Baru
                </label>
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
                <label class="block text-xs font-semibold text-[#5b21b6] mb-1.5">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                              placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#f0e8ff]">
                <a href="<?php echo e(route('super_admin.users.index')); ?>"
                   class="px-4 py-2.5 text-sm font-semibold text-[#8b7aa0] hover:bg-[#f5f0ff] rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
                    Perbarui Data User
                </button>
            </div>

        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('SUPER_ADMIN.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\SUPER_ADMIN\users\edit.blade.php ENDPATH**/ ?>