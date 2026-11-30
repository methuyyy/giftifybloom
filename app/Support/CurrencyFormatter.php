<?php

namespace App\Support;

use Illuminate\Support\Facades\App;

class CurrencyFormatter
{
    public function format(int|float|string|null $amount): string
    {
        $amount = (float) ($amount ?? 0);

        return App::getLocale() === 'en'
            ? 'IDR '.number_format($amount, 0, '.', ',')
            : 'Rp '.number_format($amount, 0, ',', '.');
    }
}
