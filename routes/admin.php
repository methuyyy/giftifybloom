<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

// ── Admin Auth (no middleware) ────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
});

// ── Admin Protected ───────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/',           [DashboardController::class, 'index'])->name('dashboard');

        // Products CRUD
        Route::resource('products', ProductController::class)->except(['show']);

        // Categories CRUD
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Customers CRUD (role=user)
        Route::resource('customers', CustomerController::class);

        Route::get('/orders',          [OrderController::class, 'index'])->name('orders');
        Route::get('/orders/{order}',  [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/reports',    [DashboardController::class, 'reports'])->name('reports');
        Route::get('/settings',   [DashboardController::class, 'settings'])->name('settings');
        Route::get('/reviews',    [DashboardController::class, 'reviews'])->name('reviews');
        Route::get('/promotions', [DashboardController::class, 'promotions'])->name('promotions');
        Route::get('/messages',   [MessageController::class, 'index'])->name('messages');
        Route::get('/messages/{message}',   [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/reply',   [MessageController::class, 'reply'])->name('messages.reply');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/payments',   [DashboardController::class, 'payments'])->name('payments');
        Route::get('/delivery',   [DashboardController::class, 'delivery'])->name('delivery');
    });
