<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\KategoriMakanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriMakananController extends Controller
{
    public function index()
    {
        return view('super.kategori.index', [
            'items' => KategoriMakanan::withCount('laporan')->orderBy('nama')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('super.kategori.form', ['item' => new KategoriMakanan]);
    }

    public function store(Request $request)
    {
        KategoriMakanan::create($this->validated($request));

        return redirect()->route('super.kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriMakanan $kategori)
    {
        return view('super.kategori.form', ['item' => $kategori]);
    }

    public function update(Request $request, KategoriMakanan $kategori)
    {
        $kategori->update($this->validated($request, $kategori));

        return redirect()->route('super.kategori.index')->with('sukses', 'Kategori berhasil diubah.');
    }

    public function destroy(KategoriMakanan $kategori)
    {
        try {
            $kategori->delete();
        } catch (QueryException) {
            return back()->with('gagal', 'Kategori sudah dipakai laporan, tidak bisa dihapus.');
        }

        return back()->with('sukses', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?KategoriMakanan $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_makanan', 'nama')->ignore($kategori)],
        ]);
    }
}
