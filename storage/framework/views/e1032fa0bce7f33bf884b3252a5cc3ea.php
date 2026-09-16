<?php $__env->startSection('title', 'Pesan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $messages = [
        ['from'=>'Aretha Putri', 'msg'=>'Halo, apakah tersedia pengiriman same-day?','time'=>'10:24','unread'=>true, 'initials'=>'AP','bg'=>'from-pink-400 to-rose-400'],
        ['from'=>'Salsa Amelia', 'msg'=>'Pesanan saya sudah dikirim?','time'=>'09:12','unread'=>true, 'initials'=>'SA','bg'=>'from-purple-400 to-violet-400'],
        ['from'=>'Nabila Zahra', 'msg'=>'Terima kasih, bunganya cantik! 🌸','time'=>'Kemarin','unread'=>false,'initials'=>'NZ','bg'=>'from-blue-400 to-cyan-400'],
        ['from'=>'Citra Dewi',   'msg'=>'Bisa custom warna bunga tidak?','time'=>'Kemarin','unread'=>false,'initials'=>'CD','bg'=>'from-amber-400 to-orange-400'],
        ['from'=>'Rani Lestari', 'msg'=>'Kapan pesanan saya tiba ya?','time'=>'2 hari lalu','unread'=>false,'initials'=>'RL','bg'=>'from-emerald-400 to-teal-400'],
    ];
?>

<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Pesan</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Kelola pesan dan pertanyaan dari pelanggan.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-5">

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-[#f5f0ff] flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-800">Kotak Masuk</h3>
            <span class="w-5 h-5 rounded-full bg-[#8b5cf6] text-white text-[10px] font-bold flex items-center justify-center">2</span>
        </div>
        <div class="divide-y divide-[#faf5ff]">
            <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start gap-3 px-4 py-3 cursor-pointer <?php echo e($i === 0 ? 'bg-[#faf5ff]' : 'hover:bg-[#faf8ff]'); ?> transition-colors">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br <?php echo e($m['bg']); ?> flex items-center justify-center shrink-0">
                        <span class="text-[10px] font-bold text-white"><?php echo e($m['initials']); ?></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold text-gray-800 truncate"><?php echo e($m['from']); ?></p>
                            <span class="text-[10px] text-[#b3a7c2] shrink-0"><?php echo e($m['time']); ?></span>
                        </div>
                        <p class="text-[11px] text-gray-500 truncate mt-0.5"><?php echo e($m['msg']); ?></p>
                    </div>
                    <?php if($m['unread']): ?>
                        <div class="w-2 h-2 rounded-full bg-[#8b5cf6] shrink-0 mt-1.5"></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm flex flex-col" style="min-height: 420px;">
        
        <div class="px-5 py-3 border-b border-[#f5f0ff] flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-pink-400 to-rose-400 flex items-center justify-center shrink-0">
                <span class="text-[10px] font-bold text-white">AP</span>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-800">Aretha Putri</p>
                <p class="text-[10px] text-emerald-500 font-medium">● Online</p>
            </div>
        </div>

        
        <div class="flex-1 px-5 py-4 flex flex-col gap-3 overflow-y-auto">
            <div class="flex justify-start">
                <div class="max-w-[70%] bg-[#f5f0ff] rounded-2xl rounded-tl-sm px-4 py-2.5">
                    <p class="text-xs text-gray-700">Halo, apakah tersedia pengiriman same-day? 🌸</p>
                    <p class="text-[10px] text-[#b3a7c2] mt-1">10:24</p>
                </div>
            </div>
            <div class="flex justify-end">
                <div class="max-w-[70%] bg-gradient-to-r from-[#8b5cf6] to-[#7c3aed] rounded-2xl rounded-tr-sm px-4 py-2.5">
                    <p class="text-xs text-white">Halo kak! Iya, kami tersedia layanan pengiriman same-day untuk area tertentu 🚚</p>
                    <p class="text-[10px] text-white/60 mt-1">10:26</p>
                </div>
            </div>
            <div class="flex justify-start">
                <div class="max-w-[70%] bg-[#f5f0ff] rounded-2xl rounded-tl-sm px-4 py-2.5">
                    <p class="text-xs text-gray-700">Wah, bagus! Untuk area Malang bisa ya?</p>
                    <p class="text-[10px] text-[#b3a7c2] mt-1">10:28</p>
                </div>
            </div>
        </div>

        
        <div class="px-5 py-3 border-t border-[#f5f0ff] flex items-center gap-3">
            <input type="text" placeholder="Tulis pesan..."
                   class="flex-1 px-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all"/>
            <button class="w-9 h-9 rounded-xl bg-[#8b5cf6] hover:bg-[#7c3aed] flex items-center justify-center text-white transition-colors shrink-0">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                </svg>
            </button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/messages/index.blade.php ENDPATH**/ ?>