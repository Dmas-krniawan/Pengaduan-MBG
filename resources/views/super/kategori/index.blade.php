@extends('layouts.app')
@section('title', 'Kategori makanan')
@section('content')
<div class="judul-halaman">
    <h1>Kategori makanan</h1>
    <a href="{{ route('super.kategori.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Tambah kategori</a>
</div>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Nama kategori</th><th>Jumlah laporan</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td><strong>{{ $item->nama }}</strong></td>
            <td>{{ $item->laporan_count }}</td>
            <td class="kanan text-nowrap">
                <a href="{{ route('super.kategori.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('super.kategori.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="kosong">Belum ada kategori.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
