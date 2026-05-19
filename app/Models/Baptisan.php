<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jemaat;
use App\Models\Pendeta;

class Baptisan extends Model
{
    protected $table = 'baptisan';
    protected $primaryKey = 'id_baptisan';
    public $timestamps = false;

    protected $fillable = [
        'id_jemaat',
        'id_pendeta',
        'tanggal_baptis',
        // jangan masukkan 'tempat_baptis' karena tidak ada di DB
    ];

    // Relasi ke Jemaat
    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }

    // Relasi ke Pendeta
    public function pendeta()
    {
        return $this->belongsTo(Pendeta::class, 'id_pendeta');
    }

    // Virtual attribute untuk tempat baptis (opsional, bisa tampil di web)
    public function getTempatBaptisAttribute()
    {
        // default kosong, atau bisa set default "Gereja Default"
        return $this->attributes['tempat_baptis'] ?? 'Gereja Default';
    }
}