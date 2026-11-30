<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('nama', 200);

            $table->string('slug', 220)->unique();

            $table->text('deskripsi')->nullable();

            $table->unsignedBigInteger('harga');

            $table->unsignedBigInteger('harga_coret')->nullable();

            $table->unsignedInteger('stok')->default(0);

            $table->string('gambar_utama')->nullable();

            $table->enum('status', ['aktif', 'nonaktif', 'habis'])->default('aktif');

            $table->unsignedTinyInteger('rating')->default(0);

            $table->unsignedInteger('terjual')->default(0);

            $table->decimal('berat_gram', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
