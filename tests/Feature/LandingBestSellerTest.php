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

class LandingBestSellerTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_only_shows_the_four_most_purchased_products(): void
    {
        $category = $this->createCategory();
        $customer = User::factory()->create(['role' => 'customer']);

        $sales = [
            'Anggrek Premium' => 9,
            'Peony Ungu' => 7,
            'Krisan Emas' => 5,
            'Sedap Malam' => 3,
            'Kaktus Mini' => 1,
        ];

        foreach ($sales as $nama => $qty) {
            $this->recordSales($customer, $this->createProduct($nama, $category->id), $qty);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Anggrek Premium')
            ->assertSee('Peony Ungu')
            ->assertSee('Krisan Emas')
            ->assertSee('Sedap Malam')
            ->assertDontSee('Kaktus Mini');
    }

    public function test_landing_page_ignores_pending_and_cancelled_orders(): void
    {
        $category = $this->createCategory();
        $customer = User::factory()->create(['role' => 'customer']);

        $sales = [
            'Anggrek Premium' => 8,
            'Peony Ungu' => 6,
            'Krisan Emas' => 4,
            'Sedap Malam' => 2,
        ];

        foreach ($sales as $nama => $qty) {
            $this->recordSales($customer, $this->createProduct($nama, $category->id), $qty);
        }

        $neverPaid = $this->createProduct('Kaktus Mini', $category->id);
        $this->recordSales($customer, $neverPaid, 20, 'pending');
        $this->recordSales($customer, $neverPaid, 20, 'cancelled');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Kaktus Mini');
    }

    public function test_landing_page_excludes_products_that_are_out_of_stock(): void
    {
        $category = $this->createCategory();
        $customer = User::factory()->create(['role' => 'customer']);

        $this->recordSales($customer, $this->createProduct('Anggrek Premium', $category->id), 5);

        $soldOut = $this->createProduct('Kaktus Mini', $category->id, 0);
        $this->recordSales($customer, $soldOut, 30);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Anggrek Premium')
            ->assertDontSee('Kaktus Mini');
    }

    private function createCategory(): Category
    {
        return Category::create([
            'nama' => 'Buket Spesial',
            'slug' => 'buket-spesial',
            'is_aktif' => true,
        ]);
    }

    private function createProduct(string $nama, int $categoryId, int $stok = 10): Product
    {
        return Product::create([
            'category_id' => $categoryId,
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'harga' => 150000,
            'stok' => $stok,
            'status' => 'aktif',
        ]);
    }

    private function recordSales(User $customer, Product $product, int $qty, string $status = 'completed'): void
    {
        $order = Order::create([
            'kode_order' => 'ORD-'.Str::upper(Str::random(10)),
            'user_id' => $customer->id,
            'status' => $status,
            'status_pembayaran' => $status === 'pending' ? 'pending' : 'paid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'nama_produk' => $product->nama,
            'qty' => $qty,
            'harga' => $product->harga,
            'subtotal' => (int) $product->harga * $qty,
        ]);
    }
}
