@extends('layouts.app')

@section('title', 'Cuti Saya - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-calendar-alt"></i> Cuti Saya</h1>
</div>

<!-- Action Buttons -->
<div class="action-buttons">
    <a href="{{ route('pegawai.cuti.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajukan Cuti Baru
    </a>
</div>

<!-- Statistik -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div class="card">
        <div class="card-body" style="text-align: center;">
         <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Menunggu Persetujuan</p>
            <h3 style="color: var(--warning-color); margin: 0;">{{ $cuti->where('status', 'pending')->count() }}</h3>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
            <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Disetujui</p>
            <h3 style="color: var(--success-color); margin: 0;">{{ $cuti->where('status', 'disetujui')->count() }}</h3>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
          <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Ditolak</p>
            <h3 style="color: var(--danger-color); margin: 0;">{{ $cuti->where('status', 'ditolak')->count() }}</h3>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
          <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Total Hari Cuti</p>
            <h3 style="color: var(--primary-blue); margin: 0;">{{ $cuti->where('status', 'disetujui')->sum('jumlah_hari') }}</h3>
        </div>
    </div>
</div>

<!-- Tabel Cuti -->
<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Jenis Cuti</th>
                <th>Tanggal</th>
                <th>Jumlah Hari</th>
                <th>Status</th>
                <th>Tanggal Pengajuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cuti as $item)
            <tr>
                <td>{{ $item->jenis_cuti }}</td>
                <td>
                    {{ $item->tanggal_mulai->format('d/m/Y') }} -
                    {{ $item->tanggal_selesai->format('d/m/Y') }}
                </td>
                <td>{{ $item->jumlah_hari }} hari</td>
                <td>{!! $item->status_badge !!}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div style="display: flex; gap: 5px;">
                        <button onclick="showDetail({{ $item->id }})" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i>
                        </button>
                        @if($item->status == 'pending')
                            <form action="{{ route('pegawai.cuti.destroy', $item->id) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus pengajuan cuti ini?')" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="fas fa-calendar-times" style="font-size: 48px; margin-bottom: 10px; opacity: 0.5;"></i><br>
                    Anda belum memiliki pengajuan cuti<br>
                    <a href="{{ route('pegawai.cuti.create') }}" class="btn btn-primary" style="margin-top: 15px;">
                        <i class="fas fa-plus"></i> Ajukan Cuti Sekarang
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div style="margin-top: 20px;">
    {{ $cuti->links('custom-pagination') }}
</div>

<!-- Modal Detail -->
<div id="detailModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: var(--border-radius); width: 90%; max-width: 600px; max-height: 90%; overflow-y: auto;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Detail Pengajuan Cuti</h3>
            <button onclick="closeModal('detailModal')" style="background: none; border: none; font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" id="detailContent">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showDetail(cutiId) {
    document.getElementById('detailContent').innerHTML = '<p>Loading...</p>';
    document.getElementById('detailModal').style.display = 'block';

    // Simulate loading detail data
    setTimeout(() => {
        fetch(`/pegawai/cuti/${cutiId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('detailContent').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('detailContent').innerHTML = '<p>Error loading data</p>';
            });
    }, 100);
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const detailModal = document.getElementById('detailModal');

    if (event.target === detailModal) {
        detailModal.style.display = 'none';
    }
}
</script>
@endpush
