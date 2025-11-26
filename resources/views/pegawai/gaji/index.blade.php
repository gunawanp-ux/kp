@extends('layouts.app')

@section('title', 'Gaji Saya - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-money-bill-wave"></i> Gaji Saya</h1>
</div>

<!-- Statistik -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div class="card">
        <div class="card-body" style="text-align: center;">
              <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Total Riwayat Gaji</p>
            <h3 style="color: var(--primary-blue); margin: 0;">{{ $gaji->count() }}</h3>
        </div>
    </div>
    <div class="card">
     <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Gaji Terakhir</p>
        <div class="card-body" style="text-align: center;">
            <h3 style="color: var(--success-color); margin: 0;">
                @if($gaji->count() > 0)
                    {{ $gaji->first()->bulan_format }}
                @else
                    -
                @endif
            </h3>

        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
        <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Nominal Terakhir</p>
            <h3 style="color: var(--warning-color); margin: 0;">
                @if($gaji->count() > 0)
                    {{ $gaji->first()->total_gaji_format }}
                @else
                    Rp 0
                @endif
            </h3>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align: center;">
          <p style="margin: 5px 0 0 0; color: var(--text-secondary);">Total Keseluruhan</p>
            <h3 style="color: var(--danger-color); margin: 0;">
                {{ $gaji->sum('total_gaji') > 0 ? 'Rp ' . number_format($gaji->sum('total_gaji'), 0, ',', '.') : 'Rp 0' }}
            </h3>
        </div>
    </div>
</div>

<!-- Tabel Gaji -->
<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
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
                    <strong>{{ $item->bulan_format }}</strong>
                </td>
                <td>{{ $item->gaji_pokok_format }}</td>
                <td>{{ $item->tunjangan_format }}</td>
                <td><strong style="color: var(--success-color);">{{ $item->total_gaji_format }}</strong></td>
                <td>
                    @if($item->keterangan)
                        <span title="{{ $item->keterangan }}">
                            {{ Str::limit($item->keterangan, 30) }}
                        </span>
                    @else
                        <span style="color: var(--text-secondary); font-style: italic;">-</span>
                    @endif
                </td>
                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                <td>
                    <div style="display: flex; gap: 5px;">
                        <button onclick="showDetail({{ $item->id }})" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i>
                        </button>
                        <a href="{{ route('pegawai.gaji.cetak', $item->id) }}" class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-print"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="fas fa-money-bill-wave" style="font-size: 48px; margin-bottom: 10px; opacity: 0.5;"></i><br>
                    Anda belum memiliki riwayat gaji<br>
                    <small>Silakan hubungi admin untuk informasi lebih lanjut</small>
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

<!-- Modal Detail -->
<div id="detailModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: var(--border-radius); width: 90%; max-width: 600px; max-height: 90%; overflow-y: auto;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Detail Gaji</h3>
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
function showDetail(gajiId) {
    const gaji = @json($gaji->items());
    const item = gaji.find(g => g.id === gajiId);
    console.log(item);;
    if (item) {
        const content = `
            <div style="display: grid; gap: 20px;">
                <div>
                    <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Detail Gaji</h4>
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 8px 0; width: 30%; font-weight: 500;">Bulan:</td>
                            <td style="padding: 8px 0;">${item.bulan_format}</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; font-weight: 500;">Gaji Pokok:</td>
                            <td style="padding: 8px 0;">${item.gaji_pokok_format}</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; font-weight: 500;">Tunjangan:</td>
                            <td style="padding: 8px 0;">${item.tunjangan_format}</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; font-weight: 500;">Total Gaji:</td>
                            <td style="padding: 8px 0;"><strong style="color: var(--success-color);">${item.total_gaji_format}</strong></td>
                        </tr>
                        ${item.keterangan ? `
                        <tr>
                            <td style="padding: 8px 0; font-weight: 500; vertical-align: top;">Keterangan:</td>
                            <td style="padding: 8px 0;">${item.keterangan}</td>
                        </tr>
                        ` : ''}
                    </table>
                </div>

                <div>
                    <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Informasi Tambahan</h4>
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 8px 0; width: 30%; font-weight: 500;">Tanggal Dibuat:</td>
                            <td style="padding: 8px 0;">${new Date(item.created_at).toLocaleDateString('id-ID', {
                                day: '2-digit',
                                month: 'long',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; font-weight: 500;">Dibuat Oleh:</td>
                            <td style="padding: 8px 0;">${item.admin ? item.admin.nama : 'N/A'}</td>
                        </tr>
                    </table>
                </div>

                <div style="text-align: center; padding-top: 15px; border-top: 1px solid var(--border-light);">
                    <a href="/pegawai/gaji/${gajiId}/cetak" class="btn btn-success" target="_blank">
                        <i class="fas fa-print"></i> Cetak Slip Gaji
                    </a>
                </div>
            </div>
        `;

        document.getElementById('detailContent').innerHTML = content;
        document.getElementById('detailModal').style.display = 'block';
    }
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
