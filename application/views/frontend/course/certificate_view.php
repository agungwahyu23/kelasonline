<main>
    <section class="slider-area slider-area2">
        <div class="single-slider slider-height2">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-11 col-md-12">
                        <div class="hero__caption hero__caption2">
                            <h1>Sertifikat</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="container" style="padding-top: 120px; padding-bottom: 60px;">
        <div class="card">
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Informasi Sertifikat:</strong><br>
                    Nama Siswa: <strong><?php echo $student_name; ?></strong><br>
                    Kelas: <strong><?php echo $class_name; ?></strong><br>
                    Nilai: <strong><?php echo $score; ?>/100</strong><br>
                    Nomor Sertifikat: <strong><?php echo $certificate_code; ?></strong>
                </div>

                <div style="border: 1px solid #ddd; padding: 20px; background: white; min-height: 600px;">
                    <?php if ($template && !empty($template->file_path)): ?>
                        <?php $pdf_url = base_url('upload/certificates/' . $template->file_path); ?>
                        <div id="cert-container" style="position: relative; width: 100%; max-width: 794px; margin: 0 auto;">
                            <canvas id="pdf-canvas" style="width: 100%; height: auto; display: block;"></canvas>
                            <div style="position: absolute; top: 38%; left: 0; width: 100%; text-align: center; z-index: 10; font-size: 26px; font-weight: bold; color: #0066cc; text-transform: uppercase;">
                                <?php echo $student_name; ?>
                            </div>
                            <div style="position: absolute; top: 52%; left: 0; width: 100%; text-align: center; z-index: 10; font-size: 18px; color: #333;">
                                <?php echo $class_name; ?>
                            </div>
                            <div style="position: absolute; top: 62%; left: 0; width: 100%; text-align: center; z-index: 10; font-size: 16px; color: #333;">
                                Nilai: <strong><?php echo $score; ?>/100</strong>
                            </div>
                            <div style="position: absolute; top: 78%; left: 0; width: 100%; text-align: center; z-index: 10; font-size: 12px; color: #666;">
                                Nomor Sertifikat: <?php echo $certificate_code; ?>
                            </div>
                            <div style="position: absolute; top: 84%; left: 0; width: 100%; text-align: center; z-index: 10; font-size: 12px; color: #666;">
                                Tanggal: <?php echo date('d-m-Y'); ?>
                            </div>
                        </div>

                        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
                        <script>
                            (function() {
                                var url = '<?php echo $pdf_url; ?>';
                                var canvas = document.getElementById('pdf-canvas');
                                var ctx = canvas.getContext('2d');
                                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                                pdfjsLib.getDocument(url).promise.then(function(pdf) {
                                    return pdf.getPage(1);
                                }).then(function(page) {
                                    var viewport = page.getViewport({ scale: 1.5 });
                                    canvas.width = viewport.width;
                                    canvas.height = viewport.height;
                                    var renderContext = {
                                        canvasContext: ctx,
                                        viewport: viewport
                                    };
                                    page.render(renderContext);
                                }).catch(function(err) {
                                    console.error('Gagal render PDF template:', err);
                                });
                            })();
                        </script>
                    <?php else: ?>
                        <?php echo $html; ?>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-primary btn-lg">
                        <i class="fas fa-print"></i> Cetak / Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>
