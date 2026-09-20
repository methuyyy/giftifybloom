<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * CartService
 *
 * Abstraksi cart:
 *  - Guest  → data disimpan di session (key: 'cart')
 *  - Auth   → data disimpan di DB (tabel carts + cart_items)
 *
 * Struktur session cart:
 *   session('cart') = [
 *     <product_id> => [
 *       'id'    => int,
 *       'name'  => string,
 *       'tag'   => string,
 *       'price' => int,
 *       'img'   => string,   // Storage URL
 *       'qty'   => int,
 *     ],
 *     ...
 *   ]
 */
class CartService
{
    // ----------------------------------------------------------------
    // PUBLIC API
    // ----------------------------------------------------------------

    /** Tambah / increment qty produk ke cart */
    public function add(int $productId, int $qty = 1): void
    {
        $product = Product::with(['images' => fn ($q) => $q->orderBy('urutan')])->findOrFail($productId);

        if (Auth::check()) {
            $this->dbAdd($product, $qty);
        } else {
            $this->sessionAdd($product, $qty);
        }
    }

    /** Update qty item di cart */
    public function update(int $productId, int $qty): void
    {
        if ($qty < 1) {
            $this->remove($productId);
            return;
        }

        if (Auth::check()) {
            $cart = Cart::forUser(Auth::id());
            CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->update(['qty' => $qty]);
        } else {
            $cart = Session::get('cart', []);
            if (isset($cart[$productId])) {
                $cart[$productId]['qty'] = $qty;
                Session::put('cart', $cart);
            }
        }
    }

    /** Hapus satu item dari cart */
    public function remove(int $productId): void
    {
        if (Auth::check()) {
            $cart = Cart::forUser(Auth::id());
            CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->delete();
        } else {
            $cart = Session::get('cart', []);
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
    }

    /** Kosongkan seluruh cart */
    public function clear(): void
    {
        if (Auth::check()) {
            $cart = Cart::forUser(Auth::id());
            CartItem::where('cart_id', $cart->id)->delete();
        } else {
            Session::forget('cart');
        }
    }

    /** Update catatan di cart (hanya auth) */
    public function updateCatatan(string $catatan): void
    {
        if (Auth::check()) {
            $cart = Cart::forUser(Auth::id());
            $cart->update(['catatan' => $catatan]);
        } else {
            Session::put('cart_catatan', $catatan);
        }
    }

    /**
     * Ambil isi cart sebagai Collection dari array item.
     *
     * Setiap item:
     *   ['id', 'name', 'tag', 'price', 'img', 'qty']
     */
    public function items(): \Illuminate\Support\Collection
    {
        if (Auth::check()) {
            return $this->dbItems();
        }

        return collect(Session::get('cart', []))->values();
    }

    /** Total qty semua item */
    public function totalQty(): int
    {
        return $this->items()->sum('qty');
    }

    /** Subtotal (tanpa ongkir) */
    public function subtotal(): float
    {
        return $this->items()->sum(fn ($i) => $i['price'] * $i['qty']);
    }

    /** Catatan aktif */
    public function catatan(): string
    {
        if (Auth::check()) {
            return Cart::forUser(Auth::id())->catatan ?? '';
        }
        return Session::get('cart_catatan', '');
    }

    /**
     * Merge session cart ke DB cart (dipanggil saat login).
     * Setelah merge, session cart dihapus.
     */
    public function mergeSessionToDb(int $userId): void
    {
        $sessionCart = Session::get('cart', []);
        if (empty($sessionCart)) {
            return;
        }

        $cart = Cart::forUser($userId);

        foreach ($sessionCart as $productId => $item) {
            $qty   = (int) ($item['qty'] ?? 1);
            $harga = (float) ($item['price'] ?? 0);

            $existing = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->increment('qty', $qty);
            } else {
                CartItem::create([
                    'cart_id'           => $cart->id,
                    'product_id'        => $productId,
                    'qty'               => $qty,
                    'harga_saat_tambah' => $harga,
                ]);
            }
        }

        Session::forget('cart');
        Session::forget('cart_catatan');
    }

    // ----------------------------------------------------------------
    // PRIVATE HELPERS
    // ----------------------------------------------------------------

    private function dbAdd(Product $product, int $qty): void
    {
        $cart  = Cart::forUser(Auth::id());
        $harga = (float) $product->harga;

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->increment('qty', $qty);
        } else {
            CartItem::create([
                'cart_id'           => $cart->id,
                'product_id'        => $product->id,
                'qty'               => $qty,
                'harga_saat_tambah' => $harga,
            ]);
        }
    }

    private function sessionAdd(Product $product, int $qty): void
    {
        $cart = Session::get('cart', []);
        $id   = $product->id;

        $thumb = $product->images->firstWhere('urutan', 0) ?? $product->images->first();
        $img   = $thumb ? \Illuminate\Support\Facades\Storage::url($thumb->url) : '';

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id'    => $id,
                'name'  => $product->nama,
                'tag'   => $product->category?->nama ?? '',
                'price' => (int) $product->harga,
                'img'   => $img,
                'qty'   => $qty,
            ];
        }

        Session::put('cart', $cart);
    }

    private function dbItems(): \Illuminate\Support\Collection
    {
        $cart = Cart::forUser(Auth::id());

        return CartItem::where('cart_id', $cart->id)
            ->with(['product' => fn ($q) => $q->with(['images' => fn ($q2) => $q2->orderBy('urutan'), 'category'])])
            ->get()
            ->map(function (CartItem $item) {
                $product = $item->product;
                $thumb   = $product?->images->firstWhere('urutan', 0)
                         ?? $product?->images->first();
                $img     = $thumb ? \Illuminate\Support\Facades\Storage::url($thumb->url) : '';

                return [
                    'id'         => $item->product_id,
                    'cart_item_id' => $item->id,
                    'name'       => $product?->nama ?? '(Produk Dihapus)',
                    'tag'        => $product?->category?->nama ?? '',
                    'price'      => (int) $item->harga_saat_tambah,
                    'img'        => $img,
                    'qty'        => $item->qty,
                ];
            });
    }
}
