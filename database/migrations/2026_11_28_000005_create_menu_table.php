<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tempat_makan_id')->constrained('tempat_makan')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('nama_menu', 150);
            $table->unsignedInteger('harga'); // Rupiah, bilangan bulat
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('is_tersedia')->default(true);
            $table->timestamps();

            $table->index(['tempat_makan_id', 'harga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
