<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_product')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->integer('jumlah')->default(1);

            $table->decimal('total_harga', 12, 2);

            $table->timestamps();

            // Satu produk hanya muncul sekali
            // dalam cart milik user yang sama.
            $table->unique(['id_user', 'id_product']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};