@extends('layouts.app')
@section('title', 'Dapur')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4">Dapur</h1>
    <a href="{{ route('dapur.create') }}" class="btn btn-primary">Tambah</a>
</div>
<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead><tr><th>Nama dapur</th><th>Alamat</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->nama }}</td><td>{{ $item->alamat }}</td>
            <td class="text-nowrap">
                <a href="{{ route('dapur.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('dapur.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
