@extends('layouts.app')
@section('title', 'Sekolah')
@section('content')
<h1 class="h4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Sekolah</h1>
<form method="POST" action="{{ $item->exists ? route('sekolah.update', $item) : route('sekolah.store') }}" class="card card-body">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="nama" class="form-label">Nama sekolah</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $item->alamat) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="dapur_id" class="form-label">Dapur pemasok</label>
        <select id="dapur_id" name="dapur_id" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach ($daftarDapur as $d)
                <option value="{{ $d->id }}" @selected(old('dapur_id', $item->dapur_id) == $d->id)>{{ $d->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('sekolah.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
