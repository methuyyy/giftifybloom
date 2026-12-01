<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_sends_reset_link_notification(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'budi@example.com']);

        $this->post(route('password.email'), ['email' => 'budi@example.com'])
            ->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_forgot_password_rejects_unknown_email(): void
    {
        $this->post(route('password.email'), ['email' => 'tidak-ada@example.com'])
            ->assertRedirect()
            ->assertSessionHasErrors('email');
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com']);
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'budi@example.com',
            'password' => 'rahasia-baru-123',
            'password_confirmation' => 'rahasia-baru-123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('rahasia-baru-123', $user->fresh()->password));
    }
}
