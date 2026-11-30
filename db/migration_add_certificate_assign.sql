-- Migration: assign & email sertifikat
ALTER TABLE `certificates`
  ADD COLUMN `assigned_at` datetime DEFAULT NULL AFTER `created_at`,
  ADD COLUMN `emailed_at` datetime DEFAULT NULL AFTER `assigned_at`;
