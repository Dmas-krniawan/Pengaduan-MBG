<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Sppg;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SppgController extends Controller
{
    public function index()
    {
        return view('super.sppg.index', [
            'items' => Sppg::withCount(['sekolah', 'petugas'])->orderBy('nama')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('super.sppg.form', ['item' => new Sppg]);
    }

    public function store(Request $request)
    {
        Sppg::create($this->validated($request));

        return redirect()->route('super.sppg.index')->with('sukses', 'SPPG berhasil ditambahkan.');
    }

    public function edit(Sppg $sppg)
    {
        return view('super.sppg.form', ['item' => $sppg]);
    }

    public function update(Request $request, Sppg $sppg)
    {
        $sppg->update($this->validated($request, $sppg));

        return redirect()->route('super.sppg.index')->with('sukses', 'SPPG berhasil diubah.');
    }

    public function destroy(Sppg $sppg)
    {
        try {
            // Jadwal menu ikut terhapus; sekolah, petugas, dan laporan menahan penghapusan.
            DB::transaction(function () use ($sppg) {
                $sppg->jadwalMenu()->delete();
                $sppg->delete();
            });
        } catch (QueryException) {
            return back()->with('gagal', 'SPPG masih dipakai (sekolah, akun petugas, atau laporan), tidak bisa dihapus.');
        }

        return back()->with('sukses', 'SPPG berhasil dihapus.');
    }

    private function validated(Request $request, ?Sppg $sppg = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('sppg', 'kode')->ignore($sppg)],
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);
    }
}
