<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = ['dapur_id', 'tanggal', 'nama'];

    protected $casts = ['tanggal' => 'date'];

    public function dapur()
    {
        return $this->belongsTo(Dapur::class);
    }
}
