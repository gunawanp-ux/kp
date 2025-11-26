<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Pegawai | SMP NEGERI 3 WONOSOBO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body id="body">

    <div class="theme-toggle-container">
        <button id="themeToggle"> Ganti ke Light Mode</button>
    </div>

    <div class="login-container">
        <h2> Login Pegawai</h2>

        <!--  Popup Error Login -->
        @if (session('login_failed'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: "{{ session('login_failed') }}",
                confirmButtonColor: '#007bff'
            });
        </script>
        @endif

        <!--  Form Login Pegawai -->
        <form id="loginForm" method="POST" action="{{ route('pegawai.login.submit') }}">
            @csrf


            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Masukkan Email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit">Login</button>
              {{-- <p>Belum punya akun ? <a href="{{ route('pegawai.register') }}">Register</a></p> --}}
        </form>
    </div>

    <!-- 🌙 Script Toggle Tema -->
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

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
