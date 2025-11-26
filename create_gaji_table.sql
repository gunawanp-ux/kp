-- SQL untuk membuat tabel gaji
-- Jalankan query ini di database MySQL/MariaDB Anda

CREATE TABLE IF NOT EXISTS `gaji` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pegawai_id` bigint(20) UNSIGNED NOT NULL,
  `bulan` varchar(255) NOT NULL,
  `gaji_pokok` decimal(15,2) NOT NULL,
  `tunjangan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_gaji` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_pegawai_bulan` (`pegawai_id`,`bulan`),
  KEY `gaji_pegawai_id_foreign` (`pegawai_id`),
  KEY `gaji_dibuat_oleh_foreign` (`dibuat_oleh`),
  CONSTRAINT `gaji_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawais` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gaji_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambahkan beberapa data sample untuk testing (opsional)
-- Pastikan ID pegawai dan admin sesuai dengan data yang ada di database Anda
-- INSERT INTO `gaji` (`pegawai_id`, `bulan`, `gaji_pokok`, `tunjangan`, `total_gaji`, `keterangan`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
-- (1, '2025-09', 3500000.00, 500000.00, 4000000.00, 'Gaji bulan September 2025', 1, NOW(), NOW()),
-- (1, '2025-08', 3500000.00, 500000.00, 4000000.00, 'Gaji bulan Agustus 2025', 1, NOW(), NOW());