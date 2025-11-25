<div class="content-wrapper">
    <div class="quiz-container">
        <!-- Timer (jika ada durasi) -->
        <?php if ($time_remaining !== null): ?>
            <div class="timer" id="timer">
                <i class="mdi mdi-clock-outline"></i>
                <strong>Waktu Tersisa:</strong>
                <span id="timeDisplay">--:--</span>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Sidebar: Navigation Soal -->
            <div class="col-md-3">
                <div class="card sticky-top" style="top: 80px;">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Navigasi Soal</h6>
                    </div>
                    <div class="card-body">
                        <div class="question-nav" id="questionNav">
                            <?php for ($i = 1; $i <= $total_questions; $i++): ?>
                                <?php 
                                $question_id = $questions[$i-1]['id'];
                                $is_answered = isset($answered_questions[$question_id]);
                                $is_active = ($i == $current_no);
                                ?>
                                <div class="question-nav-item <?= $is_active ? 'active' : '' ?> <?= $is_answered ? 'answered' : '' ?>"
                                     data-no="<?= $i ?>"
                                     onclick="goToQuestion(<?= $i ?>)">
                                    <?= $i ?>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <hr>

                        <div class="text-center">
                            <p class="mb-2">
                                <small>
                                    <span class="badge badge-success">Hijau</span> = Terjawab<br>
                                    <span class="badge badge-primary">Biru</span> = Soal Aktif
                                </small>
                            </p>
                            
                            <button type="button" class="btn btn-success btn-block" onclick="confirmSubmit()">
                                <i class="mdi mdi-check-circle"></i> Selesai & Kirim
                            </button>
                            
                            <a href="<?= site_url("course/learn/$class_id/$section_id/quiz/$quiz->id") ?>" 
                               class="btn btn-outline-secondary btn-block"
                               onclick="return confirm('Yakin ingin keluar? Jawaban akan disimpan.')">
                                <i class="mdi mdi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main: Soal & Jawaban -->
            <div class="col-md-9">
                <?php 
                $current_question = $questions[$current_no - 1];
                $question_id = $current_question['id'];
                $user_selected = $answered_questions[$question_id] ?? [];
                ?>

                <div class="card">
                    <div class="card-header">
                        <h5>Soal No. <?= $current_no ?> dari <?= $total_questions ?></h5>
                        <small class="text-muted">
                            <?php 
                            $type_labels = [
                                'pilihan_ganda' => 'Pilihan Ganda',
                                'multi_select' => 'Pilihan Ganda (Jawaban bisa lebih dari 1)',
                                'essay' => 'Essay'
                            ];
                            echo $type_labels[$current_question['type']];
                            ?> | Bobot: <?= $current_question['point'] ?> poin
                        </small>
                    </div>
                    
                    <div class="card-body">
                        <!-- Pertanyaan -->
                        <div class="mb-4">
                            <h6><?= nl2br(htmlspecialchars($current_question['question'])) ?></h6>
                        </div>

                        <!-- Pilihan Jawaban -->
                        <?php if ($current_question['type'] == 'pilihan_ganda'): ?>
                            <!-- Radio Button -->
                            <?php foreach ($current_question['answers'] as $idx => $answer): ?>
                                <div class="answer-option <?= in_array($answer['id'], $user_selected) ? 'selected' : '' ?>"
                                     onclick="selectAnswer(<?= $answer['id'] ?>, 'radio')">
                                    <input type="radio" 
                                           name="answer" 
                                           value="<?= $answer['id'] ?>"
                                           id="answer_<?= $answer['id'] ?>"
                                           <?= in_array($answer['id'], $user_selected) ? 'checked' : '' ?>
                                           style="display: none;">
                                    <label for="answer_<?= $answer['id'] ?>" style="cursor: pointer; width: 100%; margin: 0;">
                                        <strong><?= chr(65 + $idx) ?>.</strong> <?= htmlspecialchars($answer['answer']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>

                        <?php elseif ($current_question['type'] == 'multi_select'): ?>
                            <!-- Checkbox -->
                            <?php foreach ($current_question['answers'] as $idx => $answer): ?>
                                <div class="answer-option <?= in_array($answer['id'], $user_selected) ? 'selected' : '' ?>"
                                     onclick="selectAnswer(<?= $answer['id'] ?>, 'checkbox')">
                                    <input type="checkbox" 
                                           name="answer[]" 
                                           value="<?= $answer['id'] ?>"
                                           id="answer_<?= $answer['id'] ?>"
                                           <?= in_array($answer['id'], $user_selected) ? 'checked' : '' ?>
                                           style="display: none;">
                                    <label for="answer_<?= $answer['id'] ?>" style="cursor: pointer; width: 100%; margin: 0;">
                                        <strong><?= chr(65 + $idx) ?>.</strong> <?= htmlspecialchars($answer['answer']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>

                        <?php elseif ($current_question['type'] == 'essay'): ?>
                            <!-- Essay -->
                            <textarea class="form-control" rows="8" placeholder="Tulis jawaban Anda di sini..."></textarea>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <!-- Previous Button -->
                            <?php if ($current_no > 1): ?>
                                <button type="button" class="btn btn-outline-primary" onclick="goToQuestion(<?= $current_no - 1 ?>)">
                                    <i class="mdi mdi-arrow-left"></i> Sebelumnya
                                </button>
                            <?php else: ?>
                                <div></div>
                            <?php endif; ?>

                            <!-- Save Indicator -->
                            <small class="text-success" id="saveIndicator" style="display: none;">
                                <i class="mdi mdi-check-circle"></i> <strong>Tersimpan</strong>
                            </small>

                            <!-- Next Button -->
                            <?php if ($current_no < $total_questions): ?>
                                <button type="button" class="btn btn-primary" onclick="goToQuestion(<?= $current_no + 1 ?>)">
                                    Selanjutnya <i class="mdi mdi-arrow-right"></i>
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-success" onclick="confirmSubmit()">
                                    <i class="mdi mdi-check-circle"></i> Selesai
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const attemptId = <?= $attempt_id ?>;
const questionId = <?= $question_id ?>;
const quizType = '<?= $current_question['type'] ?>';
const classId = <?= $class_id ?>;
const sectionId = <?= $section_id ?>;
const timeRemaining = <?= $time_remaining ?? 'null' ?>;

// Navigate to question
let isNavigating = false; // Flag untuk navigasi internal

// Navigate to question
function goToQuestion(no) {
    isNavigating = true; // Set flag sebelum navigate
    // Save current answer first
    saveCurrentAnswer();
    
    // Navigate
    const url = `<?= site_url('quiz/take/' . $quiz->id) ?>?class=${classId}&section=${sectionId}&no=${no}`;
    window.location.href = url;
}

// Select answer
function selectAnswer(answerId, type) {
    if (type === 'radio') {
        // Unselect all
        document.querySelectorAll('.answer-option').forEach(el => el.classList.remove('selected'));
        document.querySelectorAll('input[name="answer"]').forEach(el => el.checked = false);
        
        // Select clicked
        event.currentTarget.classList.add('selected');
        document.getElementById('answer_' + answerId).checked = true;
    } else {
        // Toggle checkbox
        const checkbox = document.getElementById('answer_' + answerId);
        checkbox.checked = !checkbox.checked;
        event.currentTarget.classList.toggle('selected');
    }

    // Show save indicator
    showSaveIndicator();
    
    // Auto save
    saveCurrentAnswer();
}

// Show save indicator
function showSaveIndicator() {
    const indicator = document.getElementById('saveIndicator');
    indicator.style.display = 'inline-block';
    setTimeout(() => {
        indicator.style.display = 'none';
    }, 2000);
}

// Save current answer
function saveCurrentAnswer() {
    let answerIds = [];
    
    if (quizType === 'pilihan_ganda') {
        const selected = document.querySelector('input[name="answer"]:checked');
        if (selected) {
            answerIds = [parseInt(selected.value)];
        }
    } else if (quizType === 'multi_select') {
        const selected = document.querySelectorAll('input[name="answer[]"]:checked');
        answerIds = Array.from(selected).map(el => parseInt(el.value));
    }
    
    if (answerIds.length > 0) {
        $.ajax({
            url: '<?= site_url('quiz/save_answer') ?>',
            type: 'POST',
            data: {
                user_quiz_id: attemptId,
                question_id: questionId,
                answer_ids: answerIds,
                <?= $this->security->get_csrf_token_name() ?>: '<?= $this->security->get_csrf_hash() ?>'
            },
            success: function(response) {
                console.log('Jawaban tersimpan');

                // Update navigasi soal (tandai sebagai answered)
                const navItem = document.querySelector(`.question-nav-item[data-no="${<?= $current_no ?>}"]`);
                if (navItem && !navItem.classList.contains('answered')) {
                    navItem.classList.add('answered');
                }
            }
        });
    }
}

// Confirm submit
function confirmSubmit() {
    const answered = document.querySelectorAll('.question-nav-item.answered').length;
    const total = <?= $total_questions ?>;
    const unanswered = total - answered;
    
    let message = `📊 Progress: ${answered} dari ${total} soal terjawab\n\n`;
    
    if (unanswered > 0) {
        message += `⚠️ Masih ada ${unanswered} soal yang belum dijawab.\n\n`;
    }

    message += '✅ Yakin ingin menyelesaikan dan mengirim quiz?';
    
    if (confirm(message)) {
        isNavigating = true; // Set flag sebelum submit
        window.location.href = '<?= site_url('quiz/submit/' . $attempt_id) ?>';
    }
}

// Timer countdown
<?php if ($time_remaining !== null): ?>
let timeLeft = timeRemaining;

function updateTimer() {
    if (timeLeft <= 0) {
        isNavigating = true; // Set flag sebelum auto-submit
        alert('Waktu habis! Quiz akan otomatis tersubmit.');
        window.location.href = '<?= site_url('quiz/submit/' . $attempt_id) ?>';
        return;
    }
    
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    document.getElementById('timeDisplay').textContent = 
        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    const timerEl = document.getElementById('timer');
    if (timeLeft < 60) {
        timerEl.classList.add('danger');
    } else if (timeLeft < 300) {
        timerEl.classList.add('warning');
    }
    
    timeLeft--;
}

updateTimer();
setInterval(updateTimer, 1000);
<?php endif; ?>

// Prevent accidental page close
window.addEventListener('beforeunload', function(e) {
    // Jika sedang navigasi internal (prev/next/submit), jangan tampilkan warning
    if (isNavigating) {
        return undefined;
    }

    e.preventDefault();
    e.returnValue = 'Yakin ingin meninggalkan halaman?';
    return 'Yakin ingin meninggalkan halaman?';
});

// Handle link "Kembali" juga
document.addEventListener('DOMContentLoaded', function() {
    const backLink = document.querySelector('a[href*="course/learn"]');
    if (backLink) {
        backLink.addEventListener('click', function(e) {
            if (!confirm('Yakin keluar? Jawaban sudah tersimpan otomatis.')) {
                e.preventDefault();
            } else {
                isNavigating = true; // Set flag saat klik kembali
            }
        });
    }
});
</script>