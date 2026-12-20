<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Laporan;
use App\Models\User;

// Angka ringkasan dashboard, selalu dibatasi oleh Laporan::untuk().
trait RingkasanLaporan
{
    protected function hitungStatus(User $user): array
    {
        return Laporan::untuk($user)
            ->selectRaw('laporan.status, count(*) as n')
            ->groupBy('laporan.status')
            ->pluck('n', 'status')
            ->all();
    }

    protected function hitungKategori(User $user)
    {
        return Laporan::untuk($user)
            ->join('kategori_makanan', 'kategori_makanan.id', '=', 'laporan.kategori_makanan_id')
            ->selectRaw('kategori_makanan.nama as nama, count(*) as n')
            ->groupBy('kategori_makanan.nama')
            ->orderByDesc('n')
            ->pluck('n', 'nama');
    }

    protected function laporanTerbaru(User $user, int $jumlah = 5)
    {
        return Laporan::untuk($user)->with(['kategori', 'sekolah'])->latest('laporan.id')->take($jumlah)->get();
    }
}
