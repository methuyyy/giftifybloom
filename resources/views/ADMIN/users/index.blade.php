@extends('admin.layouts.app')
@section('title', 'Pelanggan')

@section('content')
@php
    $topCustomers = [
        ['name'=>'Aretha Putri', 'email'=>'aretha@email.com', 'orders'=>13,'spending'=>1200000,'initials'=>'AP','bg'=>'from-pink-400 to-rose-400'],
        ['name'=>'Salsa Amelia', 'email'=>'salsa@email.com',  'orders'=>8, 'spending'=>850000, 'initials'=>'SA','bg'=>'from-purple-400 to-violet-400'],
        ['name'=>'Nabila Zahra', 'email'=>'nabila@email.com', 'orders'=>6, 'spending'=>620000, 'initials'=>'NZ','bg'=>'from-blue-400 to-cyan-400'],
        ['name'=>'Citra Dewi',   'email'=>'citra@email.com',  'orders'=>5, 'spending'=>510000, 'initials'=>'CD','bg'=>'from-amber-400 to-orange-400'],
        ['name'=>'Rani Lestari', 'email'=>'rani@email.com',   'orders'=>4, 'spending'=>420000, 'initials'=>'RL','bg'=>'from-emerald-400 to-teal-400'],
    ];
@endphp

<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Pelanggan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Kelola seluruh pelanggan di Giftify Bloom.</p>
    </div>
</div>

{{-- Top customers header cards --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
    @foreach ([['Total Pelanggan','932','👥'],['Pelanggan Baru','45','🆕'],['Pelanggan Aktif','712','✅'],['Total Spending','Rp 48,7 jt','💰']] as $s)
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
            <span class="text-2xl">{{ $s[2] }}</span>
            <div>
                <p class="text-xs text-[#a18bb5]">{{ $s[0] }}</p>
                <p class="text-sm font-extrabold text-gray-800">{{ $s[1] }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    {{-- Search --}}
    <div class="flex items-center gap-3 mb-5">
        <div class="relative flex-1 max-w-xs">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" placeholder="Cari pelanggan..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 focus:border-[#c4b5fd] transition-all"/>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Email</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Total Pesanan</th>
                    <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Total Belanja</th>
                    <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                {{-- Real users from DB --}}
                @forelse ($users ?? [] as $u)
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa] flex items-center justify-center shrink-0">
                                    <span class="text-[10px] font-bold text-white">{{ strtoupper(substr($u->nama, 0, 2)) }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $u->nama }}</p>
                                    <p class="text-[10px] text-[#b3a7c2]">{{ ucfirst($u->role) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-gray-500 text-xs">{{ $u->email }}</td>
                        <td class="py-3 pr-4 font-semibold text-gray-800">0</td>
                        <td class="py-3 pr-4 font-semibold text-[#6d2857]">Rp 0</td>
                        <td class="py-3">
                            <div class="flex gap-2">
                                <button class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    {{-- Demo data if no real users --}}
                    @foreach ($topCustomers as $tc)
                        <tr class="hover:bg-[#faf8ff] transition-colors">
                            <td class="py-3 pr-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br {{ $tc['bg'] }} flex items-center justify-center shrink-0">
                                        <span class="text-[10px] font-bold text-white">{{ $tc['initials'] }}</span>
                                    </div>
                                    <span class="font-semibold text-gray-800">{{ $tc['name'] }}</span>
                                </div>
                            </td>
                            <td class="py-3 pr-4 text-gray-500 text-xs">{{ $tc['email'] }}</td>
                            <td class="py-3 pr-4 font-semibold text-gray-800">{{ $tc['orders'] }}</td>
                            <td class="py-3 pr-4 font-semibold text-[#6d2857]">Rp {{ number_format($tc['spending'],0,',','.') }}</td>
                            <td class="py-3">
                                <button class="w-7 h-7 rounded-lg bg-[#ede9fe] hover:bg-[#ddd6fe] flex items-center justify-center text-[#7c3aed] transition-colors">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
        <p class="text-xs text-[#b3a7c2]">Menampilkan hasil pelanggan</p>
        <div class="flex items-center gap-1">
            @foreach ([1,2,3] as $pg)
                <button class="w-7 h-7 rounded-lg text-xs font-bold {{ $pg === 1 ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe]' }} transition-colors">{{ $pg }}</button>
            @endforeach
        </div>
    </div>
</div>
@endsection
