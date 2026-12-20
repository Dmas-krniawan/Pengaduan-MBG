@extends('layouts.app')
@section('title', 'Detail laporan')
@section('content')
@php $role = auth()->user()->role; @endphp
<div class="judul-halaman">
    <h1>Laporan #{{ $item->id }} @include('partials.status')</h1>
    <a href="{{ route($rutePrefix.'.index') }}" class="tautan">← Kembali</a>
</div>

<div class="detail-grid">
    <div>
        <div class="kartu mb-3">
            <dl class="rincian">
                <div><dt>Pelapor</dt><dd>{{ $item->pelapor->name }}</dd></div>
                <div><dt>Sekolah</dt><dd>{{ $item->sekolah->nama }}</dd></div>
                <div><dt>SPPG</dt><dd>{{ $item->sppg->nama }}</dd></div>
                <div><dt>Kategori makanan</dt><dd>{{ $item->kategori->nama }}</dd></div>
                <div><dt>Tanggal kejadian</dt><dd>{{ $item->tanggal->locale('id')->translatedFormat('j F Y') }}</dd></div>
                <div><dt>Dikirim</dt><dd>{{ $item->created_at->format('d-m-Y H:i') }}</dd></div>
            </dl>
            <p class="deskripsi">{{ $item->deskripsi }}</p>
            @if ($item->foto)
                <img src="{{ route('laporan.foto', $item->id) }}" alt="Foto laporan" class="foto-aduan">
            @endif

            @if ($item->catatan_verifikasi)
                <div class="catatan-kotak">
                    <strong>{{ $item->status === 'ditolak' ? 'Alasan penolakan' : 'Catatan verifikasi' }}@if ($item->verifikator) — {{ $item->verifikator->name }}@endif</strong>
                    {{ $item->catatan_verifikasi }}
                </div>
            @endif
            @if ($item->tanggapan_dapur)
                <div class="catatan-kotak">
                    <strong>Tanggapan dapur @if ($item->penanggap) — {{ $item->penanggap->name }}@endif</strong>
                    {{ $item->tanggapan_dapur }}
                </div>
            @endif
        </div>

        @if ($daftarAksi)
        <form method="POST" action="{{ route($rutePrefix.'.aksi', $item->id) }}" class="kartu">
            @csrf
            <label for="catatan" class="form-label fw-semibold">
                {{ $role === 'admin_sekolah' ? 'Catatan verifikasi' : 'Tanggapan dapur' }}
                <span class="redup fw-normal">
                    ({{ $role === 'admin_sekolah' ? 'wajib diisi untuk menolak' : 'wajib diisi untuk simpan tanggapan dan tandai selesai' }})
                </span>
            </label>
            <textarea id="catatan" name="catatan" rows="3" maxlength="1000" class="form-control mb-3">{{ old('catatan') }}</textarea>
            <div class="baris-aksi">
                @foreach ($daftarAksi as $kode => $aksi)
                    <button name="aksi" value="{{ $kode }}" class="btn {{ $aksi['tombol'] }}">{{ $aksi['label'] }}</button>
                @endforeach
            </div>
        </form>
        @endif
    </div>

    <div class="kartu">
        <h2>Riwayat status</h2>
        <ol class="linimasa">
            @foreach ($item->riwayat as $r)
                <li>
                    <strong>{{ \App\Models\Laporan::STATUS[$r->status] ?? $r->status }}</strong>
                    <small>{{ $r->user->name }}, {{ $r->created_at->format('d-m-Y H:i') }}</small>
                    @if ($r->catatan) <p>{{ $r->catatan }}</p> @endif
                </li>
            @endforeach
        </ol>
    </div>
</div>
@endsection
