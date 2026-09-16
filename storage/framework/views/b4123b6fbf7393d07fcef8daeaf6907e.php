<?php $__env->startSection('title', 'Pengaturan'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Pengaturan</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Kelola pengaturan website Giftify Bloom.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center gap-2 mb-5 pb-4 border-b border-[#f5f0ff]">
            <span class="text-xl">🏪</span>
            <h3 class="text-sm font-bold text-gray-800">Profil Toko</h3>
        </div>
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Nama Toko</label>
                <input type="text" value="Giftify Bloom"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Tagline</label>
                <input type="text" value="Hadiah untuk setiap cerita"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Email Kontak</label>
                <input type="email" value="info@giftifybloom.com"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Nomor WhatsApp</label>
                <input type="text" value="+62 812 3456 7890"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <button class="self-end inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                Simpan Perubahan
            </button>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center gap-2 mb-5 pb-4 border-b border-[#f5f0ff]">
            <span class="text-xl">🚚</span>
            <h3 class="text-sm font-bold text-gray-800">Pengaturan Pengiriman</h3>
        </div>
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Ongkos Kirim Default</label>
                <input type="number" value="15000"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Estimasi Pengiriman</label>
                <select class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all">
                    <option>1–2 hari kerja</option>
                    <option>2–3 hari kerja</option>
                    <option>Same day</option>
                </select>
            </div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                <div>
                    <p class="text-xs font-bold text-gray-700">Gratis Ongkir</p>
                    <p class="text-[10px] text-[#a18bb5]">Aktifkan gratis ongkir untuk pembelian tertentu</p>
                </div>
                <div class="w-10 h-6 bg-[#8b5cf6] rounded-full relative cursor-pointer">
                    <div class="w-4 h-4 bg-white rounded-full absolute top-1 right-1"></div>
                </div>
            </div>
            <button class="self-end inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                Simpan Perubahan
            </button>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center gap-2 mb-5 pb-4 border-b border-[#f5f0ff]">
            <span class="text-xl">🔔</span>
            <h3 class="text-sm font-bold text-gray-800">Notifikasi</h3>
        </div>
        <div class="flex flex-col gap-3">
            <?php $__currentLoopData = ['Pesanan baru masuk','Ulasan baru','Stok menipis','Pembayaran dikonfirmasi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                    <p class="text-xs font-medium text-gray-700"><?php echo e($notif); ?></p>
                    <div class="w-10 h-6 bg-[#8b5cf6] rounded-full relative cursor-pointer">
                        <div class="w-4 h-4 bg-white rounded-full absolute top-1 right-1"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
        <div class="flex items-center gap-2 mb-5 pb-4 border-b border-[#f5f0ff]">
            <span class="text-xl">🔒</span>
            <h3 class="text-sm font-bold text-gray-800">Keamanan</h3>
        </div>
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Password Saat Ini</label>
                <input type="password" placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Password Baru</label>
                <input type="password" placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-[#504068]">Konfirmasi Password Baru</label>
                <input type="password" placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
            </div>
            <button class="self-end inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                Update Password
            </button>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\settings\index.blade.php ENDPATH**/ ?>