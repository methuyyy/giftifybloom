# Panduan Presentasi — Giftify Bloom

> Dokumen ini berisi: ringkasan aplikasi, alur fitur, tutorial langkah-demi-langkah (termasuk cara mengisi pesan di form kanan), naskah demo, dan antisipasi pertanyaan.
> Semua nama menu, rute, dan langkah di bawah ini sesuai dengan aplikasi yang sudah ada.

---

## 1. Elevator Pitch (30 detik)

"Giftify Bloom adalah toko bunga online yang menggabungkan **jual-beli bunga fisik** dengan **buket digital** yang bisa dibuat sendiri oleh pelanggan. Pelanggan bisa memilih bunga, memilih dedaunan, memilih desain kartu, menulis pesan pribadi, lalu memilih tema — hasilnya sebuah link unik buket digital yang bisa dibagikan lewat WhatsApp, email, atau media sosial. Semua konten (produk, kategori, katalog bunga digital, pesan, ulasan) dikelola lewat satu panel admin."

---
     
## 2. Ringkasan Aplikasi

Aplikasi terdiri dari **dua sisi**:

| Sisi | Untuk siapa | Fungsi utama |
|------|-------------|--------------|
| **Sisi Pengguna** | Pelanggan (customer) | Belanja bunga fisik + membuat & membagikan buket digital |
| **Sisi Admin** | Admin toko & Super Admin | Mengelola produk, kategori, katalog bunga buket, pesanan, konten, dan pengaturan situs |

Fitur pendukung: login/registrasi + verifikasi email, lupa sandi, ganti bahasa (Indonesia/English), wishlist, keranjang, checkout online (Midtrans + ongkir otomatis Raja Ongkir + voucher), pelacakan pesanan, upload bukti bayar, dan notifikasi in-app.

---

## 3. Alur Fitur

### 3.1 Alur Utama Pengguna

```
Landing Page
   ├── Lihat Kategori & Produk
   ├── Lihat Digital Flowers  →  Buat Buket Digital (5 langkah)
   └── Shop (semua produk / filter kategori)
             └── Detail Produk → Keranjang → Checkout → Pembayaran
                       └── Pesanan saya → Lacak status → Selesai
```

### 3.2 Alur "Digital Bouquet" (5 langkah + preview)

Ada **progress bar 5 langkah** di setiap halaman: `Flowers → Greenery → Card → Message → Theme`.

| Langkah | Halaman | Yang dilakukan pengguna | Tombol Next |
|---|---|---|---|
| **1. Flowers** | `/pick-flowers` | Memilih bunga (minimal 3) dari katalog yang dikelola admin | → Greenery |
| **2. Greenery** | `/pick-grocery` | Memilih jenis dedaunan/daun hias | → Card |
| **3. Card** | `/pick-card` | Memilih desain kartu ucapan | → Message |
| **4. Message** | `/pick-message` | **Mengisi nama penerima, pesan, dan nama pengirim** (form di kolom kanan) | → Theme |
| **5. Theme** | `/pick-theme` | Memilih tema background (beranimasi) | → Preview |

**Setelah itu — Preview** (`/bouquet/preview`):
- Menampilkan rangkaian buket + kartu pesan secara utuh.
- Menyediakan **link berbagi** unik (tombol salin/copy).
- Buket **otomatis tersimpan ke galeri** bila pengguna sudah login.
- Tombol lanjutan: **Create Another Bouquet** dan **Shop Real Flowers**.

**Penerima membuka link** → diarahkan ke halaman reveal publik `/bouquet/{slug}` yang menampilkan buket + pesan dengan rapi.

> Catatan teknis (untuk sesi tanya-jawab): data tiap langkah disimpan sementara di `sessionStorage` browser (`gb_flowers`, `gb_greenery`, `gb_card_style`, `gb_recipient`, `gb_message`, `gb_sender`, `gb_theme`), lalu dikirim ke server melalui endpoint `bouquet.save` saat di halaman preview.

### 3.3 Alur Belanja Bunga Fisik

1. **Shop** (`/shop`) — daftar produk + filter kategori (termasuk kategori **Digital** yang membuka halaman `/shop/digital`).
2. **Detail Produk** (`/product/{id}`) — info produk, ulasan, tombol wishlist, tambah ke keranjang, atau "Beli Sekarang".
3. **Keranjang** (`/cart`) — ubah jumlah, hapus item, isi catatan.
4. **Checkout** (`/checkout`) — data penerima & alamat, **ongkir otomatis (Raja Ongkir)**, penerapan **voucher/diskon**, lalu pembayaran.
5. **Pembayaran** — via payment gateway (Midtrans) dengan notifikasi otomatis (webhook) + halaman status `/payment/finish`.
6. **Pesanan** (`/orders/{kodeOrder}`) — memantau status, dan **upload bukti bayar** bila diperlukan.

### 3.4 Panel Admin (`/admin`)

| Kelompok Menu | Menu | Kegunaan |
|---|---|---|
| **Utama** | Dashboard | Ringkasan performa toko |
| **Operasional Toko** | Produk | Tambah/ubah/hapus produk + galeri gambar |
| | Kategori | Kelola kategori produk |
| | **Bunga Buket** | **Kelola katalog bunga untuk buket digital (tambah/ubah/aktifkan/hapus)** |
| | Pelanggan | Data pelanggan |
| **Pemesanan** | Daftar Pesanan | Lihat pesanan, ubah status, konfirmasi/tolak pembayaran |
| **Interaksi & Sistem** | Ulasan | Setujui, tandai unggulan, balas ulasan |
| | Promo & Event | Kelola promosi |
| | Pesan | Pesan dari form kontak + balasan |
| | Pengaturan | Teks hero & tampil/sembunyikan section landing |
| **Super Admin** | Kelola Admin, Kelola User | Khusus super administrator |

---

## 4. Tutorial Langkah demi Langkah

### Tutorial 1 — Membuat Buket Digital dari Nol

1. Buka halaman utama, klik tombol **"CREATE BUKET"** di hero, atau scroll ke section **Digital Flowers** lalu klik salah satu bunga.
2. **Pilih Bunga** — klik kartu bunga untuk memilih (centang ungu muncul). Pilih **minimal 3 bunga**. Klik **Next →**.
3. **Pilih Daun** — pilih jenis dedaunan, lalu **Next →**.
4. **Pilih Kartu** — pilih desain kartu ucapan, lalu **Next →**.
5. **Tulis Pesan** — isi form di kolom kanan (lihat **Tutorial 2**), lalu **Next →**.
6. **Pilih Tema** — pilih background tema, lalu **Next →**.
7. **Preview** — muncul halaman "Your Bouquet is Ready!". Salin link berbagi dan kirim ke orang tersayang.

### Tutorial 2 — Cara Mengisi Pesan pada Form Kanan (halaman "Message")

Di halaman **Message** (`/pick-message`), layar terbagi dua:
- **Kiri** = pratinjau kartu (berubah **real-time** saat mengetik).
- **Kanan** = form pengisian. Ada 3 bagian:

1. **Recipient's Name (Nama Penerima)**
   - Ketik nama orang yang dituju, contoh: `Alya`.
   - Maksimal 60 karakter. Teks ini muncul sebagai "To: Alya" di kartu.
   - Jika dikosongkan, sistem memakai default "Someone".

2. **Your Message (Pesan)**
   - Gunakan **toolbar** di atas kotak untuk memformat teks: **B** (bold), *I* (italic), **S** (strikethrough), **U** (underline), dan **Aa** (hapus format).
   - Pintasan keyboard: **Ctrl+B** (bold) dan **Ctrl+I** (italic).
   - Ketik pesan, contoh: `Semoga harimu seindah bunga ini 🌸`.
   - Ada **penghitung karakter** di kanan bawah; melebihi **300** karakter akan ditandai merah.
   - Format tebal/miring **ikut tampil** di pratinjau dan di kartu akhir.

3. **Your Name (Nama Pengirim)**
   - Ketik nama pengirim, contohnya `Raka`.
   - Maksimal 60 karakter. Muncul sebagai "With love, Raka" di kartu.

4. Perhatikan **kolom kiri** untuk memastikan tampilan sudah pas, lalu klik **Next →** untuk lanjut ke pemilihan tema.
   - Tombol **← Back** mengembalikan ke langkah pemilihan kartu.

> Tips demo: ketik nama penerima, lalu ketik pesan sambil menekan **Ctrl+B** pada satu kata — tunjukkan bahwa pratinjau di kiri langsung berubah.

### Tutorial 3 — Membagikan Link Buket

1. Setelah sampai di halaman **Preview**, lihat bagian **"Share this link with your special someone"**.
2. Klik ikon **salin (copy)** di sebelah kanan kolom link → akan muncul centang hijau sebagai tanda berhasil disalin.
3. Kirim link tersebut ke penerima (WhatsApp, email, media sosial).
4. Penerima membuka link → melihat halaman reveal buket + pesan.
5. Bila login, buket tersimpan otomatis dan bisa dibuka lagi dari **Galeri Buket** di halaman akun.

### Tutorial 4 — Admin Menambah / Mengganti Bunga Digital

1. Masuk ke panel admin, lalu klik menu **Bunga Buket** (kelompok *Operasional Toko*).
2. Klik tombol **Tambah** untuk membuat bunga baru, atau **Edit** pada bunga yang sudah ada.
3. Isi:
   - **Nama bunga** (label yang tampil ke pengguna).
   - **Gambar** — unggah file foto bunga (JPG/PNG/WEBP).
   - **Urutan** — menentukan posisi tampil.
   - **Aktif/Nonaktif** — bunga nonaktif otomatis disembunyikan dari pengguna.
4. Simpan. Perubahan **langsung terpakai** di:
   - halaman **Pilih Bunga** pada alur buket digital,
   - section **Digital Flowers** di landing page,
   - section **Digital Flowers** di halaman Shop,
   - halaman **`/shop/digital`** (kategori "Digital" di Shop).
5. Untuk menghapus, gunakan tombol **Hapus** pada kartu bunga.

### Tutorial 5 — Belanja Bunga Fisik sampai Checkout

1. Buka **Shop**, pilih kategori (atau **Semua**), lalu klik produk.
2. Di **Detail Produk**, klik **Tambah ke Keranjang** (atau **Beli Sekarang**).
3. Buka **Keranjang**, sesuaikan jumlah lalu lanjut ke **Checkout**.
4. Isi data penerima & alamat → **ongkos kirim terhitung otomatis**, masukkan **voucher** bila ada.
5. Pilih metode pembayaran dan selesaikan transaksi.
6. Pantau pesanan di **Pesanan Saya** (`/orders/{kodeOrder}`), dan unggah bukti bayar jika diminta.

---

## 5. Naskah Demo (Kalimat yang Bisa Diucapkan)

1. **(Landing)** "Ini halaman utama Giftify Bloom. Semua konten di sini — teks hero, kategori, hingga section digital flowers — bisa diatur dari panel admin."
2. **(Katalog bunga)** "Section Digital Flowers ini bukan data statis. Kalau admin menambah bunga baru, otomatis muncul di sini, di halaman Shop, dan di halaman pilih bunga."
3. **(Alur buket)** "Sekarang saya buat buket digital. Perhatikan progress bar di atas: Flowers, Greenery, Card, Message, Theme."
4. **(Message — fokus utama)** "Di langkah Message, form ada di sebelah kanan. Saya isi nama penerima, lalu tulis pesan — perhatikan preview di kiri langsung berubah. Ada toolbar untuk bold, italic, underline."
5. **(Tema)** "Sekarang pilih tema. Setiap tema punya animasi background yang berbeda."
6. **(Preview + share)** "Ini hasil jadi. Buket tersimpan otomatis dan saya dapat link unik untuk dibagikan."
7. **(Admin)** "Terakhir, ini panel admin. Saya tambah bunga baru di menu Bunga Buket — dan seperti tadi, langsung tersedia untuk pelanggan."

---

## 6. Tips & Antisipasi Pertanyaan

- **"Apakah data hilang kalau refresh?"** — Data langkah disimpan di `sessionStorage` per tab, jadi aman selama tab tidak ditutup; buket final tersimpan di database saat login.
- **"Kalau gambar bunga dihapus admin?"** — Bunga nonaktif/hapus tidak akan muncul lagi di katalog, dan validasi server menolak bunga yang tidak ada di katalog.
- **"Berapa bunga minimum?"** — Minimal **3 bunga** untuk membuat buket.
- **"Bahasa bisa diganti?"** — Ya, ada pengalih bahasa Indonesia/English di situs.
- **"Metode pembayaran?"** — Pembayaran online melalui payment gateway (Midtrans), dengan ongkir otomatis (Raja Ongkir) dan dukungan voucher/diskon.

---

## 7. Jawaban: "Mana yang Saya Kerjakan, Mana yang Dibantu AI?"

### 7.1 Kalimat pembuka (bisa langsung diucapkan)

> "Seluruh alur dan aturan bisnis saya yang rancang sendiri — mulai dari skema database, relasi antar tabel, sampai alur tiap fitur seperti checkout, buket digital, dan ulasan. Saya juga yang menulis migrasi, model, controller, route, dan tampilan Blade-nya, lalu mengujinya. Bantuan AI saya pakai untuk mempercepat bagian yang repetitif (misalnya CRUD panel admin dan potongan tampilan) serta untuk menjelaskan pesan error saat debugging. Jadi tiap bagian tetap saya pahami, bukan sekadar salin-tempel — silakan tanya bagian mana pun."

### 7.2 Pembagian kerja (ringkas)

| Area | Saya kerjakan | Dibantu AI |
|---|---|---|
| Skema database & relasi | Merancang tabel, kolom, foreign key, dan relasi Eloquent | Mengecek penamaan/normalisasi |
| Cart / keranjang | Logika guest (session) vs login (DB), merge saat login | Merapikan kode |
| Checkout & Midtrans | Alur order, transaksi DB, Snap Token, webhook, sync status | Menjelaskan error webhook/sandbox |
| Ongkir RajaOngkir | Integrasi API searchDestinations & getCost, pemilihan destinasi | Menjelaskan format respons API |
| Buket digital | Alur 5 langkah, penyimpanan sessionStorage, share link, galeri | Menulis sebagian tampilan langkah |
| Ulasan & rating | Alur ulasan, agregasi rating, penambahan tanpa reload | Menulis sebagian tampilan |
| Panel admin & super admin | CRUD, pembatasan data per toko (ScopesToStore) | CRUD repetitif |
| Tampilan (Blade/Tailwind) | Struktur halaman & interaksi utama | Sebagian komponen berulang |

> Catatan: sesuaikan tabel ini dengan porsi yang sebenarnya kamu kerjakan, supaya konsisten saat ditanya lanjut.

### 7.3 Kalau diminta menjelaskan kode

Jawab dengan pola **"apa masalahnya → apa solusinya → query-nya apa"**. Contoh singkat:
- *"Untuk simpan keranjang, saya bedakan tamu dan user login. Tamu disimpan di session, user login di tabel `carts` + `cart_items`. Saat login, isi session saya gabungkan ke DB lewat method `mergeSessionToDb`."*
- Detail lengkap tiap fitur ada di **Bagian 8** di bawah.

---

## 8. Penjelasan Teknis per Fitur (Cara Membangun + Query)

> Bagian ini untuk menjawab pertanyaan lanjutan seperti *"coba jelaskan kodenya"* atau *"pakai query apa?"*. Format tiap fitur: **Cara membangun (langkah)** lalu **Query (Eloquent + padanan SQL)**.

### 8.1 Skema Database (migrasi & relasi)

**Cara membangun:**
1. Buat tabel lewat `php artisan make:migration` — tiap tabel satu file di `database/migrations/`.
2. Tentukan kolom + foreign key (contoh `orders` punya `user_id`, `address_id`).
3. Jalankan `php artisan migrate` untuk membuat tabel di database (SQLite).
4. Buat model Eloquent + relasi: `Order` → `belongsTo(User)`, `hasMany(OrderItem)`, `hasOne(Payment)`.

**Tabel utama:** `users`, `stores`, `categories`, `products`, `product_images`, `carts`, `cart_items`, `user_addresses`, `customer_addresses`, `orders`, `order_items`, `payments`, `reviews`, `wishlists`, `promotions`, `digital_bouquets`, `bouquet_flowers`, `contact_messages`, `settings`, `notifications`.

**Relasi (contoh nyata):**
```php
// app/Models/Order.php
public function user(): BelongsTo { return $this->belongsTo(User::class); }
public function items(): HasMany  { return $this->hasMany(OrderItem::class); }
public function payment(): HasOne { return $this->hasOne(Payment::class); }
```

---

### 8.2 Autentikasi, Verifikasi Email, Reset Password

**Cara membangun:**
1. Halaman & proses login: `LoginController` (`showLoginForm`, `login`).
2. Registrasi: `RegisterController` — validasi, `Hash::make()` untuk password, lalu kirim email verifikasi.
3. Verifikasi email: route group dengan `middleware('auth')`, link bertanda tangan (`middleware('signed')`).
4. Lupa sandi: `PasswordResetController` memakai tabel `password_reset_tokens`.

**Query (mencari user & memverifikasi password):**
```php
$user = User::where('email', $request->email)->first();
if ($user && Hash::check($request->password, $user->password)) {
    Auth::login($user);
}
```
```sql
-- padanan SQL
SELECT * FROM users WHERE email = ? LIMIT 1;
```

---

### 8.3 Multi-Toko & Pembatasan Data (ScopesToStore)

**Cara membangun:**
1. Tabel `stores`; tabel transaksi (produk, pesanan, promo, bunga) diberi kolom `store_id`.
2. Trait `ScopesToStore` dipakai semua controller admin.
3. `currentStoreId()` = ID toko admin (null untuk super admin → tanpa batasan).

**Query (batasi ke toko admin):**
```php
// app/Http/Controllers/Admin/Concerns/ScopesToStore.php
protected function scopeToStore(Builder $query, string $column = 'store_id'): Builder {
    $storeId = $this->currentStoreId();
    return $storeId === null ? $query : $query->where($column, $storeId);
}
```
```sql
-- admin toko: SELECT ... WHERE store_id = ?; super admin: tanpa WHERE store_id
```
Akses lintas toko dicegah `ensureOwnedByStore()` → `abort(404)`.

---

### 8.4 Landing Page (Produk Terlaris + Konten Dinamis)

**Cara membangun:**
1. `HomeController` mengambil 4 produk terlaris berdasarkan total qty terjual.
2. Konten hero & tampil/sembunyi section diambil dari tabel `settings`.
3. Kategori aktif, promo aktif, dan ulasan unggulan juga dimuat di sini.

**Query (produk terlaris — `withSum`):**
```php
$products = Product::active()->with(['images', 'category'])
    ->withSum(['orderItems as total_terjual' => fn ($q) =>
        $q->whereHas('order', fn ($o) => $o->whereNotIn('status', ['pending', 'cancelled']))
    ], 'qty')
    ->where('stok', '>', 0)
    ->orderByDesc('total_terjual')->take(4)->get();
```
```sql
SELECT products.*, (
    SELECT SUM(order_items.qty) FROM order_items
    JOIN orders ON orders.id = order_items.order_id
    WHERE order_items.product_id = products.id
      AND orders.status NOT IN ('pending','cancelled')
) AS total_terjual
FROM products WHERE status = 'aktif' AND stok > 0
ORDER BY total_terjual DESC LIMIT 4;
```

---

### 8.5 Shop (Filter, Sort, Pagination)

**Cara membangun:**
1. Mulai dari `Product::active()` lalu tambah filter kondisional.
2. Filter kategori, toko, pencarian nama (`like`), dan urutan harga.
3. Hasil dipaginasi 12 per halaman.

**Query:**
```php
$query = Product::active()->with(['images', 'category', 'store'])->where('stok', '>', 0);
if ($request->filled('category')) { $query->where('category_id', $request->category); }
if ($request->filled('search'))   { $query->where('nama', 'like', '%'.$request->search.'%'); }
$products = $query->latest()->paginate(12)->withQueryString();
```
```sql
SELECT * FROM products
WHERE status = 'aktif' AND stok > 0
  AND category_id = ? AND nama LIKE '%?%'
ORDER BY created_at DESC LIMIT 12 OFFSET 0;
```

---

### 8.6 Detail Produk + Ulasan/Rating

**Cara membangun:**
1. `ProductController@show` memuat produk + gambar + kategori + ulasan terverifikasi.
2. Ulasan hanya yang `is_verified = true`, diurutkan terbaru, sekaligus memuat user penulisnya.
3. Form rating (1–5 bintang) + komentar dikirim via AJAX ke `ProductController@storeReview`.
4. Di view ditampilkan ringkasan rata-rata rating, bar distribusi bintang, daftar ulasan, dan form (di atas section "Produk Terkait").

**Query (memuat produk + ulasan):**
```php
$product = Product::active()->with([
    'images', 'category', 'store',
    'reviews' => fn ($q) => $q->where('is_verified', true)->with('user')->latest(),
])->findOrFail($id);
```
```sql
SELECT * FROM reviews
WHERE product_id = ? AND is_verified = 1
ORDER BY created_at DESC;
```
**Query (simpan ulasan):**
```php
Review::create([
    'product_id' => $product->id, 'user_id' => Auth::id(), 'order_id' => null,
    'rating' => $validated['rating'], 'komentar' => $validated['komentar'],
    'is_verified' => true, 'is_featured' => false,
]);
```
```sql
INSERT INTO reviews (product_id, user_id, rating, komentar, is_verified, is_featured, created_at, updated_at)
VALUES (?, ?, ?, ?, 1, 0, NOW(), NOW());
```

---

### 8.7 Wishlist (Toggle)

**Cara membangun:**
1. Satu tombol mengubah status: kalau belum ada → tambah, kalau sudah ada → hapus.
2. Dicek per `user_id` + `product_id`, lalu respons JSON `in_wishlist` + jumlah.

**Query:**
```php
$existing = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();
if ($existing) { $existing->delete(); } else { Wishlist::create([...]); }
```
```sql
SELECT * FROM wishlists WHERE user_id = ? AND product_id = ? LIMIT 1;
-- jika ada: DELETE FROM wishlists WHERE id = ?;
-- jika tidak: INSERT INTO wishlists (user_id, product_id, ...) VALUES (?, ?, ...);
```

---

### 8.8 Keranjang (CartService — Tamu vs Login)

**Cara membangun:**
1. Buat satu service `CartService` sebagai pintu masuk semua aksi cart.
2. Jika `Auth::check()` → simpan di DB (`carts` + `cart_items`); jika tamu → simpan di `session('cart')`.
3. Saat tamu login, isi session digabung ke DB (`mergeSessionToDb`) lalu session dihapus.
4. Harga disimpan saat ditambah (`harga_saat_tambah`) agar tidak berubah walau harga produk diubah nanti.

**Query (tambah — user login):**
```php
$cart = Cart::forUser($userId); // firstOrCreate(['user_id' => $userId])
$existing = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->first();
$existing ? $existing->increment('qty', $qty)
          : CartItem::create(['cart_id' => $cart->id, 'product_id' => $productId, 'qty' => $qty, 'harga_saat_tambah' => $harga]);
```
```sql
INSERT INTO carts (user_id, created_at, updated_at) VALUES (?, NOW(), NOW());
SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ? LIMIT 1;
-- ada: UPDATE cart_items SET qty = qty + ? WHERE id = ?;
-- belum: INSERT INTO cart_items (cart_id, product_id, qty, harga_saat_tambah) VALUES (?, ?, ?, ?);
```
**Query (baca cart login, eager-load biar tidak N+1):**
```php
CartItem::where('cart_id', $cart->id)
    ->with(['product' => fn ($q) => $q->with(['images', 'category'])])
    ->get();
```

---

### 8.9 Voucher / Promo

**Cara membangun:**
1. Voucher disimpan di tabel `promotions` (kolom `kode_voucher`, `diskon` persen, tanggal mulai/selesai).
2. Scope `active()` menyaring promo yang aktif **dan** masih dalam rentang tanggal.
3. Kode yang valid disimpan di `session('checkout_voucher')`, lalu divalidasi ulang saat checkout agar tidak basi.
4. Diskon = `floor(subtotal * diskon / 100)`.

**Query:**
```php
$promotion = Promotion::active()->where('kode_voucher', $kode)->first();
```
```sql
SELECT * FROM promotions
WHERE is_aktif = 1 AND tanggal_mulai <= ? AND tanggal_selesai >= ?
  AND kode_voucher = ? LIMIT 1;
```

---

### 8.10 Checkout + Pembayaran Midtrans

**Cara membangun (alur order):**
1. `CheckoutController@index` menampilkan ringkasan: item + ongkir + voucher + alamat tersimpan.
2. `@store` memvalidasi input, lalu **transaksi database** (`DB::beginTransaction`):
   - simpan/perbarui alamat ke `customer_addresses`,
   - buat `orders` (kode `GB-` + random),
   - buat `order_items` untuk tiap item,
   - minta **Snap Token** ke Midtrans,
   - simpan `payments`, lalu kosongkan cart + hapus voucher session.
3. `@notification` adalah **webhook**: Midtrans memanggil endpoint ini saat status pembayaran berubah → update `orders` + `payments`, kurangi stok, kirim email.
4. `@finish` & `@syncStatus` menyinkronkan status dari API Midtrans (untuk development yang tidak bisa terima webhook).

**Query (buat order dalam transaksi):**
```php
DB::beginTransaction();
try {
    $kodeOrder = 'GB-'.strtoupper(Str::random(10));
    $order = Order::create([
        'kode_order' => $kodeOrder, 'user_id' => Auth::id(), 'address_id' => $address->id,
        'subtotal' => (int) $subtotal, 'ongkir' => (int) $ongkir, 'diskon' => (int) $diskon,
        'total' => (int) $orderTotal, 'status' => 'pending', 'status_pembayaran' => 'pending',
    ]);
    foreach ($items as $item) {
        OrderItem::create(['order_id' => $order->id, 'product_id' => $item['id'],
            'nama_produk' => $item['name'], 'qty' => $item['qty'],
            'harga' => $item['price'], 'subtotal' => $item['price'] * $item['qty']]);
    }
    DB::commit();
} catch (\Throwable $e) { DB::rollBack(); }
```
```sql
START TRANSACTION;
INSERT INTO orders (kode_order, user_id, address_id, subtotal, ongkir, diskon, total, status, status_pembayaran) VALUES (...);
INSERT INTO order_items (order_id, product_id, nama_produk, qty, harga, subtotal) VALUES (...);
COMMIT;
```
**Query (webhook — update status dari Midtrans):**
```php
$order = Order::where('kode_order', $orderId)->firstOrFail();
$order->update(['status' => $orderStatus, 'status_pembayaran' => 'paid', 'paid_at' => now()]);
Payment::where('order_id', $order->id)->update(['status' => 'sukses', 'transaction_id' => $transactionId]);
$order->reduceProductStock(); // UPDATE products SET stok = stok - qty
```

---

### 8.11 Ongkos Kirim Otomatis (Raja Ongkir)

**Cara membangun:**
1. Buat service `RajaOngkirService` membungkus HTTP call ke API (header `key`, `timeout`).
2. `resolveDestinationId()` mencari ID tujuan dari kode pos (prioritas) atau nama kota.
3. `getCost()` menghitung ongkir dari `origin_id` toko ke tujuan untuk kurir jne/tiki/pos.
4. `ShippingController@cost` memanggil service ini dan mengembalikan JSON ke halaman checkout.

**Query (HTTP ke API):**
```php
// cari tujuan
Http::withHeaders(['key' => $apiKey])->get($baseUrl.'/destination/domestic-destination', ['search' => $keyword, 'limit' => 20]);
// hitung ongkir
Http::withHeaders(['key' => $apiKey])->asForm()->post($baseUrl.'/calculate/domestic-cost', [
    'origin' => $originId, 'destination' => $destinationId, 'weight' => $weightGram, 'courier' => $courier,
]);
```
> Tidak ada query ke database lokal di sini — datanya dari API. Hasil kosong ditangani (return `[]`) agar UI tidak error.

---

### 8.12 Buket Digital (5 Langkah → Simpan → Bagikan)

**Cara membangun:**
1. **5 halaman langkah** (`pick.flowers/grocery/card/message/theme`) — tiap pilihan disimpan sementara di `sessionStorage` browser (`gb_flowers`, `gb_greenery`, `gb_card_style`, `gb_recipient`, `gb_message`, `gb_sender`, `gb_theme`).
2. Di halaman **Preview**, data dikirim ke endpoint `bouquet.save` (AJAX) → server menyimpan ke tabel `digital_bouquets` dan membuat `slug` unik.
3. **Harga** dihitung dari jumlah bunga: Rp 4.000/bunga, maksimal Rp 25.000 (minimal 3 bunga).
4. Link berbagi (`/bouquet/{slug}`) bisa disalin; halaman ini **publik** agar penerima bisa membuka.
5. Jika login, buket tersimpan otomatis dan muncul di **Galeri Buket**.

**Query (validasi bunga harus ada di katalog admin):**
```php
$request->validate([
    'flower' => ['required', 'string', Rule::exists('bouquet_flowers', 'key')],
    'flowers.*' => ['string', Rule::exists('bouquet_flowers', 'key')],
]);
```
```sql
-- validasi exists
SELECT COUNT(*) FROM bouquet_flowers WHERE key = ?;
```
**Query (simpan buket):**
```php
$slug = Str::random(12);
DigitalBouquet::create([... , 'slug' => $slug, 'share_url' => url('/bouquet/'.$slug)]);
```
```sql
INSERT INTO digital_bouquets (user_id, slug, flower, flowers, recipient, message, sender, share_url) VALUES (...);
```
**Query (ambil untuk galeri & reveal publik):**
```php
DigitalBouquet::where('user_id', Auth::id())->latest()->paginate(12);   // galeri
DigitalBouquet::where('slug', $slug)->firstOrFail();                    // halaman publik
```
**Perhitungan harga:**
```php
// app/Models/DigitalBouquet.php
public static function priceForFlowerCount(int $count): int {
    return min(max(0, $count) * self::PRICE_PER_FLOWER, self::MAX_PRICE); // min 3 bunga
}
```

---

### 8.13 Pelacakan Pesanan + Upload Bukti Bayar

**Cara membangun:**
1. `OrderController@show` cari order **milik user** berdasarkan `kode_order`.
2. Upload bukti bayar menyimpan file ke storage `public`, memperbarui `payments` dan waktu kirim.
3. Alamat pengiriman dikelola penuh (tambah/ubah/hapus/utama) dengan `UserAddress`.

**Query:**
```php
$order = Order::where('kode_order', $kodeOrder)->where('user_id', Auth::id())
    ->with(['items.product', 'payment', 'address'])->firstOrFail();
```
```sql
SELECT * FROM orders WHERE kode_order = ? AND user_id = ? LIMIT 1;
UPDATE payments SET bukti_bayar = ?, bukti_dikirim_at = ? WHERE id = ?;
```

---

### 8.14 Notifikasi In-App

**Cara membangun:**
1. Tabel `notifications`; notifikasi dibuat saat status pesanan berubah.
2. `NotificationController` menampilkan daftar, menandai satu/semua dibaca.

**Query:**
```php
Auth::user()->notifications()->latest()->get();                 // daftar
Auth::user()->unreadNotifications()->count();                   // badge
Auth::user()->notifications()->whereNull('read_at')->update(['read_at' => now()]); // tandai semua
```
```sql
SELECT * FROM notifications WHERE notifiable_id = ? ORDER BY created_at DESC;
UPDATE notifications SET read_at = NOW() WHERE notifiable_id = ? AND read_at IS NULL;
```

---

### 8.15 Panel Admin & Super Admin

**Cara membangun:**
1. Semua controller admin memakai trait `ScopesToStore` agar data terbatas ke tokonya.
2. CRUD Produk (+ galeri gambar), Kategori, **Bunga Buket** (katalog bunga digital), Pelanggan.
3. Daftar Pesanan: ubah status, konfirmasi/tolak pembayaran.
4. Ulasan: setujui (`is_verified`), tandai unggulan (`is_featured`), balas (`admin_reply` + `replied_at`).
5. Super admin menambah pengelolaan admin & user (`AdminManagementController`, `UserManagementController`).

**Query (contoh: produk milik toko admin):**
```php
$products = $this->scopeToStore(Product::query())->latest()->paginate(12);
```
```sql
SELECT * FROM products WHERE store_id = ? ORDER BY created_at DESC LIMIT 12;
```
**Query (contoh: balas ulasan):**
```php
$review->update(['admin_reply' => $request->admin_reply, 'replied_at' => now()]);
```

---

### 8.16 Ganti Bahasa (Indonesia/English)

**Cara membangun:**
1. Route `/lang/{locale}` menyimpan pilihan bahasa ke `session('locale')`.
2. `app()->setLocale()` dipanggil agar `__('...')` di Blade memakai bahasa terpilih.
3. Teks di view dibungkus `{{ __('...') }}` supaya bisa diterjemahkan.

**Query:**
```php
session(['locale' => $locale]);
app()->setLocale($locale);
```

---

### 8.17 Kalimat Andalan Tiap Fitur (ringkas)

- **Keranjang:** "Cart saya buat lewat satu service. Tamu → session, login → tabel `carts`/`cart_items`. Saat login, isi session saya gabung ke DB."
- **Checkout:** "Pembuatan order saya bungkus dalam transaksi database. Kalau ada satu error, semua dibatalkan (`rollBack`) supaya data tidak setengah jadi."
- **Midtrans:** "Setelah order dibuat, saya minta Snap Token. Status pembayaran diperbarui lewat webhook; untuk lokal saya sediakan sinkronisasi manual dari API."
- **Ongkir:** "Ongkir dihitung dari API Raja Ongkir — cari ID tujuan dari kode pos, lalu hitung biaya kirim sesuai berat."
- **Buket digital:** "Tiap langkah disimpan dulu di `sessionStorage`, baru dikirim ke server saat preview. Harga dihitung otomatis per bunga, dibatasi maksimal 25 ribu."
- **Multi-toko:** "Admin hanya melihat data tokonya lewat trait `ScopesToStore`; super admin melihat semua."

---

*Dokumen ini dapat langsung dipakai sebagai catatan presenter. Bagian yang paling sering ditanyakan: Tutorial 2 (form pesan), Tutorial 4 (kelola bunga oleh admin), dan Bagian 7–8 (pembagian kerja + penjelasan query tiap fitur).*
