<?php

namespace Database\Seeders;

use App\Models\JadwalMenu;
use App\Models\KategoriMakanan;
use App\Models\Laporan;
use App\Models\Sekolah;
use App\Models\Sppg;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Data contoh. Semua password contoh adalah "password": WAJIB diganti sebelum dipasang di server.
    public function run(): void
    {
        $sppg1 = Sppg::updateOrCreate(['kode' => 'SPPG-001'], ['nama' => 'SPPG Contoh Palembang', 'alamat' => 'Jl. Contoh No. 1, Palembang']);
        $sppg2 = Sppg::updateOrCreate(['kode' => 'SPPG-002'], ['nama' => 'SPPG Contoh Ogan Ilir', 'alamat' => 'Jl. Contoh No. 2, Indralaya']);

        $sekolah1 = Sekolah::updateOrCreate(['npsn' => '10000001'], ['sppg_id' => $sppg1->id, 'nama' => 'SDN 1 Contoh', 'alamat' => 'Jl. Pendidikan No. 10, Palembang']);
        Sekolah::updateOrCreate(['npsn' => '10000002'], ['sppg_id' => $sppg1->id, 'nama' => 'SDN 2 Contoh', 'alamat' => 'Jl. Pendidikan No. 20, Palembang']);
        Sekolah::updateOrCreate(['npsn' => '10000003'], ['sppg_id' => $sppg2->id, 'nama' => 'SMPN 1 Contoh', 'alamat' => 'Jl. Merdeka No. 5, Indralaya']);

        $kategori = [];
        foreach (['Rasa atau aroma tidak layak', 'Kebersihan', 'Porsi kurang', 'Keterlambatan pengiriman', 'Makanan basi atau rusak', 'Lainnya'] as $nama) {
            $kategori[$nama] = KategoriMakanan::firstOrCreate(['nama' => $nama]);
        }

        $menu = ['Nasi, ayam goreng, tumis sayur, jeruk', 'Nasi, telur balado, capcay, pisang', 'Nasi, ikan bakar, sayur bening, semangka', 'Nasi, tempe orek, sayur lodeh, pepaya', 'Nasi, daging semur, buncis, apel'];
        foreach ([$sppg1, $sppg2] as $i => $sppg) {
            foreach (range(-2, 4) as $selisih) {
                JadwalMenu::updateOrCreate(
                    ['sppg_id' => $sppg->id, 'tanggal' => today()->addDays($selisih)->toDateString()],
                    ['menu' => $menu[(abs($selisih) + $i) % count($menu)], 'keterangan' => null]
                );
            }
        }

        $akun = fn (array $kunci, array $data) => User::updateOrCreate($kunci, $data + ['password' => 'password', 'aktif' => true]);

        $akun(['email' => 'superadmin@mbg.test'], ['name' => 'Super Admin Pusat', 'role' => User::SUPER_ADMIN, 'sekolah_id' => null, 'sppg_id' => null]);
        $adminSekolah = $akun(['email' => 'adminsekolah@mbg.test'], ['name' => 'Admin SDN 1', 'role' => User::ADMIN_SEKOLAH, 'sekolah_id' => $sekolah1->id, 'sppg_id' => null]);
        $wali = $akun(['email' => 'walikelas@mbg.test'], ['name' => 'Wali Kelas 4A', 'role' => User::WALI_KELAS, 'sekolah_id' => $sekolah1->id, 'sppg_id' => null]);
        $petugas = $akun(['email' => 'petugas@mbg.test'], ['name' => 'Petugas Dapur 1', 'role' => User::PETUGAS_DAPUR, 'sekolah_id' => null, 'sppg_id' => $sppg1->id]);

        if (Laporan::exists()) {
            return;
        }

        // Laporan contoh pada beberapa tahap alur.
        $buat = function (string $status, string $kat, string $deskripsi, int $hariLalu, array $riwayat) use ($wali, $sekolah1, $sppg1, $kategori, $adminSekolah, $petugas) {
            $laporan = Laporan::create([
                'pelapor_id' => $wali->id,
                'sekolah_id' => $sekolah1->id,
                'sppg_id' => $sppg1->id,
                'kategori_makanan_id' => $kategori[$kat]->id,
                'tanggal' => today()->subDays($hariLalu)->toDateString(),
                'deskripsi' => $deskripsi,
                'status' => 'dikirim',
            ]);
            $laporan->riwayat()->create(['user_id' => $wali->id, 'status' => 'dikirim']);
            foreach ($riwayat as [$aksi, $pengguna, $catatan]) {
                $laporan->terapkan($pengguna === 'admin' ? $adminSekolah : $petugas, $aksi, $catatan);
            }
        };

        $buat('dikirim', 'Porsi kurang', 'Porsi nasi untuk kelas 4A kurang dari biasanya, beberapa siswa meminta tambahan.', 0, []);
        $buat('diteruskan', 'Rasa atau aroma tidak layak', 'Sayur terasa asam dan berbau kurang sedap saat dibuka.', 1, [['verifikasi_teruskan', 'admin', 'Sudah dicek, sampel masih ada di sekolah.']]);
        $buat('selesai', 'Keterlambatan pengiriman', 'Makanan tiba pukul 11.30, melewati jam istirahat.', 3, [
            ['verifikasi_teruskan', 'admin', null],
            ['proses', 'petugas', null],
            ['selesai', 'petugas', 'Armada pengiriman ditambah, jadwal berangkat dimajukan 30 menit.'],
        ]);
        $buat('ditolak', 'Lainnya', 'Menu hari ini kurang disukai.', 4, [['tolak', 'admin', 'Bukan masalah mutu atau keamanan makanan.']]);
    }
}
