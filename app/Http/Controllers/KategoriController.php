<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index', ['items' => Kategori::orderBy('nama')->paginate(10)]);
    }

    public function create()
    {
        return view('kategori.form', ['item' => new Kategori]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->validated($request));

        return redirect()->route('kategori.index')->with('sukses', 'Data berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', ['item' => $kategori]);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validated($request, $kategori));

        return redirect()->route('kategori.index')->with('sukses', 'Data berhasil diubah.');
    }

    public function destroy(Kategori $kategori)
    {
        if (Pengaduan::where('kategori_id', $kategori->id)->exists()) {
            return back()->with('gagal', 'Data masih dipakai, tidak bisa dihapus.');
        }

        $kategori->delete();

        return back()->with('sukses', 'Data berhasil dihapus.');
    }

    private function validated(Request $request, ?Kategori $ignore = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori')->ignore($ignore)],
        ]);
    }
}
