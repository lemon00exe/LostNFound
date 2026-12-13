<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pengajuan klaim barang (use case "Mengajukan Klaim Barang" &
 * "Memverifikasi Pengajuan Klaim"). Diverifikasi oleh admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klaim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->constrained('laporan')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna')->cascadeOnDelete();
            $table->text('pesan');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamps();

            $table->unique(['id_laporan', 'id_pengguna']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klaim');
    }
};
