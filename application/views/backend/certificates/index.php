<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Daftar Sertifikat</h4>
            <div class="page-title-right">
                <a href="<?php echo base_url('admin/certificate_controller/generate'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Generate Sertifikat
                </a>
                <a href="<?php echo base_url('admin/certificate_controller/templates'); ?>" class="btn btn-secondary">
                    <i class="fas fa-file"></i> Kelola Template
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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Siswa</th>
                            <th>Email</th>
                            <th>Kelas</th>
                            <th>Nilai</th>
                            <th>Kode Sertifikat</th>
                            <th>Template</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($certificates)): ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    Belum ada sertifikat yang dibuat
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($certificates as $cert): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $cert->student_name; ?></td>
                                <td><?php echo $cert->email; ?></td>
                                <td><?php echo $cert->class_name; ?></td>
                                <td><?php echo $cert->score; ?>/100</td>
                                <td><code><?php echo $cert->certificate_code; ?></code></td>
                                <td><?php echo $cert->template_name ? $cert->template_name : 'N/A'; ?></td>
                                <td>
                                    <?php if (!empty($cert->assigned_at)): ?>
                                        <span class="badge bg-success">Assigned</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Belum assign</span>
                                    <?php endif; ?>
                                    <?php if (!empty($cert->emailed_at)): ?>
                                        <br><small class="text-muted">Email terkirim</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d-m-Y', strtotime($cert->created_at)); ?></td>
                                <td>
                                    <a href="<?php echo base_url('admin/certificate_controller/download/' . $cert->id); ?>" 
                                       class="btn btn-sm btn-primary" target="_blank">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                    <?php if (empty($cert->assigned_at)): ?>
                                        <a href="<?php echo base_url('admin/certificate_controller/assign/' . $cert->id); ?>" 
                                           class="btn btn-sm btn-success"
                                           onclick="return confirm('Assign sertifikat ini ke dashboard siswa?')">
                                            <i class="fas fa-check"></i> Assign
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo base_url('admin/certificate_controller/send_email/' . $cert->id); ?>" 
                                       class="btn btn-sm btn-warning"
                                       onclick="return confirm('Kirim sertifikat ini ke email siswa?')">
                                        <i class="fas fa-envelope"></i> Email
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
