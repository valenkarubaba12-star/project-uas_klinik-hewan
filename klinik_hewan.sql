CREATE DATABASE IF NOT EXISTS `klinik_hewan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `klinik_hewan`;

-- 1. Tabel Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'kasir', 'owner') NOT NULL DEFAULT 'admin',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Klien (pemilik hewan)
CREATE TABLE IF NOT EXISTS `klien` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `alamat` TEXT NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Hewan / Pasien (1 Klien -> N Hewan)
CREATE TABLE IF NOT EXISTS `hewan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `klien_id` INT(11) UNSIGNED NOT NULL,
  `nama_hewan` VARCHAR(50) NOT NULL,
  `jenis` VARCHAR(30) NOT NULL,
  `ras` VARCHAR(50) NULL DEFAULT NULL,
  `jenis_kelamin` ENUM('jantan', 'betina') NOT NULL DEFAULT 'jantan',
  `tanggal_lahir` DATE NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_hewan_klien` (`klien_id`),
  CONSTRAINT `fk_hewan_klien` FOREIGN KEY (`klien_id`) REFERENCES `klien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabel Dokter Hewan
CREATE TABLE IF NOT EXISTS `dokter` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `no_str` VARCHAR(50) NULL DEFAULT NULL,
  `spesialisasi` VARCHAR(100) NOT NULL,
  `status` ENUM('tersedia', 'sibuk') NOT NULL DEFAULT 'tersedia',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tabel Obat (obat, vaksin, vitamin, dll. beserta stok)
CREATE TABLE IF NOT EXISTS `obat` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_obat` VARCHAR(50) NOT NULL,
  `nama_obat` VARCHAR(100) NOT NULL,
  `kategori` ENUM('obat', 'vaksin', 'vitamin', 'lainnya') NOT NULL DEFAULT 'obat',
  `satuan` VARCHAR(20) NOT NULL DEFAULT 'tablet',
  `stok` INT(11) NOT NULL DEFAULT 0,
  `harga_beli` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_obat` (`kode_obat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tabel Header Pemeriksaan
CREATE TABLE IF NOT EXISTS `pemeriksaan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_pemeriksaan` VARCHAR(30) NOT NULL,
  `hewan_id` INT(11) UNSIGNED NOT NULL,
  `dokter_id` INT(11) UNSIGNED NOT NULL,
  `keluhan` TEXT NOT NULL,
  `diagnosa` TEXT NULL DEFAULT NULL,
  `tindakan` TEXT NULL DEFAULT NULL,
  `berat_kg` DECIMAL(6,2) NULL DEFAULT NULL,
  `suhu_c` DECIMAL(4,1) NULL DEFAULT NULL,
  `biaya_jasa` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_obat` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_biaya` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('proses', 'selesai') NOT NULL DEFAULT 'proses',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pemeriksaan` (`kode_pemeriksaan`),
  KEY `fk_pemeriksaan_hewan` (`hewan_id`),
  KEY `fk_pemeriksaan_dokter` (`dokter_id`),
  CONSTRAINT `fk_pemeriksaan_hewan` FOREIGN KEY (`hewan_id`) REFERENCES `hewan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pemeriksaan_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Tabel Detail Pemeriksaan (N Obat -> 1 Pemeriksaan)
CREATE TABLE IF NOT EXISTS `detail_pemeriksaan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pemeriksaan_id` INT(11) UNSIGNED NOT NULL,
  `obat_id` INT(11) UNSIGNED NOT NULL,
  `jumlah` INT(11) NOT NULL DEFAULT 1,
  `harga_satuan` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `aturan_pakai` VARCHAR(100) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_detail_pemeriksaan` (`pemeriksaan_id`),
  KEY `fk_detail_obat` (`obat_id`),
  CONSTRAINT `fk_detail_pemeriksaan` FOREIGN KEY (`pemeriksaan_id`) REFERENCES `pemeriksaan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_obat` FOREIGN KEY (`obat_id`) REFERENCES `obat` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Tabel Pembayaran
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pemeriksaan_id` INT(11) UNSIGNED NOT NULL,
  `total_tagihan` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `jumlah_bayar` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `kembalian` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `metode` ENUM('cash', 'qris', 'debit') NOT NULL DEFAULT 'cash',
  `status_bayar` ENUM('lunas', 'pending') NOT NULL DEFAULT 'lunas',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pemeriksaan_id` (`pemeriksaan_id`),
  CONSTRAINT `fk_pembayaran_pemeriksaan` FOREIGN KEY (`pemeriksaan_id`) REFERENCES `pemeriksaan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- DATA AWAL (SEED)
-- Login bawaan:
--   admin / admin123   (role admin)
--   kasir / kasir123   (role kasir)
--   owner / owner123   (role owner = pemilik klinik)
-- Segera ganti password setelah login pertama.
-- ============================================================

INSERT INTO `users` (`username`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('admin', 'admin@sahabatsatwa.test', '$2y$10$8rIS2IoE/H6pxDfmeaYvR.CeMTsCJDYsg/wvGtdArnVFRX8rI9rDq', 'admin', NOW(), NOW()),
('kasir', 'kasir@sahabatsatwa.test', '$2y$10$QvD6Kh20PN8j7grEn02Kbe0aljCHDjS0hJw0GW.MhIzTiaG378syu', 'kasir', NOW(), NOW()),
('owner', 'owner@sahabatsatwa.test', '$2y$10$7CHHicEdko8YGIT1j.jqA.72tv8j9PylkPzQuu/H6ZB3uZYoifWVm', 'owner', NOW(), NOW());

INSERT INTO `dokter` (`id`, `nama`, `telepon`, `no_str`, `spesialisasi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'drh. Anindya Putri',    '081234500001', 'STRV-2021-0145', 'Dokter Umum',                       'tersedia', NOW(), NOW()),
(2, 'drh. Bambang Setiawan', '081234500002', 'STRV-2018-0087', 'Bedah & Ortopedi',                  'sibuk',    NOW(), NOW()),
(3, 'drh. Citra Maharani',   '081234500003', 'STRV-2020-0212', 'Dermatologi',                       'tersedia', NOW(), NOW()),
(4, 'drh. Dimas Pratama',    '081234500004', 'STRV-2022-0309', 'Hewan Eksotis (Reptil & Burung)',   'tersedia', NOW(), NOW());

-- Stok di bawah ini sudah memperhitungkan pemakaian pada 3 contoh pemeriksaan di bawah
INSERT INTO `obat` (`id`, `kode_obat`, `nama_obat`, `kategori`, `satuan`, `stok`, `harga_beli`, `harga_jual`, `created_at`, `updated_at`) VALUES
(1,  'OBT-001', 'Amoxicillin Sirup 60 ml',       'obat',    'botol',  39,  35000.00,  55000.00, NOW(), NOW()),
(2,  'OBT-002', 'Cefadroxil Tablet 500 mg',      'obat',    'strip',  60,  18000.00,  30000.00, NOW(), NOW()),
(3,  'OBT-003', 'Metronidazole Tablet 250 mg',   'obat',    'tablet', 200,  1500.00,   3000.00, NOW(), NOW()),
(4,  'OBT-004', 'Prednisone Tablet 5 mg',        'obat',    'tablet', 140,   800.00,   2000.00, NOW(), NOW()),
(5,  'OBT-005', 'Salep Antijamur',               'obat',    'tube',   29,  25000.00,  45000.00, NOW(), NOW()),
(6,  'OBT-006', 'Obat Tetes Kutu & Caplak',      'obat',    'pipet',  50,  45000.00,  75000.00, NOW(), NOW()),
(7,  'OBT-007', 'Obat Cacing',                   'obat',    'tablet', 80,  12000.00,  25000.00, NOW(), NOW()),
(8,  'VKS-001', 'Vaksin Rabies',                 'vaksin',  'dosis',  25,  85000.00, 150000.00, NOW(), NOW()),
(9,  'VKS-002', 'Vaksin F4 (Kucing)',            'vaksin',  'dosis',  20, 120000.00, 200000.00, NOW(), NOW()),
(10, 'VKS-003', 'Vaksin DHPPi (Anjing)',         'vaksin',  'dosis',  18, 130000.00, 220000.00, NOW(), NOW()),
(11, 'VIT-001', 'Vitamin Bulu & Kulit',          'vitamin', 'botol',  33,  40000.00,  70000.00, NOW(), NOW()),
(12, 'LNY-001', 'Infus Ringer Laktat',           'lainnya', 'kantong', 8,  15000.00,  35000.00, NOW(), NOW());

INSERT INTO `klien` (`id`, `nama`, `telepon`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Rina Kusuma',     '081311110001', 'Jl. Melati No. 10',        NOW(), NOW()),
(2, 'Hendra Gunawan',  '081311110002', 'Jl. Pahlawan No. 25',      NOW(), NOW()),
(3, 'Maya Anggraini',  '081311110003', 'Jl. Sudirman No. 7',       NOW(), NOW()),
(4, 'Yusuf Hakim',     '081311110004', 'Perumahan Griya Asri B-12', NOW(), NOW()),
(5, 'Lina Marlina',    '081311110005', 'Jl. Diponegoro No. 88',    NOW(), NOW());

INSERT INTO `hewan` (`id`, `klien_id`, `nama_hewan`, `jenis`, `ras`, `jenis_kelamin`, `tanggal_lahir`, `created_at`, `updated_at`) VALUES
(1, 1, 'Milo',   'Kucing',  'Persia',           'jantan', '2021-03-10', NOW(), NOW()),
(2, 1, 'Luna',   'Kucing',  'Domestik',         'betina', '2022-07-01', NOW(), NOW()),
(3, 2, 'Bruno',  'Anjing',  'Golden Retriever', 'jantan', '2020-01-15', NOW(), NOW()),
(4, 3, 'Choco',  'Anjing',  'Pomeranian',       'betina', '2023-02-20', NOW(), NOW()),
(5, 4, 'Snowy',  'Kelinci', 'Holland Lop',      'betina', '2023-09-05', NOW(), NOW()),
(6, 5, 'Kiko',   'Burung',  'Lovebird',         'jantan', NULL,         NOW(), NOW()),
(7, 5, 'Rex',    'Anjing',  'Husky',            'jantan', '2019-11-30', NOW(), NOW());

-- Contoh transaksi (boleh dihapus jika ingin memulai dari data kosong)
-- #1 selesai & lunas | #2 selesai & belum dibayar | #3 sedang diperiksa
INSERT INTO `pemeriksaan` (`id`, `kode_pemeriksaan`, `hewan_id`, `dokter_id`, `keluhan`, `diagnosa`, `tindakan`, `berat_kg`, `suhu_c`, `biaya_jasa`, `total_obat`, `total_biaya`, `status`, `created_at`, `updated_at`) VALUES
(1, CONCAT('KLN-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '11'), 1, 1, 'Bersin-bersin, mata berair, dan nafsu makan menurun', 'Flu kucing (infeksi saluran pernapasan atas)', 'Pemeriksaan fisik dan pemberian obat oral',  4.20, 39.4,  75000.00, 125000.00, 200000.00, 'selesai', NOW(), NOW()),
(2, CONCAT('KLN-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '12'), 3, 3, 'Gatal-gatal dan bulu rontok di punggung',        'Dermatitis jamur',                           'Kerokan kulit dan mandi medis',              31.50, 38.6, 150000.00,  65000.00, 215000.00, 'selesai', NOW(), NOW()),
(3, CONCAT('KLN-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '13'), 5, 2, 'Gigi depan terlalu panjang, sulit makan',            NULL,                                         NULL,                                          1.80, NULL, 100000.00,  70000.00, 170000.00, 'proses',  NOW(), NOW());

INSERT INTO `detail_pemeriksaan` (`pemeriksaan_id`, `obat_id`, `jumlah`, `harga_satuan`, `subtotal`, `aturan_pakai`) VALUES
(1, 1,  1, 55000.00, 55000.00, '2x sehari, 1 ml'),
(1, 11, 1, 70000.00, 70000.00, '1x sehari, 0,5 ml'),
(2, 5,  1, 45000.00, 45000.00, 'Oles tipis 2x sehari'),
(2, 4, 10,  2000.00, 20000.00, '1 tablet sehari, 10 hari'),
(3, 11, 1, 70000.00, 70000.00, 'Campur di air minum');

INSERT INTO `pembayaran` (`pemeriksaan_id`, `total_tagihan`, `jumlah_bayar`, `kembalian`, `metode`, `status_bayar`, `created_at`, `updated_at`) VALUES
(1, 200000.00, 200000.00, 0.00, 'qris', 'lunas', NOW(), NOW());
