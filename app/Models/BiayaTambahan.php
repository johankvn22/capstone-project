<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaTambahan extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_bangunan',
        'listrik',
        'air',
        'wifi',
    ];
}
