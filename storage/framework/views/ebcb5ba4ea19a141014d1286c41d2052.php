﻿
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us — Giftify Bloom</title>
    <link rel="icon" href="<?php echo e(asset('images/admin/sidebar/Group 113.png')); ?>" type="image/png" sizes="1000x1000">

    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>

<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <!-- NAVBAR -->
    <div class="w-full bg-white">

        <?php if (isset($component)) { $__componentOriginal21f8ac65befe3e3dae514985f0957285 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal21f8ac65befe3e3dae514985f0957285 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.marquee-ticker','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('marquee-ticker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal21f8ac65befe3e3dae514985f0957285)): ?>
<?php $attributes = $__attributesOriginal21f8ac65befe3e3dae514985f0957285; ?>
<?php unset($__attributesOriginal21f8ac65befe3e3dae514985f0957285); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal21f8ac65befe3e3dae514985f0957285)): ?>
<?php $component = $__componentOriginal21f8ac65befe3e3dae514985f0957285; ?>
<?php unset($__componentOriginal21f8ac65befe3e3dae514985f0957285); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

        <div class="mt-[126px]"></div>

        <!-- ABOUT US -->
        <section class="w-full bg-white pt-6 sm:pt-8 pb-12 sm:pb-16 lg:pb-20">

            <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-10">

                <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-14">

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold italic text-[#6d2857] mb-2"
                        style="font-family: 'Brush Script MT', 'Segoe Script', cursive;">
                        <?php echo e(__('About Giftify Bloom')); ?>

                    </h1>

                    <p class="text-sm sm:text-base text-[#6d2857] font-medium">
                        <?php echo e(__('Add a personal message to your bouquet')); ?>

                    </p>

                </div>

                <div class="w-full flex flex-col gap-6 sm:gap-8">

                    <!-- ABOUT GIFTIFY BLOOM -->
                    <article class="w-full bg-white/70 backdrop-blur-sm rounded-2xl border-2 border-[#5b21b6] p-5 sm:p-6 lg:p-7 shadow-[0_10px_30px_rgba(91,33,182,0.06)]">

                        <h3 class="text-sm sm:text-base font-bold text-[#6d2857] mb-2 tracking-wide">
                            <?php echo e(__('About Giftify Bloom')); ?>

                        </h3>

                        <p class="text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                            <?php echo e(__('Platform buket digital interaktif sekaligus toko bunga online (e-commerce) untuk merangkai, memilih, dan mengirimkan bunga fisik maupun digital dengan pesan yang penuh makna.')); ?>

                        </p>

                    </article>

                    <!-- APA ITU GIFTIFY BLOOM -->
                    <article class="w-full bg-white/70 backdrop-blur-sm rounded-2xl border-2 border-[#5b21b6] p-5 sm:p-6 lg:p-7 shadow-[0_10px_30px_rgba(91,33,182,0.06)]">

                        <h3 class="text-sm sm:text-base font-bold text-[#6d2857] mb-2 tracking-wide">
                            <?php echo e(__('Apa itu Giftify Bloom?')); ?>

                        </h3>

                        <p class="text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                            <?php echo e(__('Giftify Bloom adalah platform all-in-one tempat kamu bisa merangkai buket bunga digital secara gratis, membeli bunga asli maupun toko online kami, serta menemukan inspirasi kata-kata dan makna bunga. Baik ingin mengirim hadiah instan lewat tautan digital maupun memesan buket segar yang dikirim langsung ke pintu penerima, Giftify Bloom siap membantu kamu menyampaikannya.')); ?>

                        </p>

                    </article>

                    <!-- MENGAPA KAMI MEMBUAT GIFTIFY BLOOM -->
                    <article class="w-full bg-white/70 backdrop-blur-sm rounded-2xl border-2 border-[#5b21b6] p-5 sm:p-6 lg:p-7 shadow-[0_10px_30px_rgba(91,33,182,0.06)]">

                        <h3 class="text-sm sm:text-base font-bold text-[#6d2857] mb-3 tracking-wide">
                            <?php echo e(__('Mengapa kami membuat Giftify Bloom?')); ?>

                        </h3>

                        <p class="text-xs sm:text-sm text-[#3e2146] leading-relaxed mb-4">
                            <?php echo e(__('Giftify Bloom hadir untuk menjembatani perasaan dan tindakan. Terkadang kita ingin mengungkapkan kepedulian, rasa terima kasih, atau kasih sayang, tetapi bingung memilih bunga yang tepat atau kata-kata yang pas.')); ?>

                        </p>

                        <p class="text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                            <?php echo e(__('Kami percaya bahwa memberi bunga—baik berupa buket fisik yang harum maupun buket digital yang interaktif—harus terasa hangat, bermakna, dan personal. Oleh karena itu, Giftify Bloom menggabungkan kemudahan e-commerce dengan panduan makna bunga dan penyesuaian pesan agar kiriman terasa special.')); ?>

                        </p>

                    </article>

                    <!-- LAYANAN -->
                    <article class="w-full bg-white/70 backdrop-blur-sm rounded-2xl border-2 border-[#5b21b6] p-5 sm:p-6 lg:p-7 shadow-[0_10px_30px_rgba(91,33,182,0.06)]">

                        <h3 class="text-sm sm:text-base font-bold text-[#6d2857] mb-3 tracking-wide">
                            <?php echo e(__('Layanan & Cara Menggunakan Giftify Bloom')); ?>

                        </h3>

                        <ul class="space-y-2 sm:space-y-2.5 pl-0.5 list-none">

                            <li class="flex gap-2 text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                                <span class="mt-1 inline-flex w-1 h-1 rounded-full bg-[#5b21b6] shrink-0"></span>
                                <span><b><?php echo e(__('Katalog & E-commerce Bunga Fisik:')); ?></b> <?php echo e(__('Jelajahi koleksi bunga segar, blooming box, hingga hadiah spesial untuk dikirim langsung ke alamat tujuan.')); ?></span>
                            </li>

                            <li class="flex gap-2 text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                                <span class="mt-1 inline-flex w-1 h-1 rounded-full bg-[#5b21b6] shrink-0"></span>
                                <span><b><?php echo e(__('Buket Digital Interaktif (Builder):')); ?></b> <?php echo e(__('Buat bunga digital secara instan dan gratis! Pilih jenis bunga, latar belakang, kartu ucapan, lalu bagikan tautan uniknya kepada penerima.')); ?></span>
                            </li>

                            <li class="flex gap-2 text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                                <span class="mt-1 inline-flex w-1 h-1 rounded-full bg-[#5b21b6] shrink-0"></span>
                                <span><b><?php echo e(__('Panduan Bunga (Flower Guides):')); ?></b> <?php echo e(__('Pelajari simbolisme dan makna di balik setiap jenis bunga agar kamu tidak salah memilih momen.')); ?></span>
                            </li>

                            <li class="flex gap-2 text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                                <span class="mt-1 inline-flex w-1 h-1 rounded-full bg-[#5b21b6] shrink-0"></span>
                                <span><b><?php echo e(__('Inspirasi Kata-kata:')); ?></b> <?php echo e(__('Temukan ide ucapan terbaik untuk berbagai momen—seperti ulang tahun, kelulusan, anniversary, permintaan maaf, atau sekadar memberi semangat.')); ?></span>
                            </li>

                        </ul>

                    </article>

                    <!-- CARA KERJA PLATFORM -->
                    <article class="w-full bg-white/70 backdrop-blur-sm rounded-2xl border-2 border-[#5b21b6] p-5 sm:p-6 lg:p-7 shadow-[0_10px_30px_rgba(91,33,182,0.06)]">

                        <h3 class="text-sm sm:text-base font-bold text-[#6d2857] mb-3 tracking-wide">
                            <?php echo e(__('Cara Kerja Platform')); ?>

                        </h3>

                        <p class="text-xs sm:text-sm text-[#3e2146] leading-relaxed mb-2">
                            <?php echo e(__('Giftify Bloom dirancang agar fleksibel kebutuhan:')); ?>

                        </p>

                        <ol class="space-y-1.5 pl-5 list-decimal list-inside">

                            <li class="text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                                <?php echo e(__('Beli Bunga Fisik: Pilih buket favorit dari katalog e-commerce kami, sesuaikan kartu ucapan, isi detail pengiriman, dan kami akan mengirimkan dengan aman.')); ?>

                            </li>

                            <li class="text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                                <?php echo e(__('Kirim Buket Digital: Jika terhalang jarak atau ingin memberikan kejutan instan, gunakan fitur Buket Builder untuk merangkai dan mengirimkan buket digital dalam hitungan detik.')); ?>

                            </li>

                        </ol>

                    </article>

                    <!-- KEUNGGULAN -->
                    <article class="w-full bg-white/70 backdrop-blur-sm rounded-2xl border-2 border-[#5b21b6] p-5 sm:p-6 lg:p-7 shadow-[0_10px_30px_rgba(91,33,182,0.06)]">

                        <h3 class="text-sm sm:text-base font-bold text-[#6d2857] mb-2 tracking-wide">
                            <?php echo e(__('Apa Yang Membuat Giftify Bloom Berbeda?')); ?>

                        </h3>

                        <p class="text-xs sm:text-sm text-[#3e2146] leading-relaxed">
                            <?php echo e(__('Giftify Bloom bukan sekadar toko bunga online biasa. Kami memadukan kemudahan berbelanja bunga asli (e-commerce) dengan kreativitas buket digital secara panduan pesan yang mendalam. Kami memastikan setiap tangkai bunga dan tiap baris kata yang kamu pilih memiliki arti mendalam bagi si penerima.')); ?>

                        </p>

                    </article>

                </div>

            </div>

        </section>

    </div>


    <!-- CONTACT US: BACKGROUND PUTIH -->
    <section class="w-full bg-white py-12 sm:py-16 lg:py-20">

        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-10">

            
            <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-stretch mb-10 lg:mb-14">

                
                <div class="w-full flex flex-col">

                    <p class="text-xs sm:text-sm text-[#8b7a9a] font-semibold tracking-widest uppercase mb-3">
                        <?php echo e(__('Contact us')); ?>

                    </p>

                    <h2 class="text-xl sm:text-2xl lg:text-[30px] font-extrabold text-[#6d2857] leading-tight mb-4 tracking-tight">
                        <?php echo e(__('Tanyakan Saja ! Kami')); ?><br>
                        <?php echo e(__('Selalu Di Sini Untuk')); ?><br>
                        <?php echo e(__('Membantu.')); ?>

                    </h2>

                    <p class="text-xs sm:text-sm text-[#4c3a58] leading-relaxed mb-8">
                        <?php echo e(__('Punya pertanyaan atau butuh informasi? Pilih cara terbaik untuk menghubungi kami di bawah ini!')); ?>

                    </p>

                    <div class="flex flex-col gap-4 flex-1">

                    <?php
                        // Kontak toko bisa diubah dari Pengaturan Admin.
                        $contactEmail = \App\Models\Setting::get('contact_email', 'giftifybloom@gmail.com');
                        $contactPhone = \App\Models\Setting::get('contact_phone', '+62 881-0366-24551');
                        $contactAddress = \App\Models\Setting::get('contact_address', 'Timoho Raya No.23, Kacamatan Klojen,<br>Kota Malang, Jawa Timur 65137');
                    ?>

                        
                        <div class="w-full flex items-center gap-4 rounded-2xl border-2 border-dashed border-[#d4bb5e] bg-white/80 px-4 sm:px-5 py-3.5 shadow-[0_8px_24px_rgba(91,33,182,0.05)]">
                            <div class="w-10 h-10 rounded-2xl bg-[#fff8cc] border-2 border-[#d4bb5e] flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#8a6f1f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15A2.25 2.25 0 0 0 2.25 6.75m19.5 0V9c0 .72-.348 1.358-.879 1.764M2.25 6.75V9c0 .72.348 1.358.879 1.764m17.742-4.014L12 13.5 3.129 10.764"/>
                                </svg>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs sm:text-sm font-bold text-[#6d2857]"><?php echo e(__('Email Address')); ?></span>
                                <span class="text-[11px] sm:text-xs text-[#6b5a76] truncate"><?php echo e($contactEmail); ?></span>
                            </div>
                        </div>

                        
                        <div class="w-full flex items-center gap-4 rounded-2xl border-2 border-dashed border-[#d4bb5e] bg-white/80 px-4 sm:px-5 py-3.5 shadow-[0_8px_24px_rgba(91,33,182,0.05)]">
                            <div class="w-10 h-10 rounded-2xl bg-[#fff8cc] border-2 border-[#d4bb5e] flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#8a6f1f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.018 12.018 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25z"/>
                                </svg>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs sm:text-sm font-bold text-[#6d2857]"><?php echo e(__('Telepon langsung')); ?></span>
                                <span class="text-[11px] sm:text-xs text-[#6b5a76] truncate"><?php echo e($contactPhone); ?></span>
                            </div>
                        </div>

                        
                        <div class="w-full flex items-center gap-4 rounded-2xl border-2 border-dashed border-[#d4bb5e] bg-white/80 px-4 sm:px-5 py-3.5 shadow-[0_8px_24px_rgba(91,33,182,0.05)]">
                            <div class="w-10 h-10 rounded-2xl bg-[#fff8cc] border-2 border-[#d4bb5e] flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#8a6f1f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0z"/>
                                </svg>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs sm:text-sm font-bold text-[#6d2857]"><?php echo e(__('Kunjungi kantor kami')); ?></span>
                                <span class="text-[11px] sm:text-xs text-[#6b5a76] leading-snug"><?php echo $contactAddress; ?></span>
                            </div>
                        </div>

                    </div>
                </div>

                
                <div class="w-full flex flex-col gap-4">

                    
                    <div class="w-full rounded-2xl border-2 border-dashed border-[#d4bb5e] overflow-hidden shadow-[0_8px_24px_rgba(91,33,182,0.08)] flex-1"
                         style="min-height: 260px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.474840032576!2d112.62733931477504!3d-7.963733794220768!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6284b30bfad63%3A0x7d4e65ebc7891e05!2sTimoho%2C%20Klojen%2C%20Malang%20City%2C%20East%20Java!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                            width="100%"
                            height="100%"
                            style="border:0; min-height: 260px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="<?php echo e(__('Lokasi Giftify Bloom Malang')); ?>"
                        ></iframe>
                    </div>

                    
                    <?php
                        $branches = [
                            ['name' => __('Cabang Utama — Klojen'),  'address' => __('Timoho Raya No.23, Kec. Klojen, Malang'), 'open' => __('08.00–20.00')],
                            ['name' => __('Cabang Lowokwaru'),       'address' => __('Jl. Soekarno Hatta No.45, Malang'),        'open' => __('09.00–20.00')],
                            ['name' => __('Cabang Sukun'),           'address' => __('Jl. S. Supriadi No.12, Sukun, Malang'),    'open' => __('Senin–Sabtu 09.00–19.00')],
                        ];
                    ?>
                    <div class="flex flex-col gap-2">
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-start gap-3 px-4 py-2.5 rounded-2xl border-2 border-dashed border-[#d4bb5e] bg-[#fffbea] shadow-sm">
                                <div class="w-7 h-7 rounded-lg bg-[#fff8cc] border border-[#d4bb5e] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#8a6f1f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-[#6d2857] leading-tight"><?php echo e($branch['name']); ?></p>
                                    <p class="text-[11px] text-[#4c3a58] leading-snug"><?php echo e($branch['address']); ?></p>
                                    <p class="text-[10px] text-[#8b7a9a]">🕐 <?php echo e($branch['open']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                </div>

            </div>

            
            <div class="w-full border-t border-[#ddd6fe] pt-10 lg:pt-12">

                <div class="w-full grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-8 lg:gap-12 items-start">

                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-[#6d2857] mb-1"><?php echo e(__('Kirim Pesan 💌')); ?></h3>
                        <p class="text-xs sm:text-sm text-[#4c3a58]"><?php echo e(__('Isi formulir di samping dan kami akan membalas sesegera mungkin.')); ?></p>
                    </div>

                    <div class="w-full flex flex-col gap-4 sm:gap-5">

                        <?php if(session('success')): ?>
                            <div class="w-full px-5 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700 font-medium flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>

                        <?php if($errors->any()): ?>
                            <div class="w-full px-5 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-sm text-red-600 font-medium">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p><?php echo e($error); ?></p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('contact.send')); ?>" class="w-full flex flex-col gap-4"
                              data-ajax
                              data-ajax-reset
                              data-ajax-message="<?php echo e(__('Pesan kamu sudah terkirim! Kami akan membalas secepatnya 🌸')); ?>">
                            <?php echo csrf_field(); ?>

                            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <input id="contact-name" name="name" type="text" value="<?php echo e(old('name')); ?>"
                                       placeholder="<?php echo e(__('Your Name')); ?>" maxlength="80"
                                       class="w-full px-5 py-3.5 rounded-full bg-white text-[#2d1532] text-xs sm:text-sm placeholder:text-[#a7a2b1] border border-[#ddd6fe] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/50 focus:border-[#8b5cf6] shadow-[0_8px_24px_rgba(91,33,182,0.06)] transition-all"/>

                                <input id="contact-email" name="email" type="email" value="<?php echo e(old('email')); ?>"
                                       placeholder="<?php echo e(__('Your email')); ?>" maxlength="120"
                                       class="w-full px-5 py-3.5 rounded-full bg-white text-[#2d1532] text-xs sm:text-sm placeholder:text-[#a7a2b1] border border-[#ddd6fe] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/50 focus:border-[#8b5cf6] shadow-[0_8px_24px_rgba(91,33,182,0.06)] transition-all"/>
                            </div>

                            <input id="contact-subject" name="subject" type="text" value="<?php echo e(old('subject')); ?>"
                                   placeholder="<?php echo e(__('Subject (optional)')); ?>" maxlength="200"
                                   class="w-full px-5 py-3.5 rounded-full bg-white text-[#2d1532] text-xs sm:text-sm placeholder:text-[#a7a2b1] border border-[#ddd6fe] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/50 focus:border-[#8b5cf6] shadow-[0_8px_24px_rgba(91,33,182,0.06)] transition-all"/>

                            <textarea id="contact-message" name="message" rows="5" maxlength="2000"
                                      placeholder="<?php echo e(__('Enter Your Message')); ?>"
                                      class="w-full px-5 py-4 rounded-3xl bg-white text-[#2d1532] text-xs sm:text-sm leading-relaxed placeholder:text-[#a7a2b1] border border-[#ddd6fe] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/50 focus:border-[#8b5cf6] shadow-[0_8px_24px_rgba(91,33,182,0.06)] resize-y transition-all"><?php echo e(old('message')); ?></textarea>

                            <div class="flex items-center justify-between gap-4 pt-1">
                                <button type="submit"
                                        class="inline-flex items-center justify-center px-8 sm:px-10 py-3.5 rounded-full text-xs sm:text-sm font-semibold text-white tracking-wide bg-[#8b5cf6] hover:bg-[#7c3aed] shadow-[0_10px_25px_rgba(139,92,246,0.28)] hover:shadow-[0_14px_30px_rgba(139,92,246,0.35)] hover:-translate-y-0.5 transition-all duration-200">
                                    <?php echo e(__('Submit Message')); ?>

                                </button>
                                <div class="hidden sm:flex items-center gap-2" aria-hidden="true">
                                    <svg class="w-5 h-5 text-[#c4b5fd]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .587l3.526 7.22 7.978 1.137-5.832 5.62 1.41 7.99L12 18.896l-7.082 3.658 1.41-7.99L.496 8.944l7.978-1.137L12 .587z"/></svg>
                                    <svg class="w-3.5 h-3.5 text-[#8b5cf6]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .587l3.526 7.22 7.978 1.137-5.832 5.62 1.41 7.99L12 18.896l-7.082 3.658 1.41-7.99L.496 8.944l7.978-1.137L12 .587z"/></svg>
                                    <svg class="w-6 h-6 text-[#6d2857]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.5l2.39 5.08 5.61.79-4.14 3.95 1.04 5.68L12 14.77l-4.9 2.23 1.04-5.68L3.99 7.37l5.61-.79L12 1.5z"/></svg>
                                </div>
                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

                    


    <!-- FOOTER PUTIH -->
    <div class="w-full bg-white">
        <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const btnSubmit = document.getElementById('btn-submit');
            const nameInput = document.getElementById('contact-name');
            const emailInput = document.getElementById('contact-email');
            const msgInput = document.getElementById('contact-message');
            const statusEl = document.getElementById('contact-status');

            function validateEmail(value) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
            }

            btnSubmit.addEventListener('click', function () {

                const name = nameInput.value.trim();
                const email = emailInput.value.trim();
                const msg = msgInput.value.trim();

                if (name === '' || email === '' || msg === '') {
                    statusEl.textContent = 'Please fill in Name, Email, and Your Message.';
                    statusEl.classList.remove('text-[#8b5cf6]');
                    statusEl.classList.add('text-[#b91c1c]');
                    return;
                }

                if (!validateEmail(email)) {
                    statusEl.textContent = 'Please enter a valid email address.';
                    statusEl.classList.remove('text-[#8b5cf6]');
                    statusEl.classList.add('text-[#b91c1c]');
                    return;
                }

                statusEl.textContent = 'Thank you, ' + name + '! Your message has been received 🌸';

                statusEl.classList.remove('text-[#b91c1c]');
                statusEl.classList.add('text-[#8b5cf6]');

                nameInput.value = '';
                emailInput.value = '';
                msgInput.value = '';

            });

        });
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/user/about.blade.php ENDPATH**/ ?>