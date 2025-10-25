<main>
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><?= $title ?></h4>
                    <p class="text-muted">Quiz: <?= $quiz->title ?></p>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <form class="form-sample" method="post" action="<?= base_url('quiz_question/update/' . $question->id) ?>" id="questionForm">
                        
                        <!-- SECTION ATAS: PERTANYAAN -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Informasi Pertanyaan</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group row">
                                            <label class="col-sm-12 col-form-label">Pertanyaan <span class="text-danger">*</span></label>
                                            <div class="col-sm-12">
                                                <textarea class="form-control" name="question" rows="3" 
                                                          placeholder="Masukkan pertanyaan" required><?= set_value('question', $question->question) ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group row">
                                            <label class="col-sm-12 col-form-label">Tipe Soal <span class="text-danger">*</span></label>
                                            <div class="col-sm-12">
                                                <select class="form-control" name="type" id="questionType" required>
                                                    <option value="">-- Pilih Tipe --</option>
                                                    <option value="pilihan_ganda" <?= set_select('type', 'pilihan_ganda', $question->type == 'pilihan_ganda') ?>>Pilihan Ganda</option>
                                                    <option value="multi_select" <?= set_select('type', 'multi_select', $question->type == 'multi_select') ?>>Multi Select</option>
                                                    <option value="essay" <?= set_select('type', 'essay', $question->type == 'essay') ?>>Essay</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group row">
                                            <label class="col-sm-12 col-form-label">Point <span class="text-danger">*</span></label>
                                            <div class="col-sm-12">
                                                <input type="number" class="form-control" name="point" 
                                                       value="<?= set_value('point', $question->point) ?>" 
                                                       step="0.01" min="0.01" required/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group row">
                                            <label class="col-sm-12 col-form-label">Urutan <span class="text-danger">*</span></label>
                                            <div class="col-sm-12">
                                                <input type="number" class="form-control" name="sort" id="sortNumber"
                                                       value="<?= set_value('sort', $question->sort) ?>" min="1" required/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION BAWAH: PILIHAN JAWABAN -->
                        <div class="card mb-4" id="answersSection" style="display: none;">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">Pilihan Jawaban</h5>
                                <small id="answerTypeInfo"></small>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="answersTable">
                                        <thead>
                                            <tr>
                                                <th width="5%">No</th>
                                                <th width="70%">Jawaban</th>
                                                <th width="15%" class="text-center" id="correctHeader">Jawaban Benar</th>
                                                <th width="10%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="answersBody">
                                            <!-- Rows akan ditambahkan via JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                                <button type="button" class="btn btn-info btn-sm mt-2" id="addAnswerBtn">
                                    <i class="mdi mdi-plus"></i> Tambah Jawaban
                                </button>
                            </div>
                        </div>

                        <!-- ESSAY INFO -->
                        <div class="card mb-4" id="essaySection" style="display: none;">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Informasi</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">
                                    <i class="mdi mdi-information"></i> 
                                    Untuk soal essay, siswa akan mengisi jawaban dalam bentuk text panjang. 
                                    Penilaian essay dilakukan secara manual oleh admin.
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="mdi mdi-content-save"></i> Update
                        </button>
                        <a href="<?= site_url('quiz_question/index/' . $quiz->id) ?>" class="btn btn-light">
                            <i class="mdi mdi-close"></i> Batal
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
$(document).ready(function() {
    let answerCounter = 0;
    let currentType = '<?= $question->type ?>';
    let existingAnswers = <?= json_encode($answers) ?>;
    
    initializeForm();

    function initializeForm() {
        if (currentType === 'pilihan_ganda') {
            showAnswersSection('radio', 'Pilih SATU jawaban yang benar');
            loadExistingAnswers();
        } else if (currentType === 'multi_select') {
            showAnswersSection('checkbox', 'Pilih jawaban yang benar (bisa lebih dari satu)');
            loadExistingAnswers();
        } else if (currentType === 'essay') {
            $('#answersSection').hide();
            $('#essaySection').show();
        }
    }

    // Handle question type change
    $('#questionType').change(function() {
        currentType = $(this).val();
        answerCounter = 0;
        $('#answersBody').empty();

        if (currentType === 'pilihan_ganda') {
            showAnswersSection('radio', 'Pilih SATU jawaban yang benar');
            loadExistingAnswers();
        } else if (currentType === 'multi_select') {
            showAnswersSection('checkbox', 'Pilih jawaban yang benar (bisa lebih dari satu)');
            loadExistingAnswers();
        } else if (currentType === 'essay') {
            $('#answersSection').hide();
            $('#essaySection').show();
        } else {
            $('#answersSection').hide();
            $('#essaySection').hide();
        }
    });

    // Load existing answers
    function loadExistingAnswers() {
        if (existingAnswers && existingAnswers.length > 0) {
            existingAnswers.forEach(function(answer) {
                addAnswerRow(answer.answer, answer.is_correct == 1);
            });
        } else {
            addAnswerRow();
            addAnswerRow();
        }
    }

    // Show answers section
    function showAnswersSection(inputType, infoText) {
        $('#answersSection').show();
        $('#essaySection').hide();
        $('#answerTypeInfo').text(infoText);
        
        if (inputType === 'radio') {
            $('#correctHeader').html('Jawaban Benar<br><small>(Pilih 1)</small>');
        } else {
            $('#correctHeader').html('Jawaban Benar<br><small>(Bisa > 1)</small>');
        }
    }

    // Add answer row
    $('#addAnswerBtn').click(function() {
        addAnswerRow();
    });

    function addAnswerRow(answerText = '', isCorrect = false) {
        answerCounter++;
        let inputType = currentType === 'pilihan_ganda' ? 'radio' : 'checkbox';
        let inputName = currentType === 'pilihan_ganda' ? 'correct_answers' : 'correct_answers[]';
        let checked = isCorrect ? 'checked' : '';
        
        let row = `
            <tr>
                <td class="text-center">${answerCounter}</td>
                <td>
                    <input type="text" class="form-control" name="answers[]" 
                           value="${answerText}" placeholder="Masukkan jawaban ${answerCounter}" required/>
                </td>
                <td class="text-center">
                    <div class="form-check form-check-inline">
                        <input type="${inputType}" class="form-check-input" 
                               name="${inputName}" value="${answerCounter - 1}" ${checked}/>
                    </div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeAnswerBtn">
                        Hapus
                    </button>
                </td>
            </tr>
        `;
        
        $('#answersBody').append(row);
        updateRowNumbers();
    }

    // Remove answer row
    $(document).on('click', '.removeAnswerBtn', function() {
        if ($('#answersBody tr').length > 2) {
            $(this).closest('tr').remove();
            updateRowNumbers();
        } else {
            alert('Minimal harus ada 2 pilihan jawaban');
        }
    });

    // Update row numbers after delete
    function updateRowNumbers() {
        $('#answersBody tr').each(function(index) {
            $(this).find('td:first').text(index + 1);
            $(this).find('input[name="answers[]"]').attr('placeholder', 'Masukkan jawaban ' + (index + 1));
            $(this).find('input[type="radio"], input[type="checkbox"]').val(index);
        });
    }

    // Form validation
    $('#questionForm').submit(function(e) {
        if (currentType === 'pilihan_ganda' || currentType === 'multi_select') {
            let answersCount = $('#answersBody tr').length;
            let checkedCount = $('#answersBody input[type="radio"]:checked, #answersBody input[type="checkbox"]:checked').length;
            
            if (answersCount < 2) {
                e.preventDefault();
                alert('Minimal harus ada 2 pilihan jawaban');
                return false;
            }
            
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Pilih minimal 1 jawaban yang benar');
                return false;
            }
            
            if (currentType === 'pilihan_ganda' && checkedCount > 1) {
                e.preventDefault();
                alert('Pilihan ganda hanya boleh memilih 1 jawaban benar');
                return false;
            }
        }
    });
});
</script>