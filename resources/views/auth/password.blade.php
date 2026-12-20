@extends('layouts.app')
@section('title', 'Ganti password')
@section('content')
<div class="judul-halaman"><h1>Ganti password</h1></div>
<form method="POST" action="{{ route('password.update') }}" class="kartu kartu-form">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="password_lama" class="form-label">Password saat ini</label>
        <input id="password_lama" type="password" name="password_lama" class="form-control" autocomplete="current-password" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password baru</label>
        <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>
        <div class="hint">Minimal 8 karakter, mengandung huruf dan angka.</div>
    </div>
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Ulangi password baru</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
    </div>
    <button class="btn btn-primary">Simpan password</button>
</form>
@endsection
