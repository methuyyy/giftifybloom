<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel toko — satu admin memiliki tepat satu toko.
     * Menyimpan profil toko (nama, username, logo, kontak) layaknya akun toko e-commerce.
     */
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();

            // Pemilik toko — 1 admin = 1 toko.
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            $table->string('nama', 120);
            $table->string('username', 60)->unique();
            $table->string('slug', 140)->unique();

            $table->string('logo')->nullable();
            $table->string('tagline', 160)->nullable();
            $table->text('deskripsi')->nullable();

            $table->string('email', 120)->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->text('gmaps_embed')->nullable();
            $table->string('gmaps_link', 500)->nullable();
            $table->string('jam_buka', 200)->nullable();

            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
