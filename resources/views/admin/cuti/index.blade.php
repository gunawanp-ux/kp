@extends('layouts.app')

@section('title', 'Manajemen Cuti - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-calendar-alt"></i> Manajemen Cuti</h1>
</div>
<!-- Statistik -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div class="card">
        <div class="card-body" style="text-align: center;">
            <h3 style="color: var(--warning-color); margin: 0;">{{ $cuti->where('status', 'pending')->count() }}</h3>
            <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Pending</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
            <h3 style="color: var(--success-color); margin: 0;">{{ $cuti->where('status', 'disetujui')->count() }}</h3>
            <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Disetujui</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
            <h3 style="color: var(--danger-color); margin: 0;">{{ $cuti->where('status', 'ditolak')->count() }}</h3>
            <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Ditolak</p>
        </div>
    </div>
</div>
<h2>Daftar Ajuan</h2>
<!-- Tabel Cuti -->
<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Pegawai</th>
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
                <td>
                    <strong>{{ $item->pegawai->nama }}</strong><br>
                    <small style="color: var(--text-secondary);">{{ $item->pegawai->jabatan }}</small>
                </td>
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
                            <button onclick="showApprovalModal({{ $item->id }}, 'disetujui')" class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i>
                            </button>
                            <button onclick="showApprovalModal({{ $item->id }}, 'ditolak')" class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                        <form action="{{ route('admin.cuti.destroy', $item->id) }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus data cuti ini?')" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="fas fa-calendar-times" style="font-size: 48px; margin-bottom: 10px; opacity: 0.5;"></i><br>
                    Tidak ada data cuti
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

<!-- Modal Approval -->
<div id="approvalModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: var(--border-radius); width: 90%; max-width: 500px;">
        <form id="approvalForm" method="POST">
            @csrf @method('PATCH')
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;" id="approvalTitle">Konfirmasi Persetujuan</h3>
                <button type="button" onclick="closeModal('approvalModal')" style="background: none; border: none; font-size: 20px; cursor: pointer;">&times;</button>
            </div>
            <div class="card-body">
                <input type="hidden" name="status" id="approvalStatus">
                <div class="form-group">
                    <label for="catatan_admin">Catatan Admin:</label>
                    <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="3" placeholder="Tambahkan catatan (opsional)"></textarea>
                </div>
                <div style="display: flex; gap: 10px; justify-content: end;">
                    <button type="button" onclick="closeModal('approvalModal')" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn" id="approvalSubmitBtn">Konfirmasi</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showDetail(cutiId) {
    // In a real application, you would fetch this data via AJAX
    // For now, we'll show a placeholder
    document.getElementById('detailContent').innerHTML = '<p>Loading...</p>';
    document.getElementById('detailModal').style.display = 'block';

    // Simulate loading detail data
    setTimeout(() => {
        fetch(`/admin/cuti/${cutiId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('detailContent').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('detailContent').innerHTML = '<p>Error loading data</p>';
            });
    }, 100);
}

function showApprovalModal(cutiId, status) {
    const modal = document.getElementById('approvalModal');
    const form = document.getElementById('approvalForm');
    const title = document.getElementById('approvalTitle');
    const statusInput = document.getElementById('approvalStatus');
    const submitBtn = document.getElementById('approvalSubmitBtn');

    form.action = `/admin/cuti/${cutiId}/status`;
    statusInput.value = status;

    if (status === 'disetujui') {
        title.textContent = 'Setujui Pengajuan Cuti';
        submitBtn.textContent = 'Setujui';
        submitBtn.className = 'btn btn-success';
    } else {
        title.textContent = 'Tolak Pengajuan Cuti';
        submitBtn.textContent = 'Tolak';
        submitBtn.className = 'btn btn-danger';
    }

    modal.style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const detailModal = document.getElementById('detailModal');
    const approvalModal = document.getElementById('approvalModal');

    if (event.target === detailModal) {
        detailModal.style.display = 'none';
    }
    if (event.target === approvalModal) {
        approvalModal.style.display = 'none';
    }
}
</script>
@endpush
