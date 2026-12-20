<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\Sekolah;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function index()
    {
        return view('sekolah.index', ['items' => Sekolah::with('dapur')->orderBy('nama')->paginate(10)]);
    }

    public function create()
    {
        return view('sekolah.form', ['item' => new Sekolah, 'daftarDapur' => Dapur::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Sekolah::create($this->validated($request));

        return redirect()->route('sekolah.index')->with('sukses', 'Data berhasil ditambahkan.');
    }

    public function edit(Sekolah $sekolah)
    {
        return view('sekolah.form', ['item' => $sekolah, 'daftarDapur' => Dapur::orderBy('nama')->get()]);
    }

    public function update(Request $request, Sekolah $sekolah)
    {
        $sekolah->update($this->validated($request));

        return redirect()->route('sekolah.index')->with('sukses', 'Data berhasil diubah.');
    }

    public function destroy(Sekolah $sekolah)
    {
        if (Pengaduan::where('sekolah_id', $sekolah->id)->exists()) {
            return back()->with('gagal', 'Data masih dipakai, tidak bisa dihapus.');
        }

        $sekolah->delete();

        return back()->with('sukses', 'Data berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'dapur_id' => ['required', 'exists:dapur,id'],
        ]);
    }
}
