<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('kurir', 50)->nullable();
            $table->string('no_resi')->nullable();
            $table->enum('status', ['diproses', 'dikirim', 'tiba', 'selesai', 'gagal'])->default('diproses');
            $table->string('nama_penerima', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->unsignedBigInteger('biaya_kirim')->default(0);
            $table->timestamp('dikirim_at')->nullable();
            $table->timestamp('tiba_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};
