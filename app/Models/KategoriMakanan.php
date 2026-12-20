<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMakanan extends Model
{
    protected $table = 'kategori_makanan';

    protected $fillable = ['nama'];

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
