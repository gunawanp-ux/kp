<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Gaji extends Model
{
    use HasFactory;

    protected $table = 'gaji';

    protected $fillable = [
        'pegawai_id',
        'bulan',
        'gaji_pokok',
        'tunjangan',
        'total_gaji',
        'keterangan',
        'dibuat_oleh'
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'tunjangan' => 'decimal:2',
        'total_gaji' => 'decimal:2'
    ];
    // >>> Tambahkan ini <<<
    protected $appends = [
        'bulan_format',
        'gaji_pokok_format',
        'tunjangan_format',
        'total_gaji_format'
    ];

    // Relationship dengan Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    // Relationship dengan Admin yang membuat
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'dibuat_oleh');
    }

    // Accessor untuk format bulan yang lebih readable
    public function getBulanFormatAttribute()
    {
        $bulanIndonesia = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        $parts = explode('-', $this->bulan);
        if (count($parts) == 2) {
            $tahun = $parts[0];
            $bulan = $parts[1];
            return $bulanIndonesia[$bulan] . ' ' . $tahun;
        }
        
        return $this->bulan;
    }

    // Accessor untuk format rupiah
    public function getGajiPokokFormatAttribute()
    {
        return 'Rp ' . number_format((float)$this->gaji_pokok, 0, ',', '.');
    }

    public function getTunjanganFormatAttribute()
    {
        return 'Rp ' . number_format((float)$this->tunjangan, 0, ',', '.');
    }

    public function getTotalGajiFormatAttribute()
    {
        return 'Rp ' . number_format((float)$this->total_gaji, 0, ',', '.');
    }

    // Method untuk menghitung total gaji otomatis
    public function hitungTotalGaji()
    {
        return $this->gaji_pokok + $this->tunjangan;
    }

    // Scope untuk filter berdasarkan bulan
    public function scopeByBulan($query, $bulan)
    {
        return $query->where('bulan', $bulan);
    }

    // Scope untuk filter berdasarkan pegawai
    public function scopeByPegawai($query, $pegawaiId)
    {
        return $query->where('pegawai_id', $pegawaiId);
    }

    // Method untuk mendapatkan daftar bulan yang tersedia
    public static function getBulanTersedia()
    {
        return self::select('bulan')
                   ->distinct()
                   ->orderBy('bulan', 'desc')
                   ->pluck('bulan')
                   ->map(function($bulan) {
                       $parts = explode('-', $bulan);
                       if (count($parts) == 2) {
                           $bulanIndonesia = [
                               '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                               '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                               '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                               '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                           ];
                           return [
                               'value' => $bulan,
                               'label' => $bulanIndonesia[$parts[1]] . ' ' . $parts[0]
                           ];
                       }
                       return ['value' => $bulan, 'label' => $bulan];
                   });
    }
}