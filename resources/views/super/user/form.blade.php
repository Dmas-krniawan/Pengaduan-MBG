@extends('layouts.app')
@section('title', 'Akun')
@section('content')
<div class="judul-halaman"><h1>{{ $item->exists ? 'Ubah akun' : 'Buat akun' }}</h1><a href="{{ route('super.user.index') }}" class="tautan">← Kembali</a></div>
<form method="POST" action="{{ $item->exists ? route('super.user.update', $item) : route('super.user.store') }}" class="kartu kartu-form">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email (untuk login)</label>
        <input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" class="form-control" maxlength="150" required>
    </div>
    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" class="form-select" required>
            @foreach (\App\Models\User::ROLE_DIKELOLA as $r)
                <option value="{{ $r }}" @selected(old('role', $item->role) === $r)>{{ \App\Models\User::ROLE_LABEL[$r] }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3" id="blok-sekolah">
        <label for="sekolah_id" class="form-label">Sekolah</label>
        <select id="sekolah_id" name="sekolah_id" class="form-select">
            <option value="">-- pilih --</option>
            @foreach ($daftarSekolah as $s)
                <option value="{{ $s->id }}" @selected(old('sekolah_id', $item->sekolah_id) == $s->id)>{{ $s->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3" id="blok-sppg">
        <label for="sppg_id" class="form-label">SPPG</label>
        <select id="sppg_id" name="sppg_id" class="form-select">
            <option value="">-- pilih --</option>
            @foreach ($daftarSppg as $s)
                <option value="{{ $s->id }}" @selected(old('sppg_id', $item->sppg_id) == $s->id)>{{ $s->nama }}</option>
            @endforeach
        </select>
    </div>
    @unless ($item->exists)
    <div class="mb-3">
        <label for="password" class="form-label">Password awal</label>
        <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>
        <div class="hint">Minimal 8 karakter, mengandung huruf dan angka. Pengguna dapat menggantinya sendiri setelah login.</div>
    </div>
    @else
    <div class="hint mb-3">Untuk mengganti password, gunakan tombol “Reset password” di daftar akun.</div>
    @endunless
    <div class="form-check mb-3">
        <input type="hidden" name="aktif" value="0">
        <input id="aktif" type="checkbox" name="aktif" value="1" class="form-check-input" @checked(old('aktif', $item->aktif ?? true))>
        <label for="aktif" class="form-check-label">Akun aktif (bisa login)</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('super.user.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@push('scripts')
<script>
    // Tampilkan pilihan sekolah atau SPPG sesuai role.
    const role = document.getElementById('role');
    function atur() {
        const sekolah = role.value === 'admin_sekolah' || role.value === 'wali_kelas';
        document.getElementById('blok-sekolah').style.display = sekolah ? '' : 'none';
        document.getElementById('blok-sppg').style.display = role.value === 'petugas_dapur' ? '' : 'none';
    }
    role.addEventListener('change', atur);
    atur();
</script>
@endpush
@endsection
