<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji - {{ $pegawai->nama }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1976d2;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            color: #1976d2;
            font-size: 18px;
            font-weight: bold;
        }

        .header h2 {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 14px;
            font-weight: normal;
        }

        .header p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 11px;
        }

        .slip-info {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .slip-info h3 {
            margin: 0 0 10px 0;
            color: #1976d2;
            font-size: 14px;
        }

        .info-grid {
            display: table;
            width: 100%;
        }

        .info-row {
            display: table-row;
        }

        .info-label, .info-value {
            display: table-cell;
            padding: 3px 0;
            vertical-align: top;
        }

        .info-label {
            width: 30%;
            font-weight: bold;
            color: #333;
        }

        .info-value {
            color: #666;
        }

        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .salary-table th,
        .salary-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .salary-table th {
            background-color: #1976d2;
            color: white;
            font-weight: bold;
        }

        .salary-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .total-row {
            background-color: #e3f2fd !important;
            font-weight: bold;
        }

        .total-row td {
            border-top: 2px solid #1976d2;
        }

        .amount {
            text-align: right;
            font-family: 'Courier New', monospace;
        }

        .footer {
            margin-top: 40px;
            display: table;
            width: 100%;
        }

        .signature-section {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-box {
            border: 1px solid #ddd;
            height: 80px;
            margin: 10px 20px;
            position: relative;
        }

        .signature-label {
            position: absolute;
            bottom: 5px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .notes {
            margin-top: 20px;
            padding: 15px;
            background: #fff3cd;
            border-left: 4px solid #ffc107;
        }

        .notes h4 {
            margin: 0 0 10px 0;
            color: #856404;
            font-size: 12px;
        }

        .notes p {
            margin: 0;
            color: #856404;
            font-size: 10px;
        }

        .print-info {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }

        @media print {
            body {
                margin: 0;
                padding: 15px;
            }

            .print-info {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>SMP NEGERI 3 WONOSOBO</h1>
        <h2>SLIP GAJI PEGAWAI</h2>
        <p>Jl.  Lingkar Utara Bomerto Wonosobo, Jawa Tengah</p>
        <p>Telp: (0286) 580337 | Email:smpnegeri3wonosobo@gmail.com</p>
    </div>

    <!-- Slip Info -->
    <div class="slip-info">
        <h3>INFORMASI SLIP GAJI</h3>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nama Pegawai:</div>
                <div class="info-value">{{ $pegawai->nama }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Jabatan:</div>
                <div class="info-value">{{ $pegawai->jabatan }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">NUPTK:</div>
                <div class="info-value">{{ $pegawai->nuptk ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Periode Gaji:</div>
                <div class="info-value">{{ $bulan_format }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Cetak:</div>
                <div class="info-value">{{ date('d F Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Salary Table -->
    <table class="salary-table">
        <thead>
            <tr>
                <th>KETERANGAN</th>
                <th style="width: 150px;">JUMLAH (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="amount">{{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td class="amount">{{ number_format($gaji->tunjangan, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td><strong>TOTAL GAJI</strong></td>
                <td class="amount"><strong>{{ number_format($gaji->total_gaji, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    @if($gaji->keterangan)
    <!-- Notes -->
    <div class="notes">
        <h4>KETERANGAN:</h4>
        <p>{{ $gaji->keterangan }}</p>
    </div>
    @endif

    <!-- Footer with Signatures -->
    <div class="footer">
        <div class="signature-section">
            <p><strong>Mengetahui,</strong></p>
            <p>Kepala Sekolah</p>
            <p>Siti Fatimah S.Pd.MM.Pd</p>
            <div class="signature-box">
                <div class="signature-label">Tanda Tangan & Stempel</div>
            </div>
            <p><strong>_________________</strong></p>
            <p>NIP 197003121995031041001</p>
        </div>

        <div class="signature-section">
            <p><strong>Penerima,</strong></p>
            <p>{{ $pegawai->nama }}</p>
            <div class="signature-box">
                <div class="signature-label">Tanda Tangan</div>
            </div>
            <p><strong>_________________</strong></p>
            <p>{{ $pegawai->nuptk ? 'NUPTK. ' . $pegawai->nuptk : '' }}</p>
        </div>
    </div>

    <!-- Print Info -->
    <div class="print-info">
        <p>Dokumen ini dicetak secara otomatis pada {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
