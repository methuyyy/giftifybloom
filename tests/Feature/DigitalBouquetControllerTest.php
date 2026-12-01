<?php

namespace Tests\Feature;

use App\Models\BouquetFlower;
use App\Models\DigitalBouquet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DigitalBouquetControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_save_all_selected_flowers_in_a_digital_bouquet(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('bouquet.save'), [
            'flower' => 'rose',
            'flowers' => ['rose', 'lily', 'daisy'],
            'greenery' => 'leafy',
            'recipient' => 'Alya',
            'message' => 'Semoga harimu indah.',
            'sender' => 'Raka',
        ]);

        $response->assertOk()->assertJsonPath('saved', true);

        $bouquet = DigitalBouquet::query()->sole();

        $this->assertSame(['rose', 'lily', 'daisy'], $bouquet->flowers);
        $this->assertSame('Alya', $bouquet->recipient);
    }

    public function test_bouquet_save_accepts_a_flower_added_by_the_store_admin(): void
    {
        $user = User::factory()->create();

        $this->createFlower('peony', 'Peony');

        $this->actingAs($user)->postJson(route('bouquet.save'), [
            'flower' => 'peony',
            'flowers' => ['peony', 'rose', 'lily'],
        ])->assertOk()->assertJsonPath('saved', true);

        $this->assertSame(['peony', 'rose', 'lily'], DigitalBouquet::query()->sole()->flowers);
    }

    public function test_bouquet_save_rejects_a_flower_key_outside_the_catalog(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('bouquet.save'), [
            'flower' => 'daffodil',
            'flowers' => ['daffodil'],
        ])->assertStatus(422)->assertJsonValidationErrors(['flower', 'flowers.0']);

        $this->assertDatabaseCount('digital_bouquets', 0);
    }

    public function test_pick_flowers_page_lists_flowers_managed_by_the_store_admin(): void
    {
        $this->createFlower('peony', 'Peony');

        $this->actingAs(User::factory()->create())
            ->get(route('pick.flowers'))
            ->assertOk()
            ->assertSee('data-flower="peony"', false)
            ->assertSee('Peony');
    }

    public function test_pick_flowers_page_hides_deactivated_flowers(): void
    {
        BouquetFlower::where('key', 'rose')->update(['is_aktif' => false]);

        $this->actingAs(User::factory()->create())
            ->get(route('pick.flowers'))
            ->assertOk()
            ->assertDontSee('data-flower="rose"', false);
    }

    public function test_guests_cannot_open_the_digital_bouquet_builder(): void
    {
        $this->get(route('pick.flowers'))->assertRedirect(route('login'));
        $this->get(route('bouquet.preview'))->assertRedirect(route('login'));
    }

    public function test_landing_page_shows_digital_flowers_managed_by_the_store_admin(): void
    {
        $this->createFlower('peony', 'Peony');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Peony');
    }

    public function test_shop_page_shows_digital_flowers_managed_by_the_store_admin(): void
    {
        $this->createFlower('peony', 'Peony');

        $this->actingAs(User::factory()->create())
            ->get(route('shop'))
            ->assertOk()
            ->assertSee('Peony');
    }

    public function test_digital_flowers_page_lists_the_admin_catalog(): void
    {
        $this->createFlower('peony', 'Peony');

        $this->actingAs(User::factory()->create())
            ->get(route('shop.digital'))
            ->assertOk()
            ->assertSee('Peony')
            ->assertSee(route('pick.flowers'), false);
    }

    public function test_guests_cannot_browse_the_shop(): void
    {
        $this->get(route('shop'))->assertRedirect(route('login'));
        $this->get(route('shop.digital'))->assertRedirect(route('login'));
    }

    private function createFlower(string $key, string $label): BouquetFlower
    {
        return BouquetFlower::create([
            'key' => $key,
            'label' => $label,
            'image' => 'images/pickflower/'.$key.'.png',
            'urutan' => 99,
            'is_aktif' => true,
        ]);
    }
}
