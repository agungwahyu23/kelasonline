<main>
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="card-title mb-0"><?= $title ?></h4>
                            <p class="text-muted">Quiz: <?= $quiz->title ?></p>
                        </div>
                        <div>
                            <a href="<?= site_url('quiz') ?>" class="btn btn-light btn-sm mr-2">
                                <i class="mdi mdi-arrow-left"></i> Kembali ke Quiz
                            </a>
                            
                            <?php if(can('create.quiz_question')): ?>
                                <a href="<?= site_url('quiz_question/create/' . $quiz->id) ?>" class="btn btn-primary btn-sm">
                                    <i class="mdi mdi-plus"></i> Tambah Pertanyaan
                                </a>
                            <?php endif ?>
                        </div>
                    </div>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pertanyaan</th>
                                    <th>Tipe</th>
                                    <th>Point</th>
                                    <th>Jumlah Jawaban</th>
                                    <th>Urutan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($questions)): ?>
                                    <?php $no = 1; foreach ($questions as $question): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $question->question ?></td>
                                            <td>
                                                <?php
                                                $type_badge = [
                                                    'pilihan_ganda' => '<span class="badge badge-primary">Pilihan Ganda</span>',
                                                    'multi_select' => '<span class="badge badge-info">Multi Select</span>',
                                                    'essay' => '<span class="badge badge-success">Essay</span>'
                                                ];
                                                echo $type_badge[$question->type];
                                                ?>
                                            </td>
                                            <td><?= $question->point ?></td>
                                            <td><?= $question->total_answers ?></td>
                                            <td><?= $question->sort ?></td>
                                            <td>
                                                <a href="<?= site_url('quiz_question/edit/' . $question->id) ?>" 
                                                   class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>
                                                <a href="<?= site_url('quiz_question/delete/' . $question->id) ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Yakin ingin menghapus pertanyaan ini?')">
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada pertanyaan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>