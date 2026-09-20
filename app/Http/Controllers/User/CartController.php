<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    // ── Tampilkan halaman cart ────────────────────────────────────────
    public function index()
    {
        $items    = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $catatan  = $this->cart->catatan();
        $ongkir   = 15000;
        $grand    = $subtotal + $ongkir;

        return view('user.cart', compact('items', 'subtotal', 'catatan', 'ongkir', 'grand'));
    }

    // ── Tambah produk ke cart ─────────────────────────────────────────
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty'        => 'required|integer|min:1|max:99',
        ]);

        $this->cart->add((int) $request->product_id, (int) $request->qty);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'cart_count' => $this->cart->totalQty(),
            ]);
        }

        return redirect()->route('cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    // ── Beli langsung ─────────────────────────────────────────────────
    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty'        => 'required|integer|min:1|max:99',
        ]);

        $this->cart->add((int) $request->product_id, (int) $request->qty);

        return redirect()->route('checkout');
    }

    // ── Update qty satu item ──────────────────────────────────────────
    public function update(Request $request, int $id)
    {
        $request->validate(['qty' => 'required|integer|min:1|max:99']);

        $this->cart->update($id, (int) $request->qty);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'cart_count' => $this->cart->totalQty(),
                'subtotal'   => $this->cart->subtotal(),
            ]);
        }

        return redirect()->route('cart');
    }

    // ── Hapus satu item ───────────────────────────────────────────────
    public function remove(Request $request, int $id)
    {
        $this->cart->remove($id);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'cart_count' => $this->cart->totalQty(),
                'subtotal'   => $this->cart->subtotal(),
            ]);
        }

        return redirect()->route('cart');
    }

    // ── Kosongkan cart ────────────────────────────────────────────────
    public function clear()
    {
        $this->cart->clear();

        return redirect()->route('cart');
    }

    // ── Simpan catatan ────────────────────────────────────────────────
    public function saveCatatan(Request $request)
    {
        $request->validate(['catatan' => 'nullable|string|max:500']);

        $this->cart->updateCatatan($request->input('catatan', ''));

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('cart');
    }
}
