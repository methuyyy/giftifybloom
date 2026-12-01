<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\OrderPaid;
use App\Mail\OrderPlaced;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\UserAddress;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart)
    {
        $this->configureMidtrans();
    }

    // ── Halaman checkout ──────────────────────────────────────────────
    public function index()
    {
        $items = $this->cart->checkoutItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $subtotal = $this->cart->checkoutSubtotal();
        $ongkir = 15000;
        $promotion = $this->activeVoucher();
        $diskon = $this->voucherDiscount((int) $subtotal, $promotion);
        $total = max(0, $subtotal - $diskon);
        $catatan = $this->cart->catatan();

        // Ambil alamat tersimpan user dari halaman Akun
        $addresses = UserAddress::where('id_user', Auth::id())
            ->orderByDesc('is_default')
            ->orderBy('created_at')
            ->get();

        return view('user.checkout', compact(
            'items', 'subtotal', 'ongkir', 'total', 'catatan', 'addresses', 'promotion', 'diskon'
        ));
    }

    // ── Voucher / kupon ───────────────────────────────────────────────
    public function applyVoucher(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_voucher' => ['required', 'string', 'max:50'],
        ]);

        $promotion = Promotion::active()
            ->where('kode_voucher', $validated['kode_voucher'])
            ->first();

        if ($promotion === null) {
            return back()->with('error', 'Kode voucher tidak valid atau sudah kedaluwarsa.');
        }

        session(['checkout_voucher' => $promotion->kode_voucher]);

        return back()->with('success', 'Voucher "'.$promotion->kode_voucher.'" berhasil dipakai.');
    }

    public function removeVoucher(): RedirectResponse
    {
        session()->forget('checkout_voucher');

        return back()->with('success', 'Voucher dihapus.');
    }

    /** Voucher aktif dari session, divalidasi ulang agar tidak basi. */
    private function activeVoucher(): ?Promotion
    {
        $kode = session('checkout_voucher');

        if (! $kode) {
            return null;
        }

        return Promotion::active()->where('kode_voucher', $kode)->first();
    }

    /** Nominal diskon (persen dari subtotal). */
    private function voucherDiscount(int $subtotal, ?Promotion $promotion): int
    {
        if ($promotion === null) {
            return 0;
        }

        return (int) floor($subtotal * $promotion->diskon / 100);
    }

    // ── Submit order & dapatkan Snap Token ───────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:300',
            'provinsi' => 'required|string|max:100',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'shipping' => 'required|in:delivery,pickup,kurir',
            'ongkir' => 'nullable|integer|min:0',
            'kurir_service' => 'nullable|string|max:100',
            'payment_method' => 'nullable|string|in:qris,transfer,gopay,ovo,dana,shopeepay,cod',
        ]);

        $items = $this->cart->checkoutItems();
        $subtotal = $this->cart->checkoutSubtotal();
        $promotion = $this->activeVoucher();
        $diskon = $this->voucherDiscount((int) $subtotal, $promotion);
        $ongkir = match ($request->shipping) {
            'delivery' => 15000,
            'kurir' => max(0, (int) $request->input('ongkir', 0)),
            default => 0,
        };
        $orderTotal = max(0, (int) $subtotal + $ongkir - $diskon);
        $paymentBase = $request->shipping === 'kurir' ? (int) $subtotal + $ongkir : (int) $subtotal;
        $paymentTotal = max(0, $paymentBase - $diskon);
        $paymentMethod = $request->payment_method ?? 'qris';

        if ($items->isEmpty()) {
            return response()->json(['error' => 'Keranjang kosong.'], 422);
        }

        DB::beginTransaction();
        try {
            // Simpan / update alamat ke customer_addresses
            $address = CustomerAddress::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'alamat' => $request->alamat,
                    'kota' => $request->kota,
                    'provinsi' => $request->provinsi,
                ],
                [
                    'label' => 'Alamat Pengiriman',
                    'nama_penerima' => $request->nama,
                    'no_hp' => $request->no_hp,
                    'kecamatan' => null,
                    'kode_pos' => $request->kode_pos ?? '',
                    'is_utama' => false,
                ]
            );

            // Buat order
            $kodeOrder = 'GB-'.strtoupper(Str::random(10));
            $order = Order::create([
                'kode_order' => $kodeOrder,
                'user_id' => Auth::id(),
                'address_id' => $address->id,
                'subtotal' => (int) $subtotal,
                'ongkir' => (int) $ongkir,
                'diskon' => (int) $diskon,
                'total' => (int) $orderTotal,
                'status' => 'pending',
                'status_pembayaran' => 'pending',
                'catatan' => $request->input('catatan') ?: $this->cart->catatan(),
                'metode_pembayaran' => $paymentMethod,
            ]);

            // Buat order items
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'nama_produk' => $item['name'],
                    'qty' => $item['qty'],
                    'harga' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                    'gambar' => $item['img'] ?? '',
                ]);
            }

            // Siapkan data Midtrans
            $user = Auth::user();

            $itemDetails = $items->map(fn ($i) => [
                'id' => (string) ($i['id'] ?? 'digital-bouquet'),
                'price' => (int) $i['price'],
                'quantity' => (int) $i['qty'],
                'name' => mb_substr($i['name'], 0, 50),
            ])->toArray();

            $params = [
                'transaction_details' => [
                    'order_id' => $kodeOrder,
                    'gross_amount' => (int) $paymentTotal,
                ],
                'customer_details' => [
                    'first_name' => $request->nama,
                    'phone' => $request->no_hp,
                    'email' => $user->email ?? ($user->username.'@giftifybloom.com'),
                    'billing_address' => [
                        'first_name' => $request->nama,
                        'phone' => $request->no_hp,
                        'address' => $request->alamat,
                        'city' => $request->kota,
                        'postal_code' => $request->kode_pos ?? '',
                    ],
                ],
                'item_details' => $itemDetails,
            ];

            $snapToken = null;
            if ($paymentMethod !== 'cod' && $paymentTotal > 0 && ! empty(config('midtrans.server_key'))) {
                try {
                    $snapToken = Snap::getSnapToken($params);
                } catch (\Throwable $snapErr) {
                    Log::warning('Midtrans SnapToken failed: '.$snapErr->getMessage());
                }
            }

            // Simpan payment record
            $kodePayment = 'PAY-'.strtoupper(Str::random(10));
            Payment::create([
                'kode_payment' => $kodePayment,
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'jumlah' => (int) $paymentTotal,
                'metode' => $paymentMethod,
                'status' => 'pending',
                'transaction_id' => null,
                'snap_token' => $snapToken,
                'paid_at' => null,
            ]);

            $this->cart->clear();
            session()->forget('checkout_voucher');
            DB::commit();

            // Kirim email konfirmasi order ke user (jika punya email)
            try {
                $order->load(['items', 'user', 'payment']);
                if ($order->user?->email) {
                    Mail::to($order->user->email)->send(new OrderPlaced($order));
                }
            } catch (\Throwable $mailErr) {
                Log::warning('OrderPlaced email gagal: '.$mailErr->getMessage());
            }

            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $order->id,
                'kode_order' => $kodeOrder,
                'redirect_url' => route('payment.finish').'?order_id='.urlencode($kodeOrder),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Checkout error: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return response()->json(['error' => 'Terjadi kesalahan: '.$e->getMessage()], 500);
        }
    }

    // ── Webhook Notifikasi Midtrans ───────────────────────────────────
    public function notification(Request $request)
    {
        $this->configureMidtrans();

        try {
            $notif = new Notification;
            $transactionId = $notif->transaction_id;
            $orderId = $notif->order_id;          // = kode_order
            $transStatus = $notif->transaction_status;
            $fraudStatus = $notif->fraud_status;
            $paymentType = $notif->payment_type;

            Log::info('Midtrans notification', [
                'order_id' => $orderId,
                'status' => $transStatus,
                'fraud' => $fraudStatus,
            ]);

            $order = Order::where('kode_order', $orderId)->firstOrFail();

            $paymentStatus = match (true) {
                $transStatus === 'capture' && $fraudStatus === 'accept' => 'sukses',
                $transStatus === 'settlement' => 'sukses',
                in_array($transStatus, ['cancel', 'expire', 'deny']) => 'gagal',
                $transStatus === 'pending' => 'pending',
                default => 'pending',
            };

            $orderStatus = match ($paymentStatus) {
                'sukses' => 'processing',
                'gagal' => 'cancelled',
                default => 'pending',
            };

            $wasPaid = $order->status_pembayaran === 'paid';

            // Update order
            $order->update([
                'status' => $orderStatus,
                'status_pembayaran' => match ($paymentStatus) {
                    'sukses' => 'paid',
                    'gagal' => 'gagal',
                    default => 'pending',
                },
                'paid_at' => $paymentStatus === 'sukses' ? now() : null,
            ]);

            // Mapping payment_type Midtrans ke ENUM metode
            $metodeMap = [
                'qris' => 'qris',
                'gopay' => 'gopay',
                'shopeepay' => 'shopeepay',
                'bank_transfer' => 'transfer',
                'bca_va' => 'transfer',
                'bni_va' => 'transfer',
                'bri_va' => 'transfer',
                'mandiri_bill' => 'transfer',
                'ovo' => 'ovo',
                'dana' => 'dana',
                'cod' => 'cod',
            ];
            $metode = $metodeMap[$paymentType] ?? 'qris';

            // Update payment
            $payment = Payment::where('order_id', $order->id)->first();
            if ($payment) {
                $payment->update([
                    'status' => $paymentStatus,
                    'transaction_id' => $transactionId,
                    'metode' => $metode,
                    'paid_at' => $paymentStatus === 'sukses' ? now() : null,
                ]);
            }

            // Kosongkan cart dan kurangi stok setelah berhasil bayar
            if ($paymentStatus === 'sukses') {
                $this->cart->clear();

                if (! $wasPaid) {
                    $order->reduceProductStock();
                }

                // Kirim email konfirmasi pembayaran
                try {
                    $order->load(['items', 'user', 'payment', 'address']);
                    if ($order->user?->email) {
                        Mail::to($order->user->email)->send(new OrderPaid($order));
                    }
                } catch (\Throwable $mailErr) {
                    Log::warning('OrderPaid email gagal: '.$mailErr->getMessage());
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (\Throwable $e) {
            Log::error('Midtrans notification error: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ── Halaman setelah bayar ─────────────────────────────────────────
    public function finish(Request $request)
    {
        $kodeOrder = $request->query('order_id');
        $order = Order::where('kode_order', $kodeOrder)
            ->where('user_id', Auth::id())
            ->with(['items', 'payment'])
            ->firstOrFail();

        // Sync status dari Midtrans API (untuk development lokal yang tidak bisa terima webhook)
        if ($order->status === 'pending') {
            $this->syncStatusFromMidtrans($order);
            $order->refresh()->load('payment');
        }

        return view('user.payment-finish', compact('order'));
    }

    // ── Sync status order dari Midtrans API ──────────────────────────
    // Dipanggil manual (finish page, account page) karena webhook tidak
    // bisa reach localhost di development.
    public function syncStatus(Request $request)
    {
        $kodeOrder = $request->input('kode_order');
        $order = Order::where('kode_order', $kodeOrder)
            ->where('user_id', Auth::id())
            ->with('payment')
            ->firstOrFail();

        $updated = $this->syncStatusFromMidtrans($order);

        if ($request->expectsJson()) {
            $order->refresh()->load('payment');

            return response()->json([
                'status' => $order->status,
                'payment_status' => $order->payment?->status ?? 'pending',
                'updated' => $updated,
            ]);
        }

        return redirect()->route('account');
    }

    // ── Private: query Midtrans API & update DB ───────────────────────
    private function syncStatusFromMidtrans(Order $order): bool
    {
        try {
            $status = Transaction::status($order->kode_order);

            $transStatus = $status->transaction_status ?? 'pending';
            $fraudStatus = $status->fraud_status ?? 'accept';
            $paymentType = $status->payment_type ?? 'qris';
            $transId = $status->transaction_id ?? null;

            $paymentStatus = match (true) {
                $transStatus === 'capture' && $fraudStatus === 'accept' => 'sukses',
                $transStatus === 'settlement' => 'sukses',
                in_array($transStatus, ['cancel', 'expire', 'deny']) => 'gagal',
                $transStatus === 'pending' => 'pending',
                default => 'pending',
            };

            $orderStatus = match ($paymentStatus) {
                'sukses' => 'processing',
                'gagal' => 'cancelled',
                default => 'pending',
            };

            // Hanya update jika statusnya berubah
            if ($order->status !== $orderStatus) {
                $wasPaid = $order->status_pembayaran === 'paid';
                $order->update([
                    'status' => $orderStatus,
                    'status_pembayaran' => match ($paymentStatus) {
                        'sukses' => 'paid',
                        'gagal' => 'gagal',
                        default => 'pending',
                    },
                    'paid_at' => $paymentStatus === 'sukses' ? now() : null,
                ]);

                $metodeMap = [
                    'qris' => 'qris', 'gopay' => 'gopay', 'shopeepay' => 'shopeepay',
                    'bank_transfer' => 'transfer', 'bca_va' => 'transfer',
                    'bni_va' => 'transfer', 'bri_va' => 'transfer',
                    'mandiri_bill' => 'transfer', 'ovo' => 'ovo',
                    'dana' => 'dana', 'cod' => 'cod',
                ];

                $payment = $order->payment;
                if ($payment) {
                    $payment->update([
                        'status' => $paymentStatus,
                        'transaction_id' => $transId,
                        'metode' => $metodeMap[$paymentType] ?? 'qris',
                        'paid_at' => $paymentStatus === 'sukses' ? now() : null,
                    ]);
                }

                if ($paymentStatus === 'sukses') {
                    $this->cart->clear();

                    if (! $wasPaid) {
                        $order->reduceProductStock();
                    }
                }

                Log::info("Order {$order->kode_order} synced: {$transStatus} → {$orderStatus}");

                return true;
            }

            return false;

        } catch (\Throwable $e) {
            Log::warning("Sync status {$order->kode_order} failed: ".$e->getMessage());

            return false;
        }
    }

    // ── Private helper ────────────────────────────────────────────────
    private function configureMidtrans(): void
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }
}
