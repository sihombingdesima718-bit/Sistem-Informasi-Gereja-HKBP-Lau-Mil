<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendeta extends Model
{
    protected $table = 'pendeta';
    protected $primaryKey = 'id_pendeta';
    public $timestamps = false;

    protected $fillable = [
        'nama_pendeta',
        'no_hp'
    ];

    public function baptisan()
    {
        return $this->hasMany(Baptisan::class,'id_pendeta');
    }

    public function pernikahan()
    {
        return $this->hasMany(Pernikahan::class,'id_pendeta');
    }
}