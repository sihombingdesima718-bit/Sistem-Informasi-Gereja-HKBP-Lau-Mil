<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jemaat; 

class Kematian extends Model
{
    protected $table = 'kematian';
    protected $primaryKey = 'id_kematian';
    public $timestamps = false;

    protected $fillable = [
        'id_jemaat',
        'tanggal_meninggal',
        'keterangan'
    ];

    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }
}