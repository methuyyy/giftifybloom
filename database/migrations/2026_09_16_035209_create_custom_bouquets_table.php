<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_bouquets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kode_bouquet', 30)->unique();
            $table->json('pilihan_bunga')->nullable();
            $table->json('pilihan_greenery')->nullable();
            $table->string('gaya_kartu', 50)->nullable();
            $table->string('penerima', 100)->nullable();
            $table->text('pesan')->nullable();
            $table->string('pengirim', 100)->nullable();
            $table->string('tema', 50)->nullable();
            $table->string('share_token', 60)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_bouquets');
    }
};
