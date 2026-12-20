@extends('layouts.app')
@section('title', 'Jadwal menu')
@section('content')
<div class="judul-halaman">
    <h1>Jadwal menu</h1>
    <a href="{{ route('dapur.jadwal.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Tambah jadwal</a>
</div>
<p class="redup">Jadwal menu untuk <strong>{{ $sppg->nama }}</strong>. Dipakai oleh semua sekolah yang dilayani SPPG ini.</p>
<div class="kartu kartu-tabel"><div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Tanggal</th><th>Menu</th><th>Keterangan</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr @if ($item->tanggal->isToday()) style="background:#f3f7ff" @endif>
            <td>{{ $item->tanggal->locale('id')->translatedFormat('l, j F Y') }} @if ($item->tanggal->isToday()) <span class="status status-diteruskan">Hari ini</span> @endif</td>
            <td><strong>{{ $item->menu }}</strong></td>
            <td>{{ $item->keterangan ?: '-' }}</td>
            <td class="kanan text-nowrap">
                <a href="{{ route('dapur.jadwal.edit', $item) }}" class="btn btn-outline-secondary">Ubah</a>
                <form action="{{ route('dapur.jadwal.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="kosong">Belum ada jadwal menu.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
