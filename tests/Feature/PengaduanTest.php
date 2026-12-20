<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed();
    }

    private function sebagai(string $role): static
    {
        return $this->actingAs(User::where('role', $role)->firstOrFail());
    }

    private function buat(): Pengaduan
    {
        $this->sebagai('pelapor')->post('/pengaduan', [
            'menu_id' => Menu::first()->id,
            'kategori_id' => Kategori::first()->id,
            'deskripsi' => 'Sayur berbau tidak sedap.',
            'foto' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasNoErrors();

        return Pengaduan::firstOrFail();
    }

    private function aksi(string $role, Pengaduan $p, string $aksi, ?string $catatan = null)
    {
        return $this->sebagai($role)->post("/pengaduan/{$p->id}/aksi", compact('aksi', 'catatan'));
    }

    public function test_alur_lengkap_sampai_selesai(): void
    {
        $p = $this->buat();
        $this->aksi('admin', $p, 'teruskan');
        $this->aksi('petugas', $p, 'tindaklanjuti', 'Bahan diganti.');
        $this->aksi('pelapor', $p, 'kembalikan', 'Masih berbau.');
        $this->aksi('petugas', $p, 'tindaklanjuti', 'Proses masak diperbaiki.');
        $this->aksi('pelapor', $p, 'selesai');

        $this->assertSame('selesai', $p->fresh()->status);
        $this->assertSame(6, $p->riwayat()->count());
    }

    public function test_petugas_belum_bisa_melihat_sebelum_diverifikasi(): void
    {
        $p = $this->buat();
        $this->sebagai('petugas')->get("/pengaduan/{$p->id}")->assertForbidden();
    }

    public function test_menolak_wajib_isi_catatan(): void
    {
        $p = $this->buat();
        $this->aksi('admin', $p, 'tolak')->assertSessionHasErrors('catatan');
        $this->assertSame('menunggu', $p->fresh()->status);
    }

    public function test_pelapor_tidak_bisa_memverifikasi(): void
    {
        $p = $this->buat();
        $this->aksi('pelapor', $p, 'teruskan')->assertForbidden();
    }

    public function test_halaman_dan_foto_terbuka(): void
    {
        $p = $this->buat();
        foreach (['/pengaduan', '/pengaduan/create', "/pengaduan/{$p->id}", "/pengaduan/{$p->id}/foto"] as $url) {
            $this->sebagai('pelapor')->get($url)->assertOk();
        }
    }
}
