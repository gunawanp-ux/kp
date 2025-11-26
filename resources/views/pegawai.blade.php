@extends('layouts.app')

@section('title', 'Data Pegawai - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Manajemen Data Pegawai</h1>
</div>

<!-- Tombol Aksi -->
<div class="action-buttons">
    <a href="{{ route('pegawai.cetak') }}" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Cetak PDF</a>
    <a href="{{ route('pegawai.cetakexcel') }}" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Pegawai</a>
</div>

<!-- Tabel -->
<div class="table-wrapper" style="overflow-x: auto;">
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Jabatan</th>
                <th>Kontak</th>
                <th>Tanggal Kerja</th>
                <th>NUPTK</th>
                <th>Status</th>
                <th>Pendidikan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawais as $pegawai)
            <tr>
                <td>{{ $pegawai->nama }}</td>
                <td>{{ $pegawai->alamat }}</td>
                <td>{{ $pegawai->tempat_lahir }}</td>
                <td>{{ $pegawai->tanggal_lahir }}</td>
                <td>{{ $pegawai->jenis_kelamin }}</td>
                <td>{{ $pegawai->no_hp }}</td>
                <td>{{ $pegawai->jabatan }}</td>
                <td>{{ $pegawai->kontak }}</td>
                <td>{{ $pegawai->tanggal_mulai_kerja }}</td>
                <td>{{ $pegawai->nuptk }}</td>
                <td>{{ $pegawai->status_pegawai }}</td>
                <td>{{ $pegawai->pendidikan_terakhir }}</td>
                <td>
                    <a href="{{ route('pegawai.edit',$pegawai->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('pegawai.destroy',$pegawai->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
