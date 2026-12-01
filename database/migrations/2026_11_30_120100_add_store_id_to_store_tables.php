<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tambahkan store_id ke tabel yang kini dipisah per toko, lalu pindahkan
     * seluruh data lama ke toko utama "Giftify Bloom".
     */
    public function up(): void
    {
        foreach (['categories', 'products', 'promotions', 'reviews', 'bouquet_flowers'] as $table) {
            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->unsignedBigInteger('store_id')->nullable()->index();
            });
        }

        $this->backfill();
    }

    public function down(): void
    {
        foreach (['categories', 'products', 'promotions', 'reviews', 'bouquet_flowers'] as $table) {
            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->dropColumn('store_id');
            });
        }
    }

    /**
     * Buat toko untuk setiap admin yang ada, lalu tugaskan data lama ke toko utama.
     */
    private function backfill(): void
    {
        $admin = DB::table('users')->where('role', 'admin')->orderBy('id')->first();

        if ($admin === null) {
            $adminId = DB::table('users')->insertGetId([
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'nama' => 'Administrator',
                'email' => 'admin@giftifybloom.com',
                'no_hp' => null,
                'foto_profil' => null,
                'is_verified' => true,
                'is_blocked' => false,
                'galeri_buket' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $adminId = $admin->id;
        }

        $primaryStoreId = null;

        foreach (DB::table('users')->where('role', 'admin')->orderBy('id')->get() as $adminUser) {
            if (DB::table('stores')->where('user_id', $adminUser->id)->exists()) {
                if ($adminUser->id === $adminId) {
                    $primaryStoreId = DB::table('stores')->where('user_id', $adminUser->id)->value('id');
                }

                continue;
            }

            $isPrimary = $adminUser->id === $adminId;

            $username = $this->uniqueStoreUsername(
                $isPrimary ? 'giftifybloom' : (Str::slug($adminUser->username) ?: 'toko-'.$adminUser->id)
            );

            $storeId = DB::table('stores')->insertGetId([
                'user_id' => $adminUser->id,
                'nama' => $isPrimary ? 'Giftify Bloom' : ($adminUser->nama ?: 'Toko '.$adminUser->username),
                'username' => $username,
                'slug' => $this->uniqueStoreSlug($username),
                'is_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($isPrimary) {
                $primaryStoreId = $storeId;
            }
        }

        if ($primaryStoreId === null) {
            return;
        }

        foreach (['products', 'categories', 'promotions', 'reviews', 'bouquet_flowers'] as $table) {
            DB::table($table)->whereNull('store_id')->update(['store_id' => $primaryStoreId]);
        }
    }

    private function uniqueStoreUsername(string $base): string
    {
        $base = $base ?: 'toko';
        $username = $base;
        $counter = 1;

        while (DB::table('stores')->where('username', $username)->exists()) {
            $username = $base.'-'.(++$counter);
        }

        return $username;
    }

    private function uniqueStoreSlug(string $base): string
    {
        $base = Str::slug($base) ?: 'toko';
        $slug = $base;
        $counter = 1;

        while (DB::table('stores')->where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$counter);
        }

        return $slug;
    }
};
