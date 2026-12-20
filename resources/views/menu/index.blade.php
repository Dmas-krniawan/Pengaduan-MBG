@extends('layouts.app')
@section('title', 'Menu harian')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4">Menu harian</h1>
    <a href="{{ route('menu.create') }}" class="btn btn-primary">Tambah</a>
</div>
<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead><tr><th>Tanggal</th><th>Nama menu</th><th>Dapur</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->tanggal->format('d-m-Y') }}</td><td>{{ $item->nama }}</td><td>{{ $item->dapur->nama }}</td>
            <td class="text-nowrap">
                <a href="{{ route('menu.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('menu.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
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
