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
        Schema::table('digital_bouquets', function (Blueprint $table) {
            $table->json('flowers')->nullable()->after('flower');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('digital_bouquets', function (Blueprint $table) {
            $table->dropColumn('flowers');
        });
    }
};
