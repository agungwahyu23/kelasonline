-- Tambahkan kolom parent_id ke tabel videos jika belum ada
ALTER TABLE `videos` ADD COLUMN `parent_id` INT NULL DEFAULT NULL AFTER `section_id`;
ALTER TABLE `videos` ADD INDEX `idx_parent_id` (`parent_id`);

-- Tambahkan kolom parent_id ke tabel quiz jika belum ada
ALTER TABLE `quiz` ADD COLUMN `parent_id` INT NULL DEFAULT NULL AFTER `section_id`;
ALTER TABLE `quiz` ADD INDEX `idx_parent_id` (`parent_id`);

-- Tambahkan kolom level untuk tracking kedalaman (opsional tapi membantu)
ALTER TABLE `videos` ADD COLUMN `level` INT DEFAULT 0 AFTER `parent_id`;
ALTER TABLE `quiz` ADD COLUMN `level` INT DEFAULT 0 AFTER `parent_id`;

-- Contoh data untuk testing (opsional):
-- INSERT INTO videos (section_id, parent_id, sort, title, level, ...) VALUES
-- (1, NULL, 1, 'Pengenalan', 0, ...),
-- (1, 1, 1, 'Sub-topik 1', 1, ...),
-- (1, 1, 2, 'Sub-topik 2', 1, ...);
