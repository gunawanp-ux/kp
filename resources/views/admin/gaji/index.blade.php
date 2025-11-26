@extends('layouts.app')

@section('title', 'Manajemen Gaji - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-money-bill-wave"></i> Manajemen Gaji</h1>
</div>

<!-- Action Buttons -->
<div class="action-buttons">
    <a href="{{ route('admin.gaji.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Gaji
    </a>
</div>



<!-- Statistik -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-title">Total Data Gaji</div>
                <div class="stat-value">{{ $gaji->count() }}</div>
            </div>
            <div class="stat-icon blue">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-title">Pegawai Terdaftar</div>
                <div class="stat-value">{{ $total_pegawai }}</div>
            </div>
            <div class="stat-icon green">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-title">Bulan </div>
                <div class="stat-value">{{ $gaji->unique('bulan')->count() }}</div>
            </div>
            <div class="stat-icon orange">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-title">Total Gaji</div>
                <div class="stat-value" style="font-size: 24px;">{{ $gaji->sum('total_gaji') > 0 ? 'Rp ' . number_format($gaji->sum('total_gaji'), 0, ',', '.') : 'Rp 0' }}</div>
            </div>
            <div class="stat-icon red">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Gaji -->
<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Pegawai</th>
                <th>Bulan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Total Gaji</th>
                <th>Keterangan</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gaji as $item)
            <tr>
                <td>
                    <strong>{{ $item->pegawai->nama }}</strong><br>
                    <small style="color: var(--text-secondary);">{{ $item->pegawai->jabatan }}</small>
                </td>
                <td>{{ $item->bulan_format }}</td>
                <td>{{ $item->gaji_pokok_format }}</td>
                <td>{{ $item->tunjangan_format }}</td>
                <td><strong>{{ $item->total_gaji_format }}</strong></td>
                <td>{{ $item->keterangan }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div style="display: flex; gap: 5px;">
                        <a href="{{ route('admin.gaji.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('admin.gaji.cetak', $item->id) }}" class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-print"></i>
                        </a>
                        <form action="{{ route('admin.gaji.destroy', $item->id) }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus data gaji ini?')" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="fas fa-money-bill-wave" style="font-size: 48px; margin-bottom: 10px; opacity: 0.5;"></i><br>
                    Tidak ada data gaji
                    @if(request('bulan'))
                        untuk bulan {{ collect($bulanTersedia)->firstWhere('value', request('bulan'))['label'] ?? request('bulan') }}
                    @endif
                    <br>
                    <a href="{{ route('admin.gaji.create') }}" class="btn btn-primary" style="margin-top: 15px;">
                        <i class="fas fa-plus"></i> Tambah Gaji Sekarang
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div style="margin-top: 20px;">
    {{ $gaji->links('custom-pagination') }}
</div>

@endsection
