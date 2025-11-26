<div style="display: grid; gap: 20px;">
    <div>
        <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Detail Cuti</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; width: 30%; font-weight: 500;">Jenis Cuti:</td>
                <td style="padding: 8px 0;">{{ $cuti->jenis_cuti }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Tanggal Mulai:</td>
                <td style="padding: 8px 0;">{{ $cuti->tanggal_mulai->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Tanggal Selesai:</td>
                <td style="padding: 8px 0;">{{ $cuti->tanggal_selesai->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Jumlah Hari:</td>
                <td style="padding: 8px 0;">{{ $cuti->jumlah_hari }} hari</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Status:</td>
                <td style="padding: 8px 0;">{!! $cuti->status_badge !!}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500; vertical-align: top;">Alasan:</td>
                <td style="padding: 8px 0;">{{ $cuti->alasan }}</td>
            </tr>
        </table>
    </div>

    @if($cuti->status != 'pending')
    <div>
        <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Status Persetujuan</h4>
        <div style="background: {{ $cuti->status == 'disetujui' ? 'var(--light-blue)' : '#f8d7da' }}; padding: 15px; border-radius: var(--border-radius); border-left: 4px solid {{ $cuti->status == 'disetujui' ? 'var(--success-color)' : 'var(--danger-color)' }};">
            <div style="display: flex; align-items: center; margin-bottom: 10px;">
                <i class="fas {{ $cuti->status == 'disetujui' ? 'fa-check-circle' : 'fa-times-circle' }}"
                   style="color: {{ $cuti->status == 'disetujui' ? 'var(--success-color)' : 'var(--danger-color)' }}; margin-right: 10px; font-size: 18px;"></i>
                <strong>Pengajuan cuti Anda {{ $cuti->status == 'disetujui' ? 'DISETUJUI' : 'DITOLAK' }}</strong>
            </div>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 4px 0; width: 30%; font-weight: 500;">Diproses Oleh:</td>
                    <td style="padding: 4px 0;">{{ $cuti->admin ? $cuti->admin->name : 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; font-weight: 500;">Tanggal Diproses:</td>
                    <td style="padding: 4px 0;">{{ $cuti->tanggal_disetujui ? $cuti->tanggal_disetujui->format('d F Y H:i') : 'N/A' }}</td>
                </tr>
                @if($cuti->catatan_admin)
                <tr>
                    <td style="padding: 4px 0; font-weight: 500; vertical-align: top;">Catatan Admin:</td>
                    <td style="padding: 4px 0;">{{ $cuti->catatan_admin }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
    @else
    <div>
        <div style="background: #fff3cd; padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--warning-color);">
            <div style="display: flex; align-items: center;">
                <i class="fas fa-clock" style="color: var(--warning-color); margin-right: 10px; font-size: 18px;"></i>
                <strong>Pengajuan cuti Anda sedang menunggu persetujuan admin</strong>
            </div>
            <p style="margin: 10px 0 0 0; color: var(--text-secondary);">
                Pengajuan akan diproses dalam 1-2 hari kerja. Anda akan mendapat notifikasi setelah diproses.
            </p>
        </div>
    </div>
    @endif

    <div>
        <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Informasi Pengajuan</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; width: 30%; font-weight: 500;">Tanggal Pengajuan:</td>
                <td style="padding: 8px 0;">{{ $cuti->created_at->format('d F Y H:i') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Terakhir Diupdate:</td>
                <td style="padding: 8px 0;">{{ $cuti->updated_at->format('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>

    @if($cuti->status == 'disetujui')
    @endif
</div>
