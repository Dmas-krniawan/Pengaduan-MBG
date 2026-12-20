<?php

namespace Tests\Concerns;

use App\Models\KategoriMakanan;
use App\Models\Laporan;
use App\Models\Sekolah;
use App\Models\Sppg;
use App\Models\User;

trait MembuatData
{
    protected Sppg $sppgA;
    protected Sppg $sppgB;
    protected Sekolah $sekolahA;
    protected Sekolah $sekolahA2;
    protected Sekolah $sekolahB;
    protected KategoriMakanan $kategori;

    protected function siapkanMaster(): void
    {
        $this->sppgA = Sppg::create(['kode' => 'A', 'nama' => 'SPPG A', 'alamat' => 'x']);
        $this->sppgB = Sppg::create(['kode' => 'B', 'nama' => 'SPPG B', 'alamat' => 'x']);
        $this->sekolahA = Sekolah::create(['sppg_id' => $this->sppgA->id, 'nama' => 'Sekolah A', 'alamat' => 'x']);
        $this->sekolahA2 = Sekolah::create(['sppg_id' => $this->sppgA->id, 'nama' => 'Sekolah A2', 'alamat' => 'x']);
        $this->sekolahB = Sekolah::create(['sppg_id' => $this->sppgB->id, 'nama' => 'Sekolah B', 'alamat' => 'x']);
        $this->kategori = KategoriMakanan::create(['nama' => 'Kebersihan']);
    }

    protected function buatUser(string $role, array $lain = []): User
    {
        static $n = 0;
        $n++;

        return User::create($lain + [
            'name' => "User $role $n",
            'email' => "$role$n@mbg.test",
            'password' => 'password123',
            'role' => $role,
            'aktif' => true,
        ]);
    }

    protected function superAdmin(): User
    {
        return $this->buatUser(User::SUPER_ADMIN);
    }

    protected function adminSekolah(?Sekolah $sekolah = null): User
    {
        return $this->buatUser(User::ADMIN_SEKOLAH, ['sekolah_id' => ($sekolah ?? $this->sekolahA)->id]);
    }

    protected function waliKelas(?Sekolah $sekolah = null): User
    {
        return $this->buatUser(User::WALI_KELAS, ['sekolah_id' => ($sekolah ?? $this->sekolahA)->id]);
    }

    protected function petugas(?Sppg $sppg = null): User
    {
        return $this->buatUser(User::PETUGAS_DAPUR, ['sppg_id' => ($sppg ?? $this->sppgA)->id]);
    }

    protected function buatLaporan(User $pelapor, string $status = 'dikirim'): Laporan
    {
        $laporan = Laporan::create([
            'pelapor_id' => $pelapor->id,
            'sekolah_id' => $pelapor->sekolah_id,
            'sppg_id' => $pelapor->sekolah->sppg_id,
            'kategori_makanan_id' => $this->kategori->id,
            'tanggal' => today()->toDateString(),
            'deskripsi' => 'Deskripsi laporan contoh yang cukup panjang.',
            'status' => $status,
        ]);
        $laporan->riwayat()->create(['user_id' => $pelapor->id, 'status' => 'dikirim']);

        return $laporan;
    }
}
