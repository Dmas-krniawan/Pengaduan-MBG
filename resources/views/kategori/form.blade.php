@extends('layouts.app')
@section('title', 'Kategori pengaduan')
@section('content')
<h1 class="h4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Kategori pengaduan</h1>
<form method="POST" action="{{ $item->exists ? route('kategori.update', $item) : route('kategori.store') }}" class="card card-body">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="nama" class="form-label">Nama kategori</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" required>
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
