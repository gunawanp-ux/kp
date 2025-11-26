<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pegawai</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .main-content {
            max-width: 800px;
            margin: 30px auto;
        }
        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 15px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 6px;
            margin-bottom: 10px;
        }
        button {
            grid-column: 1 / -1;
            padding: 10px 15px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="main-content">
    <h2> Edit Data Pegawai</h2>

    <form method="POST" action="{{ route('pegawai.update', $pegawai->id) }}">
        @csrf
        @method('PUT')

        <!-- Kolom Kiri -->
        <div>
            <label>Nama:</label>
            <input type="text" name="nama" value="{{ $pegawai->nama }}" required>

            <label>Alamat:</label>
            <input type="text" name="alamat" value="{{ $pegawai->alamat }}" required>

            <label>Tempat Lahir:</label>
            <input type="text" name="tempat_lahir" value="{{ $pegawai->tempat_lahir }}" required>

            <label>Tanggal Lahir:</label>
            <input type="date" name="tanggal_lahir" value="{{ $pegawai->tanggal_lahir }}" required>
        </div>

        <!-- Kolom Kanan -->
        <div>
            <label>Jabatan:</label>
            <input type="text" name="jabatan" value="{{ $pegawai->jabatan }}" required>

            <label>Kontak (Email):</label>
            <input type="email" name="kontak" value="{{ $pegawai->kontak }}" required>

            <label>Nomor HP:</label>
            <input type="text" name="no_hp" value="{{ $pegawai->no_hp }}" required>

            <label>NUPTK:</label>
            <input type="text" name="nuptk" value="{{ $pegawai->nuptk }}">

            <label>Jenis Kelamin:</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" {{ $pegawai->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $pegawai->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <!-- Bawah -->
        <div style="grid-column: 1 / -1;">
            <label>Tanggal Pertama Kali Kerja:</label>
            <input type="date" name="tanggal_mulai_kerja" value="{{ $pegawai->tanggal_mulai_kerja }}" required>

            <label>Status Pegawai:</label>
            <input type="text" name="status_pegawai" value="{{ $pegawai->status_pegawai }}" required>

            <label>Pendidikan</label>
            <input type="text" name="pendidikan_terakhir" value="{{ $pegawai->pendidikan_terakhir }}" required>
        </div>
        <div style="border: 1px solid #e0e0e0; padding: 15px; border-radius: 5px; margin-bottom: 20px; background-color: #f9f9f9;">
            <h5 class="mb-3">Informasi Akun</h5>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ $pegawai->account->email }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password <span class="text-muted">(Biarkan kosong jika tidak ingin mengubah)</span></label>
                <input type="password" name="password" class="form-control">
            </div>
        </div>
        <button type="submit">💾 Simpan Perubahan</button>
    </form>
</div>
</body>
</html>
