<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::active()->with([
            'images' => fn ($q) => $q->orderBy('urutan'),
            'category',
            'store',
            'reviews' => fn ($q) => $q->where('is_verified', true)->with('user')->latest(),
        ])->findOrFail($id);

        // Produk terkait: kategori sama, kecuali produk ini, stok > 0, ambil 4
        $related = Product::active()->with([
            'images' => fn ($q) => $q->orderBy('urutan'),
            'category',
        ])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stok', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $extraIds = $related->pluck('id')->push($product->id);
            $extra = Product::active()->with([
                'images' => fn ($q) => $q->orderBy('urutan'),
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

    public function storeReview(Request $request, $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $product = Product::active()->findOrFail($id);

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'order_id' => null, // tidak wajib punya order untuk mengulas
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
            'is_verified' => true,
            'is_featured' => false,
        ]);

        $review->load('user');

        if ($request->expectsJson()) {
            $verified = Review::where('product_id', $product->id)->where('is_verified', true);

            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Ulasan kamu sudah tersimpan.',
                'review' => [
                    'rating' => $review->rating,
                    'komentar' => $review->komentar,
                    'nama' => $review->user?->nama ?? $review->user?->username ?? 'Pelanggan',
                    'inisial' => strtoupper(mb_substr($review->user?->nama ?? $review->user?->username ?? 'P', 0, 1)),
                    'tanggal' => $review->created_at->format('d M Y'),
                    'total' => $verified->count(),
                    'average' => round((float) $verified->avg('rating'), 1),
                ],
            ]);
        }

        return back()->with('review_success', 'Ulasan berhasil dikirim dan sedang di tampilkan .');
    }
}
