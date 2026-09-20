<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'qty',
        'harga_saat_tambah',
    ];

    protected $casts = [
        'qty'               => 'integer',
        'harga_saat_tambah' => 'decimal:2',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Subtotal baris ini */
    public function subtotal(): float
    {
        return (float) $this->harga_saat_tambah * $this->qty;
    }
}
