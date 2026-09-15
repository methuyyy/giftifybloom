{{-- Admin Topbar Component --}}
<header class="sticky top-0 z-30 bg-white/80 backdrop-blur-sm border-b border-[#f0e8ff] px-5 py-3 flex items-center gap-4">

    {{-- Hamburger (mobile) --}}
    <button @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden p-2 rounded-lg text-[#8b7aa0] hover:bg-[#f0e8ff] transition-colors">
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
        </svg>
    </button>

    {{-- Search --}}
    <div class="flex-1 max-w-xs relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#b3a7c2]"
             xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
        </svg>
        <input type="text"
               placeholder="Cari produk, pesanan, atau pelanggan..."
               class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#f5f0ff] border border-[#ede9fe] text-gray-700
                      placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
    </div>

    <div class="flex items-center gap-3 ml-auto">
        {{-- Notification bell --}}
        <button class="relative p-2 rounded-xl hover:bg-[#f0e8ff] text-[#8b7aa0] transition-colors">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-400 border border-white"></span>
        </button>

        {{-- Admin profile --}}
        <div class="flex items-center gap-2.5 pl-3 border-l border-[#f0e8ff]">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa]
                        flex items-center justify-center shrink-0 shadow-sm">
                <svg class="h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/><path d="M4.5 20.25a7.5 7.5 0 0115 0" opacity=".7"/>
                </svg>
            </div>
            <div class="hidden sm:block">
                <p class="text-sm font-semibold text-gray-800 leading-tight">{{ auth()->user()->nama ?? 'Admin' }}</p>
                <p class="text-[10px] text-[#b3a7c2]">Administrator</p>
            </div>
        </div>
    </div>

</header>
