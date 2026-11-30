<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'nama' => 'Fresh Flowers',
                'icon' => '🌸',
                'deskripsi' => 'Bouquet bunga segar',
                'is_aktif' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'nama' => 'Fresh Flowers',
            'icon' => '🌸',
            'deskripsi' => 'Bouquet bunga segar',
            'is_aktif' => true,
        ]);
    }

    public function test_admin_can_update_category_details_and_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory('Fresh Flowers');

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'nama' => 'Premium Flowers',
                'icon' => '🌷',
                'deskripsi' => 'Pilihan premium',
                'is_aktif' => '0',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();

        $this->assertSame('Premium Flowers', $category->nama);
        $this->assertSame('🌷', $category->icon);
        $this->assertSame('Pilihan premium', $category->deskripsi);
        $this->assertFalse($category->is_aktif);
        $this->assertNotSame('fresh-flowers', $category->slug);
    }

    public function test_admin_can_delete_a_category_without_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory('Seasonal Gifts');

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_a_category_that_has_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory('Popular Bouquets');
        Product::create([
            'category_id' => $category->id,
            'nama' => 'Rose Bouquet',
            'slug' => 'rose-bouquet',
            'harga' => 150000,
            'stok' => 3,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error', 'Kategori "Popular Bouquets" tidak bisa dihapus karena masih memiliki produk.');

        $this->assertModelExists($category);
    }

    public function test_admin_can_search_and_filter_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createCategory('Rose Bouquets', ['is_aktif' => true]);
        $this->createCategory('Rose Gifts', ['is_aktif' => false]);
        $this->createCategory('Tulip Bouquets', ['is_aktif' => true]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index', [
                'search' => 'Rose',
                'status' => 'aktif',
            ]))
            ->assertOk()
            ->assertSee('Rose Bouquets')
            ->assertDontSee('Rose Gifts')
            ->assertDontSee('Tulip Bouquets');
    }

    public function test_customer_cannot_manage_categories(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->post(route('admin.categories.store'), [
                'nama' => 'Unauthorized Category',
                'is_aktif' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['nama' => 'Unauthorized Category']);
    }

    private function createCategory(string $name, array $attributes = []): Category
    {
        return Category::create(array_merge([
            'nama' => $name,
            'slug' => Str::slug($name),
            'is_aktif' => true,
        ], $attributes));
    }
}
