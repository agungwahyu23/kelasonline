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
                        </div>

                        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
                        <script>
                            (function() {
                                var url = <?php echo json_encode($pdf_url); ?>;
                                var canvas = document.getElementById('pdf-canvas');
                                var ctx = canvas.getContext('2d');
                                var certData = {
                                    name: <?php echo json_encode($student_name); ?>,
                                    className: <?php echo json_encode($class_name); ?>,
                                    score: <?php echo json_encode($score); ?>,
                                    code: <?php echo json_encode($certificate_code); ?>,
                                    date: <?php echo json_encode(date('d-m-Y')); ?>,
                                    certUrl: <?php echo json_encode(isset($cert_url) ? $cert_url : current_url()); ?>
                                };

                                function drawOverlays() {
                                    var w = canvas.width;
                                    var h = canvas.height;
                                    ctx.textAlign = 'center';
                                    ctx.textBaseline = 'middle';

                                    ctx.font = 'bold ' + Math.round(w * 0.034) + 'px Arial';
                                    ctx.fillStyle = '#0066cc';
                                    ctx.fillText(String(certData.name).toUpperCase(), w / 2, h * 0.40);

                                    ctx.font = Math.round(w * 0.024) + 'px Arial';
                                    ctx.fillStyle = '#333333';
                                    ctx.fillText(String(certData.className), w / 2, h * 0.54);

                                    ctx.font = Math.round(w * 0.021) + 'px Arial';
                                    ctx.fillStyle = '#333333';
                                    ctx.fillText('Nilai: ' + certData.score + '/100', w / 2, h * 0.60);

                                    ctx.font = Math.round(w * 0.016) + 'px Arial';
                                    ctx.fillStyle = '#666666';
                                    ctx.fillText('Nomor Sertifikat: ' + certData.code, w / 2, h * 0.66);

                                    ctx.font = Math.round(w * 0.016) + 'px Arial';
                                    ctx.fillStyle = '#666666';
                                    ctx.fillText('Tanggal: ' + certData.date, w / 2, h * 0.70);

                                    // QR code -> certificate URL
                                    var qrSize = Math.round(w * 0.08);
                                    var qr = new QRious({
                                        value: certData.certUrl,
                                        size: qrSize,
                                        level: 'M'
                                    });
                                    var qrX = Math.round((w - qrSize) / 2);
                                    var qrY = Math.round(h * 0.73);
                                    ctx.fillStyle = '#ffffff';
                                    ctx.fillRect(qrX - 4, qrY - 4, qrSize + 8, qrSize + 8);
                                    ctx.drawImage(qr.canvas, qrX, qrY, qrSize, qrSize);
                                }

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
                                    return page.render(renderContext).promise;
                                }).then(function() {
                                    drawOverlays();
                                    window.__certReady = true;
                                }).catch(function(err) {
                                    console.error('Gagal render PDF template:', err);
                                });

                                window.downloadCertificatePDF = function() {
                                    if (!window.__certReady) {
                                        alert('Sertifikat belum siap. Silakan tunggu sebentar.');
                                        return;
                                    }
                                    var jsPDF = window.jspdf.jsPDF;
                                    var imgData = canvas.toDataURL('image/jpeg', 0.95);
                                    var orientation = canvas.width > canvas.height ? 'landscape' : 'portrait';
                                    var pdf = new jsPDF({
                                        orientation: orientation,
                                        unit: 'px',
                                        format: [canvas.width, canvas.height]
                                    });
                                    pdf.addImage(imgData, 'JPEG', 0, 0, canvas.width, canvas.height);
                                    var safeName = String(certData.code || 'sertifikat').replace(/[^a-zA-Z0-9_-]/g, '_');
                                    pdf.save('sertifikat-' + safeName + '.pdf');
                                };
                            })();
                        </script>
                    <?php else: ?>
                        <div id="cert-html" style="position: relative;">
                            <?php echo $html; ?>
                            <div id="cert-qr-html" style="text-align: center; margin-top: 12px; background: #fff; padding: 4px;"></div>
                        </div>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
                        <script>
                            (function() {
                                var certUrl = <?php echo json_encode(isset($cert_url) ? $cert_url : current_url()); ?>;
                                var qr = new QRious({
                                    value: certUrl,
                                    size: 90,
                                    level: 'M'
                                });
                                var img = document.createElement('img');
                                img.src = qr.toDataURL();
                                img.alt = 'QR Sertifikat';
                                img.style.width = '90px';
                                img.style.height = '90px';
                                var holder = document.getElementById('cert-qr-html');
                                if (holder) holder.appendChild(img);

                                window.downloadCertificatePDF = function() {
                                    var el = document.getElementById('cert-html');
                                    if (!el) return;
                                    html2canvas(el, { scale: 2, useCORS: true }).then(function(canvas) {
                                        var jsPDF = window.jspdf.jsPDF;
                                        var imgData = canvas.toDataURL('image/jpeg', 0.95);
                                        var orientation = canvas.width > canvas.height ? 'landscape' : 'portrait';
                                        var pdf = new jsPDF({
                                            orientation: orientation,
                                            unit: 'px',
                                            format: [canvas.width, canvas.height]
                                        });
                                        pdf.addImage(imgData, 'JPEG', 0, 0, canvas.width, canvas.height);
                                        pdf.save('sertifikat.pdf');
                                    }).catch(function(err) {
                                        console.error('Gagal membuat PDF:', err);
                                        window.print();
                                    });
                                };
                            })();
                        </script>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4">
                    <button onclick="downloadCertificatePDF()" class="btn btn-primary btn-lg">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>
