<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['images' => fn ($q) => $q->orderBy('urutan'), 'category'])
            ->where('stok', '>', 0);

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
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

        return view('user.shop', compact('products', 'categories'));
    }
}
