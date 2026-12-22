<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jam_buka', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tempat_makan_id')->constrained('tempat_makan')->cascadeOnDelete();
            $table->unsignedTinyInteger('hari'); // 0 = Senin ... 6 = Minggu
            $table->time('jam_buka')->nullable();
            $table->time('jam_tutup')->nullable();
            $table->boolean('tutup_seharian')->default(false);
            $table->timestamps();

            $table->unique(['tempat_makan_id', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jam_buka');
    }
};
