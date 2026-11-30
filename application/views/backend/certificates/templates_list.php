<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Manajemen Template Sertifikat</h4>
            <div class="page-title-right">
                <a href="<?php echo base_url('admin/certificate_controller/template_form'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Template
                </a>
            </div>
        </div>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo base_url('admin/certificate_controller/upload_template'); ?>" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Nama Template PDF</label>
                        <input type="text" name="name" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">File PDF <span class="text-danger">*</span></label>
                        <input type="file" name="template_file" class="form-control" accept="application/pdf" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-file-pdf"></i> Upload PDF Template
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Template</th>
                            <th>Deskripsi</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Default</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($templates as $template): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $template->name; ?></td>
                            <td><?php echo substr($template->description, 0, 50) . '...'; ?></td>
                            <td>
                                <?php if (!empty($template->file_path)): ?>
                                    <span class="badge bg-danger">PDF</span>
                                    <a href="<?php echo base_url('upload/certificates/' . $template->file_path); ?>" target="_blank" class="btn btn-sm btn-outline-danger ms-1">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-primary">HTML</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($template->is_active): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($template->is_default): ?>
                                    <span class="badge bg-primary">Default</span>
                                <?php else: ?>
                                    <a href="<?php echo base_url('admin/certificate_controller/template_set_default/' . $template->id); ?>" 
                                       class="btn btn-sm btn-outline-primary"
                                       onclick="return confirm('Set template ini sebagai default?')">
                                        Set Default
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo base_url('admin/certificate_controller/template_form/' . $template->id); ?>" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <?php if (!$template->is_default): ?>
                                    <a href="<?php echo base_url('admin/certificate_controller/template_delete/' . $template->id); ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus template ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
