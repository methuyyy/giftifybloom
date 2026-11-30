<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@giftifybloom.com'],
            [
                'username' => 'admin',
                'nama' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'no_hp' => null,
                'is_verified' => true,
                'galeri_buket' => null,
            ]
        );

        $this->command->info('Admin created: admin@giftifybloom.com / admin123');
    }
}
