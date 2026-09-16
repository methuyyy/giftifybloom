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

            $table->foreignId('id_category')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('nama');

            $table->decimal('harga', 12, 2);

            $table->integer('jumlah')->default(0);

            $table->text('deskripsi')->nullable();

            $table->string('slug')->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};