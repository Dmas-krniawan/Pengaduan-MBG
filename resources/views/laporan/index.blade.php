@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
@php
    $role = auth()->user()->role;
    $lengkap = ! empty($filterLengkap);
@endphp
<div class="judul-halaman">
    <h1>{{ $role === 'wali_kelas' ? 'Laporan saya' : ($role === 'super_admin' ? 'Pantau semua laporan' : 'Laporan') }}</h1>
    @if ($role === 'wali_kelas')
        <a href="{{ route('wali.laporan.create') }}" class="btn btn-primary">@include('partials.icon', ['n' => 'plus']) Buat laporan</a>
    @endif
</div>

<form method="GET" action="{{ route($rutePrefix.'.index') }}" class="kartu filter-bar">
    @if ($lengkap)
        <div>
            <label for="sekolah_id">Sekolah</label>
            <select id="sekolah_id" name="sekolah_id" class="form-select">
                <option value="">Semua sekolah</option>
                @foreach ($daftarSekolah as $s)
                    <option value="{{ $s->id }}" @selected(request('sekolah_id') == $s->id)>{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sppg_id">SPPG</label>
            <select id="sppg_id" name="sppg_id" class="form-select">
                <option value="">Semua SPPG</option>
                @foreach ($daftarSppg as $s)
                    <option value="{{ $s->id }}" @selected(request('sppg_id') == $s->id)>{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div>
        <label for="status">Status</label>
        <select id="status" name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (\App\Models\Laporan::STATUS as $kode => $label)
                @continue($role === 'petugas_dapur' && in_array($kode, ['dikirim', 'diverifikasi', 'ditolak']))
                <option value="{{ $kode }}" @selected(request('status') === $kode)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="baris-aksi">
        <button class="btn btn-primary">Terapkan</button>
        <a href="{{ route($rutePrefix.'.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="kartu kartu-tabel">
<div class="tabel-gulung">
<table class="tabel">
    <thead>
        <tr>
            <th>No</th><th>Tanggal</th>
            @if ($role === 'super_admin') <th>Sekolah</th><th>SPPG</th> @endif
            @if ($role !== 'wali_kelas') <th>Pelapor</th> @endif
            <th>Kategori</th><th>Status</th><th></th>
        </tr>
    </thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td class="redup">#{{ $item->id }}</td>
            <td>{{ $item->tanggal->format('d-m-Y') }}</td>
            @if ($role === 'super_admin')
                <td>{{ $item->sekolah->nama }}</td>
                <td>{{ $item->sppg->nama }}</td>
            @endif
            @if ($role !== 'wali_kelas') <td>{{ $item->pelapor->name }}</td> @endif
            <td><strong>{{ $item->kategori->nama }}</strong></td>
            <td>@include('partials.status')</td>
            <td class="kanan"><a href="{{ route($rutePrefix.'.show', $item->id) }}" class="tautan">Detail →</a></td>
        </tr>
    @empty
        <tr><td colspan="8" class="kosong">Tidak ada laporan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
</div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
