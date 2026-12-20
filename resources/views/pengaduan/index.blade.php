@extends('layouts.app')
@section('title', 'Pengaduan')
@section('content')
<div class="judul-halaman">
    <h1>Pengaduan</h1>
    @if (auth()->user()->role === 'pelapor')
        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Buat pengaduan</a>
    @endif
</div>
<div class="kartu kartu-tabel">
<div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Tanggal</th><th>Sekolah</th><th>Menu</th><th>Kategori</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
            <td>{{ $item->sekolah->nama }}</td>
            <td>{{ $item->menu->nama }}</td>
            <td><strong>{{ $item->kategori->nama }}</strong></td>
            <td>@include('partials.status')</td>
            <td class="kanan"><a href="{{ route('pengaduan.show', $item) }}" class="tautan">Detail →</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="kosong">Belum ada pengaduan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
</div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
