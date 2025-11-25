<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecordLog extends Model
{
    protected $fillable = [
        'log',
        'is_checked'
    ];
}
