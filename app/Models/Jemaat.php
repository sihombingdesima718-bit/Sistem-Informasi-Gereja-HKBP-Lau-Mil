<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Jemaat extends Model
{
    protected $table = 'jemaat';
    protected $primaryKey = 'id_jemaat';
    public $timestamps = false;

    protected $fillable =[
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'id_keluarga'
    ];

    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class,'id_keluarga');
    }

    public function user()
    {
         return $this->hasOne(User::class, 'id_jemaat');
    }

    public function persembahan()
    {
         return $this->hasMany(Persembahan::class,'id_jemaat');
    }
}