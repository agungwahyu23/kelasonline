-- Data dummy untuk testing alur sertifikat
-- 1 user student, 1 kelas lengkap, semua kuis selesai, siap cetak sertifikat

SET NAMES utf8mb4;
START TRANSACTION;

-- Kategori
INSERT INTO categories (name, description) VALUES ('Pemrograman Web', 'Kategori kelas pemrograman web');
SET @category_id = LAST_INSERT_ID();

-- User student
INSERT INTO users (name, username, password, role_id, email, phone, gender, address, is_active, created_at, updated_at)
VALUES ('Student Dummy', 'student.dummy@demo.com', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', '16', 'student.dummy@demo.com', '081234567890', 'L', 'Jl. Dummy No. 1', '1', NOW(), NOW());
SET @user_id = LAST_INSERT_ID();
INSERT INTO user_roles (user_id, role_id) VALUES (@user_id, 16);

-- Kelas
INSERT INTO classes (category_id, title, description, price, price_promo, thumbnail, status, created_at, updated_at)
VALUES (@category_id, 'Kelas Dummy Web Development', 'Kelas dummy lengkap untuk testing sertifikat', 150000, 120000, NULL, 'PUBLISH', NOW(), NOW());
SET @class_id = LAST_INSERT_ID();

-- Template sertifikat default
INSERT INTO certificates_template (name, description, template_html, is_default, is_active, created_at, updated_at)
VALUES (
  'Template Standar',
  'Template sertifikat standar',
  '<div style="border: 5px solid gold; padding: 40px; text-align: center; font-family: Arial, sans-serif; background-color: #f5f5dc; min-height: 600px; display: flex; flex-direction: column; justify-content: center;"><h1 style="color: #333; font-size: 48px; margin-bottom: 20px;">SERTIFIKAT</h1><p style="color: #666; font-size: 16px; margin: 10px 0;">Diberikan kepada</p><h2 style="color: #0066cc; font-size: 36px; margin: 20px 0; text-transform: uppercase;">{{STUDENT_NAME}}</h2><p style="color: #666; font-size: 16px; margin: 20px 0;">Telah berhasil menyelesaikan kelas</p><h3 style="color: #0066cc; font-size: 28px; margin: 20px 0;">{{CLASS_NAME}}</h3><p style="color: #666; font-size: 14px; margin: 20px 0;">dengan nilai: <strong>{{SCORE}}/100</strong></p><p style="color: #666; font-size: 12px; margin-top: 40px;">Tanggal: {{DATE}}</p><p style="color: #666; font-size: 12px;">Nomor Sertifikat: {{CERTIFICATE_CODE}}</p></div>',
  1, 1, NOW(), NOW()
);

-- ===================== BAB 1 =====================
INSERT INTO sections (class_id, no, title, created_at, updated_at, updated_by)
VALUES (@class_id, 1, 'Bab 1 - Pengenalan Web', NOW(), NOW(), @user_id);
SET @section1_id = LAST_INSERT_ID();

INSERT INTO videos (section_id, sort, title, video_url, content, created_at, updated_at) VALUES
(@section1_id, 1, 'Video 1 - Apa itu Web?', 'https://example.com/video-bab1-1', '<p>Pengenalan dasar tentang web dan cara kerjanya.</p>', NOW(), NOW()),
(@section1_id, 2, 'Video 2 - Sejarah Internet', 'https://example.com/video-bab1-2', '<p>Sejarah perkembangan internet dan web.</p>', NOW(), NOW());

INSERT INTO quiz (section_id, title, description, passing_score, duration, max_attempts, created_at, updated_at)
VALUES (@section1_id, 'Kuis Bab 1 - Pengenalan Web', 'Kuis untuk menguji pemahaman Bab 1', 70, 30, 3, NOW(), NOW());
SET @quiz1_id = LAST_INSERT_ID();

INSERT INTO quiz_question (quiz_id, question, point, type, sort, created_at, updated_at) VALUES
(@quiz1_id, 'Apa kepanjangan dari WWW?', 20, 'pilihan_ganda', 1, NOW(), NOW()),
(@quiz1_id, 'Siapa penemu World Wide Web?', 20, 'pilihan_ganda', 2, NOW(), NOW()),
(@quiz1_id, 'Protokol yang digunakan web adalah?', 20, 'pilihan_ganda', 3, NOW(), NOW()),
(@quiz1_id, 'Browser digunakan untuk?', 20, 'pilihan_ganda', 4, NOW(), NOW()),
(@quiz1_id, 'HTML adalah?', 20, 'pilihan_ganda', 5, NOW(), NOW());
SET @q1_first = LAST_INSERT_ID();

-- Jawaban Bab 1
INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q1_first, 'World Wide Web', 1, 1, NOW(), NOW()),
(@q1_first, 'World Web Wide', 0, 2, NOW(), NOW()),
(@q1_first, 'Wide World Web', 0, 3, NOW(), NOW()),
(@q1_first, 'Web World Wide', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q1_first+1, 'Tim Berners-Lee', 1, 1, NOW(), NOW()),
(@q1_first+1, 'Bill Gates', 0, 2, NOW(), NOW()),
(@q1_first+1, 'Steve Jobs', 0, 3, NOW(), NOW()),
(@q1_first+1, 'Mark Zuckerberg', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q1_first+2, 'HTTP/HTTPS', 1, 1, NOW(), NOW()),
(@q1_first+2, 'FTP', 0, 2, NOW(), NOW()),
(@q1_first+2, 'SMTP', 0, 3, NOW(), NOW()),
(@q1_first+2, 'SSH', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q1_first+3, 'Menampilkan halaman web', 1, 1, NOW(), NOW()),
(@q1_first+3, 'Menyimpan database', 0, 2, NOW(), NOW()),
(@q1_first+3, 'Mengirim email', 0, 3, NOW(), NOW()),
(@q1_first+3, 'Mengedit video', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q1_first+4, 'Bahasa markup untuk web', 1, 1, NOW(), NOW()),
(@q1_first+4, 'Bahasa pemrograman', 0, 2, NOW(), NOW()),
(@q1_first+4, 'Database', 0, 3, NOW(), NOW()),
(@q1_first+4, 'Sistem operasi', 0, 4, NOW(), NOW());

INSERT INTO user_quiz (user_id, quiz_id, attempt_number, status, total_score, max_score, percentage, is_passed, start_at, completed_at, created_at, updated_at)
VALUES (@user_id, @quiz1_id, 1, 'completed', 90, 100, 90, 1, NOW(), NOW(), NOW(), NOW());
SET @uq1_id = LAST_INSERT_ID();

INSERT INTO user_answer (user_quiz_id, quiz_question_id, quiz_answer_id, is_correct, score, created_at, updated_at)
SELECT @uq1_id, qq.id, qa.id, 1, qq.point, NOW(), NOW()
FROM quiz_question qq
JOIN question_answer qa ON qa.quiz_question_id = qq.id AND qa.is_correct = 1
WHERE qq.quiz_id = @quiz1_id;

-- ===================== BAB 2 =====================
INSERT INTO sections (class_id, no, title, created_at, updated_at, updated_by)
VALUES (@class_id, 2, 'Bab 2 - HTML dan CSS', NOW(), NOW(), @user_id);
SET @section2_id = LAST_INSERT_ID();

INSERT INTO videos (section_id, sort, title, video_url, content, created_at, updated_at) VALUES
(@section2_id, 1, 'Video 1 - Dasar HTML', 'https://example.com/video-bab2-1', '<p>Tag dan struktur dasar HTML.</p>', NOW(), NOW()),
(@section2_id, 2, 'Video 2 - Dasar CSS', 'https://example.com/video-bab2-2', '<p>Selektor dan styling CSS.</p>', NOW(), NOW());

INSERT INTO quiz (section_id, title, description, passing_score, duration, max_attempts, created_at, updated_at)
VALUES (@section2_id, 'Kuis Bab 2 - HTML dan CSS', 'Kuis untuk menguji pemahaman Bab 2', 70, 30, 3, NOW(), NOW());
SET @quiz2_id = LAST_INSERT_ID();

INSERT INTO quiz_question (quiz_id, question, point, type, sort, created_at, updated_at) VALUES
(@quiz2_id, 'Tag HTML untuk judul utama adalah?', 20, 'pilihan_ganda', 1, NOW(), NOW()),
(@quiz2_id, 'Tag untuk paragraf adalah?', 20, 'pilihan_ganda', 2, NOW(), NOW()),
(@quiz2_id, 'CSS digunakan untuk?', 20, 'pilihan_ganda', 3, NOW(), NOW()),
(@quiz2_id, 'Properti warna teks pada CSS adalah?', 20, 'pilihan_ganda', 4, NOW(), NOW()),
(@quiz2_id, 'Selector class pada CSS diawali dengan?', 20, 'pilihan_ganda', 5, NOW(), NOW());
SET @q2_first = LAST_INSERT_ID();

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q2_first, 'h1', 1, 1, NOW(), NOW()),
(@q2_first, 'title', 0, 2, NOW(), NOW()),
(@q2_first, 'head', 0, 3, NOW(), NOW()),
(@q2_first, 'header', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q2_first+1, 'p', 1, 1, NOW(), NOW()),
(@q2_first+1, 'para', 0, 2, NOW(), NOW()),
(@q2_first+1, 'paragraph', 0, 3, NOW(), NOW()),
(@q2_first+1, 'text', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q2_first+2, 'Mengatur tampilan', 1, 1, NOW(), NOW()),
(@q2_first+2, 'Mengatur database', 0, 2, NOW(), NOW()),
(@q2_first+2, 'Menjalankan server', 0, 3, NOW(), NOW()),
(@q2_first+2, 'Membuat API', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q2_first+3, 'color', 1, 1, NOW(), NOW()),
(@q2_first+3, 'text-color', 0, 2, NOW(), NOW()),
(@q2_first+3, 'font-color', 0, 3, NOW(), NOW()),
(@q2_first+3, 'foreground', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q2_first+4, '.', 1, 1, NOW(), NOW()),
(@q2_first+4, '#', 0, 2, NOW(), NOW()),
(@q2_first+4, '@', 0, 3, NOW(), NOW()),
(@q2_first+4, '*', 0, 4, NOW(), NOW());

INSERT INTO user_quiz (user_id, quiz_id, attempt_number, status, total_score, max_score, percentage, is_passed, start_at, completed_at, created_at, updated_at)
VALUES (@user_id, @quiz2_id, 1, 'completed', 85, 100, 85, 1, NOW(), NOW(), NOW(), NOW());
SET @uq2_id = LAST_INSERT_ID();

INSERT INTO user_answer (user_quiz_id, quiz_question_id, quiz_answer_id, is_correct, score, created_at, updated_at)
SELECT @uq2_id, qq.id, qa.id, 1, qq.point, NOW(), NOW()
FROM quiz_question qq
JOIN question_answer qa ON qa.quiz_question_id = qq.id AND qa.is_correct = 1
WHERE qq.quiz_id = @quiz2_id;

-- ===================== BAB 3 =====================
INSERT INTO sections (class_id, no, title, created_at, updated_at, updated_by)
VALUES (@class_id, 3, 'Bab 3 - JavaScript Dasar', NOW(), NOW(), @user_id);
SET @section3_id = LAST_INSERT_ID();

INSERT INTO videos (section_id, sort, title, video_url, content, created_at, updated_at) VALUES
(@section3_id, 1, 'Video 1 - Variabel JavaScript', 'https://example.com/video-bab3-1', '<p>var, let, const.</p>', NOW(), NOW()),
(@section3_id, 2, 'Video 2 - Fungsi JavaScript', 'https://example.com/video-bab3-2', '<p>Deklarasi dan pemanggilan fungsi.</p>', NOW(), NOW());

INSERT INTO quiz (section_id, title, description, passing_score, duration, max_attempts, created_at, updated_at)
VALUES (@section3_id, 'Kuis Bab 3 - JavaScript Dasar', 'Kuis untuk menguji pemahaman Bab 3', 70, 30, 3, NOW(), NOW());
SET @quiz3_id = LAST_INSERT_ID();

INSERT INTO quiz_question (quiz_id, question, point, type, sort, created_at, updated_at) VALUES
(@quiz3_id, 'Keyword untuk variabel modern adalah?', 20, 'pilihan_ganda', 1, NOW(), NOW()),
(@quiz3_id, 'Tipe data untuk teks adalah?', 20, 'pilihan_ganda', 2, NOW(), NOW()),
(@quiz3_id, 'Operator penjumlahan adalah?', 20, 'pilihan_ganda', 3, NOW(), NOW()),
(@quiz3_id, 'Cara menampilkan alert adalah?', 20, 'pilihan_ganda', 4, NOW(), NOW()),
(@quiz3_id, 'Fungsi digunakan untuk?', 20, 'pilihan_ganda', 5, NOW(), NOW());
SET @q3_first = LAST_INSERT_ID();

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q3_first, 'let / const', 1, 1, NOW(), NOW()),
(@q3_first, 'var only', 0, 2, NOW(), NOW()),
(@q3_first, 'int', 0, 3, NOW(), NOW()),
(@q3_first, 'string', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q3_first+1, 'string', 1, 1, NOW(), NOW()),
(@q3_first+1, 'number', 0, 2, NOW(), NOW()),
(@q3_first+1, 'boolean', 0, 3, NOW(), NOW()),
(@q3_first+1, 'object', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q3_first+2, '+', 1, 1, NOW(), NOW()),
(@q3_first+2, '-', 0, 2, NOW(), NOW()),
(@q3_first+2, '*', 0, 3, NOW(), NOW()),
(@q3_first+2, '/', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q3_first+3, 'alert()', 1, 1, NOW(), NOW()),
(@q3_first+3, 'console.log()', 0, 2, NOW(), NOW()),
(@q3_first+3, 'prompt()', 0, 3, NOW(), NOW()),
(@q3_first+3, 'confirm()', 0, 4, NOW(), NOW());

INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at, updated_at) VALUES
(@q3_first+4, 'Mengelompokkan kode', 1, 1, NOW(), NOW()),
(@q3_first+4, 'Menyimpan data', 0, 2, NOW(), NOW()),
(@q3_first+4, 'Menghapus file', 0, 3, NOW(), NOW()),
(@q3_first+4, 'Mengubah CSS', 0, 4, NOW(), NOW());

INSERT INTO user_quiz (user_id, quiz_id, attempt_number, status, total_score, max_score, percentage, is_passed, start_at, completed_at, created_at, updated_at)
VALUES (@user_id, @quiz3_id, 1, 'completed', 95, 100, 95, 1, NOW(), NOW(), NOW(), NOW());
SET @uq3_id = LAST_INSERT_ID();

INSERT INTO user_answer (user_quiz_id, quiz_question_id, quiz_answer_id, is_correct, score, created_at, updated_at)
SELECT @uq3_id, qq.id, qa.id, 1, qq.point, NOW(), NOW()
FROM quiz_question qq
JOIN question_answer qa ON qa.quiz_question_id = qq.id AND qa.is_correct = 1
WHERE qq.quiz_id = @quiz3_id;

-- Enrollment complete
INSERT INTO enrollments (user_id, class_id, status, created_at, updated_by)
VALUES (@user_id, @class_id, 'complete', UNIX_TIMESTAMP(), 1);

-- Progress video complete
INSERT INTO progress (user_id, video_id, status, created_at)
SELECT @user_id, v.id, 'complete', NOW()
FROM videos v
JOIN sections s ON s.id = v.section_id
WHERE s.class_id = @class_id;

COMMIT;
