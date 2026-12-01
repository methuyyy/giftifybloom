<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Halaman publik sebuah toko: profil toko + produk yang dijualnya.
     */
    public function show(string $username): View
    {
        $store = Store::active()->where('username', $username)->firstOrFail();

        $products = $store->products()
            ->active()
            ->with(['images' => fn ($q) => $q->orderBy('urutan'), 'category'])
            ->where('stok', '>', 0)
            ->latest()
            ->paginate(12);

        $totalProducts = $store->products()->active()->where('stok', '>', 0)->count();

        return view('user.store', compact('store', 'products', 'totalProducts'));
    }
}
