<?php
/**
 * Test Data Seeder untuk Menu Sertifikat
 * Jalankan: php insert_test_data.php
 */

// Konfigurasi database
$db_config = array(
    'host' => 'localhost',
    'user' => 'root',
    'password' => 'd3v3lopm3nt',
    'database' => 'elearning'
);

// Koneksi database
$conn = new mysqli($db_config['host'], $db_config['user'], $db_config['password'], $db_config['database']);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error . "\n");
}

$conn->set_charset("utf8mb4");
echo "✓ Database connected\n\n";

try {
    $conn->begin_transaction();

    // 1. Insert user baru (student)
    $user_name = 'Student Testing 2';
    $user_email = 'studenttest2@demo.com';
    $user_phone = '081234567891';
    $now = date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO users (name, username, password, role_id, email, phone, gender, is_active, created_at) 
            VALUES ('$user_name', '$user_email', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', '16', '$user_email', '$user_phone', 'L', '1', '$now')";
    $conn->query($sql);
    $user_id = $conn->insert_id;
    echo "✓ User created: ID {$user_id}\n";

    // Insert user_roles
    $sql = "INSERT INTO user_roles (user_id, role_id) VALUES ($user_id, 16)";
    $conn->query($sql);
    echo "✓ User role assigned\n";

    // 2. Insert kelas baru
    $class_title = 'Kelas Testing Sertifikat';
    $class_desc = 'Kelas untuk testing menu sertifikat';
    
    $sql = "INSERT INTO classes (category_id, title, description, price, status, created_at) 
            VALUES (1, '$class_title', '$class_desc', 1000, 'PUBLISH', '$now')";
    $conn->query($sql);
    $class_id = $conn->insert_id;
    echo "✓ Class created: ID {$class_id}\n";

    // 3. Insert section
    $section_title = 'Materi Testing Sertifikat';
    $sql = "INSERT INTO sections (class_id, no, title, created_at) 
            VALUES ($class_id, 1, '$section_title', '$now')";
    $conn->query($sql);
    $section_id = $conn->insert_id;
    echo "✓ Section created: ID {$section_id}\n";

    // 4. Insert video
    $video_title = 'Video Testing Sertifikat 1';
    $video_content = 'Materi dummy untuk testing sertifikat. Konten pembelajaran untuk testing menu sertifikat.';
    
    $sql = "INSERT INTO videos (section_id, sort, title, content, created_at) 
            VALUES ($section_id, 1, '$video_title', '<p>$video_content</p>', '$now')";
    $conn->query($sql);
    echo "✓ Video created\n";

    // 5. Insert quiz
    $quiz_title = 'Kuis Testing Sertifikat';
    $sql = "INSERT INTO quiz (section_id, title, passing_score, duration, max_attempts, created_at) 
            VALUES ($section_id, '$quiz_title', 70, 30, 3, '$now')";
    $conn->query($sql);
    $quiz_id = $conn->insert_id;
    echo "✓ Quiz created: ID {$quiz_id}\n";

    // 6. Insert quiz questions
    $questions = array(
        'Apa itu testing sertifikat?',
        'Berapa skor minimal untuk lulus?',
        'Siapa yang bisa mendapat sertifikat?',
        'Berapa lama waktu testing?',
        'Apakah bisa retry testing?'
    );
    
    $question_ids = array();
    foreach ($questions as $idx => $question) {
        $q = $conn->real_escape_string($question);
        $sql = "INSERT INTO quiz_question (quiz_id, question, point, type, sort, created_at) 
                VALUES ($quiz_id, '$q', 20, 'pilihan_ganda', " . ($idx + 1) . ", '$now')";
        $conn->query($sql);
        $question_ids[] = $conn->insert_id;
    }
    echo "✓ Quiz questions created: " . count($question_ids) . " soal\n";

    // 7. Insert answers
    $answers = array(
        array('Proses validasi pembelajaran', 1),
        array('Proses penghapusan data', 0),
        array('70 poin', 1),
        array('50 poin', 0),
        array('Siswa yang telah menyelesaikan kelas', 1),
        array('Semua pengguna', 0),
        array('30 menit', 1),
        array('1 jam', 0),
        array('Ya, maksimal 3 kali', 1),
        array('Tidak, hanya sekali', 0)
    );

    $answer_idx = 0;
    foreach ($question_ids as $q_id) {
        for ($i = 0; $i < 2; $i++) {
            $ans = $conn->real_escape_string($answers[$answer_idx][0]);
            $is_correct = $answers[$answer_idx][1];
            $sql = "INSERT INTO question_answer (quiz_question_id, answer, is_correct, sort, created_at) 
                    VALUES ($q_id, '$ans', $is_correct, " . ($i + 1) . ", '$now')";
            $conn->query($sql);
            $answer_idx++;
        }
    }
    echo "✓ Answers created\n";

    // 8. Insert enrollment
    $unix_time = time();
    $sql = "INSERT INTO enrollments (user_id, class_id, status, created_at) 
            VALUES ($user_id, $class_id, 'complete', $unix_time)";
    $conn->query($sql);
    echo "✓ Enrollment created\n";

    // 9. Insert user_quiz dengan nilai 85
    $sql = "INSERT INTO user_quiz (user_id, quiz_id, attempt_number, status, total_score, max_score, percentage, is_passed, completed_at, created_at) 
            VALUES ($user_id, $quiz_id, 1, 'completed', 85, 100, 85, 1, '$now', '$now')";
    $conn->query($sql);
    echo "✓ User quiz score recorded: 85/100\n";

    // 10. Insert certificate
    $cert_code = 'CERT-' . date('YmdHis') . '-' . $user_id;
    $sql = "INSERT INTO certificates (user_id, class_id, certificate_code, score, created_at) 
            VALUES ($user_id, $class_id, '$cert_code', 85, '$now')";
    $conn->query($sql);
    echo "✓ Certificate created: {$cert_code}\n";

    $conn->commit();
    echo "\n✅ Semua data dummy berhasil dibuat!\n";
    echo "=========================================\n";
    echo "User ID: {$user_id}\n";
    echo "Email: {$user_email}\n";
    echo "Password: (SHA1) f7c3bc1d808e04732adf679965ccc34ca7ae3441\n";
    echo "Class ID: {$class_id}\n";
    echo "Quiz ID: {$quiz_id}\n";
    echo "Certificate Code: {$cert_code}\n";
    echo "Score: 85/100\n";
    echo "=========================================\n";

} catch (Exception $e) {
    $conn->rollback();
    echo "❌ Error: " . $e->getMessage() . "\n";
} finally {
    $conn->close();
}
?>
