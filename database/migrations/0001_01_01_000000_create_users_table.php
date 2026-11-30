<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('username', 50)->unique();
            $table->string('password');

            $table->string('role', 20)->default('customer');

            $table->string('nama', 100);

            $table->string('email', 100)->unique();

            $table->string('no_hp', 20)->nullable();

            $table->string('foto_profil')->nullable();

            $table->boolean('is_verified')->default(false);

            $table->boolean('is_blocked')->default(false);

            $table->rememberToken();

            $table->string('galeri_buket')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
