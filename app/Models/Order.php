<?php

namespace App\Models;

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
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'ongkir'   => 'integer',
        'diskon'   => 'integer',
        'total'    => 'integer',
        'paid_at'  => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
