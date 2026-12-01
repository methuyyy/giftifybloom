<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Membatasi data admin ke toko miliknya (multi-toko seperti akun toko e-commerce).
 * Super admin tidak dibatasi (currentStoreId() = null).
 */
trait ScopesToStore
{
    /**
     * ID toko milik admin yang sedang login. Null untuk super admin.
     */
    protected function currentStoreId(): ?int
    {
        return Auth::user()?->storeId();
    }

    /**
     * Batasi query ke toko admin (dilewati bila super admin / tanpa toko).
     */
    protected function scopeToStore(Builder $query, string $column = 'store_id'): Builder
    {
        $storeId = $this->currentStoreId();

        if ($storeId === null) {
            return $query;
        }

        return $query->where($column, $storeId);
    }

    /**
     * Pastikan model milik toko admin; 404 bila bukan (mencegah akses lintas toko).
     */
    protected function ensureOwnedByStore(?Model $model): void
    {
        if ($model === null) {
            abort(404);
        }

        $storeId = $this->currentStoreId();

        if ($storeId !== null && (int) $model->store_id !== $storeId) {
            abort(404);
        }
    }

    /**
     * Pastikan pesanan berisi produk toko admin; 404 bila bukan.
     */
    protected function ensureOrderOwnedByStore(?Order $order): void
    {
        if ($order === null) {
            abort(404);
        }

        $storeId = $this->currentStoreId();

        if ($storeId === null) {
            return;
        }

        $ownsItem = $order->items()
            ->whereHas('product', fn (Builder $query) => $query->where('store_id', $storeId))
            ->exists();

        abort_unless($ownsItem, 404);
    }

    /**
     * Pastikan pembayaran terkait pesanan toko admin; 404 bila bukan.
     */
    protected function ensurePaymentOwnedByStore(?Payment $payment): void
    {
        if ($payment === null) {
            abort(404);
        }

        $storeId = $this->currentStoreId();

        if ($storeId === null) {
            return;
        }

        $this->ensureOrderOwnedByStore($payment->order);
    }
}
