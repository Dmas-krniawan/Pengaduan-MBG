@extends('layouts.app')
@section('title', 'Detail pengaduan')
@section('content')
<div class="judul-halaman">
    <h1>Pengaduan #{{ $item->id }} @include('partials.status')</h1>
    <a href="{{ route('pengaduan.index') }}" class="tautan">← Kembali</a>
</div>

<div class="detail-grid">
    <div>
        <div class="kartu mb-3">
            <dl class="rincian">
                <div><dt>Pelapor</dt><dd>{{ $item->user->name }} ({{ $item->sekolah->nama }})</dd></div>
                <div><dt>Menu</dt><dd>{{ $item->menu->tanggal->format('d-m-Y') }} - {{ $item->menu->nama }}</dd></div>
                <div><dt>Kategori</dt><dd>{{ $item->kategori->nama }}</dd></div>
            </dl>
            <p class="deskripsi">{{ $item->deskripsi }}</p>
            <img src="{{ route('pengaduan.foto', $item) }}" alt="Foto pengaduan" class="foto-aduan">
        </div>

        @if ($daftarAksi)
        <form method="POST" action="{{ route('pengaduan.aksi', $item) }}" class="kartu">
            @csrf
            <label for="catatan" class="form-label fw-semibold">Catatan <span class="redup fw-normal">(wajib untuk tolak, tindak lanjut, dan kembalikan)</span></label>
            <textarea id="catatan" name="catatan" rows="3" class="form-control mb-3">{{ old('catatan') }}</textarea>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($daftarAksi as $kode => $aksi)
                    <button name="aksi" value="{{ $kode }}" class="btn btn-primary">{{ $aksi['label'] }}</button>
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
                    <strong>{{ ucfirst($r->status) }}</strong>
                    <small>{{ $r->user->name }}, {{ $r->created_at->format('d-m-Y H:i') }}</small>
                    @if ($r->catatan) <p>{{ $r->catatan }}</p> @endif
                </li>
            @endforeach
        </ol>
    </div>
</div>
@endsection
