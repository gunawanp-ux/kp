<?php
namespace App\Imports;
use App\Models\Gaji;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GajiImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {

        $pegawai = Pegawai::where('nama', $row['nama_pegawai'])->first();
        if (!$pegawai) return null;


        $gajiPokok = $row['gaji_pokok'] ?? 0;
        $tunjangan = $row['tunjangan'] ?? 0;
        $totalGaji = $gajiPokok + $tunjangan;


        $existing = Gaji::where('pegawai_id', $pegawai->id)
                        ->where('bulan', $row['bulan'])
                        ->first();
        if ($existing) return null;

        return new Gaji([
            'pegawai_id' => $pegawai->id,
            'bulan' => $row['bulan'],
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'total_gaji' => $totalGaji,
            'keterangan' => $row['keterangan'] ?? null,
            'dibuat_oleh' => Auth::id(),
        ]);
    }
}

