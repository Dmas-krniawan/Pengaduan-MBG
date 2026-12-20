@extends('layouts.app')
@section('title', 'Wali kelas')
@section('content')
<div class="judul-halaman">
    <h1>Wali kelas</h1>
    <a href="{{ route('adminsekolah.wali.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Buat akun wali kelas</a>
</div>
<p class="redup">Akun wali kelas di <strong>{{ $sekolah->nama }}</strong>.</p>
<form method="GET" action="{{ route('adminsekolah.wali.index') }}" class="kartu filter-bar">
    <div>
        <label for="q">Cari nama / email</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control">
    </div>
    <div class="baris-aksi">
        <button class="btn btn-primary">Terapkan</button>
        <a href="{{ route('adminsekolah.wali.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td><strong>{{ $item->name }}</strong></td>
            <td>{{ $item->email }}</td>
            <td><span class="status {{ $item->aktif ? 'status-aktif' : 'status-nonaktif' }}">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="kanan text-nowrap">
                <a href="{{ route('adminsekolah.wali.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('adminsekolah.wali.aktif', $item) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-secondary">{{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
                <form action="{{ route('adminsekolah.wali.reset', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset password {{ $item->email }}? Password baru dibuat otomatis.')">
                    @csrf
                    <button class="btn btn-outline-secondary">Reset password</button>
                </form>
                <form action="{{ route('adminsekolah.wali.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun ini permanen?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="kosong">Belum ada akun wali kelas.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
