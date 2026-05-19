<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sidi extends Model
{
    protected $table = 'sidi';
    protected $primaryKey = 'id_sidi';
    public $timestamps = false;

    protected $fillable = [
        'id_jemaat',
        'id_pendeta',
        'tanggal_sidi',
        // jangan masukkan 'tempat_baptis' karena tidak ada di DB
    ];


    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class,'id_jemaat');
    }

    public function pendeta()
    {
        return $this->belongsTo(Pendeta::class, 'id_pendeta');
    }
}