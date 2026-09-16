<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_bukets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_cart')
                ->constrained('carts')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('id_product_custome_bucket');

            $table->string('slug')->unique();

            $table->text('message')->nullable();

            $table->unsignedBigInteger('id_background');

            $table->unsignedBigInteger('id_textcard');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_bukets');
    }
};