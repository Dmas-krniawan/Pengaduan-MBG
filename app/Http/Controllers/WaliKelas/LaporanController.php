<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Concerns\MenanganiLaporan;
use App\Http\Controllers\Controller;
use App\Models\KategoriMakanan;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    use MenanganiLaporan;

    protected function rutePrefix(): string
    {
        return 'wali.laporan';
    }

    // index() dan show() dari trait: Wali Kelas hanya melihat laporan miliknya (lihat Laporan::scopeUntuk).

    public function create(Request $request)
    {
        abort_unless($request->user()->sekolah, 403, 'Akun belum terhubung ke sekolah.');

        return view('wali.laporan-create', ['daftarKategori' => KategoriMakanan::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $sekolah = $user->sekolah;
        abort_unless($sekolah, 403, 'Akun belum terhubung ke sekolah.');

        $data = $request->validate([
            'kategori_makanan_id' => ['required', 'exists:kategori_makanan,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Foto disimpan di disk privat dan hanya dilayani lewat FotoLaporanController.
        $path = $request->hasFile('foto') ? $request->file('foto')->store('laporan', 'local') : null;

        try {
            $laporan = DB::transaction(function () use ($data, $user, $sekolah, $path) {
                $laporan = Laporan::create([
                    'pelapor_id' => $user->id,
                    'sekolah_id' => $sekolah->id,
                    'sppg_id' => $sekolah->sppg_id,
                    'kategori_makanan_id' => $data['kategori_makanan_id'],
                    'tanggal' => $data['tanggal'],
                    'deskripsi' => $data['deskripsi'],
                    'foto' => $path,
                    'status' => 'dikirim',
                ]);
                $laporan->riwayat()->create(['user_id' => $user->id, 'status' => 'dikirim']);

                return $laporan;
            });
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        return redirect()->route('wali.laporan.show', $laporan->id)->with('sukses', 'Laporan terkirim ke Admin Sekolah.');
    }
}
