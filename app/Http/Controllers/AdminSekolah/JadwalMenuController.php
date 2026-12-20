<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Models\JadwalMenu;
use Illuminate\Http\Request;

// Read-only: Admin Sekolah hanya melihat jadwal menu SPPG yang melayani sekolahnya.
class JadwalMenuController extends Controller
{
    public function index(Request $request)
    {
        $sekolah = $request->user()->sekolah;
        abort_unless($sekolah, 403, 'Akun belum terhubung ke sekolah.');

        $items = JadwalMenu::where('sppg_id', $sekolah->sppg_id)
            ->whereDate('tanggal', '>=', today()->subDays(7))
            ->orderBy('tanggal')
            ->paginate(15);

        return view('jadwal.sekolah', ['items' => $items, 'sekolah' => $sekolah->load('sppg')]);
    }
}
