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
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('label', 60)->default('Rumah');

            $table->string('nama_penerima', 100);

            $table->string('no_hp', 20);

            $table->text('alamat');

            $table->string('provinsi', 100);

            $table->string('kota', 100);

            $table->string('kecamatan', 100)->nullable();

            $table->string('kode_pos', 10);

            $table->boolean('is_utama')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
