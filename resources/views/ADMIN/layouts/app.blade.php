﻿<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Giftify Bloom Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
    <style>
        [x-cloak] { display: none !important; }
        /* Sembunyikan scrollbar — elemen tetap bisa digulir */
        .no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 14px;
            background: #faf9ff;
        }
        .font-brand {
            font-family: 'Dancing Script', cursive;
        }
        h1, h2, h3 { letter-spacing: -.01em; }
        /* Smooth hover transitions site-wide */
        a, button { transition-property: color, background-color, border-color, opacity, transform, box-shadow; transition-duration: 150ms; }

        /* Modal overlay — harus di atas semua elemen termasuk sidebar */
        .admin-modal-overlay {
            position: fixed !important;
            inset: 0 !important;
            z-index: 9999 !important;
        }

        /* Di desktop, sidebar tidak pakai transform aktif agar tidak membuat stacking context.
           Stacking context terjadi ketika elemen fixed/absolute memiliki transform selain none. */
        @media (min-width: 1024px) {
            aside.fixed {
                transform: none !important;
            }
        }
    </style>
</head>
<body class="antialiased h-dvh overflow-hidden"
      x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    {{-- Unified Sidebar --}}
    <x-panel-sidebar />

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/40 lg:hidden"
         x-cloak></div>

    {{-- Main area --}}
    <div class="fixed inset-0 lg:pl-[260px] flex h-dvh min-h-0 flex-col">

        {{-- Unified Topbar --}}
        <x-panel-topbar />

        {{-- Page content --}}
        <main class="min-h-0 flex-1 overflow-y-auto overscroll-y-contain p-5 sm:p-6">
            @yield('content')
        </main>

    </div>

    {{-- Modal slot: rendered at body level to escape sidebar stacking context --}}
    @yield('body-modals')

</body>
</html>
