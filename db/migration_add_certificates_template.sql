-- Migration: Add certificates_template table
-- Run: Jalankan SQL ini di database

CREATE TABLE IF NOT EXISTS `certificates_template` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `file_path` varchar(255) DEFAULT NULL,
  `template_html` longtext,
  `is_default` int DEFAULT '0',
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Insert default template
INSERT INTO `certificates_template` (`id`, `name`, `description`, `template_html`, `is_default`, `is_active`, `created_at`) 
VALUES (
  1, 
  'Template Standar', 
  'Template sertifikat standar',
  '<div style="border: 5px solid gold; padding: 40px; text-align: center; font-family: Arial, sans-serif; background-color: #f5f5dc; min-height: 600px; display: flex; flex-direction: column; justify-content: center;">
    <h1 style="color: #333; font-size: 48px; margin-bottom: 20px;">SERTIFIKAT</h1>
    <p style="color: #666; font-size: 16px; margin: 10px 0;">Diberikan kepada</p>
    <h2 style="color: #0066cc; font-size: 36px; margin: 20px 0; text-transform: uppercase;">{{STUDENT_NAME}}</h2>
    <p style="color: #666; font-size: 16px; margin: 20px 0;">Telah berhasil menyelesaikan kelas</p>
    <h3 style="color: #0066cc; font-size: 28px; margin: 20px 0;">{{CLASS_NAME}}</h3>
    <p style="color: #666; font-size: 14px; margin: 20px 0;">dengan nilai: <strong>{{SCORE}}/100</strong></p>
    <p style="color: #666; font-size: 12px; margin-top: 40px;">Tanggal: {{DATE}}</p>
    <p style="color: #666; font-size: 12px;">Nomor Sertifikat: {{CERTIFICATE_CODE}}</p>
  </div>',
  1,
  1,
  NOW()
);

-- Update certificates table dengan template_id jika belum ada
ALTER TABLE `certificates` ADD COLUMN `template_id` int DEFAULT 1 AFTER `template_path`;
ALTER TABLE `certificates` ADD COLUMN `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
