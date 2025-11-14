<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header <?= $attempt->is_passed ? 'bg-success' : 'bg-danger' ?> text-white text-center">
                    <h4 class="mb-0">
                        <i class="mdi <?= $attempt->is_passed ? 'mdi-check-circle' : 'mdi-close-circle' ?>"></i>
                        <?= $attempt->is_passed ? 'Selamat! Anda Lulus' : 'Belum Lulus' ?>
                    </h4>
                </div>
                <div class="card-body text-center">
                    <h2 class="display-3 mb-4"><?= number_format($attempt->percentage, 1) ?>%</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Total Nilai</h6>
                                    <h4><?= $attempt->total_score ?> / <?= $attempt->max_score ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Passing Score</h6>
                                    <h4><?= $attempt->passing_score ?>%</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Status</h6>
                                    <h4>
                                        <?= $attempt->is_passed ? 
                                            '<span class="text-success">LULUS</span>' : 
                                            '<span class="text-danger">GAGAL</span>' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="<?= site_url('course') ?>" class="btn btn-primary btn-lg">
                        <i class="mdi mdi-home"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>