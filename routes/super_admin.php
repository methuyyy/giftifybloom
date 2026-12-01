<?php

use App\Http\Controllers\Admin\BouquetFlowerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\SuperAdmin\AdminManagementController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\UserManagementController;
use Illuminate\Support\Facades\Route;

// ── Super Admin Protected ──────────────────────────────
Route::prefix('super-admin')
    ->name('super_admin.')
    ->middleware(['super_admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Admin (Khusus Super Admin)
        Route::resource('admins', AdminManagementController::class)->except(['show']);

        // Manajemen User / Pelanggan (Khusus Super Admin)
        Route::resource('users', UserManagementController::class);

        // Operasional Toko (Lengkap layaknya Admin)
        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');
        Route::post('products/{product}/images', [ProductController::class, 'storeImage'])->name('products.images.store');
        Route::post('products/{product}/images/{image}/replace', [ProductController::class, 'replaceImage'])->name('products.images.replace');
        Route::post('products/{product}/images/{image}/thumbnail', [ProductController::class, 'setThumbnail'])->name('products.images.thumbnail');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Bunga Digital Bouquet
        Route::resource('bouquet-flowers', BouquetFlowerController::class)
            ->except(['show'])
            ->parameters(['bouquet-flowers' => 'bouquetFlower']);

        Route::get('/orders', [OrderController::class, 'index'])->name('orders');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::get('/reviews', [AdminDashboardController::class, 'reviews'])->name('reviews');
        Route::get('/promotions', [AdminDashboardController::class, 'promotions'])->name('promotions');
        Route::get('/messages', [MessageController::class, 'index'])->name('messages');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/payments', [AdminDashboardController::class, 'payments'])->name('payments');
        Route::get('/delivery', [AdminDashboardController::class, 'delivery'])->name('delivery');
    });
