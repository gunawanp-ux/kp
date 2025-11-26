<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relationship dengan Cuti yang disetujui
    public function cutiDisetujui()
    {
        return $this->hasMany(Cuti::class, 'disetujui_oleh');
    }

    // Relationship dengan Gaji yang dibuat
    public function gajiDibuat()
    {
        return $this->hasMany(Gaji::class, 'dibuat_oleh');
    }
}
