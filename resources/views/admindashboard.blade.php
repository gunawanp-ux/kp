<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | SMP Negeri 3 Wonosobo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f8f9fa;
            transition: background-color 0.3s, color 0.3s;
        }
        .dark-mode {
            background-color: #1a1a1a;
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 240px;
            height: 100vh;
            background-color: #ffffff;
            color: #333;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
              overflow-y: auto;
        }
        .sidebar-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar-header img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }
        .sidebar-header h2 {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.3;
            color: #007bff;
        }
        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 0;
        }
        .nav-menu li {
            margin-bottom: 15px;
        }
        .nav-menu a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
            display: block;
            padding: 10px;
            background-color: #e9f0ff;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .nav-menu a:hover
       {
            background-color: #007bff;
            color: #fff;
        }

        /* Tombol Logout */
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            width: 100%;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .logout-btn i {
            margin-right: 10px;
        }
        .logout-btn:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        /* Card Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #16a34a);
        }
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-title {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }
        .stat-icon.blue { background: linear-gradient(135deg, #2563eb, #3b82f6); }
        .stat-icon.green { background: linear-gradient(135deg, #16a34a, #10b981); }
        .stat-icon.orange { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .stat-icon.red { background: linear-gradient(135deg, #dc2626, #ef4444); }

        /* Table */
        .pegawai-table-section {
            margin-top: 40px;
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
        }
        .history-table th,
        .history-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .history-table th {
            background-color: #007bff;
            color: white;
        }
        .history-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Dark mode adjustment */
        .dark-mode .stat-card { background: #2b2b2b; border-color: #444; }
        .dark-mode .stat-value { color: #fff; }
        .dark-mode .history-table th { background-color: #0056b3; }
        .dark-mode .history-table tr:nth-child(even) { background-color: #3a3a3a; }

        /* Theme Toggle */
        .theme-toggle-container {
            position: fixed;
            top: 15px;
            right: 15px;
            z-index: 9999;
        }
        #themeToggle {
            padding: 6px 12px;
            font-size: 14px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body id="body">

    <!-- Tombol Dark Mode -->
    <div class="theme-toggle-container">
        <button id="themeToggle">🌙 Ganti ke Dark Mode</button>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="sidebar-header">
                <img src="{{ asset('images/smpn3wsb.png') }}" alt="Logo SMP 3">
                <h2>SMP NEGERI 3<br>WONOSOBO</h2>
            </div>
             <ul class="nav-menu">
                <li><a href="{{ url('/') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="{{ url('/pegawai') }}"><i class="fas fa-users"></i> Pegawai</a></li>
                <li><a href="{{ url('/admin/gaji') }}"><i class="fas fa-money-bill-wave"></i> Manajemen Gaji</a></li>
                <li><a href="{{ url('/admin/cuti') }}"><i class="fas fa-file-alt"></i> Manajemen Cuti</a></li>
                <li><a href="{{ url('/admin') }}" class="active"><i class="fas fa-user-shield"></i> Admin</a></li>
            </ul>
        </div>

        <!-- Tombol Logout -->
        <form action="{{ route('logout') }}" method="POST" style="margin-top:auto;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Dashboard</h2>

        <!-- Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Pegawai</div>
                        <div class="stat-value">{{ $totalPegawai }}</div>
                    </div>
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title"> Admin</div>
                        <div class="stat-value">{{ $totalAdmin }}</div>
                    </div>
                    <div class="stat-icon green">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Guru</div>
                        <div class="stat-value">2</div>
                    </div>
                    <div class="stat-icon orange">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Staff</div>
                        <div class="stat-value">0</div>
                    </div>
                    <div class="stat-icon red">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Pegawai -->
        <div class="pegawai-table-section">
            <h3>Daftar Pegawai</h3>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>NUPTK</th>
                        <th>Alamat</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Nomor HP</th>
                        <th>Status</th>
                        <th>Tanggal Pertama Kali Kerja</th>
                        <th>Pendidikan Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pegawais as $pegawai)
                        <tr>
                            <td>{{ $pegawai->nama }}</td>
                            <td>{{ $pegawai->jabatan }}</td>
                            <td>{{ $pegawai->nuptk }}</td>
                            <td>{{ $pegawai->alamat }}</td>
                            <td>{{ $pegawai->tempat_lahir }}</td>
                            <td>{{ $pegawai->tanggal_lahir }}</td>
                            <td>{{ $pegawai->jenis_kelamin }}</td>
                            <td>{{ $pegawai->no_hp }}</td>
                            <td>{{ $pegawai->status_pegawai }}</td>
                            <td>{{ $pegawai->tanggal_mulai_kerja}}</td>
                            <td>{{ $pegawai->pendidikan_terakhir }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">Belum ada data pegawai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Toggle Tema Script -->
    <script>
        const body = document.getElementById('body');
        const toggleBtn = document.getElementById('themeToggle');

        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            toggleBtn.textContent = '☀️ Ganti ke Light Mode';
        }

        toggleBtn.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            toggleBtn.textContent = isDark ? '☀️ Ganti ke Light Mode' : '🌙 Ganti ke Dark Mode';
        });
    </script>
</body>
</html>
