﻿﻿﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo e(__('Verify Email')); ?> - Giftify Bloom</title>
        <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
            <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <?php else: ?>
            <script src="https://cdn.tailwindcss.com"></script>
        <?php endif; ?>
    </head>
    <body class="bg-white antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <main class="w-full max-w-md">
            <div class="bg-white rounded-3xl shadow-2xl border-2 border-[#5b21b6] p-8 sm:p-10 text-center">
                <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-[#f5f3ff] flex items-center justify-center text-[#8b5cf6]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-gray-900"><?php echo e(__('Verify Your Email')); ?></h1>
                <p class="mt-3 mb-8 text-sm text-gray-500 leading-relaxed">
                    <?php echo e(__('We sent a verification link to your email. Please open it to activate your account. If you did not receive it, you can request a new one.')); ?>

                </p>

                <?php if(session('success')): ?>
                    <div class="w-full mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-sm text-emerald-700">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('verification.send')); ?>">
                    <?php echo csrf_field(); ?>
                    <button
                        type="submit"
                        class="w-full py-4 px-6 text-base font-semibold rounded-full text-[#6d2857] bg-[#ede9fe] hover:bg-[#ddd6fe] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] transition-all duration-200 shadow-md hover:shadow-lg"
                    >
                        <?php echo e(__('Resend Verification Link')); ?>

                    </button>
                </form>

                <div class="w-full mt-6">
                    <a href="<?php echo e(route('account')); ?>" class="text-sm font-semibold text-[#6d2857] hover:underline transition-colors duration-150">
                        <?php echo e(__('Back to Account')); ?>

                    </a>
                </div>
            </div>
        </main>
    </body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\user\verify-email.blade.php ENDPATH**/ ?>