<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pegawai SMP Negeri 3 Wonosobo</title>
    <style>

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 8px;
            color: #2c3e50;
            background-color: #fff;
            margin: 0;
            padding: 10px;
            line-height: 1.3;
        }

        .container {
            width: 100%;
        }


        .kop-surat {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 3px solid #2c3e50;
        }

        .kop-surat h1 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kop-surat h2 {
            margin: 2px 0 0 0;
            font-size: 10px;
            font-weight: normal;
            color: #555;
        }

        .kop-surat .alamat {
            margin: 4px 0 0 0;
            font-size: 7px;
            color: #666;
        }


        .judul-laporan {
            text-align: center;
            margin: 10px 0;
            padding: 6px;
            background-color: #e9ecef;
            border-left: 4px solid #2c3e50;
            border-right: 4px solid #2c3e50;
        }

        .judul-laporan h3 {
            margin: 0;
            font-size: 11px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* ====== Tabel ====== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        thead {
            background-color: #34495e;
            color: white;
        }

        thead th {
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 8px;
            border: 1px solid #2c3e50;
            vertical-align: middle;
        }

        tbody td {
            padding: 5px 4px;
            border: 1px solid #dee2e6;
            font-size: 7.5px;
            vertical-align: middle;
        }

        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        /* ====== Alignment ====== */
        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        th:nth-child(1), td:nth-child(1) { width: 3%; text-align: center; font-weight: 600; }
        th:nth-child(2), td:nth-child(2) { width: 10%; font-weight: 600; }
        th:nth-child(3), td:nth-child(3) { width: 12%; }
        th:nth-child(4), td:nth-child(4) { width: 12%; }
        th:nth-child(5), td:nth-child(5) { width: 3%; text-align: center; }
        th:nth-child(6), td:nth-child(6) { width: 9%; }
        th:nth-child(7), td:nth-child(7) { width: 10%; }
        th:nth-child(8), td:nth-child(8) { width: 8%; }
        th:nth-child(9), td:nth-child(9) { width: 7%; text-align: center; }
        th:nth-child(10), td:nth-child(10) { width: 11%; font-family: "Courier New", monospace; font-size: 7px; }
        th:nth-child(11), td:nth-child(11) { width: 7%; text-align: center; }
        th:nth-child(12), td:nth-child(12) { width: 4%; text-align: center; }

        /* ====== Badge Status ====== */
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            color: white;
        }

        .badge-aktif {
            background-color: #27ae60;
        }

        .badge-honorer {
            background-color: #f39c12;
        }

        .badge-kontrak {
            background-color: #3498db;
        }


        .footer-container {
            margin-top: 15px;
            width: 100%;
            overflow: hidden;
        }

        .footer-info {
            float: left;
            font-size: 7px;
            color: #7f8c8d;
            width: 55%;
        }

        .ttd-section {
            float: right;
            text-align: center;
            width: 40%;
        }

        .ttd-section .lokasi-tanggal {
            font-size: 8px;
            margin-bottom: 35px;
            font-weight: 600;
        }

        .ttd-section .nama-ttd {
            font-size: 8px;
            font-weight: bold;
            border-bottom: 1px solid #000;
            display: inline-block;
            padding-bottom: 2px;
            margin-top: 5px;
        }

        .ttd-section .nip {
            font-size: 7px;
            margin-top: 3px;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="kop-surat">
            <h1>SMP NEGERI 3 WONOSOBO</h1>
            <h2>Laporan Data Pegawai</h2>
            <div class="alamat">
                Jalan Lingkar Utara Bomerto, Wonosobo | Telp: (0286) 580337| Email: smpn3wonosobo@gmail.com
            </div>
        </div>


        <div class="judul-laporan">
            <h3>DAFTAR PEGAWAI </h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>TTL</th>
                    <th>JK</th>
                    <th>No. HP</th>
                    <th>Jabatan</th>
                    <th>Tgl Kerja</th>
                    <th>NUPTK</th>
                    <th>Status</th>
                    <th>Pend.</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pegawais as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->tempat_lahir }}, {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}</td>
                    <td>{{ $p->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_mulai_kerja)->format('d/m/Y') }}</td>
                    <td>{{ $p->nuptk }}</td>
                    <td>
          <span class="badge badge-aktif">
        AKTIF
    </span>
     </td>
                    <td>{{ $p->pendidikan_terakhir }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer-container">
            <div class="footer-info">
                Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB<br>
                Total Pegawai: {{ count($pegawais) }} orang
            </div>

            <div class="ttd-section">
                <div class="lokasi-tanggal">
                    Wonosobo, {{ now()->format('d F Y') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
