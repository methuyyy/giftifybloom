@extends('SUPER_ADMIN.layouts.app')
@section('title', 'Detail User — ' . $user->nama)

@section('content')

<div class="flex items-center gap-3 mb-5">
    <a href="{{ route('super_admin.users.index') }}"
       class="w-8 h-8 rounded-xl bg-[#f5f0ff] hover:bg-[#ede9fe] flex items-center justify-center text-[#7c3aed] transition-colors">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
    <div class="flex-1">
        <h1 class="text-lg font-bold text-gray-800">Detail User / Pelanggan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">{{ $user->nama }} &bull; {{ $user->username }}</p>
    </div>
    <a href="{{ route('super_admin.users.edit', $user) }}"
       class="inline-flex items-center gap-2 bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors shadow-xs">
        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
        </svg>
        Edit User
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5">

    {{-- Left: Info utama & pesanan --}}
    <div class="flex flex-col gap-5">

        {{-- Profile card --}}
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#93c5fd] to-[#3b82f6] flex items-center justify-center text-white text-xl font-bold shadow-sm shrink-0">
                    {{ strtoupper(substr($user->nama ?? $user->username, 0, 2)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-lg font-bold text-gray-800">{{ $user->nama ?? '—' }}</p>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#ede9fe] text-[#5b21b6]">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    <p class="text-sm text-[#a18bb5]">{{ $user->username }}</p>
                    <div class="mt-1">
                        @if ($user->is_verified)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                Terverifikasi
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Belum Verifikasi</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @php
                    $fields = [
                        ['label' => 'Email',       'value' => $user->email],
                        ['label' => 'No. HP',      'value' => $user->no_hp ?? '—'],
                        ['label' => 'Bergabung',   'value' => $user->created_at ? $user->created_at->format('d M Y, H:i') : '—'],
                        ['label' => 'Terakhir Update', 'value' => $user->updated_at ? $user->updated_at->format('d M Y, H:i') : '—'],
                    ];
                @endphp
                @foreach ($fields as $f)
                    <div class="bg-[#faf5ff] rounded-xl p-3 border border-[#ede9fe]">
                        <p class="text-[11px] text-[#a18bb5] font-semibold">{{ $f['label'] }}</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5 break-all">{{ $f['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order History --}}
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <h2 class="text-sm font-bold text-gray-800 mb-4 flex items-center justify-between">
                <span>Riwayat Pesanan Pelanggan</span>
                <span class="text-xs text-[#a18bb5] font-normal">Total {{ $totalOrders }} pesanan</span>
            </h2>

            @if ($user->orders->isEmpty())
                <div class="py-8 text-center text-xs text-[#a18bb5]">
                    Pelanggan ini belum pernah melakukan pemesanan.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#f5f0ff]">
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Invoice</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Tanggal</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Total</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Status Bayar</th>
                                <th class="text-left pb-3 pr-4 text-xs font-semibold text-[#b3a7c2] uppercase">Status Order</th>
                                <th class="text-left pb-3 text-xs font-semibold text-[#b3a7c2] uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#faf5ff]">
                            @foreach ($user->orders as $order)
                                <tr class="hover:bg-[#faf8ff]">
                                    <td class="py-3 pr-4 font-semibold text-gray-800">{{ $order->kode_order }}</td>
                                    <td class="py-3 pr-4 text-xs text-gray-500">{{ $order->created_at ? $order->created_at->format('d M Y') : '—' }}</td>
                                    <td class="py-3 pr-4 font-bold text-[#5b21b6]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold
                                            {{ $order->status_pembayaran === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ ucfirst($order->status_pembayaran ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-purple-100 text-purple-700">
                                            {{ ucfirst($order->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <a href="{{ route('super_admin.orders.show', $order) }}"
                                           class="text-xs font-bold text-[#7c3aed] hover:underline">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Addresses --}}
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-6">
            <h2 class="text-sm font-bold text-gray-800 mb-3">Daftar Alamat Tersimpan</h2>
            @if ($user->addresses->isEmpty())
                <p class="text-xs text-[#a18bb5]">Belum ada alamat tersimpan untuk user ini.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($user->addresses as $addr)
                        <div class="p-3 rounded-xl bg-[#faf5ff] border border-[#ede9fe]">
                            <p class="text-xs font-bold text-gray-800">{{ $addr->label ?? 'Alamat' }}</p>
                            <p class="text-xs text-gray-600 mt-1">{{ $addr->alamat ?? $addr->alamat_lengkap ?? $addr->address }}</p>
                            <p class="text-[11px] text-[#a18bb5] mt-1">{{ $addr->kota ?? '' }} {{ $addr->provinsi ?? '' }} {{ $addr->kode_pos ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    {{-- Right: Stats summary --}}
    <div class="flex flex-col gap-4">

        {{-- Card: Total Belanja --}}
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <p class="text-xs text-[#a18bb5] font-semibold mb-1">Total Pengeluaran Belanja</p>
            <p class="text-2xl font-extrabold text-[#7c3aed]">
                Rp {{ number_format($totalSpending, 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Akumulasi seluruh pesanan</p>
        </div>

        {{-- Card: Total Pesanan --}}
        <div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm p-5">
            <p class="text-xs text-[#a18bb5] font-semibold mb-1">Total Transaksi Selesai</p>
            <p class="text-2xl font-extrabold text-gray-800">{{ $totalOrders }} Pesanan</p>
        </div>

        {{-- Danger Zone --}}
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
            <h3 class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2">Aksi Khusus</h3>
            <p class="text-xs text-[#8b7aa0] mb-4">Menghapus akun akan menghapus data user dari sistem.</p>
            <form method="POST" action="{{ route('super_admin.users.destroy', $user) }}"
                  data-ajax
                  data-confirm="Apakah Anda yakin ingin menghapus akun {{ $user->nama }}?"
                  data-ajax-success="redirect">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full py-2 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition-colors">
                    Hapus Akun User Ini
                </button>
            </form>
        </div>

    </div>

</div>

@endsection
