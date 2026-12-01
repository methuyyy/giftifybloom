<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BouquetFlower;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 4 produk terlaris (paling banyak dibeli) yang stoknya masih tersedia,
        // beserta gambar thumbnail. Pembelian dihitung dari pesanan yang tidak dibatalkan.
        $products = Product::active()->with(['images' => function ($q) {
            $q->orderBy('urutan');
        }, 'category'])
            ->withSum(['orderItems as total_terjual' => function ($q) {
                $q->whereHas('order', function ($order) {
                    $order->whereNotIn('status', ['pending', 'cancelled']);
                });
            }], 'qty')
            ->where('stok', '>', 0)
            ->orderByDesc('total_terjual')
            ->latest()
            ->take(4)
            ->get();

        // Kategori aktif untuk lingkaran kategori interaktif di landing
        $categories = Category::where('is_aktif', true)->orderBy('nama')->get();

        // Pengaturan tampilan landing yang dikelola dari panel admin
        $settings = Setting::getMany([
            'hero_title',
            'hero_subtitle',
            'hero_cta_text',
            'show_categories',
            'show_howitworks',
            'show_digital_flowers',
        ]);

        // Promo/event yang sedang berlangsung
        $activePromotions = Promotion::active()->latest()->get();

        // 3 ulasan pilihan admin untuk ditampilkan di landing
        $featuredReviews = Review::with(['product', 'user'])
            ->where('is_featured', true)
            ->where('is_verified', true)
            ->latest()
            ->take(3)
            ->get();

        // Katalog bunga digital yang dikelola admin — dipakai section "Digital Flowers"
        $digitalFlowers = BouquetFlower::query()->active()->ordered()->get();

        return view('user.welcome', compact(
            'products',
            'categories',
            'settings',
            'activePromotions',
            'featuredReviews',
            'digitalFlowers',
        ));
    }
}
