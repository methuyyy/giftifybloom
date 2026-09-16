@extends('admin.layouts.app')
@section('title', 'Pembayaran')

@section('content')
@php
    $stats = [
        ['label'=>'Total Pendapatan',   'value'=>'Rp 30.500.000','icon'=>'💰','bg'=>'bg-[#ede9fe]','tc'=>'text-[#7c3aed]'],
        ['label'=>'Transaksi Sukses',   'value'=>'Rp 4.350.000', 'icon'=>'✅','bg'=>'bg-[#dcfce7]','tc'=>'text-emerald-700'],
        ['label'=>'Menunggu Konfirmasi','value'=>'Rp 1.350.000', 'icon'=>'⏳','bg'=>'bg-[#fef3c7]','tc'=>'text-amber-700'],
        ['label'=>'Dibatalkan',         'value'=>'Rp 900.000',   'icon'=>'❌','bg'=>'bg-[#fee2e2]','tc'=>'text-red-600'],
    ];
    $payments = [
        ['id'=>'#PAY1025','customer'=>'Aretha Putri', 'order'=>'#GB1024','total'=>150000,'method'=>'QRIS',    'status'=>'Sukses', 'sc'=>'bg-emerald-100 text-emerald-700','date'=>'11 Sep 2025 10:24'],
        ['id'=>'#PAY1024','customer'=>'Salsa Amelia', 'order'=>'#GB1023','total'=>230000,'method'=>'Transfer','status'=>'Sukses', 'sc'=>'bg-emerald-100 text-emerald-700','date'=>'11 Sep 2025 09:12'],
        ['id'=>'#PAY1023','customer'=>'Nabila Zahra', 'order'=>'#GB1022','total'=>180000,'method'=>'GoPay',   'status'=>'Pending','sc'=>'bg-amber-100 text-amber-700',   'date'=>'10 Sep 2025 21:30'],
        ['id'=>'#PAY1022','customer'=>'Citra Dewi',   'order'=>'#GB1021','total'=>250000,'method'=>'QRIS',    'status'=>'Sukses', 'sc'=>'bg-emerald-100 text-emerald-700','date'=>'10 Sep 2025 14:32'],
        ['id'=>'#PAY1021','customer'=>'Rani Lestari', 'order'=>'#GB1020','total'=>320000,'method'=>'OVO',     'status'=>'Gagal',  'sc'=>'bg-red-100 text-red-600',       'date'=>'10 Sep 2025 11:17'],
        ['id'=>'#PAY1020','customer'=>'Dewi Sartika', 'order'=>'#GB1019','total'=>290000,'method'=>'Dana',    'status'=>'Sukses', 'sc'=>'bg-emerald-100 text-emerald-700','date'=>'09 Sep 2025 16:45'],
    ];
@endphp

<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Pembayaran</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Pantau dan kelola status pembayaran dari pelanggan.</p>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    @foreach ($stats as $s)
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl {{ $s['bg'] }} flex items-center justify-center text-xl shrink-0">
                {{ $s['icon'] }}
            </div>
            <div>
                <p class="text-[10px] text-[#a18bb5] leading-tight">{{ $s['label'] }}</p>
                <p class="text-sm font-extrabold text-gray-800 mt-0.5">{{ $s['value'] }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
    {{-- Toolbar --}}
    <div class="flex flex-wrap items-center gap-3 mb-5">
        <div class="relative flex-1 min-w-[180px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#c4b5fd]"
                 xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text" placeholder="Cari ID pembayaran / pelanggan..."
                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe]
                          placeholder:text-[#c4b5fd] focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50
                          focus:border-[#c4b5fd] transition-all"/>
        </div>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#6d2857]
                       focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option>Semua Metode</option>
            <option>QRIS</option>
            <option>Transfer Bank</option>
            <option>GoPay</option>
            <option>OVO</option>
            <option>Dana</option>
        </select>
        <select class="text-sm rounded-xl bg-[#faf5ff] border border-[#ede9fe] px-3 py-2 text-[#6d2857]
                       focus:outline-none focus:ring-2 focus:ring-[#c4b5fd]/50 transition-all">
            <option>Semua Status</option>
            <option>Sukses</option>
            <option>Pending</option>
            <option>Gagal</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    @foreach (['ID Pembayaran','Pelanggan','No. Order','Total','Metode','Status','Tanggal'] as $h)
                        <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide last:pr-0">
                            {{ $h }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                @foreach ($payments as $p)
                    <tr class="hover:bg-[#faf8ff] transition-colors">
                        <td class="py-3 pr-4 font-bold text-[#7c3aed]">{{ $p['id'] }}</td>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#c4b5fd] to-[#a78bfa]
                                            flex items-center justify-center shrink-0">
                                    <span class="text-[9px] font-bold text-white">{{ substr($p['customer'],0,1) }}</span>
                                </div>
                                <span class="font-medium text-gray-700">{{ $p['customer'] }}</span>
                            </div>
                        </td>
                        <td class="py-3 pr-4 text-[#8b5cf6] font-medium">{{ $p['order'] }}</td>
                        <td class="py-3 pr-4 font-semibold text-gray-800">Rp{{ number_format($p['total'],0,',','.') }}</td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#f5f0ff] text-[#7c3aed]">
                                {{ $p['method'] }}
                            </span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $p['sc'] }}">
                                {{ $p['status'] }}
                            </span>
                        </td>
                        <td class="py-3 text-xs text-[#b3a7c2]">{{ $p['date'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between mt-5 pt-4 border-t border-[#f5f0ff]">
        <p class="text-xs text-[#b3a7c2]">Menampilkan 1–{{ count($payments) }} dari {{ count($payments) }} transaksi</p>
        <div class="flex items-center gap-1">
            @foreach ([1,2,3] as $pg)
                <button class="w-7 h-7 rounded-lg text-xs font-bold transition-colors
                               {{ $pg===1 ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe]' }}">
                    {{ $pg }}
                </button>
            @endforeach
            <button class="w-7 h-7 rounded-lg text-xs font-bold bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe] transition-colors">›</button>
        </div>
    </div>
</div>  
@endsection
