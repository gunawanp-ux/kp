<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMP Negeri 3 Wonosobo')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



    <style>
        :root {
            --primary-blue: #1976d2;
            --light-blue: #f0f7ff;
            --hover-blue: #d9e9ff;
            --text-dark: #2c3e50;
            --text-secondary: #6c757d;
            --border-light: #dee2e6;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --shadow-light: 0 2px 4px rgba(0,0,0,0.1);
            --border-radius: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            margin: 0;
            color: var(--text-dark);
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border-light);
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar-header img {
            width: 60px;
            height: 60px;
            margin-bottom: 10px;
        }

        .sidebar-header h2 {
            color: var(--primary-blue);
            font-size: 14px;
            font-weight: bold;
            line-height: 1.2;
            margin: 0;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }

        .nav-menu li {
            margin-bottom: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
        }

        .nav-menu a:hover {
            background: var(--hover-blue);
            color: var(--primary-blue);
        }

        .nav-menu a.active {
            background: var(--primary-blue);
            color: white;
        }

        .nav-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .logout-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: var(--border-radius);
            cursor: pointer;
            display: flex;
            align-items: center;
            width: 100%;
            margin-top: auto;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .logout-btn i {
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-header {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            margin-bottom: 20px;
        }

        .page-header h1 {
            margin: 0;
            color: var(--primary-blue);
            font-size: 24px;
            display: flex;
            align-items: center;
        }

        .page-header h1 i {
            margin-right: 10px;
        }

        /* Action Buttons */
        .action-buttons {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary { background: var(--primary-blue); color: white; }
        .btn-danger { background: var(--danger-color); color: white; }
        .btn-success { background: var(--success-color); color: white; }
        .btn-warning { background: var(--warning-color); color: white; }
        .btn-secondary { background: #6c757d; color: white; }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        /* Table */
        .table-wrapper {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: var(--primary-blue);
            color: white;
            padding: 12px;
            text-align: left;
            position: sticky;
            top: 0;
        }

        .table td {
            padding: 10px;
            border-bottom: 1px solid var(--border-light);
        }

        .table tr:hover {
            background: rgba(25, 118, 210, 0.05);
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-light);
            border-radius: var(--border-radius);
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 2px rgba(25, 118, 210, 0.2);
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
        }

        .invalid-feedback {
            color: var(--danger-color);
            font-size: 12px;
            margin-top: 5px;
        }

        /* Card */
        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
        }

        .card-header {
            background: var(--light-blue);
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-light);
        }

        .card-body {
            padding: 20px;
        }

        /* Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .badge-success { background: var(--success-color); color: white; }
        .badge-warning { background: var(--warning-color); color: white; }
        .badge-danger { background: var(--danger-color); color: white; }
        .badge-secondary { background: #6c757d; color: white; }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-warning {
            background: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination .page-link {
            padding: 8px 12px;
            margin: 0 2px;
            border: 1px solid var(--border-light);
            color: var(--primary-blue);
            text-decoration: none;
            border-radius: var(--border-radius);
        }

        .pagination .page-link:hover {
            background: var(--hover-blue);
        }

        .pagination .page-link.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .main-content {
                margin-left: 0;
            }

            .action-buttons {
                flex-direction: column;
            }

            .table-wrapper {
                overflow-x: auto;
            }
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

    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/smpn3wsb.png') }}" alt="Logo SMP 3">
            <h2>SMP NEGERI 3<br>WONOSOBO</h2>
        </div>

        <ul class="nav-menu">
            @if(Auth::guard('web')->check())
                <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="{{ url('/pegawai') }}" class="{{ request()->is('pegawai*') && !request()->is('pegawai/cuti*') && !request()->is('pegawai/gaji*') ? 'active' : '' }}"><i class="fas fa-users"></i> Pegawai</a></li>
                <li><a href="{{ route('admin.cuti.index') }}" class="{{ request()->is('admin/cuti*') ? 'active' : '' }}"><i class="fas fa-calendar-alt"></i> Manajemen Cuti</a></li>
                <li><a href="{{ route('admin.gaji.index') }}" class="{{ request()->is('admin/gaji*') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> Manajemen Gaji</a></li>
                <li><a href="{{ url('/admin') }}" class="{{ request()->is('admin') ? 'active' : '' }}"><i class="fas fa-user-shield"></i> Admin</a></li>
            @elseif(Auth::guard('pegawai')->check())
                <li><a href="{{ route('pegawai.dashboard') }}" class="{{ request()->is('pegawai/dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="{{ route('pegawai.cuti.index') }}" class="{{ request()->is('pegawai/cuti*') ? 'active' : '' }}"><i class="fas fa-calendar-alt"></i> Cuti Saya</a></li>
                <li><a href="{{ route('pegawai.gaji.index') }}" class="{{ request()->is('pegawai/gaji*') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> Gaji Saya</a></li>
            @endif
        </ul>

        @if(Auth::guard('web')->check())
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        @elseif(Auth::guard('pegawai')->check())
            <form method="POST" action="{{ route('pegawai.logout') }}">
                @csrf
                <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        @endif
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
            </div>
        @endif

        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
