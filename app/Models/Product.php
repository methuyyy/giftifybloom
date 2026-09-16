<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'nama',
        'harga',
        'harga_coret',
        'stok',
        'deskripsi',
        'slug',
        'gambar_utama',
        'status',
        'berat_gram',
    ];

    protected $casts = [
        'harga'      => 'decimal:2',
        'harga_coret'=> 'decimal:2',
        'stok'       => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'id_product');
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'id_product');
    }

    public function customBukets(): BelongsToMany
    {
        return $this->belongsToMany(
            CustomBucket::class,
            'product_custom_bukets',
            'id_product',
            'id_custom_buket'
        );
    }
}