<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Laporan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class AlurLaporanTest extends TestCase
{
    use MembuatData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->siapkanMaster();
        Storage::fake('local');
    }

    public function test_wali_kelas_membuat_laporan_tanpa_foto(): void
    {
        $wali = $this->waliKelas();

        $this->actingAs($wali)->post('/wali-kelas/laporan', [
            'kategori_makanan_id' => $this->kategori->id,
            'tanggal' => today()->toDateString(),
            'deskripsi' => 'Nasi terasa basi dan berbau.',
        ])->assertRedirect();

        $laporan = Laporan::firstOrFail();
        $this->assertSame('dikirim', $laporan->status);
        $this->assertSame($wali->id, $laporan->pelapor_id);
        $this->assertSame($this->sekolahA->id, $laporan->sekolah_id);
        $this->assertSame($this->sppgA->id, $laporan->sppg_id);
        $this->assertNull($laporan->foto);
        $this->assertCount(1, $laporan->riwayat);
    }

    public function test_wali_kelas_membuat_laporan_dengan_foto(): void
    {
        $this->actingAs($this->waliKelas())->post('/wali-kelas/laporan', [
            'kategori_makanan_id' => $this->kategori->id,
            'tanggal' => today()->toDateString(),
            'deskripsi' => 'Lauk tampak tidak segar.',
            'foto' => UploadedFile::fake()->image('lauk.jpg'),
        ])->assertRedirect();

        $laporan = Laporan::firstOrFail();
        Storage::disk('local')->assertExists($laporan->foto);
    }

    public function test_validasi_laporan(): void
    {
        $this->actingAs($this->waliKelas())->post('/wali-kelas/laporan', [
            'kategori_makanan_id' => 999,
            'tanggal' => today()->addDay()->toDateString(),
            'deskripsi' => 'pendek',
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['kategori_makanan_id', 'tanggal', 'deskripsi', 'foto']);

        $this->assertSame(0, Laporan::count());
    }

    public function test_alur_penuh_wali_admin_dapur(): void
    {
        $wali = $this->waliKelas();
        $admin = $this->adminSekolah();
        $petugas = $this->petugas();
        $laporan = $this->buatLaporan($wali);

        // Dapur belum boleh melihat laporan yang belum diteruskan.
        $this->actingAs($petugas)->get("/petugas-dapur/laporan/{$laporan->id}")->assertNotFound();

        $this->actingAs($admin)->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'verifikasi', 'catatan' => 'Sudah dicek'])->assertSessionHas('sukses');
        $this->assertSame('diverifikasi', $laporan->fresh()->status);

        $this->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'teruskan'])->assertSessionHas('sukses');
        $this->assertSame('diteruskan', $laporan->fresh()->status);

        $this->actingAs($petugas)->post("/petugas-dapur/laporan/{$laporan->id}/aksi", ['aksi' => 'proses'])->assertSessionHas('sukses');
        $this->assertSame('diproses', $laporan->fresh()->status);

        // Tandai selesai wajib dengan tanggapan.
        $this->post("/petugas-dapur/laporan/{$laporan->id}/aksi", ['aksi' => 'selesai'])->assertSessionHasErrors('catatan');
        $this->post("/petugas-dapur/laporan/{$laporan->id}/aksi", ['aksi' => 'selesai', 'catatan' => 'Sudah diperbaiki.'])->assertSessionHas('sukses');

        $laporan->refresh();
        $this->assertSame('selesai', $laporan->status);
        $this->assertSame('Sudah diperbaiki.', $laporan->tanggapan_dapur);
        $this->assertNotNull($laporan->selesai_at);

        // Wali kelas melihat status terbarunya.
        $this->actingAs($wali)->get("/wali-kelas/laporan/{$laporan->id}")->assertOk()->assertSee('Selesai');
    }

    public function test_verifikasi_sekaligus_teruskan(): void
    {
        $laporan = $this->buatLaporan($this->waliKelas());

        $this->actingAs($this->adminSekolah())->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'verifikasi_teruskan']);

        $this->assertSame('diteruskan', $laporan->fresh()->status);
        $this->assertSame(['dikirim', 'diverifikasi', 'diteruskan'], $laporan->riwayat()->pluck('status')->all());
    }

    public function test_tolak_wajib_alasan(): void
    {
        $laporan = $this->buatLaporan($this->waliKelas());
        $admin = $this->adminSekolah();

        $this->actingAs($admin)->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'tolak'])->assertSessionHasErrors('catatan');
        $this->assertSame('dikirim', $laporan->fresh()->status);

        $this->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'tolak', 'catatan' => 'Bukan masalah mutu makanan.']);
        $laporan->refresh();
        $this->assertSame('ditolak', $laporan->status);
        $this->assertSame('Bukan masalah mutu makanan.', $laporan->catatan_verifikasi);
    }

    public function test_aksi_tidak_bisa_dilompati_atau_dobel(): void
    {
        $laporan = $this->buatLaporan($this->waliKelas());
        $admin = $this->adminSekolah();

        // 'teruskan' hanya dari status diverifikasi.
        $this->actingAs($admin)->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'teruskan'])->assertSessionHas('gagal');
        $this->assertSame('dikirim', $laporan->fresh()->status);

        $this->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'verifikasi']);
        $this->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'verifikasi'])->assertSessionHas('gagal');
        $this->assertCount(2, $laporan->riwayat);
    }

    public function test_aksi_milik_role_lain_ditolak(): void
    {
        $laporan = $this->buatLaporan($this->waliKelas(), 'diteruskan');

        $this->actingAs($this->adminSekolah())->post("/admin-sekolah/laporan/{$laporan->id}/aksi", ['aksi' => 'proses'])->assertForbidden();
        $this->actingAs($this->waliKelas())->post("/wali-kelas/laporan/{$laporan->id}/aksi", ['aksi' => 'verifikasi'])->assertNotFound(); // Wali Kelas tidak punya aksi status
    }

    public function test_admin_sekolah_hanya_melihat_sekolahnya(): void
    {
        $laporanA = $this->buatLaporan($this->waliKelas($this->sekolahA));
        $laporanA2 = $this->buatLaporan($this->waliKelas($this->sekolahA2));
        $admin = $this->adminSekolah($this->sekolahA);

        $this->actingAs($admin)->get('/admin-sekolah/laporan')->assertOk();
        $this->get("/admin-sekolah/laporan/{$laporanA->id}")->assertOk();
        $this->get("/admin-sekolah/laporan/{$laporanA2->id}")->assertNotFound();
        $this->post("/admin-sekolah/laporan/{$laporanA2->id}/aksi", ['aksi' => 'verifikasi'])->assertNotFound();
        $this->assertSame('dikirim', $laporanA2->fresh()->status);
    }

    public function test_petugas_dapur_hanya_melihat_sppg_nya_dan_yang_diteruskan(): void
    {
        $diteruskan = $this->buatLaporan($this->waliKelas($this->sekolahA), 'diteruskan');
        $dikirim = $this->buatLaporan($this->waliKelas($this->sekolahA), 'dikirim');
        $ditolak = $this->buatLaporan($this->waliKelas($this->sekolahA), 'ditolak');
        $sppgLain = $this->buatLaporan($this->waliKelas($this->sekolahB), 'diteruskan');

        $this->actingAs($this->petugas($this->sppgA));
        $this->get("/petugas-dapur/laporan/{$diteruskan->id}")->assertOk();
        $this->get("/petugas-dapur/laporan/{$dikirim->id}")->assertNotFound();
        $this->get("/petugas-dapur/laporan/{$ditolak->id}")->assertNotFound();
        $this->get("/petugas-dapur/laporan/{$sppgLain->id}")->assertNotFound();
        $this->post("/petugas-dapur/laporan/{$sppgLain->id}/aksi", ['aksi' => 'proses'])->assertNotFound();
    }

    public function test_wali_kelas_hanya_melihat_laporan_sendiri(): void
    {
        $milikku = $this->buatLaporan($wali = $this->waliKelas());
        $rekan = $this->buatLaporan($this->waliKelas());

        $this->actingAs($wali)->get("/wali-kelas/laporan/{$milikku->id}")->assertOk();
        $this->get("/wali-kelas/laporan/{$rekan->id}")->assertNotFound();
    }

    public function test_foto_hanya_bisa_dibuka_yang_berhak(): void
    {
        $wali = $this->waliKelas();
        $laporan = $this->buatLaporan($wali);
        Storage::disk('local')->put('laporan/x.jpg', 'isi');
        $laporan->update(['foto' => 'laporan/x.jpg']);

        $this->actingAs($wali)->get("/laporan/{$laporan->id}/foto")->assertOk();
        $this->actingAs($this->superAdmin())->get("/laporan/{$laporan->id}/foto")->assertOk();
        $this->actingAs($this->waliKelas())->get("/laporan/{$laporan->id}/foto")->assertNotFound();
        $this->actingAs($this->adminSekolah($this->sekolahA2))->get("/laporan/{$laporan->id}/foto")->assertNotFound();
        $this->actingAs($this->petugas())->get("/laporan/{$laporan->id}/foto")->assertNotFound(); // belum diteruskan
    }

    public function test_petugas_dapur_mengelola_jadwal_menu_sppg_sendiri(): void
    {
        $petugas = $this->petugas();
        $this->sppgA->jadwalMenu()->create(['tanggal' => '2026-12-01', 'menu' => 'Menu Khas A']);
        $milikB = $this->sppgB->jadwalMenu()->create(['tanggal' => '2026-12-01', 'menu' => 'Menu Khas B']);

        $this->actingAs($petugas)->get('/petugas-dapur/jadwal-menu')
            ->assertOk()->assertSee('Menu Khas A')->assertDontSee('Menu Khas B');

        // sppg_id dipaksa dari akun, bukan dari input.
        $this->post('/petugas-dapur/jadwal-menu', ['sppg_id' => $this->sppgB->id, 'tanggal' => '2026-12-02', 'menu' => 'Baru'])->assertRedirect();
        $this->assertDatabaseHas('jadwal_menu', ['menu' => 'Baru', 'sppg_id' => $this->sppgA->id]);
        $this->post('/petugas-dapur/jadwal-menu', ['tanggal' => '2026-12-02', 'menu' => 'Dobel'])->assertSessionHasErrors('tanggal');

        $this->get("/petugas-dapur/jadwal-menu/{$milikB->id}/edit")->assertNotFound();
        $this->put("/petugas-dapur/jadwal-menu/{$milikB->id}", ['tanggal' => '2026-12-09', 'menu' => 'Ubah'])->assertNotFound();
        $this->delete("/petugas-dapur/jadwal-menu/{$milikB->id}")->assertNotFound();
        $this->assertDatabaseHas('jadwal_menu', ['id' => $milikB->id, 'menu' => 'Menu Khas B']);
    }

    public function test_admin_sekolah_tidak_lagi_punya_halaman_jadwal_menu(): void
    {
        $this->actingAs($this->adminSekolah())->get('/admin-sekolah/jadwal-menu')->assertNotFound();
        $this->actingAs($this->adminSekolah())->get('/petugas-dapur/jadwal-menu')->assertForbidden();
    }

    public function test_admin_sekolah_membuat_dan_mengelola_wali_kelas_sekolahnya(): void
    {
        $admin = $this->adminSekolah($this->sekolahA);
        $lain = $this->waliKelas($this->sekolahA2);
        $this->actingAs($admin);

        // role & sekolah dipaksa server walau input dipalsukan.
        $this->post('/admin-sekolah/wali-kelas', [
            'name' => 'Bu Sari', 'email' => 'sari@mbg.test', 'password' => 'rahasia123', 'aktif' => 1,
            'role' => User::SUPER_ADMIN, 'sekolah_id' => $this->sekolahA2->id,
        ])->assertRedirect(route('adminsekolah.wali.index'));
        $baru = User::where('email', 'sari@mbg.test')->firstOrFail();
        $this->assertSame(User::WALI_KELAS, $baru->role);
        $this->assertSame($this->sekolahA->id, $baru->sekolah_id);

        $this->get('/admin-sekolah/wali-kelas')->assertOk()->assertSee('Bu Sari')->assertDontSee($lain->email);
        $this->post('/admin-sekolah/wali-kelas', ['name' => 'X', 'email' => 'sari@mbg.test', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->post('/admin-sekolah/wali-kelas', ['name' => 'X', 'email' => 'x@mbg.test', 'password' => 'pendek'])->assertSessionHasErrors('password');

        $this->put("/admin-sekolah/wali-kelas/{$baru->id}", ['name' => 'Bu Sari S', 'email' => 'sari@mbg.test', 'aktif' => 0])->assertRedirect();
        $this->assertFalse($baru->fresh()->aktif);
        $this->assertSame('Bu Sari S', $baru->fresh()->name);
        $this->patch("/admin-sekolah/wali-kelas/{$baru->id}/aktif")->assertRedirect();
        $this->assertTrue($baru->fresh()->aktif);
        $this->post("/admin-sekolah/wali-kelas/{$baru->id}/reset-password", ['password' => 'baru12345'])->assertRedirect();

        // Tidak bisa menyentuh wali kelas sekolah lain atau akun non-wali.
        $this->get("/admin-sekolah/wali-kelas/{$lain->id}/edit")->assertNotFound();
        $this->patch("/admin-sekolah/wali-kelas/{$lain->id}/aktif")->assertNotFound();
        $this->delete("/admin-sekolah/wali-kelas/{$lain->id}")->assertNotFound();
        $this->get("/admin-sekolah/wali-kelas/{$admin->id}/edit")->assertNotFound();

        $this->delete("/admin-sekolah/wali-kelas/{$baru->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $baru->id]);

        // Role lain tidak boleh masuk.
        $this->actingAs($this->waliKelas())->get('/admin-sekolah/wali-kelas')->assertForbidden();
        $this->actingAs($this->petugas())->post('/admin-sekolah/wali-kelas', [])->assertForbidden();
    }
}
