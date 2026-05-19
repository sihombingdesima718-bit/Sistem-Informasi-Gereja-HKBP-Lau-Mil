<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sektor extends Model
{
    protected $table = 'sektor';
    protected $primaryKey = 'id_sektor';
    public $timestamps = false;

    public function keluarga()
    {
        return $this->hasMany(Keluarga::class,'id_sektor');
    }
}
