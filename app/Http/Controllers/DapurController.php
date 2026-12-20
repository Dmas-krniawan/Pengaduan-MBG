<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class DapurController extends Controller
{
    public function index()
    {
        return view('dapur.index', ['items' => Dapur::orderBy('nama')->paginate(10)]);
    }

    public function create()
    {
        return view('dapur.form', ['item' => new Dapur]);
    }

    public function store(Request $request)
    {
        Dapur::create($this->validated($request));

        return redirect()->route('dapur.index')->with('sukses', 'Data berhasil ditambahkan.');
    }

    public function edit(Dapur $dapur)
    {
        return view('dapur.form', ['item' => $dapur]);
    }

    public function update(Request $request, Dapur $dapur)
    {
        $dapur->update($this->validated($request));

        return redirect()->route('dapur.index')->with('sukses', 'Data berhasil diubah.');
    }

    public function destroy(Dapur $dapur)
    {
        if ($dapur->sekolah()->exists() || $dapur->menu()->exists() || Pengaduan::where('dapur_id', $dapur->id)->exists()) {
            return back()->with('gagal', 'Data masih dipakai, tidak bisa dihapus.');
        }

        $dapur->delete();

        return back()->with('sukses', 'Data berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);
    }
}
