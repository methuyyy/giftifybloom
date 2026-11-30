<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    public function test_guest_is_redirected_from_super_admin_dashboard(): void
    {
        $response = $this->get('/super-admin');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_is_redirected_from_admin_management(): void
    {
        $response = $this->get('/super-admin/admins');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_is_redirected_from_user_management(): void
    {
        $response = $this->get('/super-admin/users');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_is_redirected_with_error_when_accessing_super_admin(): void
    {
        $admin = new User([
            'id' => 999,
            'nama' => 'Regular Admin',
            'username' => 'regadmin',
            'email' => 'regadmin@test.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/super-admin');

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');
    }
}
