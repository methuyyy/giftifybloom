<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with([
            'images'   => fn ($q) => $q->orderBy('urutan'),
            'category',
        ])->findOrFail($id);

        // Produk terkait: kategori sama, kecuali produk ini, stok > 0, ambil 4
        $related = Product::with([
            'images' => fn ($q) => $q->orderBy('urutan'),
            'category',
        ])
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->where('stok', '>', 0)
        ->latest()
        ->take(4)
        ->get();

        // Jika kurang dari 4, tambah dari produk lain
        if ($related->count() < 4) {
            $extraIds   = $related->pluck('id')->push($product->id);
            $extra      = Product::with([
                'images'   => fn ($q) => $q->orderBy('urutan'),
                'category',
            ])
            ->whereNotIn('id', $extraIds)
            ->where('stok', '>', 0)
            ->latest()
            ->take(4 - $related->count())
            ->get();

            $related = $related->merge($extra);
        }

        return view('user.product-detail', compact('product', 'related'));
    }
}
