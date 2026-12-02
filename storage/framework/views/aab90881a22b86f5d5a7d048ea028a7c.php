﻿﻿﻿﻿﻿<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="google" content="notranslate">
    <meta name="googlebot" content="notranslate">
    <title>Checkout — Giftify Bloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                50: '#fff5f8',
                                100: '#f5f3ff',
                                200: '#f7dce6',
                                300: '#f0b4cd',
                                400: '#d68bb4',
                                500: '#8b5cf6',
                                600: '#7c3aed',
                                700: '#5b21b6',
                                800: '#5a1f46',
                                900: '#4a1938',
                            },
                        }
                    }
                }
            }
        </script>
    <?php endif; ?>

    <?php if(!empty(config('midtrans.client_key'))): ?>
        <script src="<?php echo e(config('midtrans.snap_url')); ?>" data-client-key="<?php echo e(config('midtrans.client_key')); ?>"></script>
    <?php endif; ?>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .panel { display: none; }
        .panel.active { display: block; animation: fadeIn .3s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .select-arrow {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%238f3768' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.1rem;
        }
        .custom-radio:checked + label {
            border-color: #8b5cf6 !important;
            background-color: #fffaf2 !important;
            box-shadow: 0 4px 20px -2px rgba(143, 55, 104, 0.12);
        }
        .custom-radio:checked + label .radio-indicator {
            border-color: #8b5cf6;
            background-color: #8b5cf6;
        }
        .custom-radio:checked + label .radio-indicator-inner {
            opacity: 1;
            transform: scale(1);
        }
        .field-error-border {
            border-color: #ef4444 !important;
            background-color: #fef2f2 !important;
        }

        /* Pill pilihan kurir (JNE/TIKI/POS) */
        .kurir-pill { transition: border-color .2s ease, background-color .2s ease, color .2s ease, box-shadow .2s ease; }
        .kurir-pill:hover { border-color: #c4b5fd; background-color: #faf9ff; color: #7c3aed; }
        .kurir-radio:checked + .kurir-pill {
            border-color: #8b5cf6;
            background-color: #f5f3ff;
            color: #7c3aed;
            box-shadow: 0 4px 14px -6px rgba(139, 92, 246, .5);
        }

        /* Kartu layanan kurir */
        .ongkir-card { transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease; }
        .ongkir-card:hover { border-color: #c4b5fd; }
        .ongkir-card.is-selected {
            border-color: #8b5cf6;
            background-color: #faf9ff;
            box-shadow: 0 6px 20px -10px rgba(139, 92, 246, .55);
        }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased min-h-screen flex flex-col justify-between selection:bg-brand-500 selection:text-white">

    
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

    
    <main class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-36 sm:pt-40 lg:pt-44 pb-24">

        <?php if(session('success')): ?>
            <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-700">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mb-5 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-sm font-semibold text-red-600">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="mb-5 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-sm font-semibold text-red-600">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <?php if($items->isEmpty()): ?>
            
            <div class="max-w-xl mx-auto text-center bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-pink-100/60 my-8">
                <div class="w-20 h-20 bg-[#f5f3ff] rounded-full flex items-center justify-center mx-auto mb-6 text-[#8b5cf6]">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119.993zM8.25 10.5a3.75 3.75 0 117.5 0v-4.5"/>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3"><?php echo e(__('Keranjang Anda Masih Kosong')); ?></h2>
                <p class="text-gray-500 text-sm sm:text-base leading-relaxed mb-8">
                    <?php echo e(__('Anda belum memiliki produk di keranjang. Silakan pilih buket bunga atau hadiah terbaik untuk orang tersayang terlebih dahulu.')); ?>

                </p>
                <a href="<?php echo e(route('shop')); ?>" class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-semibold text-sm sm:text-base shadow-lg shadow-pink-500/25 transition-all transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009 9.35c.692 0 1.345-.233 1.874-.627A2.993 2.993 0 0012 9.35a2.99 2.99 0 001.126-.227A2.993 2.993 0 0015 9.35c.692 0 1.345-.233 1.874-.627A3.001 3.001 0 0020.25 9.35M3.75 9.35l1.62-5.67A2.25 2.25 0 017.53 2.25h8.94a2.25 2.25 0 012.16 1.43l1.62 5.67"/></svg>
                    <?php echo e(__('Mulai Belanja')); ?>

                </a>
            </div>
        <?php else: ?>

            
            <div class="mb-8">
                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-500 mb-3">
                    <a href="<?php echo e(route('cart')); ?>" class="hover:text-[#8b5cf6] transition-colors flex items-center gap-1.5 font-medium">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        <?php echo e(__('Kembali ke Keranjang')); ?>

                    </a>
                    <span class="text-gray-300">/</span>
                    <span class="text-gray-800 font-semibold"><?php echo e(__('Checkout Pesanan')); ?></span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight">
                            <?php echo e(__('Checkout Pesanan')); ?>

                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            <?php echo e(__('Lengkapi rincian pengiriman dan pilih metode pembayaran favorit Anda.')); ?>

                        </p>
                    </div>

                    
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-pink-100 shadow-sm text-xs font-semibold text-gray-700 self-start sm:self-auto">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span><?php echo e(__('100% Aman & Terpercaya')); ?></span>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                
                <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-6">

                    
                    <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-pink-100/70">
                        <div class="flex items-center justify-between relative">
                            
                            <div class="absolute left-8 right-8 top-1/2 -translate-y-1/2 h-1 bg-gray-100 z-0"></div>
                            
                            <div id="step-connector" class="absolute left-8 top-1/2 -translate-y-1/2 h-1 bg-[#8b5cf6] transition-all duration-300 z-0" style="width: 0%;"></div>

                            
                            <div class="relative z-10 flex items-center gap-2.5 sm:gap-3 bg-white pr-3">
                                <div id="badge-step-1" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#8b5cf6] text-white flex items-center justify-center font-bold text-sm shadow-md shadow-pink-500/30 transition-all shrink-0">
                                    <span id="badge-step-1-text">1</span>
                                    <svg id="badge-step-1-icon" class="w-4 h-4 hidden shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </div>
                                <div class="cursor-pointer" onclick="showPanel(1)">
                                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#8b5cf6]"><?php echo e(__('Langkah 1')); ?></p>
                                    <p class="text-xs sm:text-sm font-bold text-gray-900"><?php echo e(__('Pengiriman')); ?></p>
                                </div>
                            </div>

                            
                            <div class="relative z-10 flex items-center gap-2.5 sm:gap-3 bg-white pl-3">
                                <div id="badge-step-2" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gray-100 text-gray-400 border border-gray-200 flex items-center justify-center font-bold text-sm transition-all shrink-0">
                                    <span id="badge-step-2-text">2</span>
                                    <svg id="badge-step-2-icon" class="w-4 h-4 hidden shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-gray-400" id="label-step-2"><?php echo e(__('Langkah 2')); ?></p>
                                    <p class="text-xs sm:text-sm font-semibold text-gray-500" id="title-step-2"><?php echo e(__('Pembayaran')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div id="alert-box" class="hidden rounded-2xl p-4 border text-sm flex items-start gap-3 transition-all">
                        <svg id="alert-icon-error" class="w-5 h-5 shrink-0 text-red-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <svg id="alert-icon-success" class="w-5 h-5 shrink-0 text-emerald-600 mt-0.5 hidden" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <div id="alert-text" class="flex-1 font-medium"></div>
                    </div>

                    
                    
                    
                    <div class="panel active bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-pink-100/70" data-panel="1">
                        
                        
                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#f5f3ff] flex items-center justify-center text-[#8b5cf6] shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900"><?php echo e(__('Alamat Pengiriman')); ?></h2>
                                    <p class="text-xs text-gray-400"><?php echo e(__('Pastikan alamat dan nomor telepon aktif agar pengiriman berjalan lancar')); ?></p>
                                </div>
                            </div>
                        </div>

                        
                        <?php if($addresses->isEmpty()): ?>
                            
                            <div class="rounded-2xl border-2 border-dashed border-amber-200 bg-amber-50/60 p-6 sm:p-8 text-center">
                                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                </div>
                                <h3 class="text-base font-bold text-gray-900 mb-1"><?php echo e(__('Belum Ada Alamat Tersimpan')); ?></h3>
                                <p class="text-sm text-gray-500 leading-relaxed mb-5 max-w-sm mx-auto">
                                    <?php echo e(__('Tambahkan alamat pengiriman terlebih dahulu di halaman Akun Saya sebelum melanjutkan checkout.')); ?>

                                </p>
                                <a href="<?php echo e(route('account')); ?>"
                                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm shadow-md shadow-pink-500/25 transition-all transform hover:-translate-y-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    <?php echo e(__('Tambah Alamat di Halaman Akun')); ?>

                                </a>
                            </div>
                        <?php else: ?>
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-3">
                                    <label class="text-xs font-bold uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                        <?php echo e(__('Pilih Alamat Tersimpan')); ?>

                                    </label>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="saved-addresses-grid">
                                    <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="saved-addr-card border-2 border-gray-200 hover:border-pink-300 rounded-2xl p-4 cursor-pointer transition-all <?php echo e($addr->is_default ? 'border-[#8b5cf6] bg-pink-50/40 selected-address' : 'bg-white'); ?>"
                                             data-nama="<?php echo e($addr->nama_penerima); ?>"
                                             data-phone="<?php echo e($addr->no_hp); ?>"
                                             data-alamat="<?php echo e($addr->alamat); ?>"
                                             data-provinsi="<?php echo e($addr->provinsi ?? 'Jawa Timur'); ?>"
                                             data-kota="<?php echo e($addr->kota ?? 'Kota Malang'); ?>"
                                             data-kodepos="<?php echo e($addr->kode_pos ?? ''); ?>">
                                            <div class="flex items-start justify-between gap-2 mb-1.5">
                                                <div class="flex items-center gap-2">
                                                    <span class="addr-indicator w-4 h-4 rounded-full border-2 <?php echo e($addr->is_default ? 'border-[#8b5cf6] bg-[#8b5cf6]' : 'border-gray-300'); ?> flex items-center justify-center shrink-0">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-white <?php echo e($addr->is_default ? 'block' : 'hidden'); ?>"></span>
                                                    </span>
                                                    <span class="text-sm font-bold text-gray-900 truncate"><?php echo e($addr->nama_penerima); ?></span>
                                                </div>
                                                <?php if($addr->is_default): ?>
                                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#f5f3ff] text-[#8b5cf6] border border-pink-200">
                                                        <?php echo e(__('Utama')); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-xs text-gray-600 font-medium pl-6 mb-1"><?php echo e($addr->no_hp); ?></p>
                                            <p class="text-xs text-gray-400 pl-6 leading-relaxed line-clamp-2">
                                                <?php echo e($addr->alamat); ?>, <?php echo e($addr->kota); ?>, <?php echo e($addr->provinsi); ?> <?php echo e($addr->kode_pos); ?>

                                            </p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                
                                <div class="mt-6">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                        <?php echo e(__('Catatan Pengiriman')); ?> <span class="text-gray-400 normal-case font-medium">(<?php echo e(__('opsional')); ?>)</span>
                                    </label>
                                    <textarea id="inp-note" rows="3" placeholder="<?php echo e(__('Contoh: Titip ke resepsionis / pagar putih samping pos satpam')); ?>"
                                              class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/30 focus:border-[#8b5cf6] transition-all"></textarea>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <div class="hidden" aria-hidden="true">
                            <input type="text" id="inp-name" readonly>
                            <input type="tel" id="inp-phone" readonly>
                            <textarea id="inp-address" readonly></textarea>
                            <input type="text" id="inp-provinsi-text" readonly>
                            <input type="text" id="inp-kota-text" readonly>
                            <input type="text" id="inp-kodepos" readonly>
                        </div>

                        
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-[#f5f3ff] flex items-center justify-center text-[#8b5cf6] shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="6" cy="17" r="3.5"/><circle cx="18" cy="17" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 17h12M15 6h-3.5L9 12h5.5l2-4.5H18M12 9l-2 5"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-gray-900"><?php echo e(__('Metode Pengiriman')); ?></h3>
                                    <p class="text-xs text-gray-400"><?php echo e(__('Pilih cara Anda ingin menerima buket bunga')); ?></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                
                                <div>
                                    <input type="radio" name="shipping" id="ship-gosend" value="delivery" checked class="sr-only custom-radio">
                                    <label for="ship-gosend" class="flex flex-col justify-between h-full p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                        <div class="flex items-start justify-between gap-3 mb-3">
                                            <div class="w-10 h-10 rounded-xl bg-[#f5f3ff] flex items-center justify-center text-[#8b5cf6] shrink-0">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="6" cy="17" r="3.5"/><circle cx="18" cy="17" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 17h12M15 6h-3.5L9 12h5.5l2-4.5H18M12 9l-2 5"/></svg>
                                            </div>
                                            <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                                <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('GoSend Instant')); ?></h4>
                                                <span class="text-right text-[11px] font-extrabold leading-tight text-amber-600"><?php echo e(__('Bayar terpisah')); ?><br><?php echo e(__('via GoSend')); ?></span>
                                            </div>
                                            <p class="text-xs text-gray-500 leading-relaxed">
                                                <?php echo e(__('Pengiriman cepat kurir motor (Area Malang). Tiba 1-2 jam setelah bunga siap dirangkai.')); ?>

                                            </p>
                                        </div>
                                    </label>
                                </div>

                                
                                <div>
                                    <input type="radio" name="shipping" id="ship-kurir" value="kurir" class="sr-only custom-radio">
                                    <label for="ship-kurir" class="flex flex-col justify-between h-full p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                        <div class="flex items-start justify-between gap-3 mb-3">
                                            <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center text-violet-600 shrink-0">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                                            </div>
                                            <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                                <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('Kurir (JNE / TIKI / POS)')); ?></h4>
                                                <span class="text-[11px] font-extrabold leading-tight text-violet-600"><?php echo e(__('Cek ongkir')); ?></span>
                                            </div>
                                            <p class="text-xs text-gray-500 leading-relaxed">
                                                <?php echo e(__('Pilih kota tujuan lalu cek tarif & estimasi pengiriman secara otomatis.')); ?>

                                            </p>
                                        </div>
                                    </label>
                                </div>

                                
                                <div>
                                    <input type="radio" name="shipping" id="ship-pickup" value="pickup" class="sr-only custom-radio">
                                    <label for="ship-pickup" class="flex flex-col justify-between h-full p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                        <div class="flex items-start justify-between gap-3 mb-3">
                                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009 9.35c.692 0 1.345-.233 1.874-.627A2.993 2.993 0 0012 9.35a2.99 2.99 0 001.126-.227A2.993 2.993 0 0015 9.35c.692 0 1.345-.233 1.874-.627A3.001 3.001 0 0020.25 9.35M3.75 9.35l1.62-5.67A2.25 2.25 0 017.53 2.25h8.94a2.25 2.25 0 012.16 1.43l1.62 5.67"/></svg>
                                            </div>
                                            <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                                <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('Ambil di Toko (Pick-up)')); ?></h4>
                                                <span class="text-xs font-extrabold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full"><?php echo e(__('Gratis')); ?></span>
                                            </div>
                                            <p class="text-xs text-gray-500 leading-relaxed">
                                                <?php echo e(__('Ambil langsung di Outlet Kayutangan / Rumah Admin Giftify Bloom tanpa biaya tambahan.')); ?>

                                            </p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            
                            <div id="kurir-section" class="hidden mt-5 p-4 rounded-2xl border border-violet-100 bg-[#faf9ff]">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-[#8b5cf6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                                    <h4 class="text-sm font-bold text-gray-800"><?php echo e(__('Pengiriman via Kurir')); ?></h4>
                                </div>

                                
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php $__currentLoopData = ['jne' => 'JNE', 'tiki' => 'TIKI', 'pos' => 'POS Indonesia']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="kurir_provider" value="<?php echo e($val); ?>" class="sr-only kurir-radio" <?php echo e($val === 'jne' ? 'checked' : ''); ?>>
                                            <span class="kurir-pill inline-block px-3.5 py-1.5 rounded-full text-xs font-bold border-2 border-gray-200 bg-white text-gray-500">
                                                <?php echo e($label); ?>

                                            </span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                
                                <div id="ongkir-loading" class="hidden flex items-center gap-2 text-xs text-gray-400 py-2">
                                    <svg class="animate-spin w-4 h-4 text-[#8b5cf6]" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                    <span><?php echo e(__('Menghitung ongkos kirim...')); ?></span>
                                </div>

                                
                                <div id="ongkir-results" class="space-y-2"></div>

                                
                                <p id="ongkir-error" class="hidden text-xs text-red-500 mt-2"><?php echo e(__('Gagal mengambil data ongkir. Coba lagi.')); ?></p>
                            </div>
                        </div>

                        
                        <?php
                            $storeAddress  = \App\Models\Setting::get('contact_address', __('Timoho Raya No.23, Kec. Klojen, Malang, Jawa Timur 65137'));
                            $storeName     = \App\Models\Setting::get('store_name', 'Giftify Bloom');
                            $storePhone    = \App\Models\Setting::get('contact_phone', '+62 881-0366-24551');
                            $storeHours    = \App\Models\Setting::get('store_open_hours', __('Senin–Sabtu: 08.00–20.00 | Minggu: 09.00–17.00'));
                            $storeGmaps    = \App\Models\Setting::get('store_gmaps_embed', '');
                            $storeGmapsUrl = \App\Models\Setting::get('store_gmaps_link', 'https://maps.google.com');
                        ?>
                        <div id="pickup-store-card"
                             class="hidden mt-5 rounded-2xl border-2 border-emerald-200 bg-emerald-50/60 overflow-hidden">
                            <div class="p-4 sm:p-5">
                                <div class="flex items-start gap-3 mb-4">
                                    <span class="material-symbols-rounded text-emerald-600 shrink-0 mt-0.5"
                                          style="font-size:22px;font-variation-settings:'FILL' 1,'wght' 400,'OPSZ' 24;">storefront</span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-extrabold text-gray-900"><?php echo e($storeName); ?></p>
                                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?php echo e($storeAddress); ?></p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                                    <div class="flex items-center gap-2 text-xs text-gray-600">
                                        <span class="material-symbols-rounded text-emerald-500" style="font-size:16px;">schedule</span>
                                        <span><?php echo e($storeHours); ?></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-600">
                                        <span class="material-symbols-rounded text-emerald-500" style="font-size:16px;">call</span>
                                        <span><?php echo e($storePhone); ?></span>
                                    </div>
                                </div>

                                <?php if($storeGmaps): ?>
                                    <div class="rounded-xl overflow-hidden mb-3" style="height:200px;">
                                        <iframe src="<?php echo e($storeGmaps); ?>"
                                                width="100%" height="200" style="border:0;"
                                                allowfullscreen loading="lazy"
                                                referrerpolicy="no-referrer-when-downgrade"
                                                title="<?php echo e(__('Lokasi')); ?> <?php echo e($storeName); ?>"></iframe>
                                    </div>
                                <?php else: ?>
                                    <div class="rounded-xl bg-emerald-100 border border-dashed border-emerald-300 h-28 flex items-center justify-center mb-3">
                                        <div class="text-center text-emerald-600">
                                            <span class="material-symbols-rounded" style="font-size:28px;">map</span>
                                            <p class="text-xs mt-1"><?php echo e(__('Peta belum dikonfigurasi admin.')); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <a href="<?php echo e($storeGmapsUrl); ?>" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700
                                          bg-white border border-emerald-300 hover:bg-emerald-50 px-3.5 py-2 rounded-full transition-colors">
                                    <span class="material-symbols-rounded" style="font-size:15px;">navigation</span>
                                    <?php echo e(__('Buka di Google Maps')); ?>

                                </a>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-between gap-4">
                            <a href="<?php echo e(route('cart')); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-sm transition-all">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                                <span><?php echo e(__('Keranjang')); ?></span>
                            </a>
                            <button type="button" id="btn-to-step2" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm shadow-md shadow-pink-500/25 transition-all transform hover:-translate-y-0.5">
                                <span><?php echo e(__('Lanjut ke Pembayaran')); ?></span>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </button>
                        </div>
                    </div>

                    
                    
                    
                    <div class="panel bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-pink-100/70" data-panel="2">
                        
                        
                        <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-[#fffaf2] to-[#f5f3ff] border border-pink-100 flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-xl bg-pink-100/70 text-[#8b5cf6] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                </div>
                                <div class="text-xs">
                                    <p class="font-bold text-gray-900" id="review-recipient">-</p>
                                    <p class="text-gray-500 mt-0.5 line-clamp-1" id="review-address">-</p>
                                    <p class="text-[#8b5cf6] font-semibold mt-1" id="review-shipping">-</p>
                                </div>
                            </div>
                            <button type="button" onclick="showPanel(1)" class="text-xs text-[#8b5cf6] hover:underline font-bold shrink-0">
                                <?php echo e(__('Ubah')); ?>

                            </button>
                        </div>

                        
                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#f5f3ff] flex items-center justify-center text-[#8b5cf6] shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-6 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900"><?php echo e(__('Metode Pembayaran')); ?></h2>
                                    <p class="text-xs text-gray-400"><?php echo e(__('Pilih metode transaksi yang paling mudah untuk Anda')); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 mb-8">
                            
                            <div>
                                <input type="radio" name="payment_method" id="pay-qris" value="qris" checked class="sr-only custom-radio">
                                <label for="pay-qris" class="flex items-center justify-between p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 font-black text-xs flex items-center justify-center border border-amber-200/60 shrink-0">
                                            <?php echo e(__('QRIS')); ?>

                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('QRIS (Semua Bank & E-Wallet)')); ?></h4>
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                    <?php echo e(__('Instan & Otomatis')); ?>

                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                <?php echo e(__('BCA, Mandiri, BRI, BNI, GoPay, OVO, DANA, ShopeePay')); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                        <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                    </div>
                                </label>
                            </div>

                            
                            <div>
                                <input type="radio" name="payment_method" id="pay-va" value="transfer" class="sr-only custom-radio">
                                <label for="pay-va" class="flex items-center justify-between p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-11 h-11 rounded-xl bg-[#f5f3ff] text-[#7c3aed] flex items-center justify-center shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5m-15 10.5V10.5M1.5 21h21"/></svg>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('Transfer Virtual Account')); ?></h4>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                <?php echo e(__('BCA, Mandiri, BNI, BRI, Permata Bank (Konfirmasi 24 Jam)')); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                        <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                    </div>
                                </label>
                            </div>

                            
                            <div>
                                <input type="radio" name="payment_method" id="pay-ewallet" value="ewallet" class="sr-only custom-radio">
                                <label for="pay-ewallet" class="flex items-center justify-between p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-11 h-11 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('E-Wallet')); ?></h4>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                <?php echo e(__('GoPay & ShopeePay Langsung Terhubung ke Aplikasi')); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                        <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                    </div>
                                </label>
                            </div>

                            
                            <div>
                                <input type="radio" name="payment_method" id="pay-cod" value="cod" class="sr-only custom-radio">
                                <label for="pay-cod" class="flex items-center justify-between p-4 rounded-2xl border-2 border-gray-200 cursor-pointer transition-all hover:border-pink-300">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-gray-900"><?php echo e(__('Bayar Tunai di Tempat (COD / Toko)')); ?></h4>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                <?php echo e(__('Bayar tunai saat mengambil buket di outlet atau saat kurir tiba.')); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="radio-indicator w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-colors">
                                        <span class="radio-indicator-inner w-2 h-2 rounded-full bg-white opacity-0 transform scale-0 transition-all"></span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        
                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200/70 text-xs text-gray-500 leading-relaxed mb-6 flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#8b5cf6] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                            <p>
                                <?php echo e(__('Pesanan Anda akan langsung diproses oleh florist kami setelah pembayaran berhasil dikonfirmasi. Bukti transaksi dan detail status pengiriman dapat dipantau melalui halaman Akun.')); ?>

                            </p>
                        </div>

                        
                        <div class="pt-6 border-t border-gray-100 flex items-center justify-between gap-4">
                            <button type="button" onclick="showPanel(1)" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-sm transition-all">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                                <span><?php echo e(__('Ubah Pengiriman')); ?></span>
                            </button>
                            <button type="button" id="btn-pay" class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm sm:text-base shadow-lg shadow-pink-500/30 transition-all transform hover:-translate-y-0.5 disabled:opacity-60 disabled:pointer-events-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                <span id="btn-pay-text"><?php echo e(__('Bayar Sekarang')); ?></span>
                                <span id="btn-pay-spinner" class="hidden">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>

                </div>

                
                <aside class="lg:col-span-5 xl:col-span-4 flex flex-col gap-6 lg:sticky lg:top-28">

                    
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-100/70">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-[#f5f3ff] flex items-center justify-center text-[#8b5cf6]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119.993zM8.25 10.5a3.75 3.75 0 117.5 0v-4.5"/></svg>
                                </div>
                                <h3 class="font-bold text-gray-900"><?php echo e(__('Ringkasan Pesanan')); ?></h3>
                            </div>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#f5f3ff] text-[#8b5cf6]">
                                <?php echo e($items->sum('qty')); ?> <?php echo e(__('Item')); ?>

                            </span>
                        </div>

                        
                        <div class="space-y-3.5 max-h-72 overflow-y-auto pr-1">
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-[#fffaf2] border border-pink-100/60 overflow-hidden flex items-center justify-center shrink-0">
                                        <?php if(!empty($item['img'])): ?>
                                            <img src="<?php echo e($item['img']); ?>" alt="<?php echo e($item['name']); ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <svg class="w-7 h-7 text-pink-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 009-9H3a9 9 0 009 9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a4.5 4.5 0 00-4.5 4.5c0 2.485 4.5 6.75 4.5 6.75s4.5-4.265 4.5-6.75A4.5 4.5 0 0012 3z"/></svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs sm:text-sm font-bold text-gray-800 truncate" title="<?php echo e($item['name']); ?>"><?php echo e($item['name']); ?></h4>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            <?php echo e($item['qty']); ?> × <?php echo app(\App\Support\CurrencyFormatter::class)->format($item['price']); ?>
                                        </p>
                                    </div>
                                    <div class="text-xs sm:text-sm font-extrabold text-gray-900 tabular-nums shrink-0">
                                        <?php echo app(\App\Support\CurrencyFormatter::class)->format($item['price'] * $item['qty']); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        
                        <?php if($catatan): ?>
                            <div class="mt-4 p-3 rounded-2xl bg-[#fffaf2] border border-pink-100/70">
                                <div class="flex items-center gap-1.5 text-xs font-bold text-[#8b5cf6] mb-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    <span><?php echo e(__('Catatan Pesanan:')); ?></span>
                                </div>
                                <p class="text-xs text-gray-600 italic leading-relaxed">
                                    "<?php echo e($catatan); ?>"
                                </p>
                            </div>
                        <?php endif; ?>

                        
                        <div class="mt-5 pt-5 border-t border-gray-100">
                            <?php if($promotion): ?>
                                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-emerald-50 border border-emerald-100">
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold text-emerald-700 truncate">
                                            <?php echo e($promotion->kode_voucher); ?> · <?php echo e($promotion->diskon); ?>%
                                        </p>
                                        <p class="text-[11px] text-emerald-600 truncate"><?php echo e($promotion->nama); ?></p>
                                    </div>
                                    <form method="POST" action="<?php echo e(route('checkout.voucher.remove')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-[11px] font-bold text-red-500 hover:text-red-600 shrink-0">
                                            <?php echo e(__('Hapus')); ?>

                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('checkout.voucher.apply')); ?>" class="flex items-center gap-2">
                                    <?php echo csrf_field(); ?>
                                    <input type="text" name="kode_voucher" value="<?php echo e(old('kode_voucher')); ?>" maxlength="50"
                                           placeholder="<?php echo e(__('Punya kode voucher?')); ?>"
                                           class="flex-1 min-w-0 px-4 py-2.5 text-sm rounded-full border-2 border-gray-100 bg-white text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#8b5cf6] focus:ring-2 focus:ring-[#8b5cf6]/30 transition"/>
                                    <button type="submit" class="px-4 py-2.5 text-xs font-bold rounded-full bg-[#8b5cf6] text-white hover:bg-[#7c3aed] transition shrink-0">
                                        <?php echo e(__('Pakai')); ?>

                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        
                        <div class="mt-5 pt-5 border-t border-gray-100 space-y-3 text-sm">
                            <div class="flex justify-between items-center text-gray-600">
                                <span><?php echo e(__('Subtotal Produk')); ?></span>
                                <span class="font-bold text-gray-800 tabular-nums"><?php echo app(\App\Support\CurrencyFormatter::class)->format($subtotal); ?></span>
                            </div>
                            <div class="flex justify-between items-center text-gray-600">
                                <span><?php echo e(__('Biaya GoSend')); ?></span>
                                <span id="sidebar-ongkir" class="text-right font-bold text-amber-600"><?php echo e(__('Dibayar terpisah')); ?></span>
                            </div>
                            <div class="flex justify-between items-center text-gray-600 text-xs">
                                <span class="text-gray-400"><?php echo e(__('Diskon Voucher')); ?></span>
                                <span id="sidebar-diskon" class="font-semibold <?php echo e($diskon > 0 ? 'text-emerald-600' : 'text-gray-400'); ?>">- <?php echo app(\App\Support\CurrencyFormatter::class)->format($diskon); ?></span>
                            </div>
                        </div>

                        
                        <div class="mt-5 pt-4 border-t-2 border-dashed border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-400"><?php echo e(__('Dibayar via Midtrans')); ?></span>
                                <span class="text-[11px] text-gray-400"><?php echo e(__('Ongkir GoSend dibayar terpisah')); ?></span>
                            </div>
                            <div id="sidebar-total" class="text-xl sm:text-2xl font-black text-[#8b5cf6] tabular-nums">
                                <?php echo app(\App\Support\CurrencyFormatter::class)->format($total); ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-white rounded-3xl p-5 shadow-sm border border-pink-100/70 space-y-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-800"><?php echo e(__('Jaminan Bunga Segar & Indah')); ?></h4>
                                <p class="text-[11px] text-gray-400"><?php echo e(__('Dirangkai dengan teliti dan penuh cinta oleh florist ahli.')); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#f5f3ff] text-[#8b5cf6] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#8b5cf6]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-800"><?php echo e(__('Pembayaran 100% Aman')); ?></h4>
                                <p class="text-[11px] text-gray-400"><?php echo e(__('Didukung gateway terenkripsi Midtrans yang berlisensi BI.')); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-800"><?php echo e(__('Layanan Pelanggan yang Ramah')); ?></h4>
                                <p class="text-[11px] text-gray-400"><?php echo e(__('Hubungi kami kapan saja jika membutuhkan konfirmasi khusus.')); ?></p>
                            </div>
                        </div>
                    </div>

                </aside>

            </div>

        <?php endif; ?>

    </main>

    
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

    
    <script>
        const checkoutUrl     = <?php echo json_encode(route('checkout.store'), 15, 512) ?>;
        const costUrl         = <?php echo json_encode(route('shipping.cost'), 15, 512) ?>;
        const subtotal        = <?php echo json_encode((int) $subtotal, 15, 512) ?>;
        const diskon          = <?php echo json_encode((int) $diskon, 15, 512) ?>;
        const csrfToken       = document.querySelector('meta[name="csrf-token"]').content;

        // State
        let currentOngkir     = 0;          // ongkir yang dipilih (Rp)
        let selectedService   = '';          // nama layanan kurir (mis. "JNE REG")

        function formatIDR(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }

        // ── Stepper ───────────────────────────────────────────────────────────
        function showPanel(step) {
            document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
            const activePanel = document.querySelector(`.panel[data-panel="${step}"]`);
            if (activePanel) activePanel.classList.add('active');

            const conn       = document.getElementById('step-connector');
            const badge1     = document.getElementById('badge-step-1');
            const badge1Text = document.getElementById('badge-step-1-text');
            const badge1Icon = document.getElementById('badge-step-1-icon');
            const badge2     = document.getElementById('badge-step-2');
            const labelStep2 = document.getElementById('label-step-2');
            const titleStep2 = document.getElementById('title-step-2');

            if (step === 1) {
                conn.style.width = '0%';
                badge1.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#8b5cf6] text-white flex items-center justify-center font-bold text-sm shadow-md shadow-pink-500/30 transition-all shrink-0';
                badge1Text.classList.remove('hidden');
                badge1Icon.classList.add('hidden');
                badge2.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gray-100 text-gray-400 border border-gray-200 flex items-center justify-center font-bold text-sm transition-all shrink-0';
                labelStep2.className = 'text-[10px] sm:text-xs font-bold uppercase tracking-wider text-gray-400';
                titleStep2.className = 'text-xs sm:text-sm font-semibold text-gray-500';
            } else if (step === 2) {
                conn.style.width = '100%';
                badge1.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-emerald-500/20 transition-all shrink-0';
                badge1Text.classList.add('hidden');
                badge1Icon.classList.remove('hidden');
                badge2.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#8b5cf6] text-white flex items-center justify-center font-bold text-sm shadow-md shadow-pink-500/30 transition-all shrink-0';
                labelStep2.className = 'text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#8b5cf6]';
                titleStep2.className = 'text-xs sm:text-sm font-bold text-gray-900';
                updateReviewBox();
            }
            window.scrollTo({ top: 120, behavior: 'smooth' });
        }

        // ── Fetch Ongkir (RajaOngkir / Komerce) ───────────────────────────────
        async function fetchOngkir() {
            const kodepos  = (document.getElementById('inp-kodepos')?.value || '').trim();
            const kota     = (document.getElementById('inp-kota-text')?.value || '').trim();
            const provinsi = (document.getElementById('inp-provinsi-text')?.value || '').trim();

            // Belum ada alamat terpilih — tunggu sampai alamat dipilih, jangan tampilkan error
            if (!kodepos && !kota) {
                return;
            }

            const courier  = document.querySelector('input[name="kurir_provider"]:checked')?.value || 'jne';
            const loading  = document.getElementById('ongkir-loading');
            const results  = document.getElementById('ongkir-results');
            const errBox   = document.getElementById('ongkir-error');

            loading.classList.remove('hidden');
            results.innerHTML = '';
            errBox.classList.add('hidden');
            resetOngkir();

            try {
                const res  = await fetch(costUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept':       'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ kode_pos: kodepos, kota, provinsi, weight: 1000, courier }),
                });
                const data = await res.json();

                loading.classList.add('hidden');

                if (!Array.isArray(data) || !data.length) {
                    errBox.classList.remove('hidden');
                    return;
                }

                // data = array layanan kurir: { name, code, service, description, cost, etd }
                data.forEach(service => {
                    const cost      = service.cost ?? 0;
                    const etd       = String(service.etd ?? '-').replace(/day/i, 'hari');
                    const label     = (service.code ? service.code.toUpperCase() : 'KURIR') + ' ' + service.service;
                    const serviceId = (service.code || 'kurir') + '_' + service.service;

                    const card = document.createElement('label');
                    card.className = 'ongkir-card flex items-center justify-between p-3 rounded-xl border-2 border-gray-100 cursor-pointer';
                    card.innerHTML = `
                        <input type="radio" name="ongkir_service" value="${serviceId}"
                               data-cost="${cost}" data-service="${label}"
                               class="sr-only ongkir-radio">
                        <div>
                            <p class="text-xs font-bold text-gray-800">${label}</p>
                            <p class="text-[11px] text-gray-400">${service.description || ''} · Estimasi ${etd}</p>
                        </div>
                        <span class="text-sm font-extrabold text-[#8b5cf6] tabular-nums">${formatIDR(cost)}</span>
                    `;
                    results.appendChild(card);

                    const radio = card.querySelector('input');
                    radio.addEventListener('change', function () {
                        results.querySelectorAll('.ongkir-card').forEach(c => c.classList.remove('is-selected'));
                        card.classList.add('is-selected');
                        selectOngkirService(Number(this.dataset.cost), this.dataset.service);
                    });

                    // auto-pilih yang pertama
                    if (results.querySelectorAll('.ongkir-radio').length === 1) {
                        radio.checked = true;
                        card.classList.add('is-selected');
                        selectOngkirService(cost, label);
                    }
                });

            } catch (e) {
                loading.classList.add('hidden');
                errBox.classList.remove('hidden');
            }
        }

        function selectOngkirService(cost, serviceName) {
            currentOngkir   = cost;
            selectedService = serviceName;
            updateSidebarOngkir();
        }

        function resetOngkir() {
            currentOngkir   = 0;
            selectedService = '';
            updateSidebarOngkir();
        }

        function updateSidebarOngkir() {
            const el = document.getElementById('sidebar-ongkir');
            if (currentOngkir > 0) {
                el.innerHTML = `<span class="text-[#8b5cf6] font-bold">${formatIDR(currentOngkir)}</span>`;
            } else {
                const shipVal = document.querySelector('input[name="shipping"]:checked')?.value;
                if (shipVal === 'pickup') {
                    el.innerHTML = '<span class="text-emerald-600 font-bold"><?php echo e(__("Gratis (Ambil di Toko)")); ?></span>';
                } else if (shipVal === 'delivery') {
                    el.innerHTML = '<span class="text-amber-600 font-bold"><?php echo e(__("Dibayar terpisah ke GoSend")); ?></span>';
                } else {
                    el.textContent = '-';
                }
            }
            const grandTotal = Math.max(0, subtotal - diskon + currentOngkir);
            const totalEl = document.getElementById('sidebar-total');
            if (totalEl) totalEl.textContent = formatIDR(grandTotal);
            const btnPayText = document.getElementById('btn-pay-text');
            if (btnPayText) btnPayText.textContent = '<?php echo e(__("Bayar Sekarang")); ?> (' + formatIDR(grandTotal) + ')';
        }

        function hideKurirSection() {
            document.getElementById('kurir-section').classList.add('hidden');
            document.getElementById('ongkir-results').innerHTML = '';
        }

        function showKurirSection() {
            document.getElementById('kurir-section').classList.remove('hidden');
        }

        // ── Kurir provider change ─────────────────────────────────────────────
        // Gaya pill aktif diatur oleh CSS (:checked) — cukup muat ulang ongkir.
        document.querySelectorAll('.kurir-radio').forEach(radio => {
            radio.addEventListener('change', () => fetchOngkir());
        });

        // ── Shipping method change ────────────────────────────────────────────
        function updateShippingMethod(value) {
            const pickupCard = document.getElementById('pickup-store-card');

            if (value === 'pickup') {
                currentOngkir = 0;
                hideKurirSection();
                if (pickupCard) {
                    pickupCard.classList.remove('hidden');
                    pickupCard.style.opacity    = '0';
                    pickupCard.style.transform  = 'translateY(-8px)';
                    pickupCard.style.transition = 'opacity .3s, transform .3s';
                    requestAnimationFrame(() => {
                        pickupCard.style.opacity   = '1';
                        pickupCard.style.transform = 'translateY(0)';
                    });
                }
            } else if (value === 'delivery') {
                currentOngkir = 0;
                hideKurirSection();
                if (pickupCard) pickupCard.classList.add('hidden');
            } else if (value === 'kurir') {
                if (pickupCard) pickupCard.classList.add('hidden');
                showKurirSection();
                fetchOngkir();
            }
            updateSidebarOngkir();
        }

        document.querySelectorAll('input[name="shipping"]').forEach(radio => {
            radio.addEventListener('change', function () {
                updateShippingMethod(this.value);
            });
        });

        // init
        const checkedShipping = document.querySelector('input[name="shipping"]:checked');
        if (checkedShipping) updateShippingMethod(checkedShipping.value);

        // ── Saved Addresses (bersumber dari alamat halaman Akun) ──────────────
        function applySavedAddress(card) {
            document.getElementById('inp-name').value          = card.dataset.nama     || '';
            document.getElementById('inp-phone').value         = card.dataset.phone    || '';
            document.getElementById('inp-address').value       = card.dataset.alamat   || '';
            document.getElementById('inp-kodepos').value       = card.dataset.kodepos  || '';
            document.getElementById('inp-provinsi-text').value = card.dataset.provinsi || '';
            document.getElementById('inp-kota-text').value     = card.dataset.kota     || '';

            clearValidationErrors();
            updateReviewBox();

            // Muat ulang ongkir bila metode kurir sedang aktif
            if (document.querySelector('input[name="shipping"]:checked')?.value === 'kurir') {
                showKurirSection();
                fetchOngkir();
            }
        }

        const savedCards = document.querySelectorAll('.saved-addr-card');
        savedCards.forEach(card => {
            card.addEventListener('click', function () {
                savedCards.forEach(c => {
                    c.classList.remove('border-[#8b5cf6]', 'bg-pink-50/40', 'selected-address');
                    c.classList.add('bg-white');
                    const ind = c.querySelector('.addr-indicator');
                    if (ind) {
                        ind.className = 'addr-indicator w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0';
                        const dot = ind.querySelector('span');
                        if (dot) dot.classList.add('hidden');
                    }
                });

                this.classList.add('border-[#8b5cf6]', 'bg-pink-50/40', 'selected-address');
                this.classList.remove('bg-white');
                const activeInd = this.querySelector('.addr-indicator');
                if (activeInd) {
                    activeInd.className = 'addr-indicator w-4 h-4 rounded-full border-2 border-[#8b5cf6] bg-[#8b5cf6] flex items-center justify-center shrink-0';
                    const activeDot = activeInd.querySelector('span');
                    if (activeDot) activeDot.classList.remove('hidden');
                }

                applySavedAddress(this);
            });
        });

        // ── Review box ────────────────────────────────────────────────────────
        function updateReviewBox() {
            const name    = (document.getElementById('inp-name')?.value || '').trim();
            const phone   = (document.getElementById('inp-phone')?.value || '').trim();
            const addr    = (document.getElementById('inp-address')?.value || '').trim();
            const kodepos = (document.getElementById('inp-kodepos')?.value || '').trim();
            const kota    = (document.getElementById('inp-kota-text')?.value || '').trim();
            const prov    = (document.getElementById('inp-provinsi-text')?.value || '').trim();
            const shipVal = document.querySelector('input[name="shipping"]:checked')?.value;

            document.getElementById('review-recipient').textContent = name + ' (' + phone + ')';
            document.getElementById('review-address').textContent   = addr + ', ' + kota + ', ' + prov + (kodepos ? ' ' + kodepos : '');

            let shipLabel = '';
            if (shipVal === 'pickup')    shipLabel = '<?php echo e(__("Ambil Sendiri di Toko (Gratis)")); ?>';
            else if (shipVal === 'delivery') shipLabel = '<?php echo e(__("GoSend Instant Delivery (dibayar terpisah ke GoSend)")); ?>';
            else if (shipVal === 'kurir' && selectedService) shipLabel = selectedService + ' — ' + formatIDR(currentOngkir);
            else shipLabel = '<?php echo e(__("Kurir — belum dipilih")); ?>';
            document.getElementById('review-shipping').textContent = shipLabel;
        }

        // ── Validation ────────────────────────────────────────────────────────
        function clearValidationErrors() {
            ['name','phone','address','provinsi-text','kota-text'].forEach(field => {
                const inp = document.getElementById('inp-' + field);
                const err = document.getElementById('err-' + field);
                if (inp) inp.classList.remove('field-error-border');
                if (err) err.classList.add('hidden');
            });
            const alertBox = document.getElementById('alert-box');
            if (alertBox) alertBox.classList.add('hidden');
        }

        document.getElementById('btn-to-step2').addEventListener('click', function () {
            clearValidationErrors();

            // Alamat pengiriman wajib berasal dari alamat tersimpan di halaman Akun
            const anyAddressCard = document.querySelectorAll('.saved-addr-card').length > 0;
            const selectedAddressCard = document.querySelector('.saved-addr-card.selected-address');
            if (!anyAddressCard) {
                showAlert('<?php echo e(__("Belum ada alamat tersimpan. Silakan tambahkan alamat di halaman Akun Saya terlebih dahulu.")); ?>', 'error');
                return;
            }
            if (!selectedAddressCard) {
                showAlert('<?php echo e(__("Silakan pilih salah satu alamat tersimpan.")); ?>', 'error');
                return;
            }

            // Validasi: jika kurir, harus sudah pilih layanan
            const shipVal = document.querySelector('input[name="shipping"]:checked')?.value;
            if (shipVal === 'kurir' && !selectedService) {
                showAlert('<?php echo e(__("Silakan pilih layanan kurir terlebih dahulu pada bagian Pengiriman via Kurir.")); ?>', 'error');
                return;
            }

            showPanel(2);
        });

        // ── Alert Banner ──────────────────────────────────────────────────────
        function showAlert(msg, type = 'error') {
            const box      = document.getElementById('alert-box');
            const iconErr  = document.getElementById('alert-icon-error');
            const iconSucc = document.getElementById('alert-icon-success');
            const text     = document.getElementById('alert-text');

            box.className = type === 'error'
                ? 'rounded-2xl p-4 border border-red-200 bg-red-50 text-red-700 text-sm flex items-start gap-3 transition-all'
                : 'rounded-2xl p-4 border border-emerald-200 bg-emerald-50 text-emerald-700 text-sm flex items-start gap-3 transition-all';

            iconErr.classList.toggle('hidden',  type !== 'error');
            iconSucc.classList.toggle('hidden', type !== 'success');
            text.textContent = msg;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        ['inp-name','inp-phone','inp-address','inp-provinsi-text','inp-kota-text'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', () => {
                    el.classList.remove('field-error-border');
                    const err = document.getElementById(id.replace('inp-', 'err-'));
                    if (err) err.classList.add('hidden');
                });
            }
        });

        // ── Submit Checkout ───────────────────────────────────────────────────
        document.getElementById('btn-pay').addEventListener('click', async function () {
            const btn      = this;
            const btnText  = document.getElementById('btn-pay-text');
            const spinner  = document.getElementById('btn-pay-spinner');

            const name          = (document.getElementById('inp-name')?.value || '').trim();
            const phone         = (document.getElementById('inp-phone')?.value || '').trim();
            const addr          = (document.getElementById('inp-address')?.value || '').trim();
            const prov          = (document.getElementById('inp-provinsi-text')?.value || '').trim();
            const kota          = (document.getElementById('inp-kota-text')?.value || '').trim();
            const kodepos       = (document.getElementById('inp-kodepos')?.value || '').trim();
            const note          = (document.getElementById('inp-note')?.value || '').trim();
            const shipping      = document.querySelector('input[name="shipping"]:checked')?.value || 'delivery';
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'qris';

            btn.disabled = true;
            spinner.classList.remove('hidden');
            btnText.textContent = '<?php echo e(__("Memproses Pesanan...")); ?>';

            try {
                const response = await fetch(checkoutUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type':     'application/json',
                        'Accept':           'application/json',
                        'X-CSRF-TOKEN':     csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        nama:            name,
                        no_hp:           phone,
                        alamat:          addr,
                        provinsi:        prov,
                        kota:            kota,
                        kode_pos:        kodepos,
                        catatan:         note,
                        shipping:        shipping,
                        ongkir:          currentOngkir,
                        kurir_service:   selectedService,
                        payment_method:  paymentMethod,
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    const validationErrors = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : data.error;
                    throw new Error(validationErrors || '<?php echo e(__("Gagal memproses pesanan. Silakan periksa kembali data Anda.")); ?>');
                }

                if (data.snap_token && typeof window.snap !== 'undefined') {
                    window.snap.pay(data.snap_token, {
                        onSuccess:  () => { window.location.href = data.redirect_url; },
                        onPending:  () => { window.location.href = data.redirect_url; },
                        onError:    () => {
                            showAlert('<?php echo e(__("Pembayaran gagal atau dibatalkan. Silakan pilih metode lain atau ulangi pembayaran.")); ?>', 'error');
                            btn.disabled = false;
                            spinner.classList.add('hidden');
                            btnText.textContent = '<?php echo e(__("Coba Lagi")); ?>';
                        },
                        onClose: () => {
                            showAlert('<?php echo e(__("Jendela pembayaran ditutup sebelum transaksi selesai.")); ?>', 'error');
                            btn.disabled = false;
                            spinner.classList.add('hidden');
                            btnText.textContent = '<?php echo e(__("Bayar Sekarang")); ?>';
                        }
                    });
                } else {
                    window.location.href = data.redirect_url;
                }

            } catch (err) {
                showAlert(err.message || '<?php echo e(__("Terjadi gangguan saat memproses pembayaran.")); ?>', 'error');
                btn.disabled = false;
                spinner.classList.add('hidden');
                btnText.textContent = '<?php echo e(__("Bayar Sekarang")); ?>';
            }
        });

        // ── Boot ──────────────────────────────────────────────────────────────
        // Auto-isi alamat utama (default) saat halaman dimuat
        const defaultCard = document.querySelector('.saved-addr-card.selected-address');
        if (defaultCard) applySavedAddress(defaultCard);
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\user\checkout.blade.php ENDPATH**/ ?>