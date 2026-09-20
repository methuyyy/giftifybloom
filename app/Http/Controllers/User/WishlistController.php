<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Toggle wishlist — tambah jika belum ada, hapus jika sudah ada.
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $productId = (int) $request->product_id;
        $userId    = Auth::id();

        $existing = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $inWishlist = false;
        } else {
            Wishlist::create([
                'user_id'    => $userId,
                'product_id' => $productId,
            ]);
            $inWishlist = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'in_wishlist' => $inWishlist,
                'count'       => Wishlist::where('user_id', $userId)->count(),
            ]);
        }

        return back()->with('success', $inWishlist ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.');
    }

    /**
     * Hapus satu item dari wishlist.
     */
    public function destroy(int $productId)
    {
        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Dihapus dari wishlist.');
    }
}
