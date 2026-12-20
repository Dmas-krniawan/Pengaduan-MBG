@extends('layouts.app')
@section('title', 'Sekolah')
@section('content')
<div class="judul-halaman">
    <h1>Sekolah</h1>
    <a href="{{ route('super.sekolah.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Tambah sekolah</a>
</div>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>NPSN</th><th>Nama sekolah</th><th>Alamat</th><th>SPPG</th><th>Akun</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->npsn ?: '-' }}</td>
            <td><strong>{{ $item->nama }}</strong></td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->sppg->nama }}</td>
            <td>{{ $item->users_count }}</td>
            <td class="kanan text-nowrap">
                <a href="{{ route('super.sekolah.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('super.sekolah.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sekolah ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="kosong">Belum ada sekolah.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
