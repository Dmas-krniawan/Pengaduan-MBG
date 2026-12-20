<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\Menu;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('menu.index', ['items' => Menu::with('dapur')->latest('tanggal')->paginate(10)]);
    }

    public function create()
    {
        return view('menu.form', ['item' => new Menu, 'daftarDapur' => Dapur::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Menu::create($this->validated($request));

        return redirect()->route('menu.index')->with('sukses', 'Data berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menu.form', ['item' => $menu, 'daftarDapur' => Dapur::orderBy('nama')->get()]);
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->validated($request));

        return redirect()->route('menu.index')->with('sukses', 'Data berhasil diubah.');
    }

    public function destroy(Menu $menu)
    {
        if (Pengaduan::where('menu_id', $menu->id)->exists()) {
            return back()->with('gagal', 'Data masih dipakai, tidak bisa dihapus.');
        }

        $menu->delete();

        return back()->with('sukses', 'Data berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date'],
            'nama' => ['required', 'string', 'max:150'],
            'dapur_id' => ['required', 'exists:dapur,id'],
        ]);
    }
}
