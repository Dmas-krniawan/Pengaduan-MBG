<?php

namespace App\Http\Controllers\PetugasDapur;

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

        return view('dashboard', [
            'judul' => 'Selamat datang, '.$user->name,
            'sub' => ($user->sppg?->nama ?? 'SPPG belum diatur').' — ada '.($hitung['diteruskan'] ?? 0).' laporan baru yang perlu diproses.',
            'aksiHero' => ['Proses laporan →', route('dapur.laporan.index', ['status' => 'diteruskan'])],
            'kartu' => [
                ['Masuk', $hitung['diteruskan'] ?? 0, 'Belum diproses', 'clock', 'amber'],
                ['Diproses', $hitung['diproses'] ?? 0, 'Sedang ditangani', 'wrench', 'ungu'],
                ['Selesai', $hitung['selesai'] ?? 0, 'Sudah ditandai selesai', 'check', 'hijau'],
            ],
            'terbaru' => $this->laporanTerbaru($user),
            'perKategori' => $this->hitungKategori($user),
            'rutePrefix' => 'dapur.laporan',
            'menuHariIni' => $user->sppg_id
                ? JadwalMenu::where('sppg_id', $user->sppg_id)->whereDate('tanggal', today())->first()
                : null,
            'linkMenu' => route('dapur.jadwal.index'),
        ]);
    }
}
