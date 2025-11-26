<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>SMP Negeri 3 Wonosobo | Profil Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Dark Mode */
        body.dark-mode {
            background: linear-gradient(135deg, #2c3e50 0%, #1a1a1a 100%);
        }

        body.dark-mode .sidebar {
            background: rgba(20, 20, 20, 0.95);
            border-right: 1px solid #444;
        }

        body.dark-mode .main-content {
            background: rgba(30, 30, 30, 0.9);
            color: #e0e0e0;
        }

        body.dark-mode .profile-card {
            background: rgba(40, 40, 40, 0.95);
            border: 1px solid #555;
        }

        body.dark-mode .info-item {
            background: rgba(50, 50, 50, 0.8);
        }

        body.dark-mode .action-buttons .btn {
            background: rgba(60, 60, 60, 0.8);
            color: #e0e0e0;
        }

        /* Toggle Button */
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 50px;
            padding: 12px 20px;
            color: white;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(103, 126, 234, 0.2);
        }

        .sidebar-header img {
            width: 80px;
            height: 80px;
            border-radius: 0;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header h2 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            line-height: 1.4;
        }

        .nav-menu {
            list-style: none;
            flex-grow: 1;
        }

        .nav-menu li {
            margin-bottom: 10px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            text-decoration: none;
            color: #1b3ba4;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-menu a i {
            margin-right: 12px;
            width: 20px;
            font-size: 16px;
        }

        .nav-menu a:hover {
            background-color: #007bff

        }

        .nav-menu a {
            color:black;
            box-shadow: 0 4px 15px rgba(103, 126, 234, 0.3);
        }

        .logout-section {
            margin-top: auto;
            padding-top: 20px;
            border-top: 2px solid rgba(103, 126, 234, 0.2);
        }

        .logout-btn {
            width: 100%;
            padding: 15px;
            background-color: red;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-btn i {
            margin-right: 8px;
        }
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        .content-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .content-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .content-header h1 i {
            margin-right: 15px;
            color: #667eea;
        }

        .content-header p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
        }

        /* Profile Card */
        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid rgba(103, 126, 234, 0.1);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 30px;
            box-shadow: 0 8px 25px rgba(103, 126, 234, 0.3);
        }

        .profile-avatar i {
            font-size: 48px;
            color: white;
        }

        .profile-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .profile-info .role {
            color: #667eea;
            font-size: 16px;
            font-weight: 600;
            padding: 6px 15px;
            background: rgba(103, 126, 234, 0.1);
            border-radius: 25px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .profile-info .status {
            display: flex;
            align-items: center;
            color: #28a745;
            font-weight: 500;
        }

        .profile-info .status i {
            margin-right: 8px;
            font-size: 12px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            background: rgba(248, 249, 250, 0.8);
            border-radius: 15px;
            padding: 25px;
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
        }

        .info-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .info-item label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-item .value {
            font-size: 18px;
            font-weight: 500;
            color: #333;
            display: flex;
            align-items: center;
        }

        .info-item .value i {
            margin-right: 10px;
            color: #667eea;
        }


        .password-field {
            position: relative;
        }

        .password-input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 2px solid rgba(103, 126, 234, 0.2);
            border-radius: 10px;
            font-size: 16px;
            font-family: monospace;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }

        .password-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(103, 126, 234, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #667eea;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #764ba2;
            transform: translateY(-50%) scale(1.1);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
            font-size: 14px;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background: #147dc7ba
            color: white;
            box-shadow: 0 4px 15px rgba(103, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(103, 126, 234, 0.4);
        }

        .btn-secondary {
            background: rgba(108, 117, 125, 0.1);
            color: #0b72ccb5;
            border: 2px solid rgba(108, 117, 125, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(108, 117, 125, 0.2);
            transform: translateY(-1px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-avatar {
                margin-right: 0;
                margin-bottom: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .content-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body id="body">


    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/smpn3wsb.png') }}" alt="Logo SMP 3">
            <h2>SMP NEGERI 3<br>WONOSOBO</h2>
        </div>

        <ul class="nav-menu">
            <li><a href="{{ url('/') }}">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a></li>
            <li><a href="{{ url('/pegawai') }}">
                <i class="fas fa-users"></i>
                 Pegawai
            </a></li>
                      <a href="{{ url('/admin/cuti') }}">
                        <i class="fas fa-file-alt"></i>
                        <span> Manajemen Cuti</span>
                    </a>
                     <a href="{{ url('/admin/gaji') }}">
                 <i class="fas fa-money-bill-wave"></i>
                        <span> Manajemen Gaji</span>
                    </a>
            <li><a href="{{ url('/admin') }}" class="active">
                <i class="fas fa-user-shield"></i>
                 Admin
            </a></li>
        </ul>

        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="content-header">
            <h1>
                <i class="fas fa-user-shield"></i>
                Profil Admin
            </h1>

        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="profile-info">
                    <h2>Admin</h2>
                    <div class="status">
                        <i class="fas fa-circle"></i>
                        Status: Aktif
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Nama </label>
                    <div class="value">
                        <i class="fas fa-user"></i>
                       Admin
                    </div>
                </div>

                <div class="info-item">
                    <label>Email </label>
                    <div class="value">
                        <i class="fas fa-envelope"></i>
                        {{$admin->email}}
                    </div>
                </div>

                <div class="info-item">
                    <label>Password</label>
                    <div class="password-field">
                        <input type="password" class="password-input" id="adminPassword" value="12345678" readonly>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                </div>
                 <div class="action-buttons">
                <button class="btn btn-secondary" onclick="window.location='{{ route('password.change') }}'">
                    <i class="fas fa-key"></i> Ganti Password
                </button>
            </div>
                </div>
                </div>
            </div>
    <button class="btn btn-secondary" onclick="window.location='{{ route('password.change') }}'">
    <i class="fas fa-key"></i> Ganti Password
      </button>

            </div>
        </div>
    </div>

    <script>
        // Password Toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('adminPassword');
            const toggleIcon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        });


        const body = document.getElementById('body');
        const themeToggle = document.getElementById('themeToggle');


        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.innerHTML = '<i class="fas fa-sun"></i> Light Mode';
        }

        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');

            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            themeToggle.innerHTML = isDark ?
                '<i class="fas fa-sun"></i> Light Mode' :
                '<i class="fas fa-moon"></i> Dark Mode';
        });

        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!this.closest('form')) {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                }
            });
        });
    </script>
</body>
</html>
