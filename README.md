# Pengaduan MBG (Makan Bergizi Gratis)

Aplikasi pengaduan makanan MBG: Laravel 11, MySQL, Blade.
Alur: **Wali Kelas → Admin Sekolah → Petugas Dapur**, dipantau **Super Admin (Pusat)**.

## Menjalankan

```bash
composer install            # lock lama dihapus; composer membuat composer.lock baru untuk Laravel 11
cp .env.example .env
php artisan key:generate
# buat database MySQL kosong bernama pengaduan_mbg, lalu sesuaikan DB_* di .env
php artisan migrate --seed
php artisan serve
```

Foto laporan disimpan di disk privat (`storage/app/private/laporan`) dan hanya bisa dibuka lewat aplikasi
oleh pengguna yang berhak, jadi `storage:link` tidak diperlukan. Ekstensi PHP yang dibutuhkan: `pdo_mysql`, `gd` (untuk tes upload foto), `mbstring`, `fileinfo`.

## Akun contoh (password semua: `password`, WAJIB diganti di server)

| Role | Email | Terikat ke |
|---|---|---|
| Super Admin | superadmin@mbg.test | - |
| Admin Sekolah | adminsekolah@mbg.test | SDN 1 Contoh |
| Wali Kelas | walikelas@mbg.test | SDN 1 Contoh |
| Petugas Dapur | petugas@mbg.test | SPPG Contoh Palembang |

Tidak ada registrasi publik. Akun lain dibuat Super Admin di menu **Kelola akun**.

## Fitur per role

**Super Admin** (`/super-admin/...`): CRUD SPPG, sekolah, kategori makanan, jadwal menu; buat, ubah (nama, email, role, keterikatan),
nonaktifkan/aktifkan, reset password, dan hapus akun Admin Sekolah/Wali Kelas/Petugas Dapur; pantau semua laporan dengan filter sekolah, SPPG, dan status.
Akun Super Admin hanya dari seeder dan tidak bisa diubah/dihapus lewat aplikasi.

**Admin Sekolah** (`/admin-sekolah/...`): hanya data sekolahnya. Laporan berstatus *Dikirim* bisa **Diverifikasi**, lalu **Diteruskan ke dapur**
(atau tombol pintas *Verifikasi & teruskan*), atau **Ditolak** dengan alasan wajib. Membuat dan mengelola akun **Wali Kelas** di sekolahnya sendiri (menu *Data master → Wali kelas*: buat, ubah, nonaktifkan/aktifkan, reset password, hapus).

**Wali Kelas** (`/wali-kelas/...`): buat laporan (kategori, tanggal kejadian, deskripsi, foto opsional) dan lihat status serta riwayat laporan miliknya.

**Petugas Dapur** (`/petugas-dapur/...`): hanya laporan yang sudah diteruskan ke SPPG-nya. **Mulai proses**, **Simpan tanggapan**, **Tandai selesai** (tanggapan wajib). Mengelola data master **Jadwal menu** SPPG-nya sendiri (tambah, ubah, hapus; satu menu per tanggal).

Semua role: ganti password di `/password`. Akun nonaktif tidak bisa login dan langsung dikeluarkan bila sedang login.

## Status laporan

`Dikirim → Diverifikasi → Diteruskan → Diproses → Selesai` (atau `Ditolak`).
Aturan siapa boleh melakukan apa ada di `Laporan::AKSI` (`app/Models/Laporan.php`); perubahan status atomik, sehingga klik ganda tidak menggandakan aksi.

## Pembatasan data

- Middleware `role:` (alias di `bootstrap/app.php`) membatasi URL per role; middleware `aktif` mengeluarkan akun nonaktif.
- Semua query laporan wajib lewat `Laporan::untuk($user)`: Admin Sekolah = sekolahnya, Wali Kelas = miliknya, Petugas Dapur = SPPG-nya dan hanya status diteruskan/diproses/selesai.
  Laporan di luar hak akses mengembalikan 404, termasuk fotonya.

## Struktur

- ERD: `docs/ERD.md`. Migration: `database/migrations/2026_12_18_*`. Seeder: `database/seeders/DatabaseSeeder.php`.
- Controller per role: `app/Http/Controllers/{Super,AdminSekolah,WaliKelas,PetugasDapur}`; logika daftar/detail/aksi laporan bersama di `Concerns/MenanganiLaporan`.
- Tes: `php artisan test` (SQLite memori; lihat `tests/Feature`).

## Asumsi

- Jadwal menu per SPPG (satu menu per tanggal), dipakai semua sekolah yang dilayani SPPG itu.
- `laporan.sppg_id` disalin dari sekolah saat laporan dibuat, supaya riwayat tidak berubah jika sekolah dipindah SPPG.
- Wali Kelas yang sudah punya laporan tidak bisa diganti role-nya; gunakan Nonaktifkan.
- Password reset oleh Super Admin ditampilkan satu kali di pesan sukses (kosongkan isian untuk password acak).

