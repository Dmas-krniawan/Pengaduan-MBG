<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalMenu extends Model
{
    protected $table = 'jadwal_menu';

    protected $fillable = ['sppg_id', 'tanggal', 'menu', 'keterangan'];

    protected $casts = ['tanggal' => 'date'];

    public function sppg(): BelongsTo
    {
        return $this->belongsTo(Sppg::class);
    }
}
