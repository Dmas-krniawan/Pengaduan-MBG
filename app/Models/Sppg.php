<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sppg extends Model
{
    protected $table = 'sppg';

    protected $fillable = ['kode', 'nama', 'alamat'];

    public function sekolah(): HasMany
    {
        return $this->hasMany(Sekolah::class);
    }

    public function petugas(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function jadwalMenu(): HasMany
    {
        return $this->hasMany(JadwalMenu::class);
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
