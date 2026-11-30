<?php

namespace Tests\Feature;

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
}
