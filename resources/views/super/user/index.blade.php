@extends('layouts.app')
@section('title', 'Kelola akun')
@section('content')
<div class="judul-halaman">
    <h1>Kelola akun</h1>
    <a href="{{ route('super.user.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Buat akun</a>
</div>
<form method="GET" action="{{ route('super.user.index') }}" class="kartu filter-bar">
    <div>
        <label for="q">Cari nama / email</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control">
    </div>
    <div>
        <label for="role">Role</label>
        <select id="role" name="role" class="form-select">
            <option value="">Semua role</option>
            @foreach (\App\Models\User::ROLE_DIKELOLA as $r)
                <option value="{{ $r }}" @selected(request('role') === $r)>{{ \App\Models\User::ROLE_LABEL[$r] }}</option>
            @endforeach
        </select>
    </div>
    <div class="baris-aksi">
        <button class="btn btn-primary">Terapkan</button>
        <a href="{{ route('super.user.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terikat ke</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td><strong>{{ $item->name }}</strong></td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->role_label }}</td>
            <td>{{ $item->role === 'petugas_dapur' ? $item->sppg?->nama : $item->sekolah?->nama }}</td>
            <td><span class="status {{ $item->aktif ? 'status-aktif' : 'status-nonaktif' }}">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="kanan text-nowrap">
                <a href="{{ route('super.user.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('super.user.aktif', $item) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-secondary">{{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
                <form action="{{ route('super.user.reset', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset password {{ $item->email }}? Password baru dibuat otomatis.')">
                    @csrf
                    <button class="btn btn-outline-secondary">Reset password</button>
                </form>
                <form action="{{ route('super.user.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun ini permanen?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="kosong">Belum ada akun.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
