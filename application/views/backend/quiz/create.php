<main>
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><?= $title ?></h4>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <form class="form-sample" method="post" 
                          action="<?= $mode == 'create' ? base_url('quiz/store') : base_url('quiz/update/' . $quiz->id) ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Pilih Kelas <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="class_id" id="class_id" required>
                                            <option value="">-- Pilih Kelas --</option>
                                            <?php foreach ($classes as $class): ?>
                                                <option value="<?= $class->id ?>" 
                                                    <?= (isset($quiz) && $quiz->class_id == $class->id) ? 'selected' : '' ?>>
                                                    <?= $class->title ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Pilih Section <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="section_id" id="section_id" required>
                                            <option value="">-- Pilih Section --</option>
                                            <?php if (isset($sections)): ?>
                                                <?php foreach ($sections as $section): ?>
                                                    <option value="<?= $section->id ?>" 
                                                        <?= (isset($quiz) && $quiz->section_id == $section->id) ? 'selected' : '' ?>>
                                                        <?= $section->title ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Judul Quiz <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="title" 
                                               value="<?= isset($quiz) ? $quiz->title : '' ?>" 
                                               placeholder="Masukkan judul quiz" required/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Urutan <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" name="sort" id="sort"
                                               value="<?= isset($quiz) ? $quiz->sort : '' ?>" 
                                               placeholder="Urutan quiz dalam section" min="1" required/>
                                        <small class="form-text text-muted">Urutan quiz dalam section</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Deskripsi</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" name="description" rows="4" 
                                                  placeholder="Deskripsi quiz (opsional)"><?= isset($quiz) ? $quiz->description : '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Passing Score (%) <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" name="passing_score" 
                                               value="<?= isset($quiz) ? $quiz->passing_score : '70' ?>" 
                                               placeholder="70" min="0" max="100" step="0.01" required/>
                                        <small class="form-text text-muted">Nilai minimum untuk lulus (0-100)</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Durasi (Menit)</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" name="duration" 
                                               value="<?= isset($quiz) ? $quiz->duration : '' ?>" 
                                               placeholder="Kosongkan untuk unlimited" min="1"/>
                                        <small class="form-text text-muted">Kosongkan untuk unlimited</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Maksimal Percobaan</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" name="max_attempts" 
                                               value="<?= isset($quiz) ? $quiz->max_attempts : '3' ?>" 
                                               placeholder="3" min="1"/>
                                        <small class="form-text text-muted">Kosongkan untuk unlimited</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="mdi mdi-content-save"></i> Simpan
                        </button>
                        <a href="<?= site_url('quiz') ?>" class="btn btn-light">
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
    // Load sections ketika class dipilih
    $('#class_id').change(function() {
        var class_id = $(this).val();
        
        if (class_id) {
            $.ajax({
                url: '<?= base_url('quiz/get_sections/') ?>' + class_id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#section_id').empty();
                    $('#section_id').append('<option value="">-- Pilih Section --</option>');
                    
                    $.each(data, function(key, section) {
                        $('#section_id').append(
                            '<option value="' + section.id + '">' + section.title + '</option>'
                        );
                    });
                }
            });
        } else {
            $('#section_id').empty();
            $('#section_id').append('<option value="">-- Pilih Section --</option>');
        }
    });

    // Auto-fill sort number ketika section dipilih (untuk create mode)
    <?php if ($mode == 'create'): ?>
    $('#section_id').change(function() {
        var section_id = $(this).val();
        
        if (section_id && !$('#sort').val()) {
            $.ajax({
                url: '<?= base_url('quiz/get_next_sort/') ?>' + section_id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#sort').val(data.next_sort);
                }
            });
        }
    });
    <?php endif; ?>
});
</script>