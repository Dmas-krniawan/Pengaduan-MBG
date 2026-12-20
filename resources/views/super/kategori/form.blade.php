@extends('layouts.app')
@section('title', 'Kategori makanan')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} kategori</h1><a href="{{ route('super.kategori.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('super.kategori.update', $item) : route('super.kategori.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="nama" class="form-label">Nama kategori</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" maxlength="100" required>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('super.kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
