<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TindakLanjut extends Model
{
    protected $table = 'tindak_lanjut';

    protected $fillable = ['pengaduan_id', 'user_id', 'status', 'catatan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
