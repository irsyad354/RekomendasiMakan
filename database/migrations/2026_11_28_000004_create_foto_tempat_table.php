<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_tempat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tempat_makan_id')->constrained('tempat_makan')->cascadeOnDelete();
            $table->string('path');
            $table->enum('jenis', ['tempat', 'makanan'])->default('tempat');
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_tempat');
    }
};
