<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seed extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Migration: Setup certificates_template table
     * Akses: http://localhost/kelasonline/seed/setup_certificates
     */
    public function setup_certificates()
    {
        try {
            // 1. Create certificates_template table
            $this->db->query("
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
            ");
            echo "✓ Table certificates_template created<br>";

            // 2. Add columns to certificates table jika belum ada
            $fields = $this->db->field_exists('template_id', 'certificates');
            if (!$fields) {
                $this->db->query("ALTER TABLE `certificates` ADD COLUMN `template_id` int DEFAULT 1 AFTER `template_path`");
                echo "✓ Column template_id added to certificates<br>";
            }

            $fields = $this->db->field_exists('updated_at', 'certificates');
            if (!$fields) {
                $this->db->query("ALTER TABLE `certificates` ADD COLUMN `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
                echo "✓ Column updated_at added to certificates<br>";
            }

            // 3. Insert default template
            $template_html = '<div style="border: 5px solid gold; padding: 40px; text-align: center; font-family: Arial, sans-serif; background-color: #f5f5dc; min-height: 600px; display: flex; flex-direction: column; justify-content: center;">
                <h1 style="color: #333; font-size: 48px; margin-bottom: 20px;">SERTIFIKAT</h1>
                <p style="color: #666; font-size: 16px; margin: 10px 0;">Diberikan kepada</p>
                <h2 style="color: #0066cc; font-size: 36px; margin: 20px 0; text-transform: uppercase;">{{STUDENT_NAME}}</h2>
                <p style="color: #666; font-size: 16px; margin: 20px 0;">Telah berhasil menyelesaikan kelas</p>
                <h3 style="color: #0066cc; font-size: 28px; margin: 20px 0;">{{CLASS_NAME}}</h3>
                <p style="color: #666; font-size: 14px; margin: 20px 0;">dengan nilai: <strong>{{SCORE}}/100</strong></p>
                <p style="color: #666; font-size: 12px; margin-top: 40px;">Tanggal: {{DATE}}</p>
                <p style="color: #666; font-size: 12px;">Nomor Sertifikat: {{CERTIFICATE_CODE}}</p>
            </div>';

            $template_data = array(
                'id' => 1,
                'name' => 'Template Standar',
                'description' => 'Template sertifikat standar',
                'template_html' => $template_html,
                'is_default' => 1,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->db->replace('certificates_template', $template_data);
            echo "✓ Default template inserted<br>";

            echo "<hr>";
            echo "<h3>✅ Setup certificates_template berhasil!</h3>";

        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage();
        }
    }

    /**
     * Seed data lengkap: banyak siswa, kelas, dan 1 siswa complete
     * Akses: http://localhost/kelasonline/seed/full_test_data
     */
    public function full_test_data()
    {
        try {
            $now = date('Y-m-d H:i:s');
            
            echo "<h3>🔄 Seeding Data...</h3>";

            // 1. Buat 5 siswa baru
            $student_ids = array();
            $student_names = array('Andi Wijaya', 'Budi Santoso', 'Citra Dewi', 'Dina Putri', 'Eka Prasetya');
            $student_emails = array('andi.wijaya@test.com', 'budi.santoso@test.com', 'citra.dewi@test.com', 'dina.putri@test.com', 'eka.prasetya@test.com');
            
            foreach ($student_names as $idx => $name) {
                $user_data = array(
                    'name' => $name,
                    'username' => $student_emails[$idx],
                    'password' => 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', // password: password
                    'role_id' => '16',
                    'email' => $student_emails[$idx],
                    'phone' => '0812' . (3450000 + $idx),
                    'gender' => ($idx % 2 == 0) ? 'P' : 'L',
                    'is_active' => '1',
                    'created_at' => $now
                );
                $this->db->insert('users', $user_data);
                $new_user_id = $this->db->insert_id();
                $student_ids[] = $new_user_id;
                
                // Insert user_roles
                $this->db->insert('user_roles', array('user_id' => $new_user_id, 'role_id' => 16));
            }
            echo "✓ 5 Siswa baru dibuat (ID: " . implode(', ', $student_ids) . ")<br>";

            // 2. Buat 3 kelas lengkap dengan materi dan kuis
            $class_data_list = array(
                array(
                    'title' => 'Web Development Dasar',
                    'desc' => 'Pelajari dasar-dasar pengembangan web dengan HTML, CSS, dan JavaScript',
                    'category' => 1
                ),
                array(
                    'title' => 'PHP & Database',
                    'desc' => 'Belajar PHP dan cara mengelola database MySQL untuk aplikasi web',
                    'category' => 1
                ),
                array(
                    'title' => 'React.js untuk Pemula',
                    'desc' => 'Pengenalan React.js dan cara membuat komponen interaktif',
                    'category' => 2
                )
            );

            $class_ids = array();
            foreach ($class_data_list as $cls) {
                $class_insert = array(
                    'category_id' => $cls['category'],
                    'title' => $cls['title'],
                    'description' => $cls['desc'],
                    'price' => 1000 + rand(500, 2500),
                    'status' => 'PUBLISH',
                    'created_at' => $now
                );
                $this->db->insert('classes', $class_insert);
                $class_id = $this->db->insert_id();
                $class_ids[] = $class_id;

                // 3. Buat 2 section per kelas
                for ($s = 1; $s <= 2; $s++) {
                    $section_insert = array(
                        'class_id' => $class_id,
                        'no' => $s,
                        'title' => 'Bab ' . $s . ' - ' . $cls['title'],
                        'created_at' => $now
                    );
                    $this->db->insert('sections', $section_insert);
                    $section_id = $this->db->insert_id();

                    // 4. Buat 2 video per section
                    for ($v = 1; $v <= 2; $v++) {
                        $video_insert = array(
                            'section_id' => $section_id,
                            'sort' => $v,
                            'title' => 'Video ' . $v . ' - ' . $cls['title'],
                            'content' => '<p>Konten video pembelajaran tentang ' . $cls['title'] . '. Material disajikan secara interaktif dan mudah dipahami.</p>',
                            'created_at' => $now
                        );
                        $this->db->insert('videos', $video_insert);
                    }

                    // 5. Buat 1 quiz per section
                    $quiz_insert = array(
                        'section_id' => $section_id,
                        'title' => 'Kuis Bab ' . $s . ' - ' . $cls['title'],
                        'passing_score' => 70,
                        'duration' => 30,
                        'max_attempts' => 3,
                        'created_at' => $now
                    );
                    $this->db->insert('quiz', $quiz_insert);
                    $quiz_id = $this->db->insert_id();

                    // 6. Buat 4 soal per quiz
                    $questions = array(
                        'Apa yang dimaksud dengan ' . $cls['title'] . '?',
                        'Siapa yang bisa menjadi ' . $cls['title'] . ' developer?',
                        'Berapa lama waktu untuk menguasai ' . $cls['title'] . '?',
                        'Tools apa yang diperlukan untuk ' . $cls['title'] . '?'
                    );

                    $question_ids = array();
                    foreach ($questions as $qidx => $q) {
                        $q_insert = array(
                            'quiz_id' => $quiz_id,
                            'question' => $q,
                            'point' => 25,
                            'type' => 'pilihan_ganda',
                            'sort' => $qidx + 1,
                            'created_at' => $now
                        );
                        $this->db->insert('quiz_question', $q_insert);
                        $question_ids[] = $this->db->insert_id();
                    }

                    // 7. Buat jawaban untuk setiap soal
                    foreach ($question_ids as $qid) {
                        $a_insert1 = array(
                            'quiz_question_id' => $qid,
                            'answer' => 'Jawaban Benar',
                            'is_correct' => 1,
                            'sort' => 1,
                            'created_at' => $now
                        );
                        $this->db->insert('question_answer', $a_insert1);

                        $a_insert2 = array(
                            'quiz_question_id' => $qid,
                            'answer' => 'Jawaban Salah',
                            'is_correct' => 0,
                            'sort' => 2,
                            'created_at' => $now
                        );
                        $this->db->insert('question_answer', $a_insert2);
                    }
                }
            }
            echo "✓ 3 Kelas lengkap dengan materi dan kuis dibuat<br>";

            // 8. Buat enrollment untuk semua siswa ke semua kelas
            foreach ($student_ids as $uid) {
                foreach ($class_ids as $cid) {
                    $enroll_insert = array(
                        'user_id' => $uid,
                        'class_id' => $cid,
                        'status' => 'active',
                        'created_at' => time()
                    );
                    $this->db->insert('enrollments', $enroll_insert);
                }
            }
            echo "✓ Semua siswa di-enroll ke semua kelas<br>";

            // 9. SPECIAL: Siswa pertama (Andi Wijaya) complete kelas pertama
            $complete_student_id = $student_ids[0];
            $complete_class_id = $class_ids[0];

            // Update enrollment ke complete
            $this->db->where('user_id', $complete_student_id);
            $this->db->where('class_id', $complete_class_id);
            $this->db->update('enrollments', array('status' => 'complete'));

            // Get semua quiz dari kelas pertama
            $quizzes = $this->db->select('q.id')
                                ->from('quiz q')
                                ->join('sections s', 's.id = q.section_id')
                                ->where('s.class_id', $complete_class_id)
                                ->get()->result();

            // Input nilai untuk setiap quiz
            $scores = array(80, 85, 88, 92);
            $idx_quiz = 0;
            foreach ($quizzes as $quiz) {
                $score = $scores[$idx_quiz % count($scores)];
                $user_quiz_insert = array(
                    'user_id' => $complete_student_id,
                    'quiz_id' => $quiz->id,
                    'attempt_number' => 1,
                    'status' => 'completed',
                    'total_score' => $score,
                    'max_score' => 100,
                    'percentage' => $score,
                    'is_passed' => ($score >= 70) ? 1 : 0,
                    'completed_at' => $now,
                    'created_at' => $now
                );
                $this->db->insert('user_quiz', $user_quiz_insert);
                $idx_quiz++;
            }
            echo "✓ Siswa 'Andi Wijaya' menyelesaikan kelas pertama dengan nilai bervariasi<br>";

            echo "<hr>";
            echo "<h3>✅ Seed data lengkap berhasil!</h3>";
            echo "<strong>Data yang dibuat:</strong><br>";
            echo "- 5 Siswa: " . implode(', ', $student_names) . "<br>";
            echo "- 3 Kelas lengkap dengan materi dan quiz<br>";
            echo "- Semua siswa sudah di-enroll ke semua kelas<br>";
            echo "- <span style='color:green;'><strong>Siswa 'Andi Wijaya' sudah menyelesaikan 'Web Development Dasar' - siap generate sertifikat!</strong></span><br>";
            echo "<br>";
            echo "<a href='" . base_url('admin/certificate_controller/generate') . "' class='btn btn-primary' target='_blank'>Ke Menu Generate Sertifikat →</a>";

        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage();
            echo "<br>Stack: " . $e->getTraceAsString();
        }
    }

    /**
     * Reset: Hapus semua seed data (opsional)
     * Akses: http://localhost/kelasonline/seed/reset_data
     */
    public function reset_data()
    {
        $this->db->query("DELETE FROM certificates WHERE id > 0");
        $this->db->query("DELETE FROM user_quiz WHERE id > 0");
        $this->db->query("DELETE FROM user_answer WHERE id > 0");
        $this->db->query("DELETE FROM question_answer WHERE id > 0");
        $this->db->query("DELETE FROM quiz_question WHERE id > 0");
        $this->db->query("DELETE FROM quiz WHERE id > 0");
        $this->db->query("DELETE FROM videos WHERE id > 0");
        $this->db->query("DELETE FROM sections WHERE id > 0");
        $this->db->query("DELETE FROM enrollments WHERE id > 0");
        $this->db->query("DELETE FROM classes WHERE id > 9");
        $this->db->query("DELETE FROM user_roles WHERE user_id > 9");
        $this->db->query("DELETE FROM users WHERE id > 9");
        
        echo "✅ Semua seed data berhasil direset!";
    }
}
?>

