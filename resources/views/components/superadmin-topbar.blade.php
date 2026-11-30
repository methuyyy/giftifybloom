{{-- Super Admin Topbar Component --}}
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
               placeholder="Cari admin, user, produk, pesanan..."
               class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#f5f0ff] border border-[#ede9fe] text-gray-700
                      placeholder:text-[#b3a7c2] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
    </div>

    <div class="flex items-center gap-3 ml-auto">
        {{-- Role badge indicator --}}
        <div class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-gradient-to-r from-amber-50 to-purple-50 border border-amber-200/70 shadow-xs">
            <span class="text-xs">👑</span>
            <span class="text-xs font-bold text-[#7c3aed]">Super Admin</span>
        </div>

        {{-- Notification bell --}}
        <button class="relative p-2 rounded-xl hover:bg-[#f0e8ff] text-[#8b7aa0] transition-colors" title="Notifikasi">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-500 border border-white"></span>
        </button>

        {{-- Super Admin profile --}}
        <div class="flex items-center gap-2.5 pl-3 border-l border-[#f0e8ff]">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#d97706] via-[#a855f7] to-[#7c3aed]
                        flex items-center justify-center shrink-0 shadow-sm text-white text-xs font-bold ring-2 ring-amber-200">
                <span>SA</span>
            </div>
            <div class="hidden sm:block">
                <p class="text-sm font-bold text-gray-800 leading-tight">{{ auth()->user()->nama ?? 'Super Admin' }}</p>
                <p class="text-[10px] text-[#7c3aed] font-medium">Super Administrator</p>
            </div>
        </div>
    </div>

</header>
