<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_database_seeder_creates_default_accounts_that_can_sign_in(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        $this->seed();
        $this->app->detectEnvironment(fn (): string => 'testing');

        $admin = User::where('email', 'admin@giftifybloom.com')->firstOrFail();

        $this->post(route('admin.login.post'), [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.logout'));

        $superAdmin = User::where('email', 'superadmin@giftifybloom.com')->firstOrFail();

        $this->post(route('admin.login.post'), [
            'email' => $superAdmin->email,
            'password' => 'superadmin123',
        ])->assertRedirect(route('super_admin.dashboard'));

        $this->assertAuthenticatedAs($superAdmin);
    }

    public static function adminLoginRoutes(): array
    {
        return [
            'admin via public login' => ['admin', 'login.post', 'admin.dashboard'],
            'super admin via public login' => ['super_admin', 'login.post', 'super_admin.dashboard'],
            'admin via panel login' => ['admin', 'admin.login.post', 'admin.dashboard'],
            'super admin via panel login' => ['super_admin', 'admin.login.post', 'super_admin.dashboard'],
        ];
    }

    #[DataProvider('adminLoginRoutes')]
    public function test_admin_accounts_can_login_from_each_login_page(
        string $role,
        string $loginRoute,
        string $dashboardRoute
    ): void {
        $password = 'correct-password';
        $user = User::factory()->create([
            'role' => $role,
            'password' => $password,
        ]);

        $this->post(route($loginRoute), [
            'email' => $user->email,
            'password' => $password,
        ])
            ->assertRedirect(route($dashboardRoute));

        $this->assertAuthenticatedAs($user);
    }
}
