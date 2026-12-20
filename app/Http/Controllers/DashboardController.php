<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $ringkasan = $user->role === 'admin' ? [
            'Sekolah' => Sekolah::count(),
            'Dapur' => Dapur::count(),
            'Kategori' => Kategori::count(),
            'Menu' => Menu::count(),
        ] : [];

        // Pelapor melihat menu dari dapur pemasok sekolahnya, petugas melihat menu dapurnya.
        $dapurId = $user->role === 'petugas' ? $user->dapur_id : $user->sekolah?->dapur_id;
        $menuHariIni = Menu::where('dapur_id', $dapurId)->whereDate('tanggal', today())->get();

        return view('dashboard', compact('user', 'ringkasan', 'menuHariIni'));
    }
}
