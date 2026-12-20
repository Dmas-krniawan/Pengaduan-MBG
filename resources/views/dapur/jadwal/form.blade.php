@extends('layouts.app')
@section('title', 'Jadwal menu')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} jadwal menu</h1><a href="{{ route('dapur.jadwal.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('dapur.jadwal.update', $item) : route('dapur.jadwal.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">SPPG</label>
        <input type="text" value="{{ $sppg->nama }}" class="form-control" disabled>
    </div>
    <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $item->tanggal?->toDateString()) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="menu" class="form-label">Menu</label>
        <input id="menu" type="text" name="menu" value="{{ old('menu', $item->menu) }}" class="form-control" maxlength="200" required>
    </div>
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan (opsional)</label>
        <input id="keterangan" type="text" name="keterangan" value="{{ old('keterangan', $item->keterangan) }}" class="form-control" maxlength="500">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('dapur.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
