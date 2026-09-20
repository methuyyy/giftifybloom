<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /** Total semua item */
    public function total(): float
    {
        return $this->items->sum(fn ($i) => $i->subtotal());
    }

    /** Jumlah qty keseluruhan */
    public function totalQty(): int
    {
        return $this->items->sum('qty');
    }

    /** Ambil atau buat cart aktif milik user */
    public static function forUser(int $userId): self
    {
        return self::firstOrCreate(['user_id' => $userId]);
    }
}
