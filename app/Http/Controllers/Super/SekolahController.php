<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Sppg;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SekolahController extends Controller
{
    public function index()
    {
        return view('super.sekolah.index', [
            'items' => Sekolah::with('sppg')->withCount('users')->orderBy('nama')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('super.sekolah.form', ['item' => new Sekolah, 'daftarSppg' => Sppg::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Sekolah::create($this->validated($request));

        return redirect()->route('super.sekolah.index')->with('sukses', 'Sekolah berhasil ditambahkan.');
    }

    public function edit(Sekolah $sekolah)
    {
        return view('super.sekolah.form', ['item' => $sekolah, 'daftarSppg' => Sppg::orderBy('nama')->get()]);
    }

    public function update(Request $request, Sekolah $sekolah)
    {
        $sekolah->update($this->validated($request, $sekolah));

        return redirect()->route('super.sekolah.index')->with('sukses', 'Sekolah berhasil diubah.');
    }

    public function destroy(Sekolah $sekolah)
    {
        try {
            $sekolah->delete();
        } catch (QueryException) {
            return back()->with('gagal', 'Sekolah masih dipakai (akun atau laporan), tidak bisa dihapus.');
        }

        return back()->with('sukses', 'Sekolah berhasil dihapus.');
    }

    private function validated(Request $request, ?Sekolah $sekolah = null): array
    {
        return $request->validate([
            'sppg_id' => ['required', 'exists:sppg,id'],
            'npsn' => ['nullable', 'string', 'max:20', Rule::unique('sekolah', 'npsn')->ignore($sekolah)],
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);
    }
}
