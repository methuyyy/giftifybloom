<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutVoucherTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_voucher_is_stored_in_session(): void
    {
        $user = User::factory()->create();
        $this->createPromotion('BLOOM10', 10);

        $response = $this->actingAs($user)
            ->post(route('checkout.voucher.apply'), ['kode_voucher' => 'BLOOM10']);

        $response->assertRedirect();
        $response->assertSessionHas('checkout_voucher', 'BLOOM10');
        $response->assertSessionHas('success');
    }

    public function test_invalid_voucher_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('checkout.voucher.apply'), ['kode_voucher' => 'TIDAKADA']);

        $response->assertRedirect();
        $response->assertSessionMissing('checkout_voucher');
        $response->assertSessionHas('error');
    }

    public function test_checkout_applies_voucher_discount_to_order_total(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(100000);
        $this->createPromotion('BLOOM10', 10);

        $this->actingAs($user);
        app(CartService::class)->add($product->id, 1);

        $this->post(route('checkout.voucher.apply'), ['kode_voucher' => 'BLOOM10']);

        $this->post(route('checkout.store'), [
            'nama' => 'Budi Santoso',
            'no_hp' => '08123456789',
            'alamat' => 'Jl. Mawar No. 1',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta',
            'shipping' => 'pickup',
            'payment_method' => 'transfer',
        ])->assertOk();

        $order = Order::firstOrFail();
        $this->assertSame(10000, $order->diskon);
        $this->assertSame(90000, $order->total);
    }

    private function createProduct(int $harga): Product
    {
        $category = Category::create([
            'nama' => 'Buket Spesial',
            'slug' => 'buket-spesial',
            'is_aktif' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'nama' => 'Anggrek Premium',
            'slug' => 'anggrek-premium',
            'harga' => $harga,
            'stok' => 10,
            'status' => 'aktif',
        ]);
    }

    private function createPromotion(string $kode, int $diskon): Promotion
    {
        return Promotion::create([
            'nama' => 'Promo '.$kode,
            'slug' => Str::slug('promo-'.$kode),
            'diskon' => $diskon,
            'kode_voucher' => $kode,
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'is_aktif' => true,
        ]);
    }
}
