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

*Dokumen ini dapat langsung dipakai sebagai catatan presenter. Bagian yang paling sering ditanyakan: Tutorial 2 (form pesan) dan Tutorial 4 (kelola bunga oleh admin).*
