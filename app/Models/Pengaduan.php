<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    // Alur status: siapa boleh melakukan apa, dari status mana ke status mana.
    public const AKSI = [
        'teruskan' => ['role' => 'admin', 'dari' => 'menunggu', 'ke' => 'diteruskan', 'label' => 'Verifikasi & teruskan', 'wajib_catatan' => false],
        'tolak' => ['role' => 'admin', 'dari' => 'menunggu', 'ke' => 'ditolak', 'label' => 'Tolak', 'wajib_catatan' => true],
        'tindaklanjuti' => ['role' => 'petugas', 'dari' => 'diteruskan', 'ke' => 'ditindaklanjuti', 'label' => 'Catat tindak lanjut', 'wajib_catatan' => true],
        'selesai' => ['role' => 'pelapor', 'dari' => 'ditindaklanjuti', 'ke' => 'selesai', 'label' => 'Sudah sesuai, tutup', 'wajib_catatan' => false],
        'kembalikan' => ['role' => 'pelapor', 'dari' => 'ditindaklanjuti', 'ke' => 'diteruskan', 'label' => 'Belum sesuai, kembalikan', 'wajib_catatan' => true],
    ];

    protected $table = 'pengaduan';

    protected $fillable = ['user_id', 'sekolah_id', 'dapur_id', 'menu_id', 'kategori_id', 'deskripsi', 'foto', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function riwayat()
    {
        return $this->hasMany(TindakLanjut::class)->orderBy('id');
    }

    // Data yang boleh dilihat oleh pengguna sesuai perannya.
    public function scopeUntuk($query, User $user)
    {
        return match ($user->role) {
            'admin' => $query->where('sekolah_id', $user->sekolah_id),
            'petugas' => $query->where('dapur_id', $user->dapur_id)->whereNotIn('status', ['menunggu', 'ditolak']),
            default => $query->where('user_id', $user->id),
        };
    }

    public function aksiUntuk(User $user): array
    {
        return array_filter(self::AKSI, fn ($a) => $a['role'] === $user->role && $a['dari'] === $this->status);
    }
}
