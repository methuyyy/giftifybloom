<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_bouquets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('flower');        // key bunga (rose, lily, dst)
            $table->string('flower_img');    // path gambar bunga
            $table->string('greenery')->nullable();
            $table->string('card_style')->nullable();
            $table->string('theme')->nullable();
            $table->string('recipient')->nullable();
            $table->text('message')->nullable();
            $table->string('sender')->nullable();
            $table->string('share_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_bouquets');
    }
};
