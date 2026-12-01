<?php $__env->startSection('title', 'Pengaturan'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pengaturan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola tampilan landing, profil toko, dan lokasi pengambilan pesanan.</p>
    </div>
    <a href="<?php echo e(url('/')); ?>" target="_blank"
       class="inline-flex items-center gap-1.5 text-xs font-bold text-[#7c3aed] hover:underline shrink-0 mt-1">
        <span class="material-symbols-rounded" style="font-size:15px;">open_in_new</span>
        Lihat di halaman user
    </a>
</div>

<?php if(session('success')): ?>
    <div class="mb-5 flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
        <span class="material-symbols-rounded" style="font-size:17px;font-variation-settings:'FILL' 1,'wght' 400,'OPSZ' 20;">check_circle</span>
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="mb-5 flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 text-sm font-medium px-4 py-3 rounded-xl">
        <span class="material-symbols-rounded" style="font-size:17px;font-variation-settings:'FILL' 1,'wght' 400,'OPSZ' 20;">error</span>
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" data-ajax data-ajax-success="reload" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <div class="flex items-center gap-2.5 mb-5 pb-4 border-b border-[#f5f0ff]">
                <span class="w-8 h-8 rounded-xl bg-[#ede9fe] flex items-center justify-center shrink-0">
                    <span class="material-symbols-rounded text-[#7c3aed]" style="font-size:17px;">palette</span>
                </span>
                <h3 class="text-sm font-bold text-gray-800">Tampilan Landing User</h3>
            </div>
            <div class="flex flex-col gap-4">

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Judul Hero</label>
                    <input type="text" name="hero_title" value="<?php echo e($settings['hero_title'] ?? ''); ?>"
                           placeholder="Spread Happiness With Each Arrangement"
                           class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                    <p class="text-[10px] text-[#a18bb5]">Kosongkan untuk memakai teks default.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Sub-judul Hero</label>
                    <textarea name="hero_subtitle" rows="2"
                              placeholder="Suprise your loved ones with our finest quality..."
                              class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"><?php echo e($settings['hero_subtitle'] ?? ''); ?></textarea>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Teks Tombol Utama</label>
                    <input type="text" name="hero_cta_text" value="<?php echo e($settings['hero_cta_text'] ?? ''); ?>"
                           placeholder="CREATE BUKET"
                           class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Teks Berjalan (Marquee)</label>
                    <textarea name="marquee_text" rows="3"
                              placeholder="Satu kalimat per baris&#10;Where Every Gift Blooms with Joy!"
                              class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"><?php echo e($settings['marquee_text'] ?? ''); ?></textarea>
                    <p class="text-[10px] text-[#a18bb5]">Satu kalimat per baris.</p>
                </div>

                <?php
                    $toggles = [
                        ['key'=>'show_categories',      'label'=>'Kategori Bulat',    'desc'=>'Lingkaran kategori warna-warni di landing'],
                        ['key'=>'show_howitworks',      'label'=>'Cara Pemesanan',   'desc'=>'Bagian 3 langkah di landing'],
                        ['key'=>'show_digital_flowers', 'label'=>'Digital Flowers',  'desc'=>'Bagian kartu jenis bunga di landing'],
                    ];
                ?>
                <?php $__currentLoopData = $toggles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                        <div>
                            <p class="text-xs font-bold text-gray-700"><?php echo e($t['label']); ?></p>
                            <p class="text-[10px] text-[#a18bb5]"><?php echo e($t['desc']); ?></p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" name="<?php echo e($t['key']); ?>" value="1"
                                   <?php echo e(($settings[$t['key']] ?? '1') === '1' ? 'checked' : ''); ?>

                                   class="sr-only peer">
                            <span class="relative w-10 h-6 rounded-full bg-gray-300 peer-checked:bg-[#8b5cf6] transition-colors
                                         after:content-[''] after:absolute after:left-1 after:top-1 after:h-4 after:w-4
                                         after:rounded-full after:bg-white after:transition-transform
                                         peer-checked:after:translate-x-4"></span>
                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <button type="submit"
                        class="self-end inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                    <span class="material-symbols-rounded" style="font-size:16px;">save</span>
                    Simpan Tampilan
                </button>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <div class="flex items-center gap-2.5 mb-5 pb-4 border-b border-[#f5f0ff]">
                <span class="w-8 h-8 rounded-xl bg-[#fef3c7] flex items-center justify-center shrink-0">
                    <span class="material-symbols-rounded text-[#d97706]" style="font-size:17px;">storefront</span>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Profil &amp; Kontak Toko</h3>
                    <p class="text-[10px] text-[#a18bb5]">Identitas toko Anda di halaman publik.</p>
                </div>
            </div>

            <?php if($store): ?>
            <div class="flex flex-col gap-4">

                
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl border border-[#ede9fe] bg-[#faf5ff] flex items-center justify-center overflow-hidden shrink-0">
                        <?php if($store->logoUrl()): ?>
                            <img src="<?php echo e($store->logoUrl()); ?>" alt="Logo <?php echo e($store->nama); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="material-symbols-rounded text-[#c4b5fd]" style="font-size:28px;">storefront</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <label class="text-xs font-bold text-[#504068]">Logo Toko</label>
                        <input type="file" name="store_logo" accept="image/png,image/jpeg,image/webp"
                               class="mt-1 block w-full text-xs text-[#504068] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#ede9fe] file:text-[#7c3aed] hover:file:bg-[#ddd6fe]"/>
                        <p class="text-[10px] text-[#a18bb5] mt-1">PNG/JPG/WEBP maks 2MB.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#504068]">Nama Toko</label>
                        <input type="text" name="store_name" value="<?php echo e(old('store_name', $store->nama)); ?>"
                               placeholder="Giftify Bloom"
                               class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#504068]">Username Toko</label>
                        <input type="text" name="store_username" value="<?php echo e(old('store_username', $store->username)); ?>"
                               placeholder="giftifybloom"
                               class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                        <p class="text-[10px] text-[#a18bb5]">Nama unik toko (tanpa spasi).</p>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Tagline</label>
                    <input type="text" name="store_tagline" value="<?php echo e(old('store_tagline', $store->tagline ?: ($settings['store_tagline'] ?? ''))); ?>"
                           placeholder="Where Every Gift Blooms with Joy"
                           class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Deskripsi Toko</label>
                    <textarea name="store_deskripsi" rows="2"
                              placeholder="Toko bunga & gift terlengkap di kotamu."
                              class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"><?php echo e(old('store_deskripsi', $store->deskripsi)); ?></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#504068]">Email Kontak</label>
                        <input type="email" name="contact_email" value="<?php echo e(old('contact_email', $store->email ?: ($settings['contact_email'] ?? ''))); ?>"
                               placeholder="giftifybloom@gmail.com"
                               class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#504068]">WhatsApp / Telepon</label>
                        <input type="text" name="contact_phone" value="<?php echo e(old('contact_phone', $store->no_hp ?: ($settings['contact_phone'] ?? ''))); ?>"
                               placeholder="+62 881-0366-24551"
                               class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Alamat Lengkap Toko</label>
                    <textarea name="contact_address" rows="2"
                              placeholder="Timoho Raya No.23, Kecamatan Klojen, Kota Malang, Jawa Timur 65137"
                              class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"><?php echo e(old('contact_address', $store->alamat ?: ($settings['contact_address'] ?? ''))); ?></textarea>
                    <p class="text-[10px] text-[#a18bb5]">Ditampilkan di halaman Tentang Kami, detail produk, dan checkout.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Jam Buka Toko</label>
                    <input type="text" name="store_open_hours" value="<?php echo e(old('store_open_hours', $store->jam_buka ?: ($settings['store_open_hours'] ?? ''))); ?>"
                           placeholder="Senin–Sabtu: 08.00–20.00 | Minggu: 09.00–17.00"
                           class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                </div>

                <button type="submit"
                        class="self-end inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                    <span class="material-symbols-rounded" style="font-size:16px;">save</span>
                    Simpan Profil
                </button>
            </div>
            <?php else: ?>
            <div class="flex items-center gap-2 bg-[#faf5ff] border border-dashed border-[#ede9fe] text-[#a18bb5] text-xs px-4 py-6 rounded-xl">
                <span class="material-symbols-rounded" style="font-size:18px;">info</span>
                Akun ini tidak terhubung ke toko. Profil toko hanya tersedia untuk akun admin toko.
            </div>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5 lg:col-span-2">
            <div class="flex items-center gap-2.5 mb-5 pb-4 border-b border-[#f5f0ff]">
                <span class="w-8 h-8 rounded-xl bg-[#dcfce7] flex items-center justify-center shrink-0">
                    <span class="material-symbols-rounded text-[#16a34a]" style="font-size:17px;">location_on</span>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Lokasi Toko &amp; Google Maps</h3>
                    <p class="text-[10px] text-[#a18bb5]">Ditampilkan di checkout saat pelanggan memilih "Ambil di Toko".</p>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#504068]">Link Google Maps (share link)</label>
                        <input type="url" name="store_gmaps_link" value="<?php echo e(old('store_gmaps_link', $store?->gmaps_link ?: ($settings['store_gmaps_link'] ?? ''))); ?>"
                               placeholder="https://maps.google.com/?q=..."
                               class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
                        <p class="text-[10px] text-[#a18bb5]">Link "Buka di Google Maps" yang diklik pelanggan.</p>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#504068]">Google Maps Embed URL</label>
                        <textarea name="store_gmaps_embed" rows="4"
                                  placeholder="https://www.google.com/maps/embed?pb=..."
                                  class="w-full px-4 py-2.5 rounded-xl bg-[#faf5ff] border border-[#ede9fe] text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all font-mono text-[11px]"><?php echo e(old('store_gmaps_embed', $store?->gmaps_embed ?: ($settings['store_gmaps_embed'] ?? ''))); ?></textarea>
                        <p class="text-[10px] text-[#a18bb5]">
                            Cara dapat URL: Google Maps → Bagikan → Sematkan peta → salin URL dari <code>src="..."</code>.
                        </p>
                    </div>

                    <button type="submit"
                            class="self-start inline-flex items-center gap-2 bg-[#8b5cf6] hover:bg-[#7c3aed] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                        <span class="material-symbols-rounded" style="font-size:16px;">save</span>
                        Simpan Lokasi
                    </button>
                </div>

                
                <div class="flex flex-col gap-2">
                    <p class="text-xs font-bold text-[#504068]">Preview Peta</p>
                    <?php $gmapsEmbed = $store?->gmaps_embed ?: ($settings['store_gmaps_embed'] ?? ''); ?>
                    <?php if(!empty($gmapsEmbed)): ?>
                        <iframe src="<?php echo e($gmapsEmbed); ?>"
                                width="100%" height="260" style="border:0; border-radius:12px;"
                                allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                title="Lokasi Toko"></iframe>
                    <?php else: ?>
                        <div class="h-64 rounded-xl bg-[#faf5ff] border border-dashed border-[#ede9fe] flex flex-col items-center justify-center gap-2 text-[#a18bb5]">
                            <span class="material-symbols-rounded" style="font-size:36px;color:#c4b5fd;">map</span>
                            <p class="text-xs">Peta akan muncul setelah Embed URL diisi dan disimpan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</form>


<form method="POST" action="<?php echo e(route('admin.settings.reset')); ?>"
      class="mt-5 flex items-center justify-between bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5"
      data-ajax
      data-confirm="Kembalikan semua pengaturan ke nilai default?"
      data-ajax-success="reload">
    <?php echo csrf_field(); ?>
    <div>
        <p class="text-xs font-bold text-gray-700">Kembalikan Tampilan Landing ke Default</p>
        <p class="text-[10px] text-[#a18bb5]">Menghapus kustomisasi teks &amp; section landing; profil toko tidak terpengaruh.</p>
    </div>
    <button type="submit"
            class="inline-flex items-center gap-2 border border-red-200 text-red-500 hover:bg-red-50 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
        <span class="material-symbols-rounded" style="font-size:15px;">restart_alt</span>
        Reset Pengaturan
    </button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\giftifybloom\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>