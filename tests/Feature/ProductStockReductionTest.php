<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductStockReductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirming_payment_reduces_stock_by_the_purchased_quantity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct(10);
        $payment = $this->createOrderWithPayment($customer, $product, 3);

        $this->actingAs($admin)
            ->post(route('admin.payments.confirm', $payment))
            ->assertRedirect();

        $this->assertSame(7, $product->fresh()->stok);
    }

    public function test_stock_is_only_reduced_once_for_the_same_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct(10);
        $payment = $this->createOrderWithPayment($customer, $product, 3);

        $this->actingAs($admin)->post(route('admin.payments.confirm', $payment));
        $this->actingAs($admin)->post(route('admin.payments.confirm', $payment));

        $this->assertSame(7, $product->fresh()->stok);
    }

    public function test_stock_never_drops_below_zero(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct(2);
        $payment = $this->createOrderWithPayment($customer, $product, 5);

        $this->actingAs($admin)->post(route('admin.payments.confirm', $payment));

        $this->assertSame(0, $product->fresh()->stok);
    }

    private function createProduct(int $stok): Product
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
            'harga' => 150000,
            'stok' => $stok,
            'status' => 'aktif',
        ]);
    }

    private function createOrderWithPayment(User $customer, Product $product, int $qty): Payment
    {
        $order = Order::create([
            'kode_order' => 'ORD-'.Str::upper(Str::random(10)),
            'user_id' => $customer->id,
            'status' => 'pending',
            'status_pembayaran' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'nama_produk' => $product->nama,
            'qty' => $qty,
            'harga' => $product->harga,
            'subtotal' => (int) $product->harga * $qty,
        ]);

        return Payment::create([
            'kode_payment' => 'PAY-'.Str::upper(Str::random(10)),
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'jumlah' => (int) $product->harga * $qty,
            'metode' => 'transfer',
            'status' => 'pending',
        ]);
    }
}
