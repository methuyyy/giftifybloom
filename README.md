<p align="center"><img src="public/images/logo.png" width="180" alt="Giftify Bloom"></p>

# 🌸 Giftify Bloom

Toko bunga online yang menggabungkan **penjualan bunga fisik** dengan **buket digital** yang dapat dirangkai sendiri oleh pelanggan, lalu dibagikan lewat link unik. Aplikasi ini dibangun dengan **Laravel 13** dan mendukung **multi-toko** (marketplace) dengan tiga peran: **Pelanggan**, **Admin Toko**, dan **Super Admin**.

---

## Daftar Isi

1. [Tech Stack](#1-tech-stack)
2. [Peran Pengguna](#2-peran-pengguna)
3. [Struktur Proyek](#3-struktur-proyek)
4. [Alur Aplikasi](#4-alur-aplikasi)
5. [Fitur & Potongan Kode](#5-fitur--potongan-kode)
6. [Instalasi & Menjalankan](#6-instalasi--menjalankan)
7. [Kredensial Default](#7-kredensial-default)
8. [Pengujian](#8-pengujian)

---

## 1. Tech Stack

| Komponen | Versi / Keterangan |
|---|---|
| PHP | `^8.3` (berjalan di 8.4) |
| Laravel Framework | `^13.17` |
| Database | MySQL (default) |
| Frontend | Vite 8 + Tailwind CSS 4 |
| Pembayaran | `midtrans/midtrans-php` `^2.6` (Snap) |
| Ongkir | RajaOngkir API + dataset kode pos lokal |
| Testing | PHPUnit `^12.5` |
| Formatter | Laravel Pint |

---

## 2. Peran Pengguna

| Peran (`role`) | Sisi | Kemampuan |
|---|---|---|
| `customer` / `user` | Sisi Pengguna | Belanja bunga fisik, merangkai & membagikan buket digital, wishlist, checkout |
| `admin` | Panel Admin (`/admin`) | Mengelola produk, kategori, bunga buket, pesanan, konten, pengaturan **toko sendiri** |
| `super_admin` | Panel Super Admin (`/super-admin`) | Semua akses admin + kelola admin & toko + kelola seluruh user (tanpa batasan toko) |

---

## 3. Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── User/            # Sisi pelanggan (Home, Shop, Cart, Checkout, DigitalBouquet, ...)
│   ├── Admin/           # Panel admin toko (Product, Category, Order, Settings, ...)
│   │   └── Concerns/    # ScopesToStore (isolasi data per toko)
│   └── SuperAdmin/      # Kelola admin & user
├── Http/Middleware/     # AdminMiddleware, SuperAdminMiddleware, BlockAdminMiddleware, SetLocale
├── Services/            # CartService, RajaOngkirService, PostalCodeService
├── Models/              # Order, DigitalBouquet, BouquetFlower, Promotion, Setting, ...
├── Mail/                # OrderPlaced, OrderPaid, OrderShipped
└── Notifications/       # OrderStatusChanged (in-app)

routes/
├── web.php              # Entry point → require user.php, admin.php, super_admin.php
├── user.php             # Rute sisi pelanggan
├── admin.php            # Rute panel admin
└── super_admin.php      # Rute panel super admin
```

---

## 4. Alur Aplikasi

```
SISI PELANGGAN
Landing Page (/)
  ├── Lihat kategori & produk terlaris (best seller)
  ├── Digital Flowers  →  Buat Buket Digital (5 langkah)
  └── Shop (/shop)  →  Detail Produk  →  Keranjang  →  Checkout  →  Pembayaran
                                       └── Pesanan Saya → Lacak status → Selesai

BUKET DIGITAL (5 langkah + preview)
Flowers → Greenery → Card → Message → Theme → Preview → Link berbagi
   (data tiap langkah disimpan di sessionStorage, lalu dikirim ke server saat preview)

SISI ADMIN (/admin)
Dashboard → Produk / Kategori / Bunga Buket / Pelanggan
          → Pesanan (ubah status, konfirmasi pembayaran)
          → Ulasan / Promo / Pesan / Pengaturan

SISI SUPER ADMIN (/super-admin)
Dashboard → Kelola Admin (+ Toko) / Kelola User
          → Operasional toko lengkap
```

---

## 5. Fitur & Potongan Kode

### 5.1 Registrasi & Login Pelanggan

Registrasi membuat `username` unik dari email, lalu mengirim email verifikasi.

`app/Http/Controllers/User/RegisterController.php`
```php
public function register(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'first_name' => ['required', 'string', 'max:50'],
        'last_name'  => ['required', 'string', 'max:50'],
        'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password'   => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $baseUsername = preg_replace('/[^a-zA-Z0-9]/', '', strtolower(explode('@', $validated['email'])[0]));
    $username = $baseUsername;
    $counter = 1;
    while (User::where('username', $username)->exists()) {
        $username = $baseUsername.$counter++;
    }

    $user = User::create([
        'username' => $username,
        'password' => $validated['password'],
        'role'     => 'customer',
        'nama'     => trim($validated['first_name'].' '.$validated['last_name']),
        'email'    => $validated['email'],
    ]);

    Auth::login($user);
    $request->session()->regenerate();
    $user->sendEmailVerificationNotification();

    return redirect('/')->with('success', 'Registration successful! Welcome to Giftify Bloom.');
}
```

Login akan mengarahkan admin/super admin ke dashboard-nya masing-masing, serta menggabungkan keranjang session ke DB.

`app/Http/Controllers/User/LoginController.php`
```php
if (Auth::attempt($credentials, $request->boolean('remember'))) {
    $request->session()->regenerate();
    $this->cartService->mergeSessionToDb(Auth::id());

    if (Auth::user()->role === 'super_admin') {
        return redirect()->route('super_admin.dashboard');
    }
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->intended('/');
}
```

### 5.2 Verifikasi Email

`app/Http/Controllers/User/EmailVerificationController.php`
```php
public function verify(Request $request, string $id, string $hash): RedirectResponse
{
    $user = User::findOrFail($id);

    // Pastikan hash cocok dengan email user (proteksi dari link palsu).
    if (! hash_equals($hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Link verifikasi tidak valid.');
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect()->route('account')->with('success', 'Email Anda berhasil diverifikasi.');
}
```

### 5.3 Lupa & Reset Password

`app/Http/Controllers/User/PasswordResetController.php`
```php
public function reset(Request $request): RedirectResponse
{
    $request->validate([
        'token'    => ['required'],
        'email'    => ['required', 'string', 'email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, string $password): void {
            $user->forceFill([
                'password'       => $password,
                'remember_token' => Str::random(60),
            ])->save();
            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('success', $this->statusMessage($status))
        : back()->withErrors(['email' => $this->statusMessage($status)])->onlyInput('email');
}
```

### 5.4 Pengalih Bahasa (Indonesia / English)

Locale disimpan di session dan diterapkan ke setiap request lewat middleware.

`routes/user.php`
```php
Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['id', 'en'])) {
        $locale = 'id';
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);

    return redirect()->back()
        ->withHeaders(['Cache-Control' => 'no-store, no-cache, must-revalidate']);
})->name('lang.switch');
```

`app/Http/Middleware/SetLocale.php`
```php
public function handle(Request $request, Closure $next): Response
{
    $locale = session('locale', config('app.locale', 'id'));

    if (! in_array($locale, ['id', 'en'])) {
        $locale = 'id';
    }

    App::setLocale($locale);

    return $next($request);
}
```

### 5.5 Landing Page (Produk Terlaris, Kategori, Ulasan Pilihan)

`app/Http/Controllers/User/HomeController.php`
```php
// 4 produk terlaris (paling banyak dibeli, stok tersedia)
$products = Product::active()->with(['images', 'category'])
    ->withSum(['orderItems as total_terjual' => function ($q) {
        $q->whereHas('order', fn ($order) => $order->whereNotIn('status', ['pending', 'cancelled']));
    }], 'qty')
    ->where('stok', '>', 0)
    ->orderByDesc('total_terjual')
    ->take(4)
    ->get();

// Konten landing yang diatur dari panel admin
$settings = Setting::getMany([
    'hero_title', 'hero_subtitle', 'hero_cta_text',
    'show_categories', 'show_howitworks', 'show_digital_flowers',
]);

// 3 ulasan pilihan admin
$featuredReviews = Review::with(['product', 'user'])
    ->where('is_featured', true)
    ->where('is_verified', true)
    ->take(3)
    ->get();

// Katalog bunga digital untuk section "Digital Flowers"
$digitalFlowers = BouquetFlower::query()->active()->ordered()->get();
```

### 5.6 Shop — Katalog, Filter, dan Sorting

`app/Http/Controllers/User/ShopController.php`
```php
$query = Product::active()
    ->with(['images' => fn ($q) => $q->orderBy('urutan'), 'category', 'store'])
    ->where('stok', '>', 0);

if ($request->filled('category')) {
    $query->where('category_id', $request->category);
}
if ($request->filled('store')) {
    $query->where('store_id', $request->store);
}
if ($request->filled('search')) {
    $query->where('nama', 'like', '%'.$request->search.'%');
}

match ($request->sort) {
    'price_asc'  => $query->orderBy('harga', 'asc'),
    'price_desc' => $query->orderBy('harga', 'desc'),
    'oldest'     => $query->oldest(),
    default      => $query->latest(),
};

$products = $query->paginate(12)->withQueryString();
```

### 5.7 Detail Produk & Ulasan (Review)

`app/Http/Controllers/User/ProductController.php`
```php
public function storeReview(Request $request, $id): RedirectResponse|JsonResponse
{
    $validated = $request->validate([
        'rating'    => ['required', 'integer', 'min:1', 'max:5'],
        'komentar'  => ['required', 'string', 'min:3', 'max:500'],
    ]);

    $product = Product::active()->findOrFail($id);

    Review::create([
        'product_id'  => $product->id,
        'user_id'     => Auth::id(),
        'rating'      => $validated['rating'],
        'komentar'    => $validated['komentar'],
        'is_verified' => true,
        'is_featured' => false,
    ]);

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'message' => 'Terima kasih! Ulasan kamu sudah tersimpan.']);
    }

    return back()->with('review_success', 'Terima kasih! Ulasan kamu sudah tersimpan.');
}
```

### 5.8 Wishlist (Toggle)

`app/Http/Controllers/User/WishlistController.php`
```php
public function toggle(Request $request)
{
    $request->validate(['product_id' => 'required|integer|exists:products,id']);

    $productId = (int) $request->product_id;
    $existing  = Wishlist::where('user_id', Auth::id())->where('product_id', $productId)->first();

    if ($existing) {
        $existing->delete();
        $inWishlist = false;
    } else {
        Wishlist::create(['user_id' => Auth::id(), 'product_id' => $productId]);
        $inWishlist = true;
    }

    return $request->expectsJson()
        ? response()->json(['in_wishlist' => $inWishlist])       // untuk AJAX
        : back()->with('success', $inWishlist ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.');
}
```

### 5.9 Keranjang — Satu Abstraksi untuk Tamu & Login

`CartService` menyimpan keranjang tamu di **session** dan keranjang pengguna login di **database** (`carts` + `cart_items`). Saat login, keranjang session digabungkan ke DB.

`app/Services/CartService.php`
```php
public function add(int $productId, int $qty = 1): void
{
    $product = Product::with(['images' => fn ($q) => $q->orderBy('urutan')])->findOrFail($productId);

    if (Auth::check()) {
        $this->dbAdd($product, $qty);
    } else {
        $this->sessionAdd($product, $qty);
    }
}

/** Gabungkan keranjang session ke DB saat login. */
public function mergeSessionToDb(int $userId): void
{
    $sessionCart = Session::get('cart', []);
    if (empty($sessionCart)) {
        return;
    }

    $cart = Cart::forUser($userId);

    foreach ($sessionCart as $productId => $item) {
        $existing = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->first();

        if ($existing) {
            $existing->increment('qty', (int) ($item['qty'] ?? 1));
        } else {
            CartItem::create([
                'cart_id'           => $cart->id,
                'product_id'        => $productId,
                'qty'               => (int) ($item['qty'] ?? 1),
                'harga_saat_tambah' => (float) ($item['price'] ?? 0),
            ]);
        }
    }

    Session::forget('cart');
}
```

### 5.10 Voucher / Diskon

`app/Http/Controllers/User/CheckoutController.php`
```php
public function applyVoucher(Request $request): RedirectResponse
{
    $validated = $request->validate(['kode_voucher' => ['required', 'string', 'max:50']]);

    $promotion = Promotion::active()->where('kode_voucher', $validated['kode_voucher'])->first();

    if ($promotion === null) {
        return back()->with('error', 'Kode voucher tidak valid atau sudah kedaluwarsa.');
    }

    session(['checkout_voucher' => $promotion->kode_voucher]);

    return back()->with('success', 'Voucher "'.$promotion->kode_voucher.'" berhasil dipakai.');
}

/** Nominal diskon (persen dari subtotal). */
private function voucherDiscount(int $subtotal, ?Promotion $promotion): int
{
    return $promotion === null ? 0 : (int) floor($subtotal * $promotion->diskon / 100);
}
```

`app/Models/Promotion.php`
```php
/** Promo yang sedang berlangsung hari ini. */
public function scopeActive(Builder $query): Builder
{
    $today = now()->toDateString();

    return $query->where('is_aktif', true)
        ->where('tanggal_mulai', '<=', $today)
        ->where('tanggal_selesai', '>=', $today);
}
```

### 5.11 Checkout + Midtrans Snap (Order dalam Transaksi)

`app/Http/Controllers/User/CheckoutController.php`
```php
$ongkir = match ($request->shipping) {
    'delivery' => 15000,
    'kurir'    => max(0, (int) $request->input('ongkir', 0)),
    default    => 0,
};
$orderTotal   = max(0, (int) $subtotal + $ongkir - $diskon);
$paymentTotal = max(0, (int) $subtotal + ($request->shipping === 'kurir' ? $ongkir : 0) - $diskon);

DB::beginTransaction();
try {
    $kodeOrder = 'GB-'.strtoupper(Str::random(10));
    $order = Order::create([
        'kode_order'        => $kodeOrder,
        'user_id'           => Auth::id(),
        'subtotal'          => (int) $subtotal,
        'ongkir'            => (int) $ongkir,
        'diskon'            => (int) $diskon,
        'total'             => (int) $orderTotal,
        'status'            => 'pending',
        'status_pembayaran' => 'pending',
        'metode_pembayaran' => $paymentMethod,
    ]);

    foreach ($items as $item) {
        OrderItem::create([
            'order_id'    => $order->id,
            'product_id'  => $item['id'],
            'nama_produk' => $item['name'],
            'qty'         => $item['qty'],
            'harga'       => $item['price'],
            'subtotal'    => $item['price'] * $item['qty'],
        ]);
    }

    // Ambil Snap Token dari Midtrans
    $snapToken = null;
    if ($paymentMethod !== 'cod' && $paymentTotal > 0 && ! empty(config('midtrans.server_key'))) {
        $snapToken = Snap::getSnapToken([
            'transaction_details' => ['order_id' => $kodeOrder, 'gross_amount' => (int) $paymentTotal],
            'customer_details'    => ['first_name' => $request->nama, 'phone' => $request->no_hp, 'email' => $user->email],
            'item_details'        => $itemDetails,
        ]);
    }

    Payment::create([
        'kode_payment' => 'PAY-'.strtoupper(Str::random(10)),
        'order_id'     => $order->id,
        'user_id'      => Auth::id(),
        'jumlah'       => (int) $paymentTotal,
        'metode'       => $paymentMethod,
        'status'       => 'pending',
        'snap_token'   => $snapToken,
    ]);

    $this->cart->clear();
    DB::commit();

    return response()->json(['snap_token' => $snapToken, 'kode_order' => $kodeOrder]);
} catch (\Throwable $e) {
    DB::rollBack();
    return response()->json(['error' => 'Terjadi kesalahan: '.$e->getMessage()], 500);
}
```

### 5.12 Webhook Midtrans & Sinkronisasi Status

Webhook mengecualikan CSRF, memperbarui status order & payment, lalu mengurangi stok sekali saja.

`routes/user.php`
```php
Route::post('/payment/notification', [CheckoutController::class, 'notification'])
    ->name('payment.notification')
    ->withoutMiddleware([VerifyCsrfToken::class]);
```

`app/Http/Controllers/User/CheckoutController.php`
```php
$paymentStatus = match (true) {
    $transStatus === 'capture' && $fraudStatus === 'accept' => 'sukses',
    $transStatus === 'settlement'                          => 'sukses',
    in_array($transStatus, ['cancel', 'expire', 'deny'])   => 'gagal',
    default                                                => 'pending',
};

$orderStatus = match ($paymentStatus) {
    'sukses' => 'processing',
    'gagal'  => 'cancelled',
    default  => 'pending',
};

$wasPaid = $order->status_pembayaran === 'paid';

$order->update([
    'status'            => $orderStatus,
    'status_pembayaran' => match ($paymentStatus) { 'sukses' => 'paid', 'gagal' => 'gagal', default => 'pending' },
    'paid_at'           => $paymentStatus === 'sukses' ? now() : null,
]);

if ($paymentStatus === 'sukses' && ! $wasPaid) {
    $order->reduceProductStock();   // stok dikurangi sekali
}
```

`app/Models/Order.php` — stok tidak akan pernah minus:
```php
public function reduceProductStock(): void
{
    $this->loadMissing('items');

    foreach ($this->items as $item) {
        if ($item->product_id === null) {
            continue;
        }

        $product = Product::find($item->product_id);

        if ($product === null || $product->stok <= 0) {
            continue;
        }

        // Batasi agar stok tidak pernah jadi minus.
        $product->decrement('stok', min($item->qty, $product->stok));
    }
}
```

### 5.13 Ongkir Otomatis (RajaOngkir) & Lookup Kode Pos

`app/Services/RajaOngkirService.php`
```php
public function resolveDestinationId(?string $kodePos, ?string $kota): ?string
{
    $zip = preg_replace('/\D/', '', (string) $kodePos) ?: '';

    $results = $zip !== '' ? $this->searchDestinations($zip) : [];

    if (empty($results) && trim((string) $kota) !== '') {
        $results = $this->searchDestinations((string) $kota);
    }

    if (empty($results)) {
        return null;
    }

    $best = $this->pickBestDestination($results, $kota, $zip) ?? $results[0];

    return isset($best['id']) ? (string) $best['id'] : null;
}
```

`app/Http/Controllers/ShippingController.php`
```php
public function cost(Request $request): JsonResponse
{
    $validated = $request->validate([
        'kode_pos' => ['nullable', 'string', 'max:10'],
        'kota'     => ['nullable', 'string', 'max:100'],
        'weight'   => ['nullable', 'integer', 'min:1'],
        'courier'  => ['nullable', 'string', 'in:jne,tiki,pos'],
    ]);

    $destinationId = $validated['destination']
        ?? $this->rajaOngkir->resolveDestinationId($validated['kode_pos'] ?? null, $validated['kota'] ?? null);

    if (! $destinationId) {
        return response()->json([]);
    }

    return response()->json($this->rajaOngkir->getCost(
        destinationId: (string) $destinationId,
        weightGram: (int) ($validated['weight'] ?? 1000),
        courier: $validated['courier'] ?? 'jne',
    ));
}
```

### 5.14 Buket Digital — 5 Langkah + Simpan + Galeri + Link Berbagi

Data tiap langkah disimpan di `sessionStorage` (`gb_flower`, `gb_flowers`, `gb_greenery`, `gb_card_style`, `gb_recipient`, `gb_message`, `gb_sender`, `gb_theme`), lalu dikirim ke server di halaman preview.

`resources/views/user/bouquet-preview.blade.php`
```html
fetch('{{ route("bouquet.save") }}', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept':       'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    },
    body: JSON.stringify({
        flower:     flower,
        flowers:    arr,
        flower_img: flowerMap[flower] || '',
        greenery:   greenery,
        card_style: sessionStorage.getItem('gb_card_style') || '',
        theme:      themeKey,
        recipient:  recipient,
        message:    message,
        sender:     sender,
    }),
});
```

`app/Http/Controllers/User/DigitalBouquetController.php`
```php
public function save(Request $request)
{
    $request->validate([
        'flower'    => ['required', 'string', 'max:50', Rule::exists('bouquet_flowers', 'key')],
        'flowers'   => 'nullable|array|max:8',
        'flowers.*' => ['string', Rule::exists('bouquet_flowers', 'key')],
        'greenery'  => 'nullable|string|max:50',
        'card_style'=> 'nullable|string|max:50',
        'theme'     => 'nullable|string|max:50',
        'recipient' => 'nullable|string|max:100',
        'message'   => 'nullable|string|max:500',
        'sender'    => 'nullable|string|max:100',
    ]);

    $slug = Str::random(12);

    $bouquet = DigitalBouquet::create([
        'user_id'   => Auth::id(),
        'slug'      => $slug,
        'flower'    => $request->flower,
        'flowers'   => $request->input('flowers'),
        'greenery'  => $request->greenery,
        'card_style'=> $request->card_style,
        'theme'     => $request->theme,
        'recipient' => $request->recipient,
        'message'   => $request->message,
        'sender'    => $request->sender,
        'share_url' => url('/bouquet/'.$slug),
    ]);

    return response()->json(['success' => true, 'slug' => $slug, 'share_url' => $bouquet->share_url]);
}

/** Halaman reveal publik — dibuka oleh penerima link. */
public function show(string $slug)
{
    $bouquet = DigitalBouquet::where('slug', $slug)->firstOrFail();

    return view('user.bouquet-view', compact('bouquet'));
}
```

Katalog bunga dikelola admin dan dipakai lintas halaman:

`app/Models/BouquetFlower.php`
```php
public function scopeActive(Builder $query): Builder
{
    return $query->where('is_aktif', true);
}

public function scopeOrdered(Builder $query): Builder
{
    return $query->orderBy('urutan')->orderBy('label');
}

/** Peta key => URL gambar untuk seluruh bunga aktif. */
public static function imageUrlMap(): array
{
    return static::query()->active()->ordered()
        ->pluck('image', 'key')
        ->map(fn (string $image): string => asset($image))
        ->all();
}
```

### 5.15 Pelacakan Pesanan & Upload Bukti Bayar

`app/Http/Controllers/User/OrderController.php`
```php
public function show(string $kodeOrder): View
{
    $order = Order::where('kode_order', $kodeOrder)
        ->where('user_id', Auth::id())
        ->with(['items.product', 'payment', 'address'])
        ->firstOrFail();

    return view('user.order-detail', compact('order'));
}
```

`app/Http/Controllers/User/AccountController.php`
```php
public function uploadBuktiBayar(Request $request, string $kodeOrder)
{
    $request->validate(['bukti_bayar' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072']);

    $order = Order::where('kode_order', $kodeOrder)->where('user_id', Auth::id())->with('payment')->firstOrFail();

    if ($order->payment->bukti_bayar) {
        Storage::disk('public')->delete($order->payment->bukti_bayar);
    }

    $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

    $order->payment->update(['bukti_bayar' => $path, 'bukti_dikirim_at' => now()]);

    return redirect()->route('account')->with('success', 'Bukti pembayaran berhasil dikirim.');
}
```

### 5.16 Notifikasi In-App

Notifikasi dikirim saat admin mengubah status pesanan, dan dapat ditandai sudah dibaca.

`app/Notifications/OrderStatusChanged.php`
```php
public function via(object $notifiable): array
{
    return ['database'];
}

public function toArray(object $notifiable): array
{
    return [
        'kode_order'   => $this->order->kode_order,
        'status'       => $this->status,
        'status_label' => $this->order->statusLabel(),
        'message'      => $this->message ?? $this->defaultMessage(),
        'url'          => route('orders.show', $this->order->kode_order),
    ];
}
```

`app/Http/Controllers/User/NotificationController.php`
```php
public function markAsRead(Request $request, string $id): RedirectResponse
{
    $notification = $request->user()->notifications()->findOrFail($id);
    $notification->markAsRead();

    return redirect($notification->data['url'] ?? route('account'));
}
```

### 5.17 Akun — Profil, Password, Foto, dan Alamat

`app/Http/Controllers/User/AccountController.php`
```php
public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required|string',
        'password'         => 'required|string|min:8|confirmed',
    ]);

    if (! Hash::check($request->current_password, Auth::user()->password)) {
        return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
    }

    Auth::user()->update(['password' => Hash::make($request->password)]);

    return redirect()->route('account')->with('success', 'Password berhasil diperbarui.');
}

/** Set alamat utama — hanya boleh mengubah alamat miliknya sendiri. */
public function setDefaultAddress(UserAddress $address)
{
    abort_unless($address->id_user === Auth::id(), 403);

    UserAddress::where('id_user', Auth::id())->update(['is_default' => false]);
    $address->update(['is_default' => true]);

    return redirect()->route('account')->with('success', 'Alamat utama berhasil diubah.');
}
```

### 5.18 Form Kontak

`app/Http/Controllers/User/ContactController.php`
```php
public function send(Request $request)
{
    $validated = $request->validate([
        'name'    => ['required', 'string', 'max:100'],
        'email'   => ['required', 'email', 'max:150'],
        'subject' => ['nullable', 'string', 'max:200'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    ContactMessage::create(array_merge($validated, ['user_id' => Auth::id()]));

    return back()->with('success', 'Pesan kamu sudah terkirim!');
}
```

### 5.19 Middleware & Isolasi Multi-Toko

Rute admin dilindungi middleware `admin`, sedangkan super admin memakai `super_admin`. Akun admin diblokir dari area belanja lewat `block.admin`.

`bootstrap/app.php`
```php
$middleware->web(append: [
    SetLocale::class,
    ConvertRedirectToJson::class,
]);
$middleware->alias([
    'admin'        => AdminMiddleware::class,
    'super_admin'  => SuperAdminMiddleware::class,
    'block.admin'  => BlockAdminMiddleware::class,
]);
```

`app/Http/Middleware/AdminMiddleware.php`
```php
public function handle(Request $request, Closure $next): Response
{
    if (! Auth::check()) {
        return redirect()->route('admin.login')->with('error', 'Silakan login untuk mengakses panel admin.');
    }

    if (! in_array(Auth::user()->role, ['admin', 'super_admin'])) {
        return redirect()->back()->with('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
    }

    return $next($request);
}
```

Setiap admin hanya melihat data tokonya sendiri melalui trait `ScopesToStore`:

`app/Http/Controllers/Admin/Concerns/ScopesToStore.php`
```php
protected function currentStoreId(): ?int
{
    return Auth::user()?->storeId();   // null untuk super admin
}

protected function scopeToStore(Builder $query, string $column = 'store_id'): Builder
{
    $storeId = $this->currentStoreId();

    return $storeId === null ? $query : $query->where($column, $storeId);
}

protected function ensureOwnedByStore(?Model $model): void
{
    if ($model === null) {
        abort(404);
    }

    $storeId = $this->currentStoreId();

    if ($storeId !== null && (int) $model->store_id !== $storeId) {
        abort(404);   // mencegah akses lintas toko
    }
}
```

### 5.20 Panel Admin

**Dashboard** — ringkasan performa toko (statistik, distribusi status, penjualan bulanan, produk terlaris, pelanggan terbaik).

`app/Http/Controllers/Admin/DashboardController.php`
```php
$totalOrders   = Order::forStore($storeId)->count();
$totalRevenue  = Payment::where('status', 'sukses')
    ->whereHas('order', fn (Builder $q) => $q->forStore($storeId))
    ->sum('jumlah');

// Penjualan per bulan (tahun ini, selain dibatalkan)
$monthly = array_fill(1, 12, 0);
Order::forStore($storeId)
    ->selectRaw('MONTH(created_at) as m, SUM(total) as total')
    ->whereYear('created_at', now()->year)
    ->whereNotIn('status', ['cancelled', 'pending'])
    ->groupBy('m')
    ->pluck('total', 'm')
    ->each(function ($total, $m) use (&$monthly): void {
        $monthly[$m] = (int) $total;
    });
```

**Produk (CRUD + galeri gambar)** — maksimal 5 foto/produk, hapus dengan aman (diarsipkan bila punya riwayat pesanan/ulasan).

`app/Http/Controllers/Admin/ProductController.php`
```php
public function destroy(Product $product): RedirectResponse
{
    $result = DB::transaction(function () use ($product): array {
        $lockedProduct = Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();

        // Punya riwayat pesanan/ulasan → arsipkan, jangan hapus
        if ($lockedProduct->orderItems()->exists() || $lockedProduct->reviews()->exists()) {
            $lockedProduct->update(['status' => 'nonaktif']);
            return ['archived' => true, 'name' => $lockedProduct->nama, 'image_paths' => []];
        }

        $imagePaths = $lockedProduct->images()->pluck('url')->all();
        $lockedProduct->delete();

        return ['archived' => false, 'name' => $lockedProduct->nama, 'image_paths' => $imagePaths];
    });

    // ... redirect dengan pesan sesuai hasil
}
```

**Kategori, Bunga Buket, Pelanggan, Promo, Pesan, Ulasan, Pengaturan** — masing-masing dikelola dengan pola CRUD ber-scope ke toko.

Contoh pengelolaan ulasan (setujui / tampilkan di landing / balas):

`app/Http/Controllers/Admin/ReviewsController.php`
```php
/** Pilih ulasan untuk landing (maksimal 3). */
public function toggleFeatured(Review $review): RedirectResponse
{
    $this->ensureOwnedByStore($review);

    if (! $review->is_featured) {
        $featured = $this->scopeToStore(Review::query())->where('is_featured', true)->count();
        if ($featured >= 3) {
            return back()->with('error', 'Maksimal 3 ulasan yang ditampilkan di landing.');
        }
    }

    $review->update(['is_featured' => ! $review->is_featured]);

    return back()->with('success', $review->is_featured ? 'Ulasan ditampilkan di landing.' : 'Ulasan dilepas dari landing.');
}
```

Pengaturan landing (hero, gambar section, profil toko):

`app/Http/Controllers/Admin/SettingsController.php`
```php
private const APPEARANCE_KEYS = [
    'hero_title', 'hero_subtitle', 'hero_cta_text', 'marquee_text',
    'show_categories', 'show_howitworks', 'show_digital_flowers',
];

foreach (['hero_title', 'hero_subtitle', 'hero_cta_text', 'marquee_text'] as $key) {
    Setting::set($key, $data[$key] ?? null);
}

foreach (['show_categories', 'show_howitworks', 'show_digital_flowers'] as $key) {
    Setting::set($key, $request->boolean($key) ? '1' : '0');
}
```

**Pesanan & Konfirmasi Pembayaran** — ubah status (kirim notifikasi in-app + email saat dikirim), konfirmasi/tolak bukti transfer.

`app/Http/Controllers/Admin/OrderController.php`
```php
public function confirmPayment(Request $request, Payment $payment)
{
    $wasPaid = $payment->status === 'sukses';

    $payment->update(['status' => 'sukses', 'paid_at' => now()]);
    $payment->order?->update(['status' => 'processing', 'status_pembayaran' => 'paid', 'paid_at' => now()]);

    if (! $wasPaid) {
        $payment->order?->reduceProductStock();
        $this->notifyCustomer($payment->order, 'processing');
    }

    Mail::to($payment->order->user->email)->send(new OrderPaid($payment->order->load(['user', 'items', 'payment'])));

    return redirect()->back()->with('success', 'Pembayaran dikonfirmasi. Email dikirim ke pelanggan.');
}
```

### 5.21 Panel Super Admin — Kelola Admin (+ Toko) & User

Membuat admin baru sekaligus **toko** miliknya (multi-toko).

`app/Http/Controllers/SuperAdmin/AdminManagementController.php`
```php
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'nama'          => 'required|string|max:100',
        'username'      => 'required|string|max:50|unique:users,username',
        'email'         => 'required|email|max:100|unique:users,email',
        'password'      => 'required|string|min:8|confirmed',
        'nama_toko'     => 'required|string|max:120',
        'username_toko' => 'required|string|max:60|unique:stores,username',
    ]);

    $admin = User::create([
        'nama'        => $validated['nama'],
        'username'    => $validated['username'],
        'email'       => $validated['email'],
        'password'    => Hash::make($validated['password']),
        'role'        => 'admin',
        'is_verified' => true,
    ]);

    $admin->store()->create($this->storeData($validated, $request));

    return redirect()->route('super_admin.admins.index')
        ->with('success', 'Admin "'.$validated['nama'].'" dan toko "'.$validated['nama_toko'].'" berhasil ditambahkan.');
}
```

`app/Http/Controllers/SuperAdmin/UserManagementController.php`
```php
public function index(Request $request): View
{
    $query = User::whereIn('role', ['customer', 'user'])->latest();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('username', 'like', "%{$search}%"));
    }

    $users = $query->paginate(10)->withQueryString();

    return view('SUPER_ADMIN.users.index', compact('users'));
}
```

### 5.22 Email Notifikasi

Tiga email transaksional dikirim pada momen berbeda:

| Mailable | Kapan dikirim |
|---|---|
| `OrderPlaced` | Setelah pesanan dibuat |
| `OrderPaid` | Setelah pembayaran dikonfirmasi/sukses |
| `OrderShipped` | Saat admin mengubah status ke `shipping` |

`app/Mail/OrderPlaced.php`
```php
class OrderPlaced extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '🌸 Pesanan #'.$this->order->kode_order.' Berhasil Dibuat — Giftify Bloom');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-placed');
    }
}
```

---

## 6. Instalasi & Menjalankan

```bash
# 1. Clone & install dependensi
composer install
npm install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Migrasi & seed database
php artisan migrate --seed

# 4. Jalankan (server + queue + vite sekaligus)
composer run dev
```

Variabel `.env` penting:

```env
# Midtrans (sandbox)
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false

# RajaOngkir
RAJAONGKIR_API_KEY=
RAJAONGKIR_ORIGIN_ID=46759
```

---

## 7. Kredensial Default

Seeder hanya berjalan di environment `local`. Jalankan `php artisan db:seed`.

| Peran | Email | Password |
|---|---|---|
| Super Admin | `superadmin@giftifybloom.com` | `superadmin123` |

---

## 8. Pengujian

```bash
# Semua test
php artisan test --compact

# Test tertentu
php artisan test --filter=CheckoutVoucherTest
```

Cakupan pengujian fitur utama:

- [`AdminAuthenticationTest`](tests/Feature/AdminAuthenticationTest.php)
- [`CheckoutVoucherTest`](tests/Feature/CheckoutVoucherTest.php)
- [`DigitalBouquetControllerTest`](tests/Feature/DigitalBouquetControllerTest.php)
- [`ProductStockReductionTest`](tests/Feature/ProductStockReductionTest.php)
- [`OrderNotificationTest`](tests/Feature/OrderNotificationTest.php)
- [`OrderTrackingTest`](tests/Feature/OrderTrackingTest.php)
- [`EmailVerificationTest`](tests/Feature/EmailVerificationTest.php)
- [`PasswordResetTest`](tests/Feature/PasswordResetTest.php)
- [`LocaleSwitcherTest`](tests/Feature/LocaleSwitcherTest.php)
- [`SuperAdminTest`](tests/Feature/SuperAdminTest.php)

---

<p align="center">Dibuat dengan ❤️ menggunakan Laravel</p>
