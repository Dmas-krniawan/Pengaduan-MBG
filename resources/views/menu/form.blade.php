@extends('layouts.app')
@section('title', 'Menu harian')
@section('content')
<h1 class="h4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Menu harian</h1>
<form method="POST" action="{{ $item->exists ? route('menu.update', $item) : route('menu.store') }}" class="card card-body">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $item->tanggal?->format('Y-m-d')) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="nama" class="form-label">Nama menu</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="dapur_id" class="form-label">Dapur</label>
        <select id="dapur_id" name="dapur_id" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach ($daftarDapur as $d)
                <option value="{{ $d->id }}" @selected(old('dapur_id', $item->dapur_id) == $d->id)>{{ $d->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('menu.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
