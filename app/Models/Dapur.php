<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dapur extends Model
{
    protected $table = 'dapur';

    protected $fillable = ['nama', 'alamat'];

    public function sekolah()
    {
        return $this->hasMany(Sekolah::class);
    }

    public function menu()
    {
        return $this->hasMany(Menu::class);
    }
}
