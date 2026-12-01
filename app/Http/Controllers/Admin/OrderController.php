<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ScopesToStore;
use App\Http\Controllers\Controller;
use App\Mail\OrderPaid;
use App\Mail\OrderShipped;
use App\Models\Order;
use App\Models\Payment;
use App\Notifications\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    use ScopesToStore;

    public function index(Request $request)
    {
        $storeId = $this->currentStoreId();

        $query = Order::forStore($storeId)
            ->with(['user', 'items', 'payment'])
            ->latest();

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_order', 'like', '%'.$request->search.'%')
                    ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', '%'.$request->search.'%')
                        ->orWhere('email', 'like', '%'.$request->search.'%'));
            });
        }

        if ($request->filled('date')) {
            match ($request->date) {
                'today' => $query->whereDate('created_at', today()),
                '7days' => $query->where('created_at', '>=', now()->subDays(7)),
                '30days' => $query->where('created_at', '>=', now()->subDays(30)),
                default => null,
            };
        }

        $orders = $query->paginate(15)->withQueryString();

        $counts = [
            'semua' => Order::forStore($storeId)->count(),
            'pending' => Order::forStore($storeId)->where('status', 'pending')->count(),
            'processing' => Order::forStore($storeId)->where('status', 'processing')->count(),
            'shipping' => Order::forStore($storeId)->where('status', 'shipping')->count(),
            'completed' => Order::forStore($storeId)->where('status', 'completed')->count(),
            'cancelled' => Order::forStore($storeId)->where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function show(Order $order)
    {
        $this->ensureOrderOwnedByStore($order);

        $order->load(['user', 'items.product', 'payment', 'address']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->ensureOrderOwnedByStore($order);

        $request->validate([
            'status' => 'required|in:pending,processing,shipping,completed,cancelled',
            'kurir' => 'nullable|string|max:50',
            'resi' => 'nullable|string|max:100',
        ]);

        $previousStatus = $order->status;

        $data = ['status' => $request->status];
        if ($request->filled('kurir')) {
            $data['kurir'] = $request->kurir;
        }
        if ($request->filled('resi')) {
            $data['resi'] = $request->resi;
        }

        $order->update($data);

        // Notifikasi in-app ke pelanggan saat status berubah
        if ($previousStatus !== $request->status) {
            $this->notifyCustomer($order, $request->status);
        }

        // Kirim email notifikasi pengiriman saat status berubah ke 'shipping'
        if ($previousStatus !== 'shipping' && $request->status === 'shipping') {
            try {
                $order->load(['user', 'items', 'payment', 'address']);
                if ($order->user?->email) {
                    Mail::to($order->user->email)->send(new OrderShipped($order));
                }
            } catch (\Throwable $e) {
                Log::warning('OrderShipped email gagal: '.$e->getMessage());
            }
        }

        return redirect()->back()
            ->with('success', 'Status pesanan '.$order->kode_order.' diperbarui ke "'.$request->status.'".');
    }

    /**
     * Konfirmasi pembayaran manual (bukti transfer user).
     * Admin klik tombol "Konfirmasi" di halaman payments/orders.
     */
    public function confirmPayment(Request $request, Payment $payment)
    {
        $this->ensurePaymentOwnedByStore($payment);

        $wasPaid = $payment->status === 'sukses';

        $payment->update([
            'status' => 'sukses',
            'paid_at' => now(),
        ]);

        $payment->order?->update([
            'status' => 'processing',
            'status_pembayaran' => 'paid',
            'paid_at' => now(),
        ]);

        if (! $wasPaid) {
            $payment->order?->reduceProductStock();

            if ($payment->order) {
                $this->notifyCustomer($payment->order, 'processing');
            }
        }

        // Kirim email konfirmasi pembayaran
        try {
            $order = $payment->order?->load(['user', 'items', 'payment', 'address']);
            if ($order?->user?->email) {
                Mail::to($order->user->email)->send(new OrderPaid($order));
            }
        } catch (\Throwable $e) {
            Log::warning('OrderPaid email gagal: '.$e->getMessage());
        }

        return redirect()->back()
            ->with('success', 'Pembayaran '.$payment->kode_payment.' dikonfirmasi. Email dikirim ke pelanggan.');
    }

    /**
     * Tolak pembayaran (bukti tidak valid).
     */
    public function rejectPayment(Payment $payment)
    {
        $this->ensurePaymentOwnedByStore($payment);

        $payment->update(['status' => 'gagal']);

        if ($order = $payment->order) {
            $this->notifyCustomer(
                $order,
                $order->status,
                'Pembayaran pesanan '.$order->kode_order.' ditolak. Silakan unggah ulang bukti pembayaran.'
            );
        }

        return redirect()->back()
            ->with('success', 'Pembayaran '.$payment->kode_payment.' ditolak.');
    }

    /** Kirim notifikasi in-app (database) ke pemilik pesanan. */
    private function notifyCustomer(Order $order, string $status, ?string $message = null): void
    {
        try {
            $order->user?->notify(new OrderStatusChanged($order, $status, $message));
        } catch (\Throwable $e) {
            Log::warning('Notifikasi in-app gagal dikirim: '.$e->getMessage());
        }
    }
}
