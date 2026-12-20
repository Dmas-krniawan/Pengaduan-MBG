@extends('layouts.app')
@section('title', 'SPPG')
@section('content')
<div class="judul-halaman">
    <h1>SPPG</h1>
    <a href="{{ route('super.sppg.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Tambah SPPG</a>
</div>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Kode</th><th>Nama</th><th>Alamat</th><th>Sekolah</th><th>Petugas</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->kode }}</td>
            <td><strong>{{ $item->nama }}</strong></td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->sekolah_count }}</td>
            <td>{{ $item->petugas_count }}</td>
            <td class="kanan text-nowrap">
                <a href="{{ route('super.sppg.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('super.sppg.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus SPPG ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="kosong">Belum ada SPPG.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
