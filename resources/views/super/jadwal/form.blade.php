@extends('layouts.app')
@section('title', 'Jadwal menu')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} jadwal menu</h1><a href="{{ route('super.jadwal.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('super.jadwal.update', $item) : route('super.jadwal.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="sppg_id" class="form-label">SPPG</label>
        <select id="sppg_id" name="sppg_id" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach ($daftarSppg as $s)
                <option value="{{ $s->id }}" @selected(old('sppg_id', $item->sppg_id) == $s->id)>{{ $s->nama }}</option>
            @endforeach
        </select>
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
    <a href="{{ route('super.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
