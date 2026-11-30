-- Insert test data untuk testing menu sertifikat

-- 1. User baru (student role_id=16)
INSERT INTO users (name, username, password, role_id, email, phone, gender, is_active, created_at) 
VALUES ('Student Testing 2', 'studenttest2@demo.com', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', '16', 'studenttest2@demo.com', '081234567891', 'L', '1', NOW());

-- Get user ID (should be auto-increment, let's assume it's the last one)
-- Then insert user_roles mapping
INSERT INTO user_roles (user_id, role_id) 
SELECT LAST_INSERT_ID(), 16;

-- 2. Kelas baru
INSERT INTO classes (category_id, title, description, price, status, created_at) 
VALUES (1, 'Kelas Testing Sertifikat', 'Kelas untuk testing menu sertifikat', 1000, 'PUBLISH', NOW());

-- 3. Section di kelas baru
INSERT INTO sections (class_id, no, title, created_at) 
VALUES (LAST_INSERT_ID(), 1, 'Materi Testing Sertifikat', NOW());

-- Store section_id in variable for use below
SET @section_id = LAST_INSERT_ID();

-- 4. Video di section
INSERT INTO videos (section_id, sort, title, content, created_at) 
VALUES (@section_id, 1, 'Video Testing Sertifikat 1', '<p>Materi dummy untuk testing sertifikat. Konten pembelajaran untuk testing menu sertifikat.</p>', NOW());

-- 5. Quiz
INSERT INTO quiz (section_id, title, passing_score, duration, max_attempts, created_at) 
VALUES (@section_id, 'Kuis Testing Sertifikat', 70, 30, 3, NOW());

SET @quiz_id = LAST_INSERT_ID();

-- 6. Quiz questions (5 soal, 20 poin each = total 100)
INSERT INTO quiz_question (quiz_id, question, point, type, sort, created_at) 
VALUES 
(@quiz_id, 'Apa itu testing sertifikat?', 20, 'pilihan_ganda', 1, NOW()),
(@quiz_id, 'Berapa skor minimal untuk lulus?', 20, 'pilihan_ganda', 2, NOW()),
(@quiz_id, 'Siapa yang bisa mendapat sertifikat?', 20, 'pilihan_ganda', 3, NOW()),
(@quiz_id, 'Berapa lama waktu testing?', 20, 'pilihan_ganda', 4, NOW()),
(@quiz_id, 'Apakah bisa retry testing?', 20, 'pilihan_ganda', 5, NOW());

-- 7. Jawaban untuk setiap soal (masing-masing 2 pilihan, 1 benar)
-- Soal 1
INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at) 
VALUES 
(LAST_INSERT_ID()-4, 'Proses validasi pembelajaran', 1, 1, NOW()),
(LAST_INSERT_ID()-4, 'Proses penghapusan data', 0, 2, NOW());

-- Soal 2
INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at) 
VALUES 
(LAST_INSERT_ID()-3, '70 poin', 1, 1, NOW()),
(LAST_INSERT_ID()-3, '50 poin', 0, 2, NOW());

-- Soal 3
INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at) 
VALUES 
(LAST_INSERT_ID()-2, 'Siswa yang telah menyelesaikan kelas', 1, 1, NOW()),
(LAST_INSERT_ID()-2, 'Semua pengguna', 0, 2, NOW());

-- Soal 4
INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at) 
VALUES 
(LAST_INSERT_ID()-1, '30 menit', 1, 1, NOW()),
(LAST_INSERT_ID()-1, '1 jam', 0, 2, NOW());

-- Soal 5
INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at) 
VALUES 
(LAST_INSERT_ID(), 'Ya, maksimal 3 kali', 1, 1, NOW()),
(LAST_INSERT_ID(), 'Tidak, hanya sekali', 0, 2, NOW());

-- 8. Enrollment user ke kelas (status complete)
INSERT INTO enrollments (user_id, class_id, status, created_at) 
SELECT LAST_INSERT_ID()-9, LAST_INSERT_ID()-7, 'complete', UNIX_TIMESTAMP();

-- Store user_id and class_id
SET @user_id = LAST_INSERT_ID()-9;
SET @class_id = LAST_INSERT_ID()-7;

-- 9. User Quiz dengan nilai bervariatif (85 poin dari 100)
INSERT INTO user_quiz (user_id, quiz_id, attempt_number, status, total_score, max_score, percentage, is_passed, completed_at) 
VALUES (@user_id, @quiz_id, 1, 'completed', 85, 100, 85, 1, NOW());

-- 10. Certificate
INSERT INTO certificates (user_id, class_id, certificate_code, score, created_at) 
VALUES (@user_id, @class_id, CONCAT('CERT-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '-', @user_id), 85, NOW());
