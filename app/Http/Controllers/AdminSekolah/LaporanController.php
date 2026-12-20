<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Concerns\MenanganiLaporan;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    use MenanganiLaporan;

    protected function rutePrefix(): string
    {
        return 'adminsekolah.laporan';
    }
}
