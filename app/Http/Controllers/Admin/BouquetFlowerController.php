<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ScopesToStore;
use App\Http\Controllers\Controller;
use App\Models\BouquetFlower;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BouquetFlowerController extends Controller
{
    use ScopesToStore;

    public function index(): View
    {
        $flowers = $this->scopeToStore(BouquetFlower::query())->ordered()->get();

        return view('admin.bouquet-flowers.manage', [
            'flowers' => $flowers,
            'totalFlowers' => $flowers->count(),
            'activeFlowers' => $flowers->where('is_aktif', true)->count(),
        ]);
    }

    public function create(): RedirectResponse
    {
        // Form ada di modal halaman index.
        return redirect()->route('admin.bouquet-flowers.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'is_aktif' => ['required', 'boolean'],
        ]);

        $flower = BouquetFlower::create([
            'key' => $this->uniqueKey($validated['label']),
            'label' => $validated['label'],
            'image' => $this->storeImage($request),
            'urutan' => $validated['urutan'] ?? 0,
            'is_aktif' => (bool) $validated['is_aktif'],
            'store_id' => $this->currentStoreId(),
        ]);

        return redirect()->route('admin.bouquet-flowers.index')
            ->with('success', 'Bunga "'.$flower->label.'" berhasil ditambahkan.');
    }

    public function edit(BouquetFlower $bouquetFlower): RedirectResponse
    {
        // Form ada di modal halaman index.
        return redirect()->route('admin.bouquet-flowers.index');
    }

    public function update(Request $request, BouquetFlower $bouquetFlower): RedirectResponse
    {
        $this->ensureOwnedByStore($bouquetFlower);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'is_aktif' => ['required', 'boolean'],
        ]);

        $data = [
            'label' => $validated['label'],
            'urutan' => $validated['urutan'] ?? 0,
            'is_aktif' => (bool) $validated['is_aktif'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($bouquetFlower->image);
            $data['image'] = $this->storeImage($request);
        }

        $bouquetFlower->update($data);

        return redirect()->route('admin.bouquet-flowers.index')
            ->with('success', 'Bunga "'.$bouquetFlower->label.'" berhasil diperbarui.');
    }

    public function destroy(BouquetFlower $bouquetFlower): RedirectResponse
    {
        $this->ensureOwnedByStore($bouquetFlower);

        $label = $bouquetFlower->label;
        $this->deleteUploadedImage($bouquetFlower->image);
        $bouquetFlower->delete();

        return redirect()->route('admin.bouquet-flowers.index')
            ->with('success', 'Bunga "'.$label.'" berhasil dihapus.');
    }

    /**
     * Simpan file gambar ke disk publik dan kembalikan path publik relatif.
     */
    private function storeImage(Request $request): string
    {
        return 'storage/'.$request->file('image')->store('bouquet-flowers', 'public');
    }

    /**
     * Hapus gambar hasil unggahan (bukan aset bawaan di public/images).
     */
    private function deleteUploadedImage(string $image): void
    {
        if (Str::startsWith($image, 'storage/')) {
            Storage::disk('public')->delete(Str::after($image, 'storage/'));
        }
    }

    /**
     * Buat key unik dari label — dipakai menyimpan pilihan bunga di buket.
     */
    private function uniqueKey(string $label): string
    {
        $base = Str::slug($label) ?: 'flower';
        $key = $base;
        $counter = 1;

        while ($this->scopeToStore(BouquetFlower::query())->where('key', $key)->exists()) {
            $key = $base.'-'.(++$counter);
        }

        return $key;
    }
}
