<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'nama' => 'Test User',
                'username' => 'testuser',
                'password' => 'password',
                'role' => 'customer',
                'is_verified' => false,
            ]
        );

        $this->call([
            AdminSeeder::class,
            SuperAdminSeeder::class,
        ]);
    }
}
