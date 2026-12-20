<?php

namespace App\Http\Controllers\AdminSekolah;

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
        $sekolah = $user->sekolah;
        $hitung = $this->hitungStatus($user);
        $perluVerifikasi = ($hitung['dikirim'] ?? 0) + ($hitung['diverifikasi'] ?? 0);

        return view('dashboard', [
            'judul' => 'Selamat datang, '.$user->name,
            'sub' => ($sekolah?->nama ?? 'Sekolah belum diatur').' — ada '.$perluVerifikasi.' laporan yang menunggu tindakan Anda.',
            'aksiHero' => ['Verifikasi laporan →', route('adminsekolah.laporan.index', ['status' => 'dikirim'])],
            'kartu' => [
                ['Dikirim', $hitung['dikirim'] ?? 0, 'Perlu diverifikasi', 'clock', 'amber'],
                ['Diverifikasi', $hitung['diverifikasi'] ?? 0, 'Siap diteruskan', 'check', 'biru'],
                ['Di dapur', ($hitung['diteruskan'] ?? 0) + ($hitung['diproses'] ?? 0), 'Diteruskan / diproses', 'send', 'ungu'],
                ['Selesai', $hitung['selesai'] ?? 0, 'Sudah ditanggapi', 'check', 'hijau'],
                ['Ditolak', $hitung['ditolak'] ?? 0, 'Dengan alasan', 'x', 'merah'],
            ],
            'terbaru' => $this->laporanTerbaru($user),
            'perKategori' => $this->hitungKategori($user),
            'rutePrefix' => 'adminsekolah.laporan',
            'menuHariIni' => $sekolah
                ? JadwalMenu::where('sppg_id', $sekolah->sppg_id)->whereDate('tanggal', today())->first()
                : null,
            'linkMenu' => null,
        ]);
    }
}
