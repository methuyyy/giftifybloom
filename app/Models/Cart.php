<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'id_user',
        'id_product',
        'jumlah',
        'total_harga',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'total_harga' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_product');
    }

    public function customBuckets(): HasMany
    {
        return $this->hasMany(CustomBucket::class, 'id_cart');
    }
}