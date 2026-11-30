<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'kode_payment',
        'order_id',
        'user_id',
        'jumlah',
        'metode',
        'status',
        'transaction_id',
        'snap_token',
        'paid_at',
        'bukti_bayar',
        'bukti_dikirim_at',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'paid_at' => 'datetime',
        'bukti_dikirim_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
