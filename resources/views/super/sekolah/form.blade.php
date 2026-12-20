@extends('layouts.app')
@section('title', 'Sekolah')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} sekolah</h1><a href="{{ route('super.sekolah.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('super.sekolah.update', $item) : route('super.sekolah.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="nama" class="form-label">Nama sekolah</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label for="npsn" class="form-label">NPSN (opsional)</label>
        <input id="npsn" type="text" name="npsn" value="{{ old('npsn', $item->npsn) }}" class="form-control" maxlength="20">
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $item->alamat) }}" class="form-control" maxlength="255" required>
    </div>
    <div class="mb-3">
        <label for="sppg_id" class="form-label">SPPG yang melayani</label>
        <select id="sppg_id" name="sppg_id" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach ($daftarSppg as $s)
                <option value="{{ $s->id }}" @selected(old('sppg_id', $item->sppg_id) == $s->id)>{{ $s->nama }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('super.sekolah.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
