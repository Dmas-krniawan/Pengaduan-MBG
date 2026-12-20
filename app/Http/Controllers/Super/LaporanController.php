<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Concerns\MenanganiLaporan;
use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Sppg;
use Illuminate\Http\Request;

// Super Admin hanya memantau (index + detail), tanpa aksi status.
class LaporanController extends Controller
{
    use MenanganiLaporan;

    protected function rutePrefix(): string
    {
        return 'super.laporan';
    }

    protected function queryDaftar(Request $request)
    {
        return $this->queryDaftarDasar($request)
            ->when($request->integer('sekolah_id') > 0, fn ($q) => $q->where('laporan.sekolah_id', $request->integer('sekolah_id')))
            ->when($request->integer('sppg_id') > 0, fn ($q) => $q->where('laporan.sppg_id', $request->integer('sppg_id')));
    }

    protected function dataTambahanIndex(Request $request): array
    {
        return [
            'filterLengkap' => true,
            'daftarSekolah' => Sekolah::orderBy('nama')->get(['id', 'nama']),
            'daftarSppg' => Sppg::orderBy('nama')->get(['id', 'nama']),
        ];
    }
}
