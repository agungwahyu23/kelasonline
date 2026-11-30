<main>
    <section class="slider-area slider-area2">
        <div class="single-slider slider-height2">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-11 col-md-12">
                        <div class="hero__caption hero__caption2">
                            <h1>Sertifikat Saya</h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                                    <li class="breadcrumb-item active">Sertifikat Saya</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="courses-area section-padding40 fix" style="padding-top: 120px;">
        <div class="container">
            <?php if (empty($certificates)): ?>
                <div class="alert alert-info">Belum ada sertifikat yang di-assign ke Anda.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($certificates as $cert): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $cert->class_name; ?></h5>
                                    <p class="card-text">
                                        Nilai: <strong><?php echo $cert->score; ?>/100</strong><br>
                                        Kode: <code><?php echo $cert->certificate_code; ?></code><br>
                                        Tanggal: <?php echo date('d-m-Y', strtotime($cert->assigned_at)); ?>
                                    </p>
                                    <a href="<?= site_url('certificate/view/' . $cert->id) ?>" class="btn btn-primary" target="_blank">
                                        Lihat / Cetak Sertifikat
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
