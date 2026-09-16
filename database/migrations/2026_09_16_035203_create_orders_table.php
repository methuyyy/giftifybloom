<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_address')
                ->constrained('user_addresses')
                ->restrictOnDelete();

            $table->decimal('subtotal', 12, 2)->default(0);

            $table->decimal('pengiriman', 12, 2)->default(0);

            $table->decimal('total', 12, 2)->default(0);

            $table->string('invoice')->unique();

            $table->string('status_order')->default('pending');

            $table->string('status_pembayaran')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};