<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelapor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('sekolah_id')->constrained('sekolah')->restrictOnDelete();
            // SPPG disalin dari sekolah saat laporan dibuat, supaya riwayat tidak berubah bila sekolah pindah SPPG.
            $table->foreignId('sppg_id')->constrained('sppg')->restrictOnDelete();
            $table->foreignId('kategori_makanan_id')->constrained('kategori_makanan')->restrictOnDelete();
            $table->date('tanggal');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            // dikirim | diverifikasi | diteruskan | diproses | selesai | ditolak
            $table->string('status', 20)->default('dikirim');
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->text('tanggapan_dapur')->nullable();
            $table->foreignId('ditangani_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();

            $table->index(['sekolah_id', 'status']);
            $table->index(['sppg_id', 'status']);
            $table->index(['pelapor_id', 'status']);
        });

        Schema::create('laporan_riwayat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporan')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('status', 20);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_riwayat');
        Schema::dropIfExists('laporan');
    }
};
