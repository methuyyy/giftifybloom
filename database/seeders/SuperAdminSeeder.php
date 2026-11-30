<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'superadmin@giftifybloom.com'],
            [
                'username' => 'superadmin',
                'nama' => 'Super Administrator',
                'password' => Hash::make('superadmin123'),
                'role' => 'super_admin',
                'no_hp' => '081234567890',
                'is_verified' => true,
                'galeri_buket' => null,
            ]
        );

        $this->command?->info('Super Admin created: superadmin@giftifybloom.com / superadmin123');
    }
}
