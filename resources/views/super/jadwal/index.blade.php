@extends('layouts.app')
@section('title', 'Jadwal menu')
@section('content')
<div class="judul-halaman">
    <h1>Jadwal menu</h1>
    <a href="{{ route('super.jadwal.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Tambah jadwal</a>
</div>
<form method="GET" action="{{ route('super.jadwal.index') }}" class="kartu filter-bar">
    <div>
        <label for="sppg_id">SPPG</label>
        <select id="sppg_id" name="sppg_id" class="form-select">
            <option value="">Semua SPPG</option>
            @foreach ($daftarSppg as $s)
                <option value="{{ $s->id }}" @selected(request('sppg_id') == $s->id)>{{ $s->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="baris-aksi">
        <button class="btn btn-primary">Terapkan</button>
        <a href="{{ route('super.jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Tanggal</th><th>SPPG</th><th>Menu</th><th>Keterangan</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->tanggal->format('d-m-Y') }}</td>
            <td>{{ $item->sppg->nama }}</td>
            <td><strong>{{ $item->menu }}</strong></td>
            <td>{{ $item->keterangan ?: '-' }}</td>
            <td class="kanan text-nowrap">
                <a href="{{ route('super.jadwal.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('super.jadwal.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="kosong">Belum ada jadwal menu.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
