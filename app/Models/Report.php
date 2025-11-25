<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_bangunan',
        'keterangan',
    ];
    public function bangunan(): HasOne
    {
        return $this->hasOne(Bangunan::class, 'id','id_bangunan');
    }
}
