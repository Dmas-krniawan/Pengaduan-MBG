@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="masuk">
    <span class="bulat bulat-1"></span><span class="bulat bulat-2"></span><span class="bulat bulat-3"></span>
    <svg class="gelombang" viewBox="0 0 1280 220" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 110C200 40 420 40 640 100s480 40 640-30v150H0z" fill="rgba(255,255,255,.14)"/>
        <path d="M0 150C220 90 440 100 660 140s460 20 620-40v120H0z" fill="rgba(255,255,255,.18)"/>
    </svg>

    <section class="masuk-kiri">
        <div class="masuk-merek">@include('partials.logo')<span>Pengaduan MBG</span></div>
        <h1>Setiap keluhan,<br><span>sampai tuntas.</span></h1>
        <p>Catat, pantau, dan tindak lanjuti dalam satu tempat.</p>
        <ol class="langkah">
            <li><b>1</b><div><strong>Lapor</strong><small>Wali kelas mengirim laporan</small></div></li>
            <li><b>2</b><div><strong>Verifikasi</strong><small>Admin sekolah memeriksa dan meneruskan</small></div></li>
            <li><b>3</b><div><strong>Tindak lanjut</strong><small>Petugas dapur menanggapi sampai selesai</small></div></li>
        </ol>
    </section>

    <section class="masuk-kanan">
        <form method="POST" action="{{ route('login') }}" class="kartu-masuk">
            @csrf
            <h2>Selamat datang</h2>
            <p class="sub">Masuk untuk melanjutkan.</p>
            @if ($errors->any())
                <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="isian" placeholder="nama@mbg.test" required autofocus>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="isian" placeholder="••••••••" required>
            <label class="ingat"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="tombol-masuk">Masuk →</button>
            <p class="catatan">Akun dibuat oleh Super Admin. Lupa password? Hubungi Super Admin.</p>
        </form>
    </section>
</div>
@endsection
