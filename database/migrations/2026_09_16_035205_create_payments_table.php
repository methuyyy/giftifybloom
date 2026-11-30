<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('kode_payment', 40)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('jumlah')->default(0);
            $table->enum('metode', ['qris', 'transfer', 'gopay', 'ovo', 'dana', 'shopeepay', 'cod'])->default('qris');
            $table->enum('status', ['pending', 'sukses', 'gagal', 'refund'])->default('pending');
            $table->string('transaction_id')->nullable();
            $table->text('snap_token')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('bukti_bayar')->nullable();
            $table->timestamp('bukti_dikirim_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
