<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 8 produk terbaru dengan stok > 0, beserta gambar thumbnail
        $products = Product::with(['images' => function ($q) {
                        $q->orderBy('urutan');
                    }, 'category'])
                    ->where('stok', '>', 0)
                    ->latest()
                    ->take(8)
                    ->get();

        return view('user.welcome', compact('products'));
    }
}
