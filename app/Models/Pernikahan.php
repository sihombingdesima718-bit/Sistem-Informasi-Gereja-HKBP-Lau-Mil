<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jemaat;
use App\Models\Pendeta;

class Pernikahan extends Model
{
    protected $table = 'pernikahan';
    protected $primaryKey = 'id_pernikahan';
    public $timestamps = false;

    protected $fillable = [
        'id_suami',
        'id_istri',
        'id_pendeta',
        'tanggal_nikah',
    ];

    public function suami()
    {
        return $this->belongsTo(Jemaat::class,'id_suami');
    }

    public function istri()
    {
        return $this->belongsTo(Jemaat::class,'id_istri');
    }

    public function pendeta()
    {
        return $this->belongsTo(Pendeta::class,'id_pendeta');
    }
}