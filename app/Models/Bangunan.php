<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bangunan extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_user',
        'id_bangunan',
        'jenis',
        'nama',
        'tipe',
        'deskripsi',
        'peraturan',
        'tahun_dibangun',
        'jumlah_laporan',
        'status',
        'kategori',
        'harga',
        'is_overkos',
        'is_active',
        'is_nego',
    ];
    
    public function user(): HasOne
    {
        return $this->hasOne(User::class,'id','id_user');
    }
    public function fasilitas(): HasOne
    {
        return $this->hasOne(Fasilitas::class,'id_bangunan','id');
    }
    public function foto(): HasOne
    {
        return $this->hasOne(Foto::class,'id_bangunan','id');
    }
    public function ketersediaan_kamar(): HasOne
    {
        return $this->hasOne(KetersediaanKamar::class,'id_bangunan','id');
    }
    public function record_log(): HasOne
    {
        return $this->hasOne(RecordLog::class,'id','id_record_log');
    }
}
