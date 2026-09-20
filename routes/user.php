<?php

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\User\AccountController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\DigitalBouquetController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\ShopController;
use App\Http\Controllers\User\WishlistController;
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
Route::get('/',            [HomeController::class, 'index'])->name('home');
Route::get('/shop',        [ShopController::class, 'index'])->name('shop');
Route::get('/about',       fn () => view('user.about'))->name('about');
Route::post('/contact',    [ContactController::class, 'send'])->name('contact.send');
Route::get('/cart',        [CartController::class, 'index'])->name('cart');

// ── Checkout (harus login) ────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/checkout',       [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout',      [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/payment/finish', [CheckoutController::class, 'finish'])->name('payment.finish');
    Route::post('/payment/sync',  [CheckoutController::class, 'syncStatus'])->name('payment.sync');
});

// ── Midtrans webhook (exclude CSRF) ──────────────────────
Route::post('/payment/notification', [CheckoutController::class, 'notification'])
    ->name('payment.notification')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/pick-flowers',fn () => view('user.pick-flowers'))->name('pick.flowers');
Route::get('/pick-grocery',fn () => view('user.pick-grocery'))->name('pick.grocery');
Route::get('/pick-card',   fn () => view('user.pick-card'))->name('pick.card');
Route::get('/pick-message',fn () => view('user.pick-message'))->name('pick.message');
Route::get('/pick-theme',  fn () => view('user.pick-theme'))->name('pick.theme');
Route::get('/bouquet/preview', fn () => view('user.bouquet-preview'))->name('bouquet.preview');

// ── Auth required ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/account',            [AccountController::class, 'index'])->name('account');
    Route::post('/account/profile',   [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/account/password',  [AccountController::class, 'updatePassword'])->name('account.password');
    Route::get('/dashboard',          fn () => view('user.welcome'))->name('dashboard');

    // Wishlist
    Route::post('/wishlist/toggle',         [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{productId}',  [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// ── Cart actions ──────────────────────────────────────
Route::post('/cart/add',          [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/buy-now',      [CartController::class, 'buyNow'])->name('cart.buy-now');
Route::post('/cart/remove/{id}',  [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}',  [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear',        [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/catatan',      [CartController::class, 'saveCatatan'])->name('cart.catatan');

// ── Product detail ────────────────────────────────────
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail');
