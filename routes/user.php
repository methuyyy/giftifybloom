<?php

use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\ContactController;
use Illuminate\Support\Facades\Route;

// ── Language switcher ────────────────────────────────
Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['id', 'en'])) {
        $locale = 'id';
    }
    session(['locale' => $locale]);
    return redirect()->back()->withHeaders(['Cache-Control' => 'no-store']);
})->name('lang.switch');

// ── Auth ─────────────────────────────────────────────
Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',   [LoginController::class, 'login'])->name('login.post');
Route::post('/logout',  [LoginController::class, 'logout'])->name('logout');

Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// ── Public pages ──────────────────────────────────────
Route::get('/',            fn () => view('user.welcome'))->name('home');
Route::get('/shop',        fn () => view('user.shop'))->name('shop');
Route::get('/about',       fn () => view('user.about'))->name('about');
Route::post('/contact',    [ContactController::class, 'send'])->name('contact.send');
Route::get('/cart',        fn () => view('user.cart'))->name('cart');
Route::get('/checkout',    fn () => view('user.checkout'))->name('checkout');
Route::get('/pick-flowers',fn () => view('user.pick-flowers'))->name('pick.flowers');
Route::get('/pick-grocery',fn () => view('user.pick-grocery'))->name('pick.grocery');
Route::get('/pick-card',   fn () => view('user.pick-card'))->name('pick.card');
Route::get('/pick-message',fn () => view('user.pick-message'))->name('pick.message');
Route::get('/pick-theme',  fn () => view('user.pick-theme'))->name('pick.theme');
Route::get('/bouquet/preview', fn () => view('user.bouquet-preview'))->name('bouquet.preview');

// ── Auth required ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/account', fn () => view('user.account'))->name('account');
    Route::get('/dashboard', fn () => view('user.welcome'))->name('dashboard');
});

// ── Cart actions ──────────────────────────────────────
Route::post('/cart/add',         [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/buy-now',     [CartController::class, 'buyNow'])->name('cart.buy-now');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear',       [CartController::class, 'clear'])->name('cart.clear');

// ── Product detail ────────────────────────────────────
Route::get('/product/{id}', function ($id) {
    $catalogue = [
        1 => [
            'id' => 1, 'name' => 'Blooming Bouquet Gift Box',
            'price' => 890000, 'original_price' => 1200000,
            'rating' => 4.5, 'review_count' => 32, 'stock' => 12,
            'tag' => 'Bouquet', 'img' => 'buket_1.png',
            'gallery' => ['buket_1.png','buket_2.png','buket_3.png','buket_4.png'],
            'description' => 'A beautifully curated hand gift box bursting with fresh blooms 🌸 — perfect for every occasion!',
        ],
        2 => [
            'id' => 2, 'name' => 'Rose Bloom Gift Set',
            'price' => 650000, 'original_price' => null,
            'rating' => 4.0, 'review_count' => 18, 'stock' => 8,
            'tag' => 'Gift Set', 'img' => 'buket_2.png',
            'gallery' => ['buket_2.png','buket_1.png','buket_5.png','buket_6.png'],
            'description' => 'A classic rose bloom gift set, handcrafted with the finest seasonal roses. 🌹',
        ],
        3 => [
            'id' => 3, 'name' => 'Sunshine Daisy Bouquet',
            'price' => 720000, 'original_price' => null,
            'rating' => 5.0, 'review_count' => 45, 'stock' => 5,
            'tag' => 'Bouquet', 'img' => 'buket_3.png',
            'gallery' => ['buket_3.png','buket_4.png','buket_1.png','buket_2.png'],
            'description' => 'Bright sunflowers and cheerful daisies arranged in a stunning bouquet. 🌻🌼',
        ],
        4 => [
            'id' => 4, 'name' => 'Green Garden Succulent',
            'price' => 540000, 'original_price' => null,
            'rating' => 4.5, 'review_count' => 22, 'stock' => 15,
            'tag' => 'Succulent', 'img' => 'buket_4.png',
            'gallery' => ['buket_4.png','buket_5.png','buket_6.png','buket_3.png'],
            'description' => 'A curated collection of lush succulents and tropical greens. 🌿',
        ],
        5 => [
            'id' => 5, 'name' => 'Lavender Dream Bouquet',
            'price' => 780000, 'original_price' => 950000,
            'rating' => 4.5, 'review_count' => 29, 'stock' => 7,
            'tag' => 'Bouquet', 'img' => 'buket_5.png',
            'gallery' => ['buket_5.png','buket_6.png','buket_1.png','buket_2.png'],
            'description' => 'Soft lavender and purple blooms crafted into a dreamy bouquet. 💜',
        ],
    ];

    $product = $catalogue[$id] ?? $catalogue[1];
    $related = collect($catalogue)
        ->filter(fn($p) => $p['id'] !== $product['id'])
        ->take(4)->values()->toArray();

    return view('user.product-detail', compact('product', 'related'));
})->name('product.detail');
