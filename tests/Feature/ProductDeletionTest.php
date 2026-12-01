<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_a_product_without_order_or_review_history(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct();
        Storage::disk('public')->put('products/rose-bouquet.jpg', 'image');
        ProductImage::create([
            'product_id' => $product->id,
            'url' => 'products/rose-bouquet.jpg',
            'urutan' => 0,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Produk "Rose Bouquet" berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('product_images', ['product_id' => $product->id]);
        Storage::disk('public')->assertMissing('products/rose-bouquet.jpg');
    }

    public function test_admin_archives_a_product_with_history_and_keeps_it_out_of_the_shop(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct();
        Storage::disk('public')->put('products/rose-bouquet.jpg', 'image');
        ProductImage::create([
            'product_id' => $product->id,
            'url' => 'products/rose-bouquet.jpg',
            'urutan' => 0,
        ]);

        $order = Order::create([
            'kode_order' => 'ORD-TEST-001',
            'user_id' => $customer->id,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'nama_produk' => $product->nama,
            'qty' => 1,
            'harga' => $product->harga,
            'subtotal' => $product->harga,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas(
                'warning',
                'Produk "Rose Bouquet" memiliki riwayat pesanan atau ulasan, jadi produk diarsipkan dan tidak ditampilkan di toko.'
            );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'nonaktif',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
        ]);
        $this->assertDatabaseHas('product_images', ['product_id' => $product->id]);
        Storage::disk('public')->assertExists('products/rose-bouquet.jpg');

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Produk "Rose Bouquet" memiliki riwayat pesanan atau ulasan');

        $this->actingAs($customer)
            ->get(route('shop'))
            ->assertOk()
            ->assertDontSee('Rose Bouquet');
    }

    public function test_admin_archives_a_product_with_reviews_even_without_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct();

        Review::create([
            'product_id' => $product->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'komentar' => 'Bunga masih segar.',
            'is_verified' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas(
                'warning',
                'Produk "Rose Bouquet" memiliki riwayat pesanan atau ulasan, jadi produk diarsipkan dan tidak ditampilkan di toko.'
            );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'nonaktif',
        ]);
        $this->assertDatabaseHas('reviews', ['product_id' => $product->id]);
    }

    private function createProduct(): Product
    {
        $category = Category::create([
            'nama' => 'Buket Bunga',
            'slug' => 'buket-bunga',
            'is_aktif' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'nama' => 'Rose Bouquet',
            'slug' => 'rose-bouquet',
            'harga' => 150000,
            'stok' => 5,
            'status' => 'aktif',
        ]);
    }
}
