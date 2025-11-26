<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register Pegawai</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="login-container">
        <h2>📝 Register Pegawai</h2>

        {{-- Pesan error validasi --}}
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div style="color: green;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form register pegawai --}}
        <form method="POST" action="{{ route('pegawai.register.submit') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="nama" required value="{{ old('nama') }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit">Register</button>
        </form>

        <p>Sudah punya akun? <a href="{{ route('pegawai.login') }}">Login</a></p>
    </div>
</body>
</html>
