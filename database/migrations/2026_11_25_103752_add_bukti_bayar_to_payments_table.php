<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'bukti_bayar')) {
                $table->string('bukti_bayar')->nullable()->after('paid_at')
                    ->comment('Path file bukti pembayaran yang diupload user');
            }
            if (! Schema::hasColumn('payments', 'bukti_dikirim_at')) {
                $table->timestamp('bukti_dikirim_at')->nullable()->after('bukti_bayar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropColumn(['bukti_bayar', 'bukti_dikirim_at']);
        });
    }
};
