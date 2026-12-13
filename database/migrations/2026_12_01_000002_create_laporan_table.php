<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Laporan barang hilang / ditemukan.
 * Alur status: menunggu (dicek admin) -> aktif (tampil di beranda) -> dikembalikan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('id_kategori')->constrained('kategori')->restrictOnDelete();
            $table->enum('jenis', ['hilang', 'ditemukan']);
            $table->string('nama_barang', 100);
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 150);
            $table->date('tanggal');
            $table->enum('status', ['menunggu', 'aktif', 'dikembalikan'])->default('menunggu');
            $table->timestamps();

            $table->index(['status', 'jenis']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
