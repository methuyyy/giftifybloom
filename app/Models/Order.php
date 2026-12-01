<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'kode_order',
        'user_id',
        'address_id',
        'subtotal',
        'ongkir',
        'diskon',
        'total',
        'status',
        'catatan',
        'metode_pembayaran',
        'paid_at',
        'kurir',
        'resi',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'ongkir' => 'integer',
        'diskon' => 'integer',
        'total' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(CustomerAddress::class, 'address_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Batasi pesanan ke toko tertentu (berdasarkan produk pada item pesanannya).
     * Null berarti tanpa batasan (super admin).
     */
    public function scopeForStore(Builder $query, ?int $storeId): Builder
    {
        if ($storeId === null) {
            return $query;
        }

        return $query->whereHas('items.product', fn (Builder $q) => $q->where('store_id', $storeId));
    }

    /** Label status pesanan untuk ditampilkan ke user. */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Bayar',
            'processing' => 'Diproses',
            'shipping' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Kurangi stok tiap produk sesuai qty pada item pesanan ini.
     * Dipanggil sekali saat pembayaran pesanan berhasil.
     */
    public function reduceProductStock(): void
    {
        $this->loadMissing('items');

        foreach ($this->items as $item) {
            if ($item->product_id === null) {
                continue;
            }

            $product = Product::find($item->product_id);

            if ($product === null || $product->stok <= 0) {
                continue;
            }

            // Batasi agar stok tidak pernah jadi minus.
            $product->decrement('stok', min($item->qty, $product->stok));
        }
    }
}
