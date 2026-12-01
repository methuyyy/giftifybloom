<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Halaman detail & pelacakan satu pesanan milik user. */
    public function show(string $kodeOrder): View
    {
        $order = Order::where('kode_order', $kodeOrder)
            ->where('user_id', Auth::id())
            ->with(['items.product', 'payment', 'address'])
            ->firstOrFail();

        return view('user.order-detail', compact('order'));
    }
}
