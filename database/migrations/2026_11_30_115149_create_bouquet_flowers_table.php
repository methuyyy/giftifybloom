<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Katalog bunga untuk Digital Bouquet. Dikelola admin dari panel toko.
     */
    public function up(): void
    {
        Schema::create('bouquet_flowers', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();   // kunci stabil (rose, lily, ...) yang disimpan di buket
            $table->string('label');           // nama yang tampil ke pengguna
            $table->string('image');           // path publik relatif, mis. images/pickflower/mawar.png
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Data awal — memindahkan katalog bunga yang sebelumnya hardcoded di pick-flowers.
        $now = now();
        $defaults = [
            ['key' => 'rose', 'label' => 'Rose', 'image' => 'images/pickflower/mawar.png'],
            ['key' => 'lily', 'label' => 'Lily', 'image' => 'images/pickflower/lily.png'],
            ['key' => 'tulip', 'label' => 'Tulip', 'image' => 'images/pickflower/tulip.png'],
            ['key' => 'matahari', 'label' => 'Matahari', 'image' => 'images/pickflower/matahari.png'],
            ['key' => 'anyelir', 'label' => 'Anyelir', 'image' => 'images/pickflower/anyelir.png'],
            ['key' => 'hydrangea', 'label' => 'Hydrangea', 'image' => 'images/pickflower/hydrangea.png'],
            ['key' => 'orchid', 'label' => 'Orchid', 'image' => 'images/pickflower/orchid.png'],
            ['key' => 'daisy', 'label' => 'Daisy', 'image' => 'images/pickflower/daisy.png'],
        ];

        DB::table('bouquet_flowers')->insert(array_map(fn (array $flower, int $index): array => [
            ...$flower,
            'urutan' => $index + 1,
            'is_aktif' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], $defaults, array_keys($defaults)));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bouquet_flowers');
    }
};
