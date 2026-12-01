<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_own_order_tracking_page(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $this->actingAs($customer)
            ->get(route('orders.show', $order->kode_order))
            ->assertOk()
            ->assertSee($order->kode_order)
            ->assertSee($order->items->first()->nama_produk);
    }

    public function test_user_cannot_view_another_users_order(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($owner);

        $this->actingAs($other)
            ->get(route('orders.show', $order->kode_order))
            ->assertNotFound();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $this->get(route('orders.show', $order->kode_order))
            ->assertRedirect(route('login'));
    }

    private function createOrder(User $customer): Order
    {
        $category = Category::create([
            'nama' => 'Buket Spesial',
            'slug' => 'buket-spesial',
            'is_aktif' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'nama' => 'Buket Mawar Merah',
            'slug' => 'buket-mawar-merah',
            'harga' => 150000,
            'stok' => 10,
            'status' => 'aktif',
        ]);

        $order = Order::create([
            'kode_order' => 'GB-'.Str::upper(Str::random(10)),
            'user_id' => $customer->id,
            'status' => 'shipping',
            'status_pembayaran' => 'paid',
            'kurir' => 'jne',
            'resi' => 'JNE123456789',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'nama_produk' => $product->nama,
            'qty' => 1,
            'harga' => $product->harga,
            'subtotal' => (int) $product->harga,
        ]);

        return $order->load('items');
    }
}
