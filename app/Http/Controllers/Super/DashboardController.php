<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\RingkasanLaporan;
use App\Models\KategoriMakanan;
use App\Models\Sekolah;
use App\Models\Sppg;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use RingkasanLaporan;

    public function __invoke(Request $request)
    {
        $user = $request->user();
        $hitung = $this->hitungStatus($user);

        return view('dashboard', [
            'judul' => 'Selamat datang, '.$user->name,
            'sub' => 'Pantau seluruh laporan dari semua sekolah.',
            'aksiHero' => ['Lihat semua laporan →', route('super.laporan.index')],
            'kartu' => [
                ['Total laporan', array_sum($hitung), 'Semua sekolah', 'chat', 'biru'],
                ['Dikirim', $hitung['dikirim'] ?? 0, 'Belum diverifikasi', 'clock', 'amber'],
                ['Di dapur', ($hitung['diteruskan'] ?? 0) + ($hitung['diproses'] ?? 0), 'Diteruskan / diproses', 'send', 'ungu'],
                ['Selesai', $hitung['selesai'] ?? 0, 'Sudah ditanggapi', 'check', 'hijau'],
                ['Sekolah', Sekolah::count(), 'Terdaftar', 'school', 'biru'],
                ['SPPG', Sppg::count(), 'Terdaftar', 'kitchen', 'biru'],
                ['Akun aktif', User::where('role', '!=', User::SUPER_ADMIN)->where('aktif', true)->count(), 'Selain Super Admin', 'users', 'hijau'],
                ['Kategori', KategoriMakanan::count(), 'Kategori makanan', 'tag', 'amber'],
            ],
            'terbaru' => $this->laporanTerbaru($user),
            'perKategori' => $this->hitungKategori($user),
            'rutePrefix' => 'super.laporan',
            'menuHariIni' => null,
        ]);
    }
}
