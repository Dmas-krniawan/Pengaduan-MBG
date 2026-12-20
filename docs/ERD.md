# ERD Pengaduan MBG

```mermaid
erDiagram
    SPPG ||--o{ SEKOLAH : "melayani"
    SPPG ||--o{ JADWAL_MENU : "memiliki"
    SPPG ||--o{ USERS : "petugas dapur"
    SEKOLAH ||--o{ USERS : "admin sekolah / wali kelas"
    SEKOLAH ||--o{ LAPORAN : "asal"
    SPPG ||--o{ LAPORAN : "tujuan"
    KATEGORI_MAKANAN ||--o{ LAPORAN : "dikategorikan"
    USERS ||--o{ LAPORAN : "pelapor"
    LAPORAN ||--o{ LAPORAN_RIWAYAT : "riwayat status"
    USERS ||--o{ LAPORAN_RIWAYAT : "pelaku"

    SPPG { bigint id PK; string kode UK; string nama; string alamat }
    SEKOLAH { bigint id PK; bigint sppg_id FK; string npsn UK; string nama; string alamat }
    KATEGORI_MAKANAN { bigint id PK; string nama UK }
    JADWAL_MENU { bigint id PK; bigint sppg_id FK; date tanggal; string menu; text keterangan }
    USERS { bigint id PK; string name; string email UK; string password; string role; boolean aktif; bigint sekolah_id FK; bigint sppg_id FK }
    LAPORAN { bigint id PK; bigint pelapor_id FK; bigint sekolah_id FK; bigint sppg_id FK; bigint kategori_makanan_id FK; date tanggal; text deskripsi; string foto; string status; text catatan_verifikasi; text tanggapan_dapur; timestamp diverifikasi_at; timestamp selesai_at }
    LAPORAN_RIWAYAT { bigint id PK; bigint laporan_id FK; bigint user_id FK; string status; text catatan }
```

Aturan keterikatan: `super_admin` tanpa `sekolah_id`/`sppg_id`; `admin_sekolah` dan `wali_kelas` wajib `sekolah_id`;
`petugas_dapur` wajib `sppg_id`. Sekolah terikat ke tepat satu SPPG.

Alur status: `dikirim → diverifikasi → diteruskan → diproses → selesai`, atau `ditolak` (oleh Admin Sekolah, alasan wajib).
