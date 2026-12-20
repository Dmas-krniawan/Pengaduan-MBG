<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

// Admin Sekolah mengelola akun Wali Kelas, hanya untuk sekolahnya sendiri.
class WaliKelasController extends Controller
{
    public function index(Request $request)
    {
        $sekolah = $this->sekolah($request);

        $items = User::where('role', User::WALI_KELAS)
            ->where('sekolah_id', $sekolah->id)
            ->when($request->string('q')->trim()->isNotEmpty(), function ($q) use ($request) {
                $kata = '%'.addcslashes($request->string('q')->trim()->toString(), '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $kata)->orWhere('email', 'like', $kata));
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('adminsekolah.wali.index', ['items' => $items, 'sekolah' => $sekolah]);
    }

    public function create(Request $request)
    {
        return view('adminsekolah.wali.form', ['item' => new User(['aktif' => true]), 'sekolah' => $this->sekolah($request)]);
    }

    public function store(Request $request)
    {
        $sekolah = $this->sekolah($request);

        $data = $this->validated($request);
        $data['password'] = $request->validate([
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ])['password'];

        // Role dan sekolah ditetapkan di server, tidak dari input.
        User::create($data + ['role' => User::WALI_KELAS, 'sekolah_id' => $sekolah->id]);

        return redirect()->route('adminsekolah.wali.index')->with('sukses', 'Akun wali kelas berhasil dibuat.');
    }

    public function edit(Request $request, User $wali)
    {
        $this->pastikanMilik($request, $wali);

        return view('adminsekolah.wali.form', ['item' => $wali, 'sekolah' => $this->sekolah($request)]);
    }

    public function update(Request $request, User $wali)
    {
        $this->pastikanMilik($request, $wali);

        $wali->update($this->validated($request, $wali));

        return redirect()->route('adminsekolah.wali.index')->with('sukses', 'Akun wali kelas berhasil diubah.');
    }

    public function toggleAktif(Request $request, User $wali)
    {
        $this->pastikanMilik($request, $wali);

        $wali->update(['aktif' => ! $wali->aktif]);

        return back()->with('sukses', 'Akun '.$wali->name.($wali->aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function resetPassword(Request $request, User $wali)
    {
        $this->pastikanMilik($request, $wali);

        $request->validate([
            'password' => ['nullable', Password::min(8)->letters()->numbers()],
        ]);

        $baru = $request->filled('password') ? $request->input('password') : Str::password(10, symbols: false);
        $wali->update(['password' => $baru]);

        return back()->with('sukses', 'Password '.$wali->email.' direset. Password baru: '.$baru.' (catat sekarang, tidak akan ditampilkan lagi).');
    }

    public function destroy(Request $request, User $wali)
    {
        $this->pastikanMilik($request, $wali);

        try {
            $wali->delete();
        } catch (QueryException) {
            return back()->with('gagal', 'Akun sudah punya riwayat laporan, tidak bisa dihapus. Gunakan Nonaktifkan.');
        }

        return back()->with('sukses', 'Akun wali kelas berhasil dihapus.');
    }

    private function sekolah(Request $request)
    {
        $sekolah = $request->user()->sekolah;
        abort_unless($sekolah, 403, 'Akun belum terhubung ke sekolah.');

        return $sekolah;
    }

    // Akun di luar sekolah ini, atau bukan wali kelas, disamarkan sebagai 404.
    private function pastikanMilik(Request $request, User $wali): void
    {
        abort_unless(
            $wali->role === User::WALI_KELAS && $wali->sekolah_id === $this->sekolah($request)->id,
            404
        );
    }

    private function validated(Request $request, ?User $wali = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users', 'email')->ignore($wali)],
            'aktif' => ['nullable', 'boolean'],
        ]);
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
