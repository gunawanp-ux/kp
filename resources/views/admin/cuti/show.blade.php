<div style="display: grid; gap: 20px;">
    <div>
        <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Informasi Pegawai</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; width: 30%; font-weight: 500;">Nama:</td>
                <td style="padding: 8px 0;">{{ $cuti->pegawai->nama }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Jabatan:</td>
                <td style="padding: 8px 0;">{{ $cuti->pegawai->jabatan }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">No. HP:</td>
                <td style="padding: 8px 0;">{{ $cuti->pegawai->no_hp }}</td>
            </tr>
        </table>
    </div>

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
        <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">Informasi Persetujuan</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; width: 30%; font-weight: 500;">Disetujui Oleh:</td>
                <td style="padding: 8px 0;">{{ $cuti->admin ? $cuti->admin->name : 'N/A' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 500;">Tanggal Disetujui:</td>
                <td style="padding: 8px 0;">{{ $cuti->tanggal_disetujui ? $cuti->tanggal_disetujui->format('d F Y H:i') : 'N/A' }}</td>
            </tr>
            @if($cuti->catatan_admin)
            <tr>
                <td style="padding: 8px 0; font-weight: 500; vertical-align: top;">Catatan Admin:</td>
                <td style="padding: 8px 0;">{{ $cuti->catatan_admin }}</td>
            </tr>
            @endif
        </table>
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
</div>
