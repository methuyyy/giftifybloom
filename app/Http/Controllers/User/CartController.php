<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id'    => 'required|integer',
            'product_name'  => 'required|string|max:255',
            'product_img'   => 'required|string|max:255',
            'product_tag'   => 'nullable|string|max:100',
            'product_price' => 'required|integer|min:0',
            'qty'           => 'required|integer|min:1|max:99',
        ]);

        $cart = session()->get('cart', []);
        $id   = (int) $request->product_id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += (int) $request->qty;
        } else {
            $cart[$id] = [
                'id'    => $id,
                'name'  => $request->product_name,
                'tag'   => $request->product_tag ?? '',
                'price' => (int) $request->product_price,
                'img'   => $request->product_img,
                'qty'   => (int) $request->qty,
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'cart_count' => array_sum(array_column($cart, 'qty')),
            ]);
        }

        return redirect()->route('cart');
    }

    public function buyNow(Request $request)
    {
        $this->add($request);
        return redirect()->route('checkout');
    }

    public function remove(Request $request, int $id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->route('cart');
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['qty' => 'required|integer|min:1|max:99']);
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = (int) $request->qty;
            session()->put('cart', $cart);
        }
        return redirect()->route('cart');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart');
    }
}
