<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BouquetFlower extends Model
{
    protected $fillable = [
        'store_id',
        'key',
        'label',
        'image',
        'urutan',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_aktif', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('label');
    }

    /**
     * URL publik gambar bunga.
     */
    public function imageUrl(): string
    {
        return asset($this->image);
    }

    /**
     * Peta key => URL gambar untuk seluruh bunga aktif.
     *
     * @return array<string, string>
     */
    public static function imageUrlMap(): array
    {
        return static::query()
            ->active()
            ->ordered()
            ->pluck('image', 'key')
            ->map(fn (string $image): string => asset($image))
            ->all();
    }

    /**
     * Peta key => path gambar relatif untuk seluruh bunga aktif.
     *
     * @return array<string, string>
     */
    public static function imagePathMap(): array
    {
        return static::query()
            ->active()
            ->ordered()
            ->pluck('image', 'key')
            ->all();
    }
}
