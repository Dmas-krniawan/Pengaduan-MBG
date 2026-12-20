<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sppg', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 100);
            $table->string('alamat');
            $table->timestamps();
        });

        Schema::create('sekolah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppg')->restrictOnDelete();
            $table->string('npsn', 20)->nullable()->unique();
            $table->string('nama', 100);
            $table->string('alamat');
            $table->timestamps();
        });

        Schema::create('kategori_makanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->timestamps();
        });

        // Jadwal menu per SPPG: dipakai oleh semua sekolah yang dilayani SPPG tersebut.
        Schema::create('jadwal_menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppg')->restrictOnDelete();
            $table->date('tanggal');
            $table->string('menu', 200);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['sppg_id', 'tanggal']);
        });

        Schema::table('users', function (Blueprint $table) {
            // super_admin | admin_sekolah | wali_kelas | petugas_dapur
            $table->string('role', 20)->default('wali_kelas')->index()->after('password');
            $table->boolean('aktif')->default(true)->after('role');
            $table->foreignId('sekolah_id')->nullable()->after('aktif')->constrained('sekolah')->restrictOnDelete();
            $table->foreignId('sppg_id')->nullable()->after('sekolah_id')->constrained('sppg')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sekolah_id');
            $table->dropConstrainedForeignId('sppg_id');
            $table->dropColumn(['role', 'aktif']);
        });
        Schema::dropIfExists('jadwal_menu');
        Schema::dropIfExists('kategori_makanan');
        Schema::dropIfExists('sekolah');
        Schema::dropIfExists('sppg');
    }
};
