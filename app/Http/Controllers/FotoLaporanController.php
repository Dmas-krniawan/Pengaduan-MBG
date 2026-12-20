<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoLaporanController extends Controller
{
    // Foto disimpan di disk privat; hanya pengguna yang boleh melihat laporannya yang bisa membuka foto.
    public function __invoke(Request $request, int $laporan)
    {
        $item = Laporan::untuk($request->user())->findOrFail($laporan);

        abort_unless($item->foto && Storage::disk('local')->exists($item->foto), 404);

        return Storage::disk('local')->response($item->foto);
    }
}
