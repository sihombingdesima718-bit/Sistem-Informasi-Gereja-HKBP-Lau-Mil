<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    protected $table = 'keluarga';
    protected $primaryKey = 'id_keluarga';
    public $timestamps = false;

    protected $fillable = [
    'nama_kepala_keluarga',
    'alamat',
    'id_sektor'
];

    public function sektor()
    {
        return $this->belongsTo(Sektor::class,'id_sektor');
    }

    public function jemaat()
    {
        return $this->hasMany(Jemaat::class,'id_keluarga');
    }
}