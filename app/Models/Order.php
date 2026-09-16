<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'id_user',
        'id_address',
        'subtotal',
        'pengiriman',
        'total',
        'invoice',
        'status_order',
        'status_pembayaran',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'pengiriman' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'id_address');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'id_order');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'id_order');
    }
}