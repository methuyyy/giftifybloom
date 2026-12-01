<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promotion extends Model
{
    protected $fillable = [
        'store_id',
        'nama',
        'slug',
        'deskripsi',
        'diskon',
        'kode_voucher',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_aktif',
        'gambar',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_aktif' => 'boolean',
        'diskon' => 'integer',
    ];

    /** Promo yang sedang berlangsung hari ini. */
    public function scopeActive(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_aktif', true)
            ->where('tanggal_mulai', '<=', $today)
            ->where('tanggal_selesai', '>=', $today);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function isOngoing(): bool
    {
        return $this->is_aktif
            && $this->tanggal_mulai?->lte(now())
            && $this->tanggal_selesai?->gte(now());
    }
}
