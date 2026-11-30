<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">
                <?php echo $template ? 'Edit Template' : 'Tambah Template'; ?> Sertifikat
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo base_url('admin/certificate_controller/template_save'); ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $template ? $template->id : ''; ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Template <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo $template ? $template->name : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="2"><?php echo $template ? $template->description : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="template_file" class="form-label">Upload Template PDF (opsional)</label>
                        <input type="file" class="form-control" id="template_file" name="template_file" accept="application/pdf">
                        <small class="text-muted">Jika upload PDF, Template HTML boleh kosong. Maks 5 MB.</small>
                        <?php if ($template && !empty($template->file_path)): ?>
                            <div class="mt-2">
                                <span class="badge bg-info">PDF: <?php echo $template->file_path; ?></span>
                                <a href="<?php echo base_url('upload/certificates/' . $template->file_path); ?>" target="_blank" class="btn btn-sm btn-outline-primary ms-2">Lihat PDF</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="template_html" class="form-label">Template HTML</label>
                        <small class="d-block mb-2 text-muted">
                            Gunakan placeholder: {{STUDENT_NAME}}, {{CLASS_NAME}}, {{SCORE}}, {{CERTIFICATE_CODE}}, {{DATE}}
                        </small>
                        <textarea class="form-control" id="template_html" name="template_html" rows="12"><?php 
                            if ($template) {
                                echo $template->template_html;
                            } else {
                                echo isset($default_template_html) ? $default_template_html : '';
                            }
                        ?></textarea>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                               <?php echo ($template && $template->is_active) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="<?php echo base_url('admin/certificate_controller/templates'); ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Preview</h5>
            </div>
            <div class="card-body">
                <div id="preview" style="border: 1px solid #ddd; padding: 10px; min-height: 400px; overflow-y: auto; font-size: 12px;">
                    <small class="text-muted">Preview akan muncul di sini</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('template_html').addEventListener('input', function() {
    let html = this.value;
    html = html.replace(/{{STUDENT_NAME}}/g, 'Nama Siswa');
    html = html.replace(/{{CLASS_NAME}}/g, 'Nama Kelas');
    html = html.replace(/{{SCORE}}/g, '90');
    html = html.replace(/{{CERTIFICATE_CODE}}/g, 'CERT-20261130-001');
    html = html.replace(/{{DATE}}/g, new Date().toLocaleDateString('id-ID'));
    
    document.getElementById('preview').innerHTML = html;
});

document.getElementById('template_html').dispatchEvent(new Event('input'));
</script>
