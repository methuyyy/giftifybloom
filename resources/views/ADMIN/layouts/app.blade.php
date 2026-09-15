<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Giftify Bloom Admin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-[#f5f0ff] antialiased min-h-screen"
      x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    {{-- Sidebar component --}}
    <x-admin-sidebar />

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/30 lg:hidden"
         x-cloak></div>

    {{-- Main area --}}
    <div class="lg:pl-[220px] min-h-screen flex flex-col">

        {{-- Topbar component --}}
        <x-admin-topbar />

        {{-- Page content --}}
        <main class="flex-1 p-5 sm:p-6">
            @yield('content')
        </main>

    </div>

</body>
</html>
