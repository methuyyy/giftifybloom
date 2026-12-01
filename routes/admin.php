<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BouquetFlowerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromotionsController;
use App\Http\Controllers\Admin\ReviewsController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

// ── Admin Auth (no middleware) ────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ── Admin Protected ───────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Products CRUD
        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');
        Route::post('products/{product}/images', [ProductController::class, 'storeImage'])->name('products.images.store');
        Route::post('products/{product}/images/{image}/replace', [ProductController::class, 'replaceImage'])->name('products.images.replace');
        Route::post('products/{product}/images/{image}/thumbnail', [ProductController::class, 'setThumbnail'])->name('products.images.thumbnail');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

        // Categories CRUD
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Bunga Digital Bouquet — admin toko bisa menambah/mengubah katalog bunga
        Route::resource('bouquet-flowers', BouquetFlowerController::class)
            ->except(['show'])
            ->parameters(['bouquet-flowers' => 'bouquetFlower']);

        // Customers CRUD (role=user)
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::post('/customers/{customer}/status', [CustomerController::class, 'setAccountStatus'])->name('customers.status');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/payments/{payment}/confirm', [OrderController::class, 'confirmPayment'])->name('payments.confirm');
        Route::post('/payments/{payment}/reject', [OrderController::class, 'rejectPayment'])->name('payments.reject');
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/reset', [SettingsController::class, 'reset'])->name('settings.reset');
        // Reviews — kelola & pilih ulasan untuk landing
        Route::get('/reviews', [ReviewsController::class, 'index'])->name('reviews');
        Route::post('/reviews/{review}/feature', [ReviewsController::class, 'toggleFeatured'])->name('reviews.feature');
        Route::post('/reviews/{review}/approve', [ReviewsController::class, 'toggleApproved'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [ReviewsController::class, 'destroy'])->name('reviews.destroy');
        Route::post('/reviews/{review}/reply', [ReviewsController::class, 'reply'])->name('reviews.reply');
        Route::delete('/reviews/{review}/reply', [ReviewsController::class, 'deleteReply'])->name('reviews.reply.delete');

        // Promotions / Event — CRUD
        Route::resource('promotions', PromotionsController::class)->except(['show']);
        Route::get('/messages', [MessageController::class, 'index'])->name('messages');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/payments', [DashboardController::class, 'payments'])->name('payments');
        Route::get('/delivery', [DashboardController::class, 'delivery'])->name('delivery');
    });
