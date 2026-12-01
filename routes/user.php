<?php

use App\Http\Controllers\ShippingController;
use App\Http\Controllers\User\AccountController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\DigitalBouquetController;
use App\Http\Controllers\User\EmailVerificationController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\PasswordResetController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\User\ShopController;
use App\Http\Controllers\User\StoreController;
use App\Http\Controllers\User\WishlistController;
use App\Models\BouquetFlower;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

// ── Language switcher ────────────────────────────────
Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['id', 'en'])) {
        $locale = 'id';
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);

    return redirect()->back()
        ->withHeaders(['Cache-Control' => 'no-store, no-cache, must-revalidate']);
})->name('lang.switch');

// ── Auth ─────────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// ── Lupa / reset password ────────────────────────────
Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

// ── Verifikasi email ─────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
});

// ── Public pages (pengunjung hanya bisa melihat tampilan) ─
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', fn () => view('user.about'))->name('about');

// Halaman publik profil toko (marketplace multi-toko)
Route::get('/toko/{username}', [StoreController::class, 'show'])->name('store.show');

// Halaman shop & form kontak hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop');
    Route::get('/shop/digital', [ShopController::class, 'digitalFlowers'])->name('shop.digital');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
});

Route::get('/cart', [CartController::class, 'index'])->name('cart');

// ── Checkout (harus login, dilarang untuk admin) ──────────
Route::middleware(['auth', 'block.admin'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/payment/finish', [CheckoutController::class, 'finish'])->name('payment.finish');
    Route::post('/payment/sync', [CheckoutController::class, 'syncStatus'])->name('payment.sync');
    Route::post('/checkout/voucher', [CheckoutController::class, 'applyVoucher'])->name('checkout.voucher.apply');
    Route::delete('/checkout/voucher', [CheckoutController::class, 'removeVoucher'])->name('checkout.voucher.remove');
});

// ── Raja Ongkir shipping (bisa diakses publik, data tidak sensitif) ─────────
Route::prefix('shipping')->name('shipping.')->group(function () {
    Route::post('/cost', [ShippingController::class, 'cost'])->name('cost');
    Route::get('/lookup-postal', [ShippingController::class, 'lookupPostal'])->name('lookup-postal');
});

// ── Midtrans webhook (exclude CSRF) ──────────────────────
Route::post('/payment/notification', [CheckoutController::class, 'notification'])
    ->name('payment.notification')
    ->withoutMiddleware([VerifyCsrfToken::class]);
// ── Buket digital: hanya untuk pengguna yang sudah login ─
Route::middleware('auth')->group(function () {
    Route::get('/pick-flowers', fn () => view('user.pick-flowers', [
        'flowers' => BouquetFlower::query()->active()->ordered()->get(),
    ]))->name('pick.flowers');
    Route::get('/pick-grocery', fn () => view('user.pick-grocery'))->name('pick.grocery');
    Route::get('/pick-card', fn () => view('user.pick-card'))->name('pick.card');
    Route::get('/pick-message', fn () => view('user.pick-message'))->name('pick.message');
    Route::get('/pick-theme', fn () => view('user.pick-theme'))->name('pick.theme');
    Route::get('/bouquet/preview', fn () => view('user.bouquet-preview', [
        'flowerImages' => BouquetFlower::imageUrlMap(),
    ]))->name('bouquet.preview');
});

// Halaman reveal buket tetap publik (dibuka penerima lewat link)
Route::get('/bouquet/{slug}', [DigitalBouquetController::class, 'show'])->name('bouquet.show');

// ── Auth required ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::post('/account/photo', [AccountController::class, 'updatePhoto'])->name('account.photo');
    Route::delete('/account/photo', [AccountController::class, 'deletePhoto'])->name('account.photo.delete');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Digital bouquet gallery
    Route::get('/bouquet-gallery', [DigitalBouquetController::class, 'index'])->name('bouquet.gallery');
    Route::post('/bouquet', [DigitalBouquetController::class, 'save'])->name('bouquet.save');
    Route::post('/bouquet/buy', [DigitalBouquetController::class, 'buy'])->name('bouquet.buy')->middleware('block.admin');
    Route::delete('/bouquet/{slug}', [DigitalBouquetController::class, 'destroy'])->name('bouquet.destroy');

    // Upload bukti bayar
    Route::post('/orders/{kodeOrder}/bukti-bayar', [AccountController::class, 'uploadBuktiBayar'])->name('account.bukti-bayar');

    // Detail / pelacakan pesanan
    Route::get('/orders/{kodeOrder}', [OrderController::class, 'show'])->name('orders.show');

    // Notifikasi in-app
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Alamat pengiriman
    Route::post('/account/addresses', [AccountController::class, 'storeAddress'])->name('account.address.store');
    Route::put('/account/addresses/{address}', [AccountController::class, 'updateAddress'])->name('account.address.update');
    Route::delete('/account/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('account.address.destroy');
    Route::patch('/account/addresses/{address}/default', [AccountController::class, 'setDefaultAddress'])->name('account.address.default');

    // Wishlist
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{productId}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// ── Cart actions ──────────────────────────────────────
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add')->middleware('block.admin');
Route::post('/cart/buy-now', [CartController::class, 'buyNow'])->name('cart.buy-now')->middleware('block.admin');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/catatan', [CartController::class, 'saveCatatan'])->name('cart.catatan');

// ── Product detail ────────────────────────────────────
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail')->middleware('auth');
Route::post('/product/{id}/review', [ProductController::class, 'storeReview'])->name('product.review')->middleware('auth');
