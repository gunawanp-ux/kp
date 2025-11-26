<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class PegawaiAccount extends Authenticatable
{

    protected $fillable = [
        'pegawai_id',
        'nama',
        'email',
        'password',
    ];


    protected $hidden = [
        'password',
    ];

  
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
