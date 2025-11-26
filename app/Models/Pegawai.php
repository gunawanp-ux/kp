<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pegawai extends Authenticatable
{
    use Notifiable;

    protected $fillable = [

        'nama',
        'email',
        'password',
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_hp',
        'jabatan',
        'email',
        'tanggal_mulai_kerja',
        'nuptk',
        'status_pegawai',
        'pendidikan_terakhir',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relationship dengan Cuti
    public function cuti()
    {
        return $this->hasMany(Cuti::class);
    }

    // Relationship dengan Gaji
    public function gaji()
    {
        return $this->hasMany(Gaji::class);
    }

    public function account()
    {
        return $this->hasOne(PegawaiAccount::class);
    }
}
