<?php $__env->startSection('title', 'Detail Pesan'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex items-center gap-3 mb-5">
    <a href="<?php echo e(route('admin.messages')); ?>"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    <h1 class="text-lg font-bold text-gray-800">Detail Pesan</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-5">

    
    <div class="flex flex-col gap-4">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">

            
            <div class="flex items-start gap-4 mb-5 pb-5 border-b border-[#f5f0ff]">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa]
                            flex items-center justify-center shrink-0 shadow-sm">
                    <span class="text-sm font-bold text-white"><?php echo e(strtoupper(substr($message->name, 0, 2))); ?></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800"><?php echo e($message->name); ?></p>
                    <p class="text-xs text-[#8b7aa0]"><?php echo e($message->email); ?></p>
                    <p class="text-[10px] text-[#b3a7c2] mt-0.5"><?php echo e($message->created_at->format('d M Y, H:i')); ?></p>
                </div>
                <?php if($message->isReplied()): ?>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 shrink-0">
                        ✓ Dibalas
                    </span>
                <?php else: ?>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 shrink-0">
                        Belum dibalas
                    </span>
                <?php endif; ?>
            </div>

            
            <?php if($message->subject): ?>
                <p class="text-xs font-bold text-[#6d2857] mb-2"><?php echo e($message->subject); ?></p>
            <?php endif; ?>

            
            <div class="bg-[#faf5ff] rounded-xl p-4">
                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($message->message); ?></p>
            </div>
        </div>

        
        <?php if($message->isReplied()): ?>
            <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#8b5cf6] to-[#6d2857]
                                flex items-center justify-center shrink-0">
                        <svg class="h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-[#6d2857]">Admin</p>
                        <p class="text-[10px] text-[#b3a7c2]"><?php echo e($message->replied_at?->format('d M Y, H:i')); ?></p>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-[#f5f0ff] to-[#fce7f3] rounded-xl p-4">
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($message->reply); ?></p>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="h-4 w-4 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
                </svg>
                <?php echo e($message->isReplied() ? 'Perbarui Balasan' : 'Tulis Balasan'); ?>

            </h3>

            <?php if(session('success')): ?>
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700 font-medium flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.messages.reply', $message)); ?>" class="flex flex-col gap-3">
                <?php echo csrf_field(); ?>
                <textarea
                    name="reply"
                    rows="6"
                    placeholder="Tulis balasan untuk <?php echo e($message->name); ?>..."
                    class="w-full px-4 py-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-700
                           placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50
                           focus:border-[#c4b5fd] resize-y transition-all leading-relaxed"
                ><?php echo e($message->reply); ?></textarea>
                <?php $__errorArgs = ['reply'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl
                                   bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#6d2857]
                                   hover:from-[#8b5cf6] hover:via-[#7c3aed] hover:to-[#55234a]
                                   text-white font-bold text-sm shadow-[0_8px_20px_rgba(109,40,87,0.25)]
                                   hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                        </svg>
                        Kirim Balasan
                    </button>

                    
                    <form method="POST" action="<?php echo e(route('admin.messages.destroy', $message)); ?>" class="inline"
                          onsubmit="return confirm('Hapus pesan ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl
                                       bg-red-50 hover:bg-red-100 text-red-500 font-semibold text-sm transition-colors">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                            Hapus
                        </button>
                    </form>
                </div>
            </form>
        </div>

    </div>

    
    <div class="flex flex-col gap-4">
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <h3 class="text-sm font-bold text-gray-800 mb-4">Info Pengirim</h3>
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#f5f0ff] flex items-center justify-center shrink-0">
                        <svg class="h-4.5 w-4.5 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#b3a7c2]">Nama</p>
                        <p class="text-sm font-semibold text-gray-800"><?php echo e($message->name); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#f5f0ff] flex items-center justify-center shrink-0">
                        <svg class="h-4.5 w-4.5 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] text-[#b3a7c2]">Email</p>
                        <p class="text-sm font-semibold text-gray-800 truncate"><?php echo e($message->email); ?></p>
                    </div>
                </div>
                <?php if($message->subject): ?>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#f5f0ff] flex items-center justify-center shrink-0">
                            <svg class="h-4.5 w-4.5 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-[#b3a7c2]">Subject</p>
                            <p class="text-sm font-semibold text-gray-800"><?php echo e($message->subject); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#f5f0ff] flex items-center justify-center shrink-0">
                        <svg class="h-4.5 w-4.5 text-[#8b5cf6]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#b3a7c2]">Dikirim</p>
                        <p class="text-sm font-semibold text-gray-800"><?php echo e($message->created_at->format('d M Y, H:i')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\messages\show.blade.php ENDPATH**/ ?>