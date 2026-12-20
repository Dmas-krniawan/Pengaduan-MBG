<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\JadwalMenu;
use App\Models\Sppg;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalMenuController extends Controller
{
    public function index(Request $request)
    {
        $items = JadwalMenu::with('sppg')
            ->when($request->integer('sppg_id') > 0, fn ($q) => $q->where('sppg_id', $request->integer('sppg_id')))
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('super.jadwal.index', ['items' => $items, 'daftarSppg' => Sppg::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('super.jadwal.form', ['item' => new JadwalMenu, 'daftarSppg' => Sppg::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        JadwalMenu::create($this->validated($request));

        return redirect()->route('super.jadwal.index')->with('sukses', 'Jadwal menu berhasil ditambahkan.');
    }

    public function edit(JadwalMenu $jadwal)
    {
        return view('super.jadwal.form', ['item' => $jadwal, 'daftarSppg' => Sppg::orderBy('nama')->get()]);
    }

    public function update(Request $request, JadwalMenu $jadwal)
    {
        $jadwal->update($this->validated($request, $jadwal));

        return redirect()->route('super.jadwal.index')->with('sukses', 'Jadwal menu berhasil diubah.');
    }

    public function destroy(JadwalMenu $jadwal)
    {
        $jadwal->delete();

        return back()->with('sukses', 'Jadwal menu berhasil dihapus.');
    }

    private function validated(Request $request, ?JadwalMenu $jadwal = null): array
    {
        return $request->validate([
            'sppg_id' => ['required', 'exists:sppg,id'],
            'tanggal' => [
                'required', 'date',
                Rule::unique('jadwal_menu', 'tanggal')->where('sppg_id', $request->input('sppg_id'))->ignore($jadwal),
            ],
            'menu' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal.unique' => 'SPPG ini sudah punya jadwal menu pada tanggal tersebut.',
        ]);
    }
}
