<?php $__env->startSection('title', 'Produk'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $products = [
        ['id'=>1,'name'=>'Sweet Bloom Bouquet','category'=>'Bouquet','price'=>150000,'stock'=>25,'status'=>'Aktif','img'=>'buket_1.png'],
        ['id'=>2,'name'=>'Lavender Love',      'category'=>'Bouquet','price'=>180000,'stock'=>18,'status'=>'Aktif','img'=>'buket_2.png'],
        ['id'=>3,'name'=>'Couple Gift Box',    'category'=>'Gift',   'price'=>230000,'stock'=>12,'status'=>'Aktif','img'=>'buket_3.png'],
        ['id'=>4,'name'=>'Sunshine Bouquet',   'category'=>'Bouquet','price'=>175000,'stock'=>30,'status'=>'Aktif','img'=>'buket_5.png'],
        ['id'=>5,'name'=>'Dreamy Box',         'category'=>'Gift',   'price'=>290000,'stock'=>8, 'status'=>'Habis','img'=>'buket_4.png'],
        ['id'=>6,'name'=>'Tulip Bouquet',      'category'=>'Bouquet','price'=>165000,'stock'=>20,'status'=>'Aktif','img'=>'buket_6.png'],
    ];
?>

<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Produk</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola produk buket, gift, dan lainnya.</p>
    </div>
    <button class="inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah Produk
    </button>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    
    <div class="flex flex-wrap items-center gap-3 mb-5">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" placeholder="Cari nama produk..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option>Semua Kategori</option>
            <option>Bouquet</option>
            <option>Gift</option>
        </select>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#6d2857] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option>Semua Status</option>
            <option>Aktif</option>
            <option>Habis</option>
        </select>
    </div>

    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Nomor</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Nama Produk</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Kategori</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Harga</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Stok</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Status</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 text-[#b3a7c2] text-xs"><?php echo e($i + 1); ?></td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#f5f0ff] overflow-hidden shrink-0">
                                    <img src="<?php echo e(asset('images/landing/'.$p['img'])); ?>" class="w-full h-full object-contain"/>
                                </div>
                                <span class="font-semibold text-gray-800"><?php echo e($p['name']); ?></span>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-500"><?php echo e($p['category']); ?></td>
                        <td class="py-3 pr-4 font-semibold text-gray-800">Rp <?php echo e(number_format($p['price'],0,',','.')); ?></td>
                        <td class="py-3 pr-4 text-gray-600"><?php echo e($p['stock']); ?></td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                <?php echo e($p['status'] === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600'); ?>">
                                <?php echo e($p['status']); ?>

                            </span>
                        </td>
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <button class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                <button class="w-7 h-7 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-400 transition-colors">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    
    <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
        <p class="text-xs text-[#b3a7c2]">Menampilkan 1–<?php echo e(count($products)); ?> dari <?php echo e(count($products)); ?> produk</p>
        <div class="flex items-center gap-1">
            <?php $__currentLoopData = [1,2,3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="w-7 h-7 rounded-lg text-xs font-bold <?php echo e($pg === 1 ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe]'); ?> transition-colors"><?php echo e($pg); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <button class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] transition-colors">›</button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\products\index.blade.php ENDPATH**/ ?>