<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Daftar, detail, dan aksi status laporan yang dipakai bersama oleh tiap role.
 * Semua query lewat Laporan::untuk($user), jadi pembatasan data per role selalu berlaku.
 */
trait MenanganiLaporan
{
    // Awalan nama route, mis. 'adminsekolah.laporan' (dipakai view untuk membuat link).
    abstract protected function rutePrefix(): string;

    protected function queryDaftar(Request $request)
    {
        return $this->queryDaftarDasar($request);
    }

    protected function queryDaftarDasar(Request $request)
    {
        return Laporan::untuk($request->user())
            ->with(['kategori', 'sekolah', 'sppg', 'pelapor'])
            ->when(
                is_string($request->query('status')) && array_key_exists($request->query('status'), Laporan::STATUS),
                fn ($q) => $q->where('laporan.status', $request->query('status'))
            );
    }

    public function index(Request $request)
    {
        return view('laporan.index', [
            'items' => $this->queryDaftar($request)->latest('laporan.id')->paginate(10)->withQueryString(),
            'rutePrefix' => $this->rutePrefix(),
        ] + $this->dataTambahanIndex($request));
    }

    protected function dataTambahanIndex(Request $request): array
    {
        return [];
    }

    public function show(Request $request, int $laporan)
    {
        $item = Laporan::untuk($request->user())
            ->with(['pelapor', 'sekolah', 'sppg', 'kategori', 'verifikator', 'penanggap', 'riwayat.user'])
            ->findOrFail($laporan);

        return view('laporan.show', [
            'item' => $item,
            'rutePrefix' => $this->rutePrefix(),
            'daftarAksi' => $item->aksiUntuk($request->user()),
        ]);
    }

    public function aksi(Request $request, int $laporan)
    {
        $user = $request->user();
        $item = Laporan::untuk($user)->findOrFail($laporan);

        $request->validate(['aksi' => ['required', Rule::in(array_keys(Laporan::AKSI))]]);
        $definisi = Laporan::AKSI[$request->input('aksi')];

        abort_unless($definisi['role'] === $user->role, 403);

        $data = $request->validate([
            'catatan' => [$definisi['wajib_catatan'] ? 'required' : 'nullable', 'string', 'min:3', 'max:1000'],
        ], [
            'catatan.required' => $user->role === 'admin_sekolah'
                ? 'Alasan penolakan wajib diisi.'
                : 'Tanggapan wajib diisi.',
        ]);

        $berhasil = $item->terapkan($user, $request->input('aksi'), $data['catatan'] ?? null);

        return redirect()->route($this->rutePrefix().'.show', $item->id)->with(
            $berhasil ? 'sukses' : 'gagal',
            $berhasil ? 'Laporan diperbarui: '.$definisi['label'].'.' : 'Status laporan sudah berubah, aksi tidak dijalankan.'
        );
    }
}
