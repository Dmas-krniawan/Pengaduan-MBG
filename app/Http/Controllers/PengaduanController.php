<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $items = Pengaduan::untuk($request->user())->with(['kategori', 'menu', 'sekolah'])->latest('id')->paginate(10);

        return view('pengaduan.index', compact('items'));
    }

    public function create(Request $request)
    {
        $sekolah = $request->user()->sekolah;
        abort_unless($sekolah, 403, 'Akun belum terhubung ke sekolah.');

        return view('pengaduan.create', [
            'daftarMenu' => Menu::where('dapur_id', $sekolah->dapur_id)->whereDate('tanggal', '<=', today())->latest('tanggal')->take(14)->get(),
            'daftarKategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $sekolah = $user->sekolah;
        abort_unless($sekolah, 403, 'Akun belum terhubung ke sekolah.');

        $data = $request->validate([
            'menu_id' => ['required', Rule::exists('menu', 'id')->where('dapur_id', $sekolah->dapur_id)],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Disimpan di folder privat, hanya bisa dibuka lewat method foto().
        $data['foto'] = $request->file('foto')->store('pengaduan', 'local');

        $pengaduan = DB::transaction(function () use ($data, $user, $sekolah) {
            $pengaduan = Pengaduan::create($data + [
                'user_id' => $user->id,
                'sekolah_id' => $sekolah->id,
                'dapur_id' => $sekolah->dapur_id,
                'status' => 'menunggu',
            ]);
            $pengaduan->riwayat()->create(['user_id' => $user->id, 'status' => 'menunggu']);

            return $pengaduan;
        });

        return redirect()->route('pengaduan.show', $pengaduan)->with('sukses', 'Pengaduan terkirim.');
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        $this->pastikanBolehLihat($request, $pengaduan);

        return view('pengaduan.show', [
            'item' => $pengaduan->load(['user', 'sekolah', 'menu', 'kategori', 'riwayat.user']),
            'daftarAksi' => $pengaduan->aksiUntuk($request->user()),
        ]);
    }

    public function foto(Request $request, Pengaduan $pengaduan)
    {
        $this->pastikanBolehLihat($request, $pengaduan);

        return Storage::disk('local')->response($pengaduan->foto);
    }

    public function aksi(Request $request, Pengaduan $pengaduan)
    {
        $this->pastikanBolehLihat($request, $pengaduan);

        $request->validate(['aksi' => ['required', Rule::in(array_keys(Pengaduan::AKSI))]]);
        $aksi = Pengaduan::AKSI[$request->input('aksi')];

        abort_unless($aksi['role'] === $request->user()->role, 403);

        $data = $request->validate([
            'catatan' => [$aksi['wajib_catatan'] ? 'required' : 'nullable', 'string', 'max:1000'],
        ]);

        $berhasil = DB::transaction(function () use ($request, $pengaduan, $aksi, $data) {
            // Syarat status lama mencegah aksi dobel (misalnya tombol diklik dua kali).
            $jumlah = Pengaduan::whereKey($pengaduan->id)->where('status', $aksi['dari'])->update(['status' => $aksi['ke']]);

            if ($jumlah === 0) {
                return false;
            }

            $pengaduan->riwayat()->create([
                'user_id' => $request->user()->id,
                'status' => $aksi['ke'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            return true;
        });

        // Petugas dan admin tetap berhak melihat setelah aksinya berhasil.
        return redirect()->route('pengaduan.show', $pengaduan)->with(
            $berhasil ? 'sukses' : 'gagal',
            $berhasil ? 'Status diperbarui.' : 'Status sudah berubah, aksi tidak dijalankan.'
        );
    }

    private function pastikanBolehLihat(Request $request, Pengaduan $pengaduan): void
    {
        abort_unless(Pengaduan::untuk($request->user())->whereKey($pengaduan->id)->exists(), 403);
    }
}
