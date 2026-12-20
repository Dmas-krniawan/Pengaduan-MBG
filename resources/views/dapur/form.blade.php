@extends('layouts.app')
@section('title', 'Dapur')
@section('content')
<h1 class="h4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Dapur</h1>
<form method="POST" action="{{ $item->exists ? route('dapur.update', $item) : route('dapur.store') }}" class="card card-body">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="nama" class="form-label">Nama dapur</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $item->alamat) }}" class="form-control" required>
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('dapur.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
