<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Super Admin Giftify Bloom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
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
        a, button { transition-property: color, background-color, border-color, opacity, transform, box-shadow; transition-duration: 150ms; }
    </style>
</head>
<body class="antialiased min-h-screen"
      x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    {{-- Unified Sidebar --}}
    <x-panel-sidebar />

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/40 lg:hidden"
         x-cloak></div>

    {{-- Main area --}}
    <div class="lg:pl-[260px] min-h-screen flex flex-col">

        {{-- Unified Topbar --}}
        <x-panel-topbar />

        {{-- Page content --}}
        <main class="flex-1 p-5 sm:p-6">
            @yield('content')
        </main>

    </div>

</body>
</html>
