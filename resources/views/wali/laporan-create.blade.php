@extends('layouts.app')
@section('title', 'Buat laporan')
@section('content')
<div class="judul-halaman"><h1>Buat laporan</h1><a href="{{ route('wali.laporan.index') }}" class="tautan">← Kembali</a></div>
<div class="alert alert-warning">Jika ada siswa yang mengalami gejala keracunan, segera bawa ke fasilitas kesehatan. Aplikasi ini bukan layanan darurat.</div>
<form method="POST" action="{{ route('wali.laporan.store') }}" enctype="multipart/form-data" class="kartu kartu-form">
    @csrf
    <div class="mb-3">
        <label for="kategori_makanan_id" class="form-label">Kategori makanan</label>
        <select id="kategori_makanan_id" name="kategori_makanan_id" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id }}" @selected(old('kategori_makanan_id') == $kategori->id)>{{ $kategori->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal kejadian</label>
        <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" max="{{ today()->toDateString() }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi (tanpa menyebut nama siswa)</label>
        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" minlength="10" maxlength="1000" required>{{ old('deskripsi') }}</textarea>
    </div>
    <div class="mb-3">
        <label for="foto" class="form-label">Foto (opsional, JPG/PNG, maks. 2 MB)</label>
        <input id="foto" type="file" name="foto" accept="image/jpeg,image/png" class="form-control">
    </div>
    <button class="btn btn-primary">Kirim laporan</button>
</form>
@endsection
