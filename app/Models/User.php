<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const SUPER_ADMIN = 'super_admin';
    public const ADMIN_SEKOLAH = 'admin_sekolah';
    public const WALI_KELAS = 'wali_kelas';
    public const PETUGAS_DAPUR = 'petugas_dapur';

    public const ROLE_LABEL = [
        self::SUPER_ADMIN => 'Super Admin',
        self::ADMIN_SEKOLAH => 'Admin Sekolah',
        self::WALI_KELAS => 'Wali Kelas',
        self::PETUGAS_DAPUR => 'Petugas Dapur',
    ];

    // Role yang akunnya boleh dibuat/dikelola oleh Super Admin lewat aplikasi.
    public const ROLE_DIKELOLA = [self::ADMIN_SEKOLAH, self::WALI_KELAS, self::PETUGAS_DAPUR];

    // Role, sekolah_id, sppg_id, dan aktif TIDAK boleh diisi dari input mentah; selalu set eksplisit di controller.
    protected $fillable = ['name', 'email', 'password', 'role', 'aktif', 'sekolah_id', 'sppg_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function sppg(): BelongsTo
    {
        return $this->belongsTo(Sppg::class);
    }

    public function laporanDibuat(): HasMany
    {
        return $this->hasMany(Laporan::class, 'pelapor_id');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABEL[$this->role] ?? $this->role;
    }

    // Nama route dashboard sesuai role.
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::SUPER_ADMIN => 'super.dashboard',
            self::ADMIN_SEKOLAH => 'adminsekolah.dashboard',
            self::WALI_KELAS => 'wali.dashboard',
            self::PETUGAS_DAPUR => 'dapur.dashboard',
            default => 'login',
        };
    }
}
