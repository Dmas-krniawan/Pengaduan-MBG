@extends('layouts.app')
@section('title', 'Wali kelas')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah' : 'Buat' }} akun wali kelas</h1><a href="{{ route('adminsekolah.wali.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('adminsekolah.wali.update', $item) : route('adminsekolah.wali.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Sekolah</label>
        <input type="text" value="{{ $sekolah->nama }}" class="form-control" disabled>
    </div>
    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email (untuk login)</label>
        <input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" class="form-control" maxlength="150" required>
    </div>
    @unless ($item->exists)
    <div class="mb-3">
        <label for="password" class="form-label">Password awal</label>
        <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>
        <div class="hint">Minimal 8 karakter, mengandung huruf dan angka. Wali kelas dapat menggantinya sendiri setelah login.</div>
    </div>
    @else
    <div class="hint mb-3">Untuk mengganti password, gunakan tombol “Reset password” di daftar wali kelas.</div>
    @endunless
    <div class="form-check mb-3">
        <input type="hidden" name="aktif" value="0">
        <input id="aktif" type="checkbox" name="aktif" value="1" class="form-check-input" @checked(old('aktif', $item->aktif ?? true))>
        <label for="aktif" class="form-check-label">Akun aktif (bisa login)</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('adminsekolah.wali.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
