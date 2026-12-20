<?php

namespace Tests\Feature;

use App\Models\JadwalMenu;
use App\Models\KategoriMakanan;
use App\Models\Sekolah;
use App\Models\Sppg;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    use MembuatData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->siapkanMaster();
        $this->actingAs($this->superAdmin());
    }

    public function test_crud_master_data(): void
    {
        $this->post('/super-admin/sppg', ['kode' => 'C', 'nama' => 'SPPG C', 'alamat' => 'alamat'])->assertRedirect('/super-admin/sppg');
        $sppg = Sppg::where('kode', 'C')->firstOrFail();
        $this->put("/super-admin/sppg/{$sppg->id}", ['kode' => 'C', 'nama' => 'SPPG C Baru', 'alamat' => 'alamat']);
        $this->assertSame('SPPG C Baru', $sppg->fresh()->nama);

        $this->post('/super-admin/sekolah', ['sppg_id' => $sppg->id, 'nama' => 'Sekolah C', 'alamat' => 'alamat'])->assertRedirect();
        $this->assertTrue(Sekolah::where('nama', 'Sekolah C')->exists());

        $this->post('/super-admin/kategori', ['nama' => 'Porsi'])->assertRedirect();
        $this->post('/super-admin/kategori', ['nama' => 'Porsi'])->assertSessionHasErrors('nama');

        $this->post('/super-admin/jadwal', ['sppg_id' => $sppg->id, 'tanggal' => '2026-12-20', 'menu' => 'Nasi ayam'])->assertRedirect();
        $this->post('/super-admin/jadwal', ['sppg_id' => $sppg->id, 'tanggal' => '2026-12-20', 'menu' => 'Lain'])->assertSessionHasErrors('tanggal');
        $jadwal = JadwalMenu::firstOrFail();
        $this->delete("/super-admin/jadwal/{$jadwal->id}");
        $this->assertSame(0, JadwalMenu::count());
    }

    public function test_halaman_master_dapat_dibuka(): void
    {
        foreach (['sppg', 'sekolah', 'kategori', 'jadwal', 'user'] as $bagian) {
            $this->get("/super-admin/$bagian")->assertOk();
            $this->get("/super-admin/$bagian/create")->assertOk();
        }
    }

    public function test_master_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $this->buatLaporan($this->waliKelas());

        $this->delete("/super-admin/sekolah/{$this->sekolahA->id}")->assertSessionHas('gagal');
        $this->delete("/super-admin/sppg/{$this->sppgA->id}")->assertSessionHas('gagal');
        $this->delete("/super-admin/kategori/{$this->kategori->id}")->assertSessionHas('gagal');
        $this->assertTrue(Sekolah::whereKey($this->sekolahA->id)->exists());
        $this->assertTrue(KategoriMakanan::whereKey($this->kategori->id)->exists());
    }

    public function test_buat_akun_semua_role(): void
    {
        $this->post('/super-admin/user', [
            'name' => 'Admin Baru', 'email' => 'adminbaru@mbg.test', 'role' => 'admin_sekolah',
            'sekolah_id' => $this->sekolahA->id, 'password' => 'rahasia123', 'aktif' => 1,
        ])->assertRedirect('/super-admin/user');

        $this->post('/super-admin/user', [
            'name' => 'Petugas Baru', 'email' => 'petugasbaru@mbg.test', 'role' => 'petugas_dapur',
            'sekolah_id' => $this->sekolahA->id, // harus diabaikan untuk petugas
            'sppg_id' => $this->sppgB->id, 'password' => 'rahasia123', 'aktif' => 1,
        ])->assertRedirect();

        $admin = User::where('email', 'adminbaru@mbg.test')->firstOrFail();
        $this->assertSame($this->sekolahA->id, $admin->sekolah_id);
        $this->assertNull($admin->sppg_id);
        $this->assertTrue(Hash::check('rahasia123', $admin->password));

        $petugas = User::where('email', 'petugasbaru@mbg.test')->firstOrFail();
        $this->assertNull($petugas->sekolah_id);
        $this->assertSame($this->sppgB->id, $petugas->sppg_id);
    }

    public function test_validasi_akun(): void
    {
        $ada = $this->waliKelas();

        // Super Admin tidak bisa dibuat lewat aplikasi; sekolah wajib untuk Wali Kelas; email unik.
        $this->post('/super-admin/user', ['name' => 'X', 'email' => 'x@mbg.test', 'role' => 'super_admin', 'password' => 'rahasia123'])->assertSessionHasErrors('role');
        $this->post('/super-admin/user', ['name' => 'X', 'email' => 'x@mbg.test', 'role' => 'wali_kelas', 'password' => 'rahasia123'])->assertSessionHasErrors('sekolah_id');
        $this->post('/super-admin/user', ['name' => 'X', 'email' => $ada->email, 'role' => 'wali_kelas', 'sekolah_id' => $this->sekolahA->id, 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->post('/super-admin/user', ['name' => 'X', 'email' => 'x@mbg.test', 'role' => 'wali_kelas', 'sekolah_id' => $this->sekolahA->id, 'password' => 'pendek'])->assertSessionHasErrors('password');
    }

    public function test_ubah_email_dan_data_akun(): void
    {
        $wali = $this->waliKelas();

        $this->put("/super-admin/user/{$wali->id}", [
            'name' => 'Nama Baru', 'email' => 'emailbaru@mbg.test', 'role' => 'wali_kelas',
            'sekolah_id' => $this->sekolahB->id, 'aktif' => 1,
        ])->assertRedirect('/super-admin/user');

        $wali->refresh();
        $this->assertSame('emailbaru@mbg.test', $wali->email);
        $this->assertSame($this->sekolahB->id, $wali->sekolah_id);
    }

    public function test_role_tidak_bisa_diubah_jika_sudah_punya_laporan(): void
    {
        $wali = $this->waliKelas();
        $this->buatLaporan($wali);

        $this->put("/super-admin/user/{$wali->id}", [
            'name' => $wali->name, 'email' => $wali->email, 'role' => 'admin_sekolah',
            'sekolah_id' => $this->sekolahA->id, 'aktif' => 1,
        ])->assertSessionHasErrors('role');
        $this->assertSame('wali_kelas', $wali->fresh()->role);
    }

    public function test_nonaktifkan_dan_aktifkan_akun(): void
    {
        $wali = $this->waliKelas();

        $this->patch("/super-admin/user/{$wali->id}/aktif");
        $this->assertFalse($wali->fresh()->aktif);

        $this->patch("/super-admin/user/{$wali->id}/aktif");
        $this->assertTrue($wali->fresh()->aktif);
    }

    public function test_reset_password(): void
    {
        $wali = $this->waliKelas();

        $this->post("/super-admin/user/{$wali->id}/reset-password", ['password' => 'passbaru123'])->assertSessionHas('sukses');
        $this->assertTrue(Hash::check('passbaru123', $wali->fresh()->password));

        $this->post("/super-admin/user/{$wali->id}/reset-password")->assertSessionHas('sukses');
        $this->assertFalse(Hash::check('passbaru123', $wali->fresh()->password));
    }

    public function test_hapus_akun(): void
    {
        $kosong = $this->waliKelas();
        $punyaLaporan = $this->waliKelas();
        $this->buatLaporan($punyaLaporan);

        $this->delete("/super-admin/user/{$kosong->id}")->assertSessionHas('sukses');
        $this->assertNull(User::find($kosong->id));

        $this->delete("/super-admin/user/{$punyaLaporan->id}")->assertSessionHas('gagal');
        $this->assertNotNull(User::find($punyaLaporan->id));
    }

    public function test_akun_super_admin_tidak_bisa_dikelola_lewat_aplikasi(): void
    {
        $lain = $this->superAdmin();

        $this->get("/super-admin/user/{$lain->id}/edit")->assertForbidden();
        $this->delete("/super-admin/user/{$lain->id}")->assertForbidden();
        $this->patch("/super-admin/user/{$lain->id}/aktif")->assertForbidden();
        $this->post("/super-admin/user/{$lain->id}/reset-password")->assertForbidden();
    }

    public function test_pantau_laporan_dengan_filter(): void
    {
        $laporanA = $this->buatLaporan($this->waliKelas($this->sekolahA), 'dikirim');
        $laporanA2 = $this->buatLaporan($this->waliKelas($this->sekolahA2), 'diproses');
        $laporanB = $this->buatLaporan($this->waliKelas($this->sekolahB), 'selesai');

        $ids = fn (string $url) => $this->get($url)->assertOk()->viewData('items')->pluck('id')->sort()->values()->all();

        $this->assertSame([$laporanA->id, $laporanA2->id, $laporanB->id], $ids('/super-admin/laporan'));
        $this->assertSame([$laporanB->id], $ids('/super-admin/laporan?sekolah_id='.$this->sekolahB->id));
        $this->assertSame([$laporanA->id, $laporanA2->id], $ids('/super-admin/laporan?sppg_id='.$this->sppgA->id));
        $this->assertSame([$laporanA->id], $ids('/super-admin/laporan?status=dikirim'));
        $this->assertSame([$laporanA2->id], $ids('/super-admin/laporan?sppg_id='.$this->sppgA->id.'&status=diproses'));
        $this->assertSame([], $ids('/super-admin/laporan?sekolah_id='.$this->sekolahB->id.'&status=dikirim'));

        $this->get("/super-admin/laporan/{$laporanB->id}")->assertOk();
    }

    public function test_super_admin_tidak_punya_aksi_status(): void
    {
        $laporan = $this->buatLaporan($this->waliKelas());

        $this->post("/super-admin/laporan/{$laporan->id}/aksi", ['aksi' => 'verifikasi'])->assertNotFound(); // Super Admin hanya memantau
        $this->assertSame('dikirim', $laporan->fresh()->status);
    }
}
