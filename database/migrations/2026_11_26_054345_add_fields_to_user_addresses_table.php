<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('nama_penerima', 100)->after('id_user')->default('');
            $table->string('no_hp', 20)->after('nama_penerima')->nullable();
            $table->string('kode_pos', 10)->after('provinsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn(['nama_penerima', 'no_hp', 'kode_pos']);
        });
    }
};
