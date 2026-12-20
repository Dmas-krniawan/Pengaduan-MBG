@extends('layouts.app')
@section('title', 'Jadwal menu')
@section('content')
<div class="judul-halaman"><h1>Jadwal menu</h1></div>
<p class="redup">{{ $sekolah->nama }} dilayani oleh <strong>{{ $sekolah->sppg->nama }}</strong>. Halaman ini hanya untuk dilihat.</p>
<div class="kartu kartu-tabel">
<div class="tabel-gulung">
<table class="tabel">
    <thead><tr><th>Tanggal</th><th>Menu</th><th>Keterangan</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr @if ($item->tanggal->isToday()) style="background:#f3f7ff" @endif>
            <td>{{ $item->tanggal->locale('id')->translatedFormat('l, j F Y') }} @if ($item->tanggal->isToday()) <span class="status status-diteruskan">Hari ini</span> @endif</td>
            <td><strong>{{ $item->menu }}</strong></td>
            <td>{{ $item->keterangan ?: '-' }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="kosong">Belum ada jadwal menu.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
</div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
