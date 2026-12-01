<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalBouquet extends Model
{
    /** Harga per bunga yang dipilih (Rupiah). */
    public const PRICE_PER_FLOWER = 4000;

    /** Harga maksimal sebuah buket digital (Rupiah). */
    public const MAX_PRICE = 25000;

    /** Jumlah minimal bunga yang harus dipilih. */
    public const MIN_FLOWERS = 3;

    /** Latar belakang (CSS gradient) untuk tiap tema buket. */
    public const THEME_BACKGROUNDS = [
        'soft-blush' => 'linear-gradient(135deg, #fce4ec, #f8bbd0, #fce4ec)',
        'midnight-garden' => 'linear-gradient(135deg, #1a1a2e, #16213e, #0f3460)',
        'golden-hour' => 'linear-gradient(135deg, #fff8e1, #ffe082, #ffcc02)',
        'lavender-dream' => 'linear-gradient(135deg, #ede7f6, #d1c4e9, #b39ddb)',
        'spring-meadow' => 'linear-gradient(135deg, #e8f5e9, #c8e6c9, #a5d6a7)',
        'starlit-night' => 'linear-gradient(135deg, #0d1b2a, #1b2838, #2d3a4a)',
        'rose-mist' => 'linear-gradient(135deg, #fce4ec, #f48fb1, #e91e8c)',
        'ocean-breeze' => 'linear-gradient(135deg, #e0f7fa, #80deea, #26c6da)',
        'sunset-glow' => 'linear-gradient(135deg, #fff3e0, #ffcc80, #ff8a65)',
        'cherry-blossom' => 'linear-gradient(135deg, #fce4ec, #f8bbd0, #f48fb1)',
    ];

    /** Latar belakang bawaan bila tema belum ditentukan. */
    public const DEFAULT_THEME_BACKGROUND = '#4dd0e1';

    /** Latar belakang (CSS gradient) untuk tema tertentu. */
    public static function themeBackground(?string $theme): string
    {
        return self::THEME_BACKGROUNDS[$theme] ?? self::DEFAULT_THEME_BACKGROUND;
    }

    protected $fillable = [
        'user_id',
        'slug',
        'flower',
        'flowers',
        'flower_img',
        'greenery',
        'card_style',
        'theme',
        'recipient',
        'message',
        'sender',
        'share_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung harga buket digital dari jumlah bunga yang dipilih.
     * Aturan: Rp 4.000 per bunga, dibatasi maksimal Rp 25.000.
     * Contoh: 3 bunga = Rp 12.000, memilih semua bunga = Rp 25.000.
     */
    public static function priceForFlowerCount(int $count): int
    {
        return min(max(0, $count) * self::PRICE_PER_FLOWER, self::MAX_PRICE);
    }

    /** Jumlah bunga yang dipilih pada buket ini. */
    public function flowerCount(): int
    {
        $flowers = $this->flowers ?: ($this->flower ? [$this->flower] : []);

        return max(1, count($flowers));
    }

    /** Harga buket ini (Rupiah). */
    public function price(): int
    {
        return self::priceForFlowerCount($this->flowerCount());
    }

    protected function casts(): array
    {
        return [
            'flowers' => 'array',
        ];
    }
}
