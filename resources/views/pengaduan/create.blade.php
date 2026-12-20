@extends('layouts.app')
@section('title', 'Buat pengaduan')
@section('content')
<h1 class="h4">Buat pengaduan</h1>
<div class="alert alert-warning">Jika ada yang mengalami gejala keracunan, segera bawa ke fasilitas kesehatan. Aplikasi ini bukan layanan darurat.</div>
<form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="card card-body">
    @csrf
    <label for="menu_id" class="form-label">Menu</label>
    <select id="menu_id" name="menu_id" class="form-select mb-3" required>
        <option value="">-- pilih --</option>
        @foreach ($daftarMenu as $menu)
            <option value="{{ $menu->id }}" @selected(old('menu_id') == $menu->id)>{{ $menu->tanggal->format('d-m-Y') }} - {{ $menu->nama }}</option>
        @endforeach
    </select>
    <label for="kategori_id" class="form-label">Kategori</label>
    <select id="kategori_id" name="kategori_id" class="form-select mb-3" required>
        <option value="">-- pilih --</option>
        @foreach ($daftarKategori as $kategori)
            <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
        @endforeach
    </select>
    <label for="deskripsi" class="form-label">Deskripsi (tanpa nama siswa)</label>
    <textarea id="deskripsi" name="deskripsi" class="form-control mb-3" rows="4" required>{{ old('deskripsi') }}</textarea>
    <label for="foto" class="form-label">Foto makanan (JPG/PNG, maks. 2 MB)</label>
    <input id="foto" type="file" name="foto" accept="image/jpeg,image/png" class="form-control mb-3" required>
    <div><button class="btn btn-primary">Kirim</button></div>
</form>
@endsection
