<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Laporan extends Model
{
    public const STATUS = [
        'dikirim' => 'Dikirim',
        'diverifikasi' => 'Diverifikasi',
        'diteruskan' => 'Diteruskan',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    /*
     * Alur status. Setiap aksi hanya boleh dijalankan oleh 'role' tertentu dan hanya dari status 'dari'.
     * 'catatan' = kolom laporan yang diisi catatan; 'riwayat' = status yang dicatat di riwayat (default: 'ke').
     */
    public const AKSI = [
        'verifikasi' => [
            'role' => User::ADMIN_SEKOLAH, 'dari' => ['dikirim'], 'ke' => 'diverifikasi',
            'label' => 'Verifikasi', 'wajib_catatan' => false, 'tombol' => 'btn-outline-secondary',
        ],
        'verifikasi_teruskan' => [
            'role' => User::ADMIN_SEKOLAH, 'dari' => ['dikirim'], 'ke' => 'diteruskan',
            'riwayat' => ['diverifikasi', 'diteruskan'],
            'label' => 'Verifikasi & teruskan ke dapur', 'wajib_catatan' => false, 'tombol' => 'btn-primary',
        ],
        'teruskan' => [
            'role' => User::ADMIN_SEKOLAH, 'dari' => ['diverifikasi'], 'ke' => 'diteruskan',
            'label' => 'Teruskan ke dapur', 'wajib_catatan' => false, 'tombol' => 'btn-primary',
        ],
        'tolak' => [
            'role' => User::ADMIN_SEKOLAH, 'dari' => ['dikirim', 'diverifikasi'], 'ke' => 'ditolak',
            'label' => 'Tolak', 'wajib_catatan' => true, 'tombol' => 'btn-danger',
        ],
        'proses' => [
            'role' => User::PETUGAS_DAPUR, 'dari' => ['diteruskan'], 'ke' => 'diproses',
            'label' => 'Mulai proses', 'wajib_catatan' => false, 'tombol' => 'btn-primary',
        ],
        'tanggapi' => [
            'role' => User::PETUGAS_DAPUR, 'dari' => ['diproses'], 'ke' => 'diproses',
            'label' => 'Simpan tanggapan', 'wajib_catatan' => true, 'tombol' => 'btn-outline-secondary',
        ],
        'selesai' => [
            'role' => User::PETUGAS_DAPUR, 'dari' => ['diproses'], 'ke' => 'selesai',
            'label' => 'Tandai selesai', 'wajib_catatan' => true, 'tombol' => 'btn-primary',
        ],
    ];

    protected $table = 'laporan';

    protected $fillable = [
        'pelapor_id', 'sekolah_id', 'sppg_id', 'kategori_makanan_id', 'tanggal', 'deskripsi', 'foto', 'status',
        'catatan_verifikasi', 'diverifikasi_oleh', 'diverifikasi_at', 'tanggapan_dapur', 'ditangani_oleh', 'selesai_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'diverifikasi_at' => 'datetime',
        'selesai_at' => 'datetime',
    ];

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function sppg(): BelongsTo
    {
        return $this->belongsTo(Sppg::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMakanan::class, 'kategori_makanan_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function penanggap(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(LaporanRiwayat::class)->orderBy('id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    // Pembatas data per role. Semua query laporan untuk pengguna harus lewat scope ini.
    public function scopeUntuk(Builder $query, User $user): Builder
    {
        return match ($user->role) {
            User::SUPER_ADMIN => $query,
            User::ADMIN_SEKOLAH => $user->sekolah_id
                ? $query->where('laporan.sekolah_id', $user->sekolah_id)
                : $query->whereRaw('1 = 0'),
            User::PETUGAS_DAPUR => $user->sppg_id
                ? $query->where('laporan.sppg_id', $user->sppg_id)->whereIn('laporan.status', ['diteruskan', 'diproses', 'selesai'])
                : $query->whereRaw('1 = 0'),
            User::WALI_KELAS => $query->where('laporan.pelapor_id', $user->id),
            default => $query->whereRaw('1 = 0'),
        };
    }

    // Aksi yang tersedia bagi pengguna pada status laporan saat ini.
    public function aksiUntuk(User $user): array
    {
        return array_filter(
            self::AKSI,
            fn ($a) => $a['role'] === $user->role && in_array($this->status, $a['dari'], true)
        );
    }

    /**
     * Jalankan satu aksi. Mengembalikan false bila status sudah berubah (mis. tombol diklik dua kali
     * atau diproses pengguna lain), sehingga tidak ada perubahan ganda.
     */
    public function terapkan(User $user, string $kode, ?string $catatan): bool
    {
        $aksi = self::AKSI[$kode] ?? null;
        abort_unless($aksi && $aksi['role'] === $user->role, 403);

        $catatan = filled($catatan) ? trim($catatan) : null;

        return DB::transaction(function () use ($user, $kode, $aksi, $catatan) {
            $ubah = ['status' => $aksi['ke']];

            if ($user->role === User::ADMIN_SEKOLAH) {
                $ubah['diverifikasi_oleh'] = $user->id;
                $ubah['diverifikasi_at'] = now();
                if ($catatan !== null) {
                    $ubah['catatan_verifikasi'] = $catatan;
                }
            } else {
                $ubah['ditangani_oleh'] = $user->id;
                if ($catatan !== null) {
                    $ubah['tanggapan_dapur'] = $catatan;
                }
                if ($aksi['ke'] === 'selesai') {
                    $ubah['selesai_at'] = now();
                }
            }

            // Syarat status lama membuat perubahan atomik (tidak bisa dobel).
            $jumlah = static::whereKey($this->getKey())->whereIn('status', $aksi['dari'])->update($ubah);

            if ($jumlah === 0) {
                return false;
            }

            $daftar = $aksi['riwayat'] ?? [$aksi['ke']];
            foreach ($daftar as $i => $status) {
                $this->riwayat()->create([
                    'user_id' => $user->id,
                    'status' => $status,
                    'catatan' => $i === array_key_last($daftar) ? $catatan : null,
                ]);
            }

            $this->refresh();

            return true;
        });
    }
}
