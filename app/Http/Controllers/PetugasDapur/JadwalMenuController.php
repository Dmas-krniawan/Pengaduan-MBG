<?php

namespace App\Http\Controllers\PetugasDapur;

use App\Http\Controllers\Controller;
use App\Models\JadwalMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Data master jadwal menu dikelola Petugas Dapur, terbatas pada SPPG miliknya sendiri.
class JadwalMenuController extends Controller
{
    public function index(Request $request)
    {
        $sppg = $this->sppg($request);

        $items = JadwalMenu::where('sppg_id', $sppg->id)
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('dapur.jadwal.index', ['items' => $items, 'sppg' => $sppg]);
    }

    public function create(Request $request)
    {
        return view('dapur.jadwal.form', ['item' => new JadwalMenu, 'sppg' => $this->sppg($request)]);
    }

    public function store(Request $request)
    {
        $sppg = $this->sppg($request);

        JadwalMenu::create($this->validated($request, $sppg->id) + ['sppg_id' => $sppg->id]);

        return redirect()->route('dapur.jadwal.index')->with('sukses', 'Jadwal menu berhasil ditambahkan.');
    }

    public function edit(Request $request, JadwalMenu $jadwal)
    {
        $sppg = $this->sppg($request);
        $this->pastikanMilik($jadwal, $sppg->id);

        return view('dapur.jadwal.form', ['item' => $jadwal, 'sppg' => $sppg]);
    }

    public function update(Request $request, JadwalMenu $jadwal)
    {
        $sppg = $this->sppg($request);
        $this->pastikanMilik($jadwal, $sppg->id);

        $jadwal->update($this->validated($request, $sppg->id, $jadwal));

        return redirect()->route('dapur.jadwal.index')->with('sukses', 'Jadwal menu berhasil diubah.');
    }

    public function destroy(Request $request, JadwalMenu $jadwal)
    {
        $this->pastikanMilik($jadwal, $this->sppg($request)->id);

        $jadwal->delete();

        return back()->with('sukses', 'Jadwal menu berhasil dihapus.');
    }

    private function sppg(Request $request)
    {
        $sppg = $request->user()->sppg;
        abort_unless($sppg, 403, 'Akun belum terhubung ke SPPG.');

        return $sppg;
    }

    // Jadwal milik SPPG lain disamarkan sebagai 404.
    private function pastikanMilik(JadwalMenu $jadwal, int $sppgId): void
    {
        abort_unless($jadwal->sppg_id === $sppgId, 404);
    }

    private function validated(Request $request, int $sppgId, ?JadwalMenu $jadwal = null): array
    {
        return $request->validate([
            'tanggal' => [
                'required', 'date',
                Rule::unique('jadwal_menu', 'tanggal')->where('sppg_id', $sppgId)->ignore($jadwal),
            ],
            'menu' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal.unique' => 'SPPG ini sudah punya jadwal menu pada tanggal tersebut.',
        ]);
    }
}
