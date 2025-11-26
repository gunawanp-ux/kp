# Setup Sistem Manajemen Gaji

## Fitur yang Ditambahkan

### Untuk Admin:
- ✅ Membuat gaji bulanan untuk setiap pegawai
- ✅ Auto-populate jabatan saat memilih pegawai
- ✅ Input gaji pokok dan tunjangan dengan kalkulasi otomatis
- ✅ Pilih bulan (default bulan sekarang)
- ✅ Mencegah duplikasi gaji untuk pegawai yang sama di bulan yang sama
- ✅ Filter data gaji berdasarkan bulan
- ✅ Edit data gaji yang sudah ada
- ✅ Cetak slip gaji PDF yang resmi dan lengkap
- ✅ Hapus data gaji
- ✅ Statistik dan dashboard gaji

### Untuk Pegawai:
- ✅ Melihat riwayat gaji pribadi (semua data)
- ✅ Cetak slip gaji PDF untuk setiap record
- ✅ Detail informasi gaji dengan modal
- ✅ Statistik gaji pribadi

## Langkah Setup

### 1. Buat Tabel Database
Jalankan SQL berikut di database MySQL/MariaDB Anda:

```sql
-- Lihat file create_gaji_table.sql untuk query lengkap
```

Atau jalankan file SQL yang sudah disediakan:
```bash
mysql -u username -p database_name < create_gaji_table.sql
```

### 2. Install Package PDF (jika belum ada)
```bash
composer require barryvdh/laravel-dompdf
```

Kemudian publish config:
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 3. File yang Ditambahkan/Dimodifikasi

#### Models:
- ✅ `app/Models/Gaji.php` - Model untuk data gaji dengan relationships dan helper methods
- ✅ `app/Models/Pegawai.php` - Ditambahkan relasi ke gaji
- ✅ `app/Models/Admin.php` - Ditambahkan relasi ke gaji

#### Controllers:
- ✅ `app/Http/Controllers/GajiController.php` - Controller lengkap untuk manajemen gaji

#### Views:
- ✅ `resources/views/admin/gaji/index.blade.php` - Daftar gaji untuk admin
- ✅ `resources/views/admin/gaji/create.blade.php` - Form tambah gaji
- ✅ `resources/views/admin/gaji/edit.blade.php` - Form edit gaji
- ✅ `resources/views/pegawai/gaji/index.blade.php` - Daftar gaji untuk pegawai
- ✅ `resources/views/pdf/slip-gaji.blade.php` - Template PDF slip gaji
- ✅ `resources/views/layouts/app.blade.php` - Ditambahkan menu gaji

#### Routes:
- ✅ `routes/web.php` - Ditambahkan routes untuk gaji

#### Migrations:
- ✅ `database/migrations/2025_09_18_051840_create_gaji_table.php`

### 4. Akses Sistem

#### Admin:
- Login sebagai admin
- Akses menu "Manajemen Gaji" di sidebar
- URL: `/admin/gaji`

#### Pegawai:
- Login sebagai pegawai
- Akses menu "Gaji Saya" di sidebar
- URL: `/pegawai/gaji`

### 5. Fitur Validasi

#### Form Tambah/Edit Gaji:
- Pegawai wajib dipilih
- Bulan wajib diisi dengan format yang benar
- Gaji pokok wajib diisi (minimal 0, maksimal 999,999,999,999.99)
- Tunjangan opsional (minimal 0, maksimal 999,999,999,999.99)
- Keterangan opsional (maksimal 1000 karakter)
- Sistem mencegah duplikasi gaji untuk pegawai yang sama di bulan yang sama

### 6. Fitur Khusus

#### Auto-Population:
- Saat memilih pegawai, jabatan otomatis muncul
- Total gaji dihitung otomatis dari gaji pokok + tunjangan

#### Filter Dinamis:
- Admin dapat memfilter gaji berdasarkan bulan
- Pegawai tersedia berubah dinamis berdasarkan bulan yang dipilih

#### PDF Generation:
- Slip gaji PDF dengan format resmi dan profesional
- Header sekolah lengkap dengan logo dan alamat
- Tabel gaji dengan breakdown gaji pokok dan tunjangan
- Area tanda tangan untuk kepala sekolah dan pegawai
- Informasi cetak otomatis

### 7. Format Data

#### Format Bulan:
- Disimpan dalam format: `YYYY-MM` (contoh: `2025-09`)
- Ditampilkan dalam format: `September 2025`

#### Format Mata Uang:
- Semua nominal dalam Rupiah
- Format tampilan: `Rp 1.000.000`
- Penyimpanan dalam database: decimal(15,2)

### 8. Statistik Dashboard

#### Admin:
- Total data gaji
- Jumlah pegawai terdaftar
- Jumlah bulan berbeda
- Total keseluruhan gaji

#### Pegawai:
- Total riwayat gaji
- Gaji terakhir (bulan)
- Nominal terakhir
- Total keseluruhan gaji pribadi

### 9. Keamanan & Authorization

#### Admin:
- Dapat melihat dan mengelola semua data gaji
- Dapat membuat, edit, dan hapus gaji
- Dapat mencetak slip gaji semua pegawai

#### Pegawai:
- Hanya dapat melihat gaji pribadi
- Dapat mencetak slip gaji pribadi
- Tidak dapat mengubah atau menghapus data

### 10. Responsive Design
- Desain responsif untuk desktop dan mobile
- Tabel dengan scroll horizontal untuk data banyak
- Grid statistik yang menyesuaikan layar
- Form yang user-friendly di semua perangkat

## API Endpoints

### Admin:
- `GET /admin/gaji` - Daftar gaji
- `GET /admin/gaji/create` - Form tambah gaji
- `POST /admin/gaji/store` - Simpan gaji baru
- `GET /admin/gaji/{id}/edit` - Form edit gaji
- `PUT /admin/gaji/{id}` - Update gaji
- `DELETE /admin/gaji/{id}` - Hapus gaji
- `GET /admin/gaji/{id}/cetak` - Cetak PDF
- `GET /admin/gaji/available-pegawai` - AJAX get pegawai tersedia

### Pegawai:
- `GET /pegawai/gaji` - Daftar gaji pribadi
- `GET /pegawai/gaji/{id}/cetak` - Cetak slip gaji PDF

## Troubleshooting

### Jika terjadi error PDF:
1. Pastikan package `barryvdh/laravel-dompdf` sudah terinstall
2. Jalankan `composer dump-autoload`
3. Periksa konfigurasi di `config/dompdf.php`

### Jika AJAX tidak bekerja:
1. Pastikan CSRF token sudah benar
2. Periksa console browser untuk error JavaScript
3. Pastikan route AJAX sudah terdaftar

### Jika validasi gagal:
1. Periksa format input (terutama format bulan dan angka)
2. Pastikan foreign key constraints sudah benar
3. Periksa data pegawai dan admin sudah ada

### Jika duplikasi gaji:
- Sistem sudah dilengkapi unique constraint untuk mencegah duplikasi
- Error akan muncul jika mencoba membuat gaji duplikat

## Testing

### Test sebagai Admin:
1. Login sebagai admin
2. Buka `/admin/gaji`
3. Coba tambah gaji baru
4. Test filter berdasarkan bulan
5. Coba edit dan hapus gaji
6. Test cetak PDF

### Test sebagai Pegawai:
1. Login sebagai pegawai
2. Buka `/pegawai/gaji`
3. Lihat riwayat gaji
4. Test cetak slip gaji PDF
5. Test modal detail gaji

## Fitur Lanjutan (Opsional)

### Yang bisa ditambahkan:
- Export Excel untuk laporan gaji
- Notifikasi email saat gaji dibuat
- Backup otomatis data gaji
- Integrasi dengan sistem payroll
- Laporan statistik bulanan/tahunan
- Approval workflow untuk gaji

Sistem manajemen gaji sudah siap digunakan dengan fitur lengkap dan keamanan yang baik!
