<?php

namespace App\Exports;

use App\Models\Pegawai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PegawaiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pegawai::select(
            'nama',
            'alamat',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'nuptk',
            'jabatan',
            'no_hp',
            'status_pegawai',
            'tanggal_mulai_kerja',
            'pendidikan_terakhir'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Alamat',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'NUPTK',
            'Jabatan',
            'Nomor HP',
            'Status Pegawai',
            'Tanggal Pertama Kali Kerja',
            'Pendidikan Terakhir'
        ];
    }
}
