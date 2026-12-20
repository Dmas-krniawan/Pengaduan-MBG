<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Pengaduan MBG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
@auth
<body class="dengan-sidebar">
@php
    $user = auth()->user();
    // [route, label, ikon, pola route aktif]
    $menu = match ($user->role) {
        'super_admin' => [
            'Utama' => [
                ['super.dashboard', 'Dashboard', 'home', 'super.dashboard'],
                ['super.laporan.index', 'Semua laporan', 'chat', 'super.laporan.*'],
            ],
            'Data master' => [
                ['super.sppg.index', 'SPPG', 'kitchen', 'super.sppg.*'],
                ['super.sekolah.index', 'Sekolah', 'school', 'super.sekolah.*'],
                ['super.kategori.index', 'Kategori makanan', 'tag', 'super.kategori.*'],
                ['super.jadwal.index', 'Jadwal menu', 'calendar', 'super.jadwal.*'],
            ],
            'Pengguna' => [
                ['super.user.index', 'Kelola akun', 'users', 'super.user.*'],
            ],
        ],
        'admin_sekolah' => [
            'Utama' => [
                ['adminsekolah.dashboard', 'Dashboard', 'home', 'adminsekolah.dashboard'],
                ['adminsekolah.laporan.index', 'Verifikasi laporan', 'chat', 'adminsekolah.laporan.*'],
            ],
            'Data master' => [
                ['adminsekolah.wali.index', 'Wali kelas', 'users', 'adminsekolah.wali.*'],
            ],
        ],
        'wali_kelas' => [
            'Utama' => [
                ['wali.dashboard', 'Dashboard', 'home', 'wali.dashboard'],
                ['wali.laporan.index', 'Laporan saya', 'chat', 'wali.laporan.index'],
                ['wali.laporan.create', 'Buat laporan', 'plus', 'wali.laporan.create'],
            ],
        ],
        'petugas_dapur' => [
            'Utama' => [
                ['dapur.dashboard', 'Dashboard', 'home', 'dapur.dashboard'],
                ['dapur.laporan.index', 'Laporan masuk', 'chat', 'dapur.laporan.*'],
            ],
            'Data master' => [
                ['dapur.jadwal.index', 'Jadwal menu', 'calendar', 'dapur.jadwal.*'],
            ],
        ],
        default => [],
    };
    $menu['Akun'] = [['password.edit', 'Ganti password', 'key', 'password.*']];
    $inisial = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
@endphp
<div class="shell">
    <div class="tirai" data-tutup-menu></div>
    <aside class="sidebar" id="sidebar">
        <a class="merek" href="{{ route($user->dashboardRoute()) }}">
            @include('partials.logo')
            <span>Pengaduan MBG</span>
        </a>
        <nav class="sidebar-nav">
            @foreach ($menu as $grup => $butir)
                <div class="grup">{{ $grup }}</div>
                @foreach ($butir as [$rute, $label, $ikon, $pola])
                    <a href="{{ route($rute) }}" @class(['nav-item', 'aktif' => request()->routeIs($pola)])>
                        @include('partials.icon', ['n' => $ikon])
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="akun">
            @csrf
            <button type="submit">
                <span class="avatar">{{ $inisial }}</span>
                <span class="akun-teks"><strong>{{ $user->name }}</strong><small>{{ $user->role_label }} · Keluar</small></span>
            </button>
        </form>
    </aside>

    <div class="isi">
        <header class="topbar">
            <button type="button" class="tombol-menu" data-buka-menu aria-label="Buka menu">@include('partials.icon', ['n' => 'menu'])</button>
            <span class="merek-kecil">@include('partials.logo') Pengaduan MBG</span>
        </header>
        <main class="halaman">
            @if (session('sukses')) <div class="alert alert-success">{{ session('sukses') }}</div> @endif
            @if (session('gagal')) <div class="alert alert-danger">{{ session('gagal') }}</div> @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                </div>
            @endif
            @yield('content')
            <footer>Prototipe tugas kuliah, bukan aplikasi resmi Badan Gizi Nasional.</footer>
        </main>
    </div>
</div>
<script>
    const body = document.body;
    document.querySelectorAll('[data-buka-menu]').forEach(t => t.addEventListener('click', () => body.classList.add('menu-terbuka')));
    document.querySelectorAll('[data-tutup-menu]').forEach(t => t.addEventListener('click', () => body.classList.remove('menu-terbuka')));
</script>
@stack('scripts')
</body>
@else
<body class="tamu">
    @yield('content')
</body>
@endauth
</html>
