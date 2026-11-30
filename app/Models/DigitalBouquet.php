<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalBouquet extends Model
{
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

    protected function casts(): array
    {
        return [
            'flowers' => 'array',
        ];
    }
}
