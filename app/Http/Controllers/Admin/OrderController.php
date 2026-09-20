<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'payment'])
            ->latest();

        // Filter status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        // Filter search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_order', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%'));
            });
        }

        // Filter tanggal
        if ($request->filled('date')) {
            match ($request->date) {
                'today'   => $query->whereDate('created_at', today()),
                '7days'   => $query->where('created_at', '>=', now()->subDays(7)),
                '30days'  => $query->where('created_at', '>=', now()->subDays(30)),
                default   => null,
            };
        }

        $orders = $query->paginate(15)->withQueryString();

        // Hitung jumlah per status
        $counts = [
            'semua'      => Order::count(),
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipping'   => Order::where('status', 'shipping')->count(),
            'completed'  => Order::where('status', 'completed')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payment', 'address']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipping,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Status pesanan ' . $order->kode_order . ' diperbarui ke "' . $request->status . '".');
    }
}
