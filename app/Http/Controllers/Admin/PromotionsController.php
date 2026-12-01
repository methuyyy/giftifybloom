<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ScopesToStore;
use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PromotionsController extends Controller
{
    use ScopesToStore;

    public function index(): View
    {
        $promotions = $this->scopeToStore(Promotion::query())->latest()->get();

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'diskon' => ['required', 'integer', 'min:0', 'max:100'],
            'kode_voucher' => ['nullable', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['nama']);
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['store_id'] = $this->currentStoreId();

        Promotion::create($data);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promo/Event berhasil dibuat.');
    }

    public function edit(Promotion $promotion): View
    {
        $this->ensureOwnedByStore($promotion);

        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $this->ensureOwnedByStore($promotion);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'diskon' => ['required', 'integer', 'min:0', 'max:100'],
            'kode_voucher' => ['nullable', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['boolean'],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');
        $promotion->update($data);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promo/Event berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $this->ensureOwnedByStore($promotion);

        $promotion->delete();

        return back()->with('success', 'Promo/Event dihapus.');
    }

    private function uniqueSlug(string $nama): string
    {
        $slug = Str::slug($nama);
        $base = $slug ?: 'promo';
        $candidate = $base;
        $i = 1;

        while ($this->scopeToStore(Promotion::query())->where('slug', $candidate)->exists()) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }
}
