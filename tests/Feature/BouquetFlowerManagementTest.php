<?php

namespace Tests\Feature;

use App\Models\BouquetFlower;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BouquetFlowerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_a_new_bouquet_flower(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.bouquet-flowers.store'), [
                'label' => 'Peony',
                'image' => UploadedFile::fake()->create('peony.png', 10),
                'urutan' => 9,
                'is_aktif' => '1',
            ])
            ->assertRedirect(route('admin.bouquet-flowers.index'));

        $flower = BouquetFlower::where('label', 'Peony')->sole();

        $this->assertSame('peony', $flower->key);
        $this->assertTrue($flower->is_aktif);
        Storage::disk('public')->assertExists(Str::after($flower->image, 'storage/'));
    }

    public function test_admin_can_update_and_deactivate_a_flower_while_keeping_its_key(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $flower = BouquetFlower::where('key', 'rose')->sole();

        $this->actingAs($admin)
            ->put(route('admin.bouquet-flowers.update', $flower), [
                'label' => 'Mawar Premium',
                'urutan' => 5,
                'is_aktif' => '0',
            ])
            ->assertRedirect(route('admin.bouquet-flowers.index'));

        $flower->refresh();

        $this->assertSame('Mawar Premium', $flower->label);
        $this->assertFalse($flower->is_aktif);
        $this->assertSame('rose', $flower->key);
    }

    public function test_customer_cannot_manage_bouquet_flowers(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->post(route('admin.bouquet-flowers.store'), [
                'label' => 'Unauthorized Flower',
                'is_aktif' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('bouquet_flowers', ['label' => 'Unauthorized Flower']);
    }
}
