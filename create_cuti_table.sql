-- SQL untuk membuat tabel cuti
-- Jalankan query ini di database MySQL/MariaDB Anda

CREATE TABLE IF NOT EXISTS `cuti` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pegawai_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_cuti` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `jumlah_hari` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('pending','disetujui','ditolak') NOT NULL DEFAULT 'pending',
  `catatan_admin` text DEFAULT NULL,
  `disetujui_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_disetujui` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cuti_pegawai_id_foreign` (`pegawai_id`),
  KEY `cuti_disetujui_oleh_foreign` (`disetujui_oleh`),
  CONSTRAINT `cuti_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawais` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cuti_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambahkan beberapa data sample untuk testing (opsional)
-- INSERT INTO `cuti` (`pegawai_id`, `jenis_cuti`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_hari`, `alasan`, `status`, `created_at`, `updated_at`) VALUES
-- (1, 'Cuti Tahunan', '2025-09-25', '2025-09-27', 3, 'Liburan keluarga', 'pending', NOW(), NOW()),
-- (1, 'Cuti Sakit', '2025-09-20', '2025-09-21', 2, 'Sakit demam', 'disetujui', NOW(), NOW());
