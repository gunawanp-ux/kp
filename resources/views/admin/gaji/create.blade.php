@extends('layouts.app')

@section('title', 'Upload Gaji Pegawai - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-file-excel"></i> Manajemen Gaji</h1>
</div>

<div class="card" style="width: 100%;">
    <div class="card-header">
        <h3 style="margin: 0;">Upload File Excel</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.gaji.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="file_excel">Pilih File <span style="color: var(--danger-color);">*</span></label>
                <input type="file" name="file" id="file"
                       class="form-control @error('file') is-invalid @enderror"
                       accept=".xlsx,.xls" required>
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="background: var(--light-blue); padding: 15px; border-radius: var(--border-radius); margin-top: 20px;">
                <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">
                    <i class="fas fa-info-circle"></i> Panduan Format Excel
                </h4>
                <ul style="margin: 0; padding-left: 20px; color: var(--text-secondary);">
                    <li>Gunakan format kolom seperti: <strong>Nama Pegawai, Bulan, Gaji Pokok, Tunjangan, Keterangan</strong></li>
                    <li>Bulan dalam format <code>YYYY-MM</code> (misal: 2025-10)</li>
                    <li>Nominal gaji ditulis dalam angka tanpa “Rp”</li>
                </ul>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Simpan Gaji
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
