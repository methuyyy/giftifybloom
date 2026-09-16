<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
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
        Route::get('/products',   [DashboardController::class, 'products'])->name('products');
        Route::get('/orders',     [DashboardController::class, 'orders'])->name('orders');
        Route::get('/users',      [DashboardController::class, 'users'])->name('users');
        Route::get('/categories', [DashboardController::class, 'categories'])->name('categories');
        Route::get('/reports',    [DashboardController::class, 'reports'])->name('reports');
        Route::get('/settings',   [DashboardController::class, 'settings'])->name('settings');
        Route::get('/reviews',    [DashboardController::class, 'reviews'])->name('reviews');
        Route::get('/promotions', [DashboardController::class, 'promotions'])->name('promotions');
        Route::get('/messages',   [DashboardController::class, 'messages'])->name('messages');
        Route::get('/payments',   [DashboardController::class, 'payments'])->name('payments');
        Route::get('/delivery',   [DashboardController::class, 'delivery'])->name('delivery');
    });
