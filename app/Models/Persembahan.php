<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persembahan extends Model
{
    protected $table = 'persembahan';
    protected $primaryKey = 'id_persembahan';
    public $timestamps = false;

    protected $fillable = [
    'tipe_persembahan',
    'kegiatan',
    'tanggal',
    'jumlah',
    'id_jemaat',
    'keterangan'
    ];

    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class,'id_jemaat');
    }

  
}