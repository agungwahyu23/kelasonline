-- =====================================================
-- MIGRATION: Tambah Diskon/Voucher Support
-- =====================================================
-- Jalankan SQL query ini di database untuk setup
-- voucher dan discount system


-- 1. Buat tabel DISCOUNTS (jika belum ada)
CREATE TABLE IF NOT EXISTS `discounts` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `type` ENUM('percentage', 'nominal') DEFAULT 'nominal' COMMENT 'Tipe diskon: percentage (%) atau nominal (Rp)',
  `value` DECIMAL(10, 2) NOT NULL COMMENT 'Nilai diskon (persentase atau nominal)',
  `max_discount` DECIMAL(10, 2) NULL DEFAULT NULL COMMENT 'Diskon maksimal (hanya untuk type percentage)',
  `minimum_purchase` DECIMAL(12, 2) NULL DEFAULT NULL COMMENT 'Pembelian minimum untuk berlaku',
  `start_date` DATE NOT NULL COMMENT 'Tanggal mulai berlaku',
  `end_date` DATE NOT NULL COMMENT 'Tanggal akhir berlaku',
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_code` (`code`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2. Buat tabel TRANSACTION_VOUCHERS (untuk tracking penggunaan)
CREATE TABLE IF NOT EXISTS `transaction_vouchers` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `transaction_id` INT NOT NULL,
  `voucher_id` INT NOT NULL,
  `discount_amount` DECIMAL(12, 2) NOT NULL COMMENT 'Jumlah diskon yang diberikan',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_transaction` (`transaction_id`),
  INDEX `idx_voucher` (`voucher_id`),
  FOREIGN KEY (`transaction_id`) REFERENCES `transactions`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`voucher_id`) REFERENCES `discounts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3. UPDATE tabel TRANSACTIONS untuk tambah kolom discount_amount
ALTER TABLE `transactions` ADD COLUMN `discount_amount` DECIMAL(12, 2) DEFAULT 0 
COMMENT 'Total diskon yang diberikan dari voucher';


-- =====================================================
-- SAMPLE DATA VOUCHERS
-- =====================================================

-- Diskon Rp 50.000 (nominal)
INSERT INTO `discounts` (code, type, value, minimum_purchase, start_date, end_date, status) 
VALUES ('DISC50K', 'nominal', 50000.00, 100000, '2026-01-26', '2026-02-28', 'active');

-- Diskon 10% (maksimal Rp 100.000)
INSERT INTO `discounts` (code, type, value, max_discount, minimum_purchase, start_date, end_date, status) 
VALUES ('PROMO10', 'percentage', 10.00, 100000.00, 200000, '2026-01-26', '2026-02-28', 'active');

-- Diskon 5% (tanpa batas minimum)
INSERT INTO `discounts` (code, type, value, start_date, end_date, status) 
VALUES ('MEMBER5', 'percentage', 5.00, '2026-01-26', '2026-12-31', 'active');

-- Diskon Rp 100.000 (promo besar)
INSERT INTO `discounts` (code, type, value, minimum_purchase, start_date, end_date, status) 
VALUES ('NEWYEAR100K', 'nominal', 100000.00, 300000, '2026-01-01', '2026-01-31', 'active');
