<?php

namespace Tests\Feature;

use App\Support\CurrencyFormatter;
use Tests\TestCase;

class LocaleSwitcherTest extends TestCase
{
    public function test_a_supported_locale_is_saved_in_the_session(): void
    {
        $response = $this->from('/shop')->get(route('lang.switch', 'en'));

        $response
            ->assertRedirect('/shop')
            ->assertSessionHas('locale', 'en');
    }

    public function test_currency_uses_the_selected_locale_format(): void
    {
        app()->setLocale('id');
        $formatter = app(CurrencyFormatter::class);

        $this->assertSame('Rp 150.000', $formatter->format(150000));

        app()->setLocale('en');

        $this->assertSame('IDR 150,000', $formatter->format(150000));
    }
}
