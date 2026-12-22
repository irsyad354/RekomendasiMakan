<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempat_makan', function (Blueprint $table) {
            $table->id();
            // Boleh kosong: data awal yang diinput admin belum memiliki pemilik (FR-12.2).
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->text('deskripsi')->nullable();
            $table->text('alamat')->nullable();
            $table->text('google_maps_url')->nullable();
            $table->string('no_telp', 20)->nullable();
            $table->enum('status', ['draft', 'menunggu', 'terbit', 'ditolak', 'disembunyikan'])->default('draft')->index();
            $table->timestamp('menu_diperbarui_pada')->nullable();
            $table->timestamp('diterbitkan_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_makan');
    }
};
