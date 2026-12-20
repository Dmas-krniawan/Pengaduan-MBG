@extends('layouts.app')
@section('title', 'Sekolah')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4">Sekolah</h1>
    <a href="{{ route('sekolah.create') }}" class="btn btn-primary">Tambah</a>
</div>
<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead><tr><th>Nama sekolah</th><th>Alamat</th><th>Dapur pemasok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->nama }}</td><td>{{ $item->alamat }}</td><td>{{ $item->dapur->nama }}</td>
            <td class="text-nowrap">
                <a href="{{ route('sekolah.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('sekolah.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
