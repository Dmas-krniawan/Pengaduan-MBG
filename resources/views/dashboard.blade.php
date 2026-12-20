@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
    $perKategori = collect($perKategori ?? []);
    $warnaDonat = ['#0c2d7a', '#1565d8', '#22b0f0', '#a5dcf8', '#6b8fd6', '#cfe3fb'];
    $total = $perKategori->sum();
    $akhir = 0; $irisan = [];
    foreach ($perKategori->values() as $i => $n) {
        $awal = $akhir; $akhir += $total ? $n / $total * 100 : 0;
        $irisan[] = $warnaDonat[$i % count($warnaDonat)] . " {$awal}% {$akhir}%";
    }
@endphp

<section class="hero">
    <div>
        <div class="hero-tanggal">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</div>
        <h1>{{ $judul }}</h1>
        <p>{{ $sub }}</p>
    </div>
    @if (! empty($aksiHero))
        <a href="{{ $aksiHero[1] }}" class="hero-aksi">{{ $aksiHero[0] }}</a>
    @endif
</section>

<section class="stat-baris">
    @foreach ($kartu as [$label, $jumlah, $keterangan, $ikon, $warna])
        <div class="stat">
            <div class="stat-atas">
                <span class="stat-ikon {{ $warna }}">@include('partials.icon', ['n' => $ikon])</span>
                <span class="angka">{{ $jumlah }}</span>
            </div>
            <strong>{{ $label }}</strong>
            <small>{{ $keterangan }}</small>
        </div>
    @endforeach
</section>

<section class="dua-kolom">
    <div class="kartu">
        <div class="kartu-kepala">
            <h2>Laporan terbaru</h2>
            <a href="{{ route($rutePrefix.'.index') }}" class="tautan">Lihat semua</a>
        </div>
        <div class="tabel-gulung">
        <table class="tabel">
            <thead><tr><th>No</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($terbaru as $p)
                <tr>
                    <td class="redup">#{{ $p->id }}</td>
                    <td><strong>{{ $p->kategori->nama }}</strong><small>{{ $p->sekolah->nama }}</small></td>
                    <td>{{ $p->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                    <td>@include('partials.status', ['item' => $p])</td>
                    <td class="kanan"><a href="{{ route($rutePrefix.'.show', $p->id) }}" class="tautan">Detail →</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada laporan.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div class="samping">
        @if ($perKategori->isNotEmpty())
        <div class="kartu">
            <h2>Per kategori</h2>
            <div class="donat-baris">
                <div class="donat" style="background: conic-gradient({{ implode(', ', $irisan) }})"><div><b>{{ $total }}</b><small>total</small></div></div>
                <ul class="legenda">
                    @foreach ($perKategori as $nama => $n)
                        <li><i style="background: {{ $warnaDonat[$loop->index % count($warnaDonat)] }}"></i><span>{{ $nama }}</span><b>{{ $n }}</b></li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        @if (! is_null($menuHariIni) || isset($linkMenu))
        <div class="kartu kartu-menu">
            <h2>Menu hari ini</h2>
            @if ($menuHariIni)
                <div class="menu-nama">{{ $menuHariIni->menu }}</div>
            @else
                <p class="redup">Belum ada menu untuk hari ini.</p>
            @endif
            @if (! empty($linkMenu)) <a href="{{ $linkMenu }}" class="tautan">Lihat jadwal menu →</a> @endif
        </div>
        @endif
    </div>
</section>
@endsection
