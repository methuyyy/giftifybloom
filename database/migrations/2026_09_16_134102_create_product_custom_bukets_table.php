<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_custom_bukets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_product')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('id_custom_buket')
                ->constrained('custom_bukets')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'id_product',
                'id_custom_buket'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_custom_bukets');
    }
};