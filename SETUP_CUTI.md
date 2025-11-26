# Setup Sistem Manajemen Cuti

## Fitur yang Ditambahkan

### Untuk Admin:
- ✅ Melihat semua pengajuan cuti dari pegawai
- ✅ Menyetujui atau menolak pengajuan cuti
- ✅ Menambahkan catatan pada keputusan persetujuan
- ✅ Filter pengajuan berdasarkan status (pending, disetujui, ditolak)
- ✅ Melihat statistik cuti
- ✅ Pagination untuk daftar cuti

### Untuk Pegawai:
- ✅ Membuat pengajuan cuti baru
- ✅ Melihat riwayat cuti pribadi
- ✅ Melihat status pengajuan (pending, disetujui, ditolak)
- ✅ Menghapus pengajuan yang masih pending
- ✅ Statistik cuti pribadi

## Langkah Setup

### 1. Buat Tabel Database
Jalankan SQL berikut di database MySQL/MariaDB Anda:

```sql
-- Lihat file create_cuti_table.sql untuk query lengkap
```

Atau jalankan file SQL yang sudah disediakan:
```bash
mysql -u username -p database_name < create_cuti_table.sql
```

### 2. File yang Ditambahkan/Dimodifikasi

#### Models:
- ✅ `app/Models/Cuti.php` - Model untuk data cuti
- ✅ `app/Models/Pegawai.php` - Ditambahkan relasi ke cuti
- ✅ `app/Models/Admin.php` - Ditambahkan relasi ke cuti

#### Controllers:
- ✅ `app/Http/Controllers/CutiController.php` - Controller untuk manajemen cuti

#### Views:
- ✅ `resources/views/layouts/app.blade.php` - Layout utama
- ✅ `resources/views/admin/cuti/index.blade.php` - Daftar cuti untuk admin
- ✅ `resources/views/admin/cuti/show.blade.php` - Detail cuti untuk admin
- ✅ `resources/views/pegawai/cuti/index.blade.php` - Daftar cuti untuk pegawai
- ✅ `resources/views/pegawai/cuti/create.blade.php` - Form pengajuan cuti
- ✅ `resources/views/pegawai/cuti/show.blade.php` - Detail cuti untuk pegawai
- ✅ `resources/views/custom-pagination.blade.php` - Custom pagination
- ✅ `resources/views/pegawai.blade.php` - Diupdate menggunakan layout baru

#### Routes:
- ✅ `routes/web.php` - Ditambahkan routes untuk cuti

#### Migrations:
- ✅ `database/migrations/2025_09_18_045235_create_cuti_table.php`

### 3. Akses Sistem

#### Admin:
- Login sebagai admin
- Akses menu "Manajemen Cuti" di sidebar
- URL: `/admin/cuti`

#### Pegawai:
- Login sebagai pegawai
- Akses menu "Cuti Saya" di sidebar
- URL: `/pegawai/cuti`

### 4. Fitur Validasi

#### Form Pengajuan Cuti:
- Jenis cuti wajib dipilih
- Tanggal mulai tidak boleh kurang dari hari ini
- Tanggal selesai tidak boleh kurang dari tanggal mulai
- Alasan cuti wajib diisi (maksimal 1000 karakter)
- Jumlah hari dihitung otomatis

#### Persetujuan Admin:
- Status wajib dipilih (disetujui/ditolak)
- Catatan admin opsional (maksimal 500 karakter)

### 5. Jenis Cuti yang Tersedia
- Cuti Tahunan
- Cuti Sakit
- Cuti Melahirkan
- Cuti Haji/Umroh
- Cuti Besar
- Cuti Alasan Penting
- Cuti Bersama

### 6. Status Cuti
- **Pending**: Menunggu persetujuan admin
- **Disetujui**: Telah disetujui admin
- **Ditolak**: Ditolak oleh admin

### 7. Flash Messages
Sistem menggunakan flash messages untuk memberikan feedback:
- Success: Operasi berhasil (hijau)
- Error: Terjadi kesalahan (merah)
- Warning: Peringatan (kuning)

### 8. Responsive Design
- Desain responsif untuk desktop dan mobile
- Menggunakan CSS Grid dan Flexbox
- Sidebar yang dapat disembunyikan di mobile

## Troubleshooting

### Jika terjadi error 404:
1. Pastikan routes sudah ditambahkan di `routes/web.php`
2. Jalankan `php artisan route:clear`

### Jika terjadi error database:
1. Pastikan tabel `cuti` sudah dibuat
2. Pastikan foreign key constraints sudah benar
3. Periksa koneksi database di `.env`

### Jika layout tidak muncul:
1. Pastikan file `resources/views/layouts/app.blade.php` ada
2. Periksa path CSS dan JS assets

## Testing

### Test sebagai Admin:
1. Login sebagai admin
2. Buka `/admin/cuti`
3. Coba filter berdasarkan status
4. Coba setujui/tolak pengajuan cuti

### Test sebagai Pegawai:
1. Login sebagai pegawai
2. Buka `/pegawai/cuti`
3. Coba buat pengajuan cuti baru
4. Coba hapus pengajuan yang pending
5. Lihat detail pengajuan

## Keamanan
- Pegawai hanya bisa melihat dan mengelola cuti mereka sendiri
- Admin bisa melihat semua cuti
- Validasi authorization di controller
- CSRF protection pada semua form
- Input validation dan sanitization
