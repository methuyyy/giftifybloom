<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BouquetFlower;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['images' => fn ($q) => $q->orderBy('urutan'), 'category', 'store'])
            ->where('stok', '>', 0);

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter toko
        if ($request->filled('store')) {
            $query->where('store_id', $request->store);
        }

        // Filter search
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%'.$request->search.'%');
        }

        // Sort
        match ($request->sort) {
            'price_asc' => $query->orderBy('harga', 'asc'),
            'price_desc' => $query->orderBy('harga', 'desc'),
            'oldest' => $query->oldest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_aktif', true)->orderBy('nama')->get();
        $stores = Store::active()->orderBy('nama')->get();

        // Katalog bunga digital yang dikelola admin — dipakai section "Digital Flowers" di shop
        $digitalFlowers = BouquetFlower::query()->active()->ordered()->get();

        return view('user.shop', compact('products', 'categories', 'stores', 'digitalFlowers'));
    }

    /**
     * Halaman daftar bunga digital (dari katalog admin) yang bisa dipakai merangkai buket.
     */
    public function digitalFlowers(): View
    {
        $flowers = BouquetFlower::query()->active()->ordered()->get();

        return view('user.digital-flowers', compact('flowers'));
    }
}
