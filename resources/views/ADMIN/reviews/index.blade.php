@extends('admin.layouts.app')
@section('title', 'Ulasan')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-lg font-bold text-gray-800">Ulasan</h1>
        <p class="text-xs text-[#a18bb5] mt-0.5">Pilih maksimal 3 ulasan untuk ditampilkan di landing. Ulasan datang dari pelanggan di halaman produk.</p>
    </div>
    <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-[#f5f0ff] text-[#5b21b6]">
        {{ $featuredCount }}/3 ditampilkan di landing
    </span>
</div>

@if (session('success'))
    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">✓ {{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm font-medium px-4 py-3 rounded-xl">⚠ {{ session('error') }}</div>
@endif

<div class="flex items-center gap-2 mb-4">
    <a href="{{ route('admin.reviews') }}" class="text-xs font-semibold {{ request()->boolean('featured') ? 'text-[#8b7aa0]' : 'text-[#7c3aed] underline' }}">Semua</a>
    <span class="text-[#e0d7f5]">|</span>
    <a href="{{ route('admin.reviews', ['featured' => 1]) }}" class="text-xs font-semibold {{ request()->boolean('featured') ? 'text-[#7c3aed] underline' : 'text-[#8b7aa0]' }}">Yang ditampilkan di landing</a>
</div>

<div class="bg-white rounded-2xl border border-[#f0e8ff] shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f5f0ff]">
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Produk</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Rating</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Komentar</th>
                    <th class="text-center py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Tampil</th>
                    <th class="text-center py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Setujui</th>
                    <th class="text-right py-3 px-4 text-xs font-semibold text-[#b3a7c2] uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#faf5ff]">
                @forelse ($reviews as $r)
                    <tr class="hover:bg-[#faf8ff] transition-colors align-top">
                        <td class="py-3 px-4 text-gray-700 font-medium max-w-[160px] truncate">{{ $r->product?->nama ?? '(dihapus)' }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $r->user?->nama ?? $r->user?->username ?? 'Pelanggan' }}</td>
                        <td class="py-3 px-4">
                            <span class="text-amber-400 text-sm">
                                @for ($i = 1; $i <= 5; $i++){{ $i <= $r->rating ? '★' : '☆' }}@endfor
                            </span>
                        </td>
                        <td class="py-3 px-4 text-gray-600 max-w-[260px]">{{ $r->komentar }}</td>
                        <td class="py-3 px-4 text-center">
                            <form method="POST" action="{{ route('admin.reviews.feature', $r) }}" data-ajax data-ajax-success="reload">
                                @csrf
                                <button class="px-2.5 py-1 rounded-full text-[11px] font-bold transition-colors {{ $r->is_featured ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f0ff] text-[#8b7aa0] hover:bg-[#ede9fe]' }}">
                                    {{ $r->is_featured ? '✓ Landing' : 'Tampilkan' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <form method="POST" action="{{ route('admin.reviews.approve', $r) }}" data-ajax data-ajax-success="reload">
                                @csrf
                                <button class="px-2.5 py-1 rounded-full text-[11px] font-bold transition-colors {{ $r->is_verified ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-400' }}">
                                    {{ $r->is_verified ? 'Tampil' : 'Sembunyi' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" class="inline" data-ajax data-confirm="Hapus ulasan ini?" data-ajax-remove="tr">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-400 hover:underline text-xs font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-[#b3a7c2]">Belum ada ulasan. Pelanggan dapat mengulas dari halaman detail produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($reviews->hasPages())
    <div class="mt-5">{{ $reviews->links() }}</div>
@endif
@endsection
