<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'penjaga_kos',
        'ruang_tamu',
        'dapur',
        'kulkas',
        'dispenser',
        'cctv',
        'jemuran',
        'balkon',
        'wifi',
        'ac',
        'kasur',
        'lemari_baju',
        'meja',
        'kursi',
    ];
}
