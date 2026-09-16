<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCustomBuket extends Model
{
    protected $fillable = [
        'id_product',
        'id_custom_buket',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_product');
    }

    public function customBuket(): BelongsTo
    {
        return $this->belongsTo(CustomBucket::class, 'id_custom_buket');
    }
}