<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'status_order')) {
                $table->string('status_order')->default('pending')->after('total');
            }

            if (! Schema::hasColumn('orders', 'status_pembayaran')) {
                $table->string('status_pembayaran')->default('pending')->after('status_order');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumnIfExists('status_order');
            $table->dropColumnIfExists('status_pembayaran');
        });
    }
};
