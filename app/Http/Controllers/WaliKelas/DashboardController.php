<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Concerns\RingkasanLaporan;
use App\Http\Controllers\Controller;
use App\Models\JadwalMenu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use RingkasanLaporan;

    public function __invoke(Request $request)
    {
        $user = $request->user();
        $hitung = $this->hitungStatus($user);
        $sekolah = $user->sekolah;

        return view('dashboard', [
            'judul' => 'Selamat datang, '.$user->name,
            'sub' => ($sekolah?->nama ?? 'Sekolah belum diatur').' — pantau status laporan Anda atau buat laporan baru.',
            'aksiHero' => ['Buat laporan →', route('wali.laporan.create')],
            'kartu' => [
                ['Dikirim', $hitung['dikirim'] ?? 0, 'Menunggu admin sekolah', 'clock', 'amber'],
                ['Diverifikasi', ($hitung['diverifikasi'] ?? 0) + ($hitung['diteruskan'] ?? 0), 'Diverifikasi / diteruskan', 'send', 'biru'],
                ['Diproses', $hitung['diproses'] ?? 0, 'Sedang ditangani dapur', 'wrench', 'ungu'],
                ['Selesai', $hitung['selesai'] ?? 0, 'Sudah ditanggapi', 'check', 'hijau'],
                ['Ditolak', $hitung['ditolak'] ?? 0, 'Lihat alasannya', 'x', 'merah'],
            ],
            'terbaru' => $this->laporanTerbaru($user),
            'perKategori' => collect(),
            'rutePrefix' => 'wali.laporan',
            'menuHariIni' => $sekolah
                ? JadwalMenu::where('sppg_id', $sekolah->sppg_id)->whereDate('tanggal', today())->first()
                : null,
            'linkMenu' => null,
        ]);
    }
}
