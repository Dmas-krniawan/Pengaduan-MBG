# point.md — catatan progres (pengaduan-mbg)

Tanggal: 2026-12-18

## Permintaan
1. Pindahkan data master Admin Sekolah (Jadwal menu) ke Petugas Dapur.
2. Tambahkan di Admin Sekolah kemampuan membuat akun Wali Kelas.

## Yang sudah dikerjakan
- Dihapus: `AdminSekolah/JadwalMenuController`, view `jadwal/sekolah.blade.php`, route `adminsekolah.jadwal.index`.
- Baru: `PetugasDapur/JadwalMenuController` (CRUD, dibatasi ke SPPG petugas; sppg_id dari akun, jadwal SPPG lain -> 404).
  - Route `/petugas-dapur/jadwal-menu` (name `dapur.jadwal.*`), view `resources/views/dapur/jadwal/{index,form}.blade.php`.
  - Menu sidebar "Data master -> Jadwal menu" untuk petugas_dapur; dashboard petugas punya link ke jadwal.
- Baru: `AdminSekolah/WaliKelasController` (index, create, store, edit, update, aktif, reset password, destroy).
  - Route `/admin-sekolah/wali-kelas` (name `adminsekolah.wali.*`), view `resources/views/adminsekolah/wali/{index,form}.blade.php`.
  - role & sekolah_id dipaksa server; hanya wali kelas di sekolah sendiri (selain itu 404).
  - Menu sidebar admin_sekolah "Data master -> Wali kelas".
- Dashboard admin sekolah: kartu "Menu hari ini" tetap tampil, link jadwal dihapus.
- Tes ditambah di `tests/Feature/AlurLaporanTest.php`; README diperbarui.

## Status verifikasi
- `php -l` semua file lolos.
- Tes belum bisa dijalankan di sandbox (composer install diblokir proxy). Jalankan: `composer install && php artisan test`.

## Lanjutan (jika perlu)
- Asumsi: "data master admin sekolah" = Jadwal menu (satu-satunya data master di role itu).
- Admin sekolah tidak lagi melihat halaman jadwal menu penuh (hanya menu hari ini di dashboard).

## Perbaikan ERR_TOO_MANY_REDIRECTS (2026-12-18 16:xx)
- Penyebab yang bisa ditemukan dari kode: akun login dengan role tidak dikenal -> dashboardRoute() = 'login' -> middleware guest
  mengarahkan balik ke dashboard -> loop. Perbaikan di `bootstrap/app.php` (redirectUsersTo logout akun seperti itu).
- Belum bisa direproduksi di sandbox (tanpa vendor). Jika masih loop: hapus cookie, `php artisan migrate:fresh --seed`, cek kolom users.role.
