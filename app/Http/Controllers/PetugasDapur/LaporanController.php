<?php

namespace App\Http\Controllers\PetugasDapur;

use App\Http\Controllers\Concerns\MenanganiLaporan;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    use MenanganiLaporan;

    protected function rutePrefix(): string
    {
        return 'dapur.laporan';
    }
}
