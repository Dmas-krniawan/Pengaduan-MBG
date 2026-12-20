@extends('layouts.app')
@section('title', 'SPPG')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} SPPG</h1><a href="{{ route('super.sppg.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('super.sppg.update', $item) : route('super.sppg.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="kode" class="form-label">Kode SPPG</label>
        <input id="kode" type="text" name="kode" value="{{ old('kode', $item->kode) }}" class="form-control" maxlength="30" required>
    </div>
    <div class="mb-3">
        <label for="nama" class="form-label">Nama SPPG</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $item->alamat) }}" class="form-control" maxlength="255" required>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('super.sppg.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
