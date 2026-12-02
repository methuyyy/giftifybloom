<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-12px); }
        }
        .float { animation: float 4s ease-in-out infinite; }
        @keyframes float2 {
            0%, 100% { transform: translateY(0px) rotate(-5deg); }
            50%       { transform: translateY(-8px) rotate(5deg); }
        }
        .float2 { animation: float2 5s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center overflow-hidden"
      style="background: linear-gradient(135deg, #f0e8ff 0%, #e8d5ff 40%, #fce7f3 100%);">

    
    <div class="absolute top-0 left-0 w-72 h-72 rounded-full opacity-30 pointer-events-none"
         style="background: radial-gradient(circle, #c4b5fd, transparent); transform: translate(-40%, -40%);"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full opacity-20 pointer-events-none"
         style="background: radial-gradient(circle, #f9a8d4, transparent); transform: translate(30%, 30%);"></div>

    
    <div class="absolute top-12 left-12 text-3xl pointer-events-none float opacity-70">🌸</div>
    <div class="absolute top-24 right-20 text-2xl pointer-events-none float2 opacity-60">🌷</div>
    <div class="absolute bottom-20 left-24 text-2xl pointer-events-none float opacity-60">🌼</div>
    <div class="absolute bottom-12 right-16 text-3xl pointer-events-none float2 opacity-70">🌺</div>
    <div class="absolute top-1/2 left-8 text-xl pointer-events-none float opacity-50">🦋</div>
    <div class="absolute top-1/3 right-8 text-xl pointer-events-none float2 opacity-50">💜</div>

    
    <div class="relative w-full max-w-md mx-4">
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-[0_32px_64px_rgba(91,33,182,0.18)] p-8 sm:p-10 border border-white/60">

            
            <div class="flex flex-col items-center mb-8">
                <div class="w-16 h-16 mb-3">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="w-full h-full object-contain drop-shadow-md float"/>
                </div>
                <h1 class="text-2xl font-extrabold text-[#5b21b6] tracking-tight"
                    style="font-family:'Brush Script MT',cursive; font-style:italic; font-size:28px;">
                    Giftify Bloom
                </h1>
                <p class="text-sm text-[#a18bb5] mt-1">Admin Panel</p>
            </div>

            
            <div class="mb-6 text-center">
                <h2 class="text-xl font-bold text-gray-800">Selamat Datang Kembali 👋</h2>
                <p class="text-sm text-[#a18bb5] mt-1">Masuk ke panel administrasi</p>
            </div>

            
            <?php if($errors->any()): ?>
                <div class="mb-4 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 flex items-start gap-2">
                    <svg class="h-4 w-4 text-red-400 shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <ul class="text-sm text-red-500 space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-4 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-sm text-red-500">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            
            <form method="POST" action="<?php echo e(route('admin.login.post')); ?>" class="flex flex-col gap-4" data-ajax data-ajax-success="redirect">
                <?php echo csrf_field(); ?>

                
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Email</label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]"
                             xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                               placeholder="admin@giftifybloom.com"
                               class="w-full pl-10 pr-4 py-3 rounded-2xl bg-[#faf5ff] border border-[#e8d5ff] text-gray-800 text-sm
                                      placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/60 focus:border-[#c4b5fd] transition-all"/>
                    </div>
                </div>

                
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#504068]">Password</label>
                    <div class="relative" x-data="{ show: false }">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]"
                             xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <input :type="show ? 'text' : 'password'" name="password" required
                               placeholder="••••••••"
                               class="w-full pl-10 pr-12 py-3 rounded-2xl bg-[#faf5ff] border border-[#e8d5ff] text-gray-800 text-sm
                                      placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/60 focus:border-[#c4b5fd] transition-all"/>
                        <button type="button" @click="show = !show"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#c4b5fd] hover:text-[#8b5cf6] transition-colors">
                            <svg x-show="!show" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg x-show="show" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>

                
                <button type="submit"
                        class="w-full mt-2 py-3.5 rounded-2xl font-bold text-sm text-white tracking-wide
                               bg-gradient-to-r from-[#9f7aea] via-[#8b5cf6] to-[#5b21b6]
                               hover:from-[#8b5cf6] hover:via-[#7c3aed] hover:to-[#55234a]
                               shadow-[0_12px_28px_rgba(91,33,182,0.30)]
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-200">
                    Masuk ke Dashboard
                </button>
            </form>

            
            <div class="mt-6 p-3.5 rounded-2xl bg-[#f5f0ff] border border-[#ede9fe]">
                <p class="text-xs text-[#8b7aa0] text-center font-medium">
                    🔑 Default: <span class="font-bold text-[#5b21b6]">admin@giftifybloom.com</span>
                    / <span class="font-bold text-[#5b21b6]">admin123</span>
                </p>
            </div>

            
            <div class="mt-4 text-center">
                <a href="<?php echo e(url('/')); ?>" class="text-xs text-[#a18bb5] hover:text-[#5b21b6] transition-colors">
                    ← Kembali ke website
                </a>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\ADMIN\login.blade.php ENDPATH**/ ?>