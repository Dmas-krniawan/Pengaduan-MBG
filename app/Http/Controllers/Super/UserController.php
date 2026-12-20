<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Sppg;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

// Kelola akun Admin Sekolah, Wali Kelas, dan Petugas Dapur. Akun Super Admin tidak bisa diubah dari sini.
class UserController extends Controller
{
    public function index(Request $request)
    {
        $items = User::with(['sekolah', 'sppg'])
            ->whereIn('role', User::ROLE_DIKELOLA)
            ->when(in_array($request->string('role')->toString(), User::ROLE_DIKELOLA, true), fn ($q) => $q->where('role', $request->string('role')->toString()))
            ->when($request->string('q')->trim()->isNotEmpty(), function ($q) use ($request) {
                $kata = '%'.addcslashes($request->string('q')->trim()->toString(), '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $kata)->orWhere('email', 'like', $kata));
            })
            ->orderBy('role')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('super.user.index', ['items' => $items]);
    }

    public function create()
    {
        return view('super.user.form', $this->dataForm(new User(['role' => User::WALI_KELAS, 'aktif' => true])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['password'] = $request->validate([
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ])['password'];

        User::create($data);

        return redirect()->route('super.user.index')->with('sukses', 'Akun berhasil dibuat.');
    }

    public function edit(User $user)
    {
        $this->pastikanDikelola($user);

        return view('super.user.form', $this->dataForm($user));
    }

    public function update(Request $request, User $user)
    {
        $this->pastikanDikelola($user);

        $data = $this->validated($request, $user);

        // Wali Kelas yang sudah punya laporan tidak boleh diganti role-nya (riwayat laporan akan kacau).
        if ($data['role'] !== $user->role && $user->laporanDibuat()->exists()) {
            return back()->withInput()->withErrors(['role' => 'Role tidak bisa diubah karena akun ini sudah membuat laporan. Nonaktifkan akun lalu buat akun baru.']);
        }

        $user->update($data);

        return redirect()->route('super.user.index')->with('sukses', 'Akun berhasil diubah.');
    }

    public function toggleAktif(User $user)
    {
        $this->pastikanDikelola($user);

        $user->update(['aktif' => ! $user->aktif]);

        return back()->with('sukses', 'Akun '.$user->name.($user->aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->pastikanDikelola($user);

        $request->validate([
            'password' => ['nullable', Password::min(8)->letters()->numbers()],
        ]);

        // Kosong = dibuatkan otomatis. Password ditampilkan sekali saja di pesan sukses.
        $baru = $request->filled('password') ? $request->input('password') : Str::password(10, symbols: false);
        $user->update(['password' => $baru]);

        return back()->with('sukses', 'Password '.$user->email.' direset. Password baru: '.$baru.' (catat sekarang, tidak akan ditampilkan lagi).');
    }

    public function destroy(User $user)
    {
        $this->pastikanDikelola($user);

        try {
            $user->delete();
        } catch (QueryException) {
            return back()->with('gagal', 'Akun sudah punya riwayat laporan, tidak bisa dihapus. Gunakan Nonaktifkan.');
        }

        return back()->with('sukses', 'Akun berhasil dihapus.');
    }

    private function pastikanDikelola(User $user): void
    {
        abort_unless(in_array($user->role, User::ROLE_DIKELOLA, true), 403);
    }

    private function dataForm(User $item): array
    {
        return [
            'item' => $item,
            'daftarSekolah' => Sekolah::orderBy('nama')->get(['id', 'nama']),
            'daftarSppg' => Sppg::orderBy('nama')->get(['id', 'nama']),
        ];
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $role = $request->input('role');
        $butuhSekolah = in_array($role, [User::ADMIN_SEKOLAH, User::WALI_KELAS], true);
        $butuhSppg = $role === User::PETUGAS_DAPUR;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(User::ROLE_DIKELOLA)],
            'sekolah_id' => [Rule::requiredIf($butuhSekolah), 'nullable', 'exists:sekolah,id'],
            'sppg_id' => [Rule::requiredIf($butuhSppg), 'nullable', 'exists:sppg,id'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        // Keterikatan mengikuti role: sekolah untuk Admin Sekolah/Wali Kelas, SPPG untuk Petugas Dapur.
        $data['sekolah_id'] = $butuhSekolah ? $data['sekolah_id'] : null;
        $data['sppg_id'] = $butuhSppg ? $data['sppg_id'] : null;
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
