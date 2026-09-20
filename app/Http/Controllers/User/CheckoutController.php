<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\CustomerAddress;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart)
    {
        $this->configureMidtrans();
    }

    // ── Halaman checkout ──────────────────────────────────────────────
    public function index()
    {
        $items    = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $ongkir   = 15000;
        $total    = $subtotal + $ongkir;
        $catatan  = $this->cart->catatan();

        // Ambil alamat tersimpan user
        $addresses = CustomerAddress::where('user_id', Auth::id())
            ->orderByDesc('is_utama')
            ->get();

        return view('user.checkout', compact(
            'items', 'subtotal', 'ongkir', 'total', 'catatan', 'addresses'
        ));
    }

    // ── Submit order & dapatkan Snap Token ───────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'no_hp'     => 'required|string|max:20',
            'alamat'    => 'required|string|max:300',
            'provinsi'  => 'required|string|max:100',
            'kota'      => 'required|string|max:100',
            'kode_pos'  => 'nullable|string|max:10',
            'shipping'  => 'required|in:delivery,pickup',
        ]);

        $items    = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $ongkir   = $request->shipping === 'delivery' ? 15000 : 0;
        $total    = $subtotal + $ongkir;

        if ($items->isEmpty()) {
            return response()->json(['error' => 'Keranjang kosong.'], 422);
        }

        DB::beginTransaction();
        try {
            // Simpan / update alamat ke customer_addresses
            $address = CustomerAddress::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'alamat'  => $request->alamat,
                    'kota'    => $request->kota,
                    'provinsi'=> $request->provinsi,
                ],
                [
                    'label'         => 'Alamat Pengiriman',
                    'nama_penerima' => $request->nama,
                    'no_hp'         => $request->no_hp,
                    'kecamatan'     => null,
                    'kode_pos'      => $request->kode_pos ?? '',
                    'is_utama'      => false,
                ]
            );

            // Buat order
            $kodeOrder = 'GB-' . strtoupper(Str::random(10));
            $order = Order::create([
                'kode_order'        => $kodeOrder,
                'user_id'           => Auth::id(),
                'address_id'        => $address->id,
                'subtotal'          => (int) $subtotal,
                'ongkir'            => (int) $ongkir,
                'diskon'            => 0,
                'total'             => (int) $total,
                'status'            => 'pending',
                'catatan'           => $this->cart->catatan(),
                'metode_pembayaran' => 'midtrans',
            ]);

            // Buat order items
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $item['id'],
                    'nama_produk' => $item['name'],
                    'qty'         => $item['qty'],
                    'harga'       => $item['price'],
                    'subtotal'    => $item['price'] * $item['qty'],
                    'gambar'      => $item['img'] ?? '',
                ]);
            }

            // Siapkan data Midtrans
            $user = Auth::user();

            $itemDetails = $items->map(fn ($i) => [
                'id'       => (string) $i['id'],
                'price'    => (int) $i['price'],
                'quantity' => (int) $i['qty'],
                'name'     => mb_substr($i['name'], 0, 50),
            ])->toArray();

            if ($ongkir > 0) {
                $itemDetails[] = [
                    'id'       => 'ONGKIR',
                    'price'    => $ongkir,
                    'quantity' => 1,
                    'name'     => 'Ongkos Kirim',
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id'      => $kodeOrder,
                    'gross_amount'  => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $request->nama,
                    'phone'      => $request->no_hp,
                    'email'      => $user->email ?? ($user->username . '@giftifybloom.com'),
                    'billing_address' => [
                        'first_name' => $request->nama,
                        'phone'      => $request->no_hp,
                        'address'    => $request->alamat,
                        'city'       => $request->kota,
                        'postal_code'=> $request->kode_pos ?? '',
                    ],
                ],
                'item_details' => $itemDetails,
            ];

            $snapToken = Snap::getSnapToken($params);

            // Simpan payment record dengan snap_token
            $kodePayment = 'PAY-' . strtoupper(Str::random(10));
            Payment::create([
                'kode_payment'   => $kodePayment,
                'order_id'       => $order->id,
                'user_id'        => Auth::id(),
                'jumlah'         => (int) $total,
                'metode'         => 'qris',   // default, akan diupdate webhook setelah user bayar
                'status'         => 'pending',
                'transaction_id' => null,
                'snap_token'     => $snapToken,
                'paid_at'        => null,
            ]);

            DB::commit();

            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $order->id,
                'kode_order' => $kodeOrder,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    // ── Webhook Notifikasi Midtrans ───────────────────────────────────
    public function notification(Request $request)
    {
        $this->configureMidtrans();

        try {
            $notif          = new Notification();
            $transactionId  = $notif->transaction_id;
            $orderId        = $notif->order_id;          // = kode_order
            $transStatus    = $notif->transaction_status;
            $fraudStatus    = $notif->fraud_status;
            $paymentType    = $notif->payment_type;

            Log::info('Midtrans notification', [
                'order_id' => $orderId,
                'status'   => $transStatus,
                'fraud'    => $fraudStatus,
            ]);

            $order = Order::where('kode_order', $orderId)->firstOrFail();

            $paymentStatus = match (true) {
                $transStatus === 'capture' && $fraudStatus === 'accept' => 'sukses',
                $transStatus === 'settlement'                           => 'sukses',
                in_array($transStatus, ['cancel', 'expire', 'deny'])   => 'gagal',
                $transStatus === 'pending'                              => 'pending',
                default                                                 => 'pending',
            };

            $orderStatus = match ($paymentStatus) {
                'sukses' => 'processing',
                'gagal'  => 'cancelled',
                default  => 'pending',
            };

            // Update order
            $order->update([
                'status'  => $orderStatus,
                'paid_at' => $paymentStatus === 'sukses' ? now() : null,
            ]);

            // Mapping payment_type Midtrans ke ENUM metode
            $metodeMap = [
                'qris'               => 'qris',
                'gopay'              => 'gopay',
                'shopeepay'          => 'shopeepay',
                'bank_transfer'      => 'transfer',
                'bca_va'             => 'transfer',
                'bni_va'             => 'transfer',
                'bri_va'             => 'transfer',
                'mandiri_bill'       => 'transfer',
                'ovo'                => 'ovo',
                'dana'               => 'dana',
                'cod'                => 'cod',
            ];
            $metode = $metodeMap[$paymentType] ?? 'qris';

            // Update payment
            $payment = Payment::where('order_id', $order->id)->first();
            if ($payment) {
                $payment->update([
                    'status'         => $paymentStatus,
                    'transaction_id' => $transactionId,
                    'metode'         => $metode,
                    'paid_at'        => $paymentStatus === 'sukses' ? now() : null,
                ]);
            }

            // Kosongkan cart setelah berhasil bayar
            if ($paymentStatus === 'sukses') {
                $this->cart->clear();
            }

            return response()->json(['status' => 'ok']);

        } catch (\Throwable $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ── Halaman setelah bayar ─────────────────────────────────────────
    public function finish(Request $request)
    {
        $kodeOrder = $request->query('order_id');
        $order     = Order::where('kode_order', $kodeOrder)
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
                'status'         => $order->status,
                'payment_status' => $order->payment?->status ?? 'pending',
                'updated'        => $updated,
            ]);
        }

        return redirect()->route('account');
    }

    // ── Private: query Midtrans API & update DB ───────────────────────
    private function syncStatusFromMidtrans(Order $order): bool
    {
        try {
            $status = \Midtrans\Transaction::status($order->kode_order);

            $transStatus = $status->transaction_status ?? 'pending';
            $fraudStatus = $status->fraud_status ?? 'accept';
            $paymentType = $status->payment_type ?? 'qris';
            $transId     = $status->transaction_id ?? null;

            $paymentStatus = match (true) {
                $transStatus === 'capture' && $fraudStatus === 'accept' => 'sukses',
                $transStatus === 'settlement'                           => 'sukses',
                in_array($transStatus, ['cancel', 'expire', 'deny'])   => 'gagal',
                $transStatus === 'pending'                              => 'pending',
                default                                                 => 'pending',
            };

            $orderStatus = match ($paymentStatus) {
                'sukses' => 'processing',
                'gagal'  => 'cancelled',
                default  => 'pending',
            };

            // Hanya update jika statusnya berubah
            if ($order->status !== $orderStatus) {
                $order->update([
                    'status'  => $orderStatus,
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
                        'status'         => $paymentStatus,
                        'transaction_id' => $transId,
                        'metode'         => $metodeMap[$paymentType] ?? 'qris',
                        'paid_at'        => $paymentStatus === 'sukses' ? now() : null,
                    ]);
                }

                if ($paymentStatus === 'sukses') {
                    $this->cart->clear();
                }

                Log::info("Order {$order->kode_order} synced: {$transStatus} → {$orderStatus}");
                return true;
            }

            return false;

        } catch (\Throwable $e) {
            Log::warning("Sync status {$order->kode_order} failed: " . $e->getMessage());
            return false;
        }
    }

    // ── Private helper ────────────────────────────────────────────────
    private function configureMidtrans(): void
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds        = config('midtrans.is_3ds');
    }
}
