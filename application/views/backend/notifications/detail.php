<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Detail Notifikasi</h4>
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
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <h5 class="card-title"><?php echo htmlspecialchars($notification->title); ?></h5>
                    <small class="text-muted">
                        <i class="bi bi-calendar"></i> 
                        <?php echo date('d-m-Y H:i', strtotime($notification->created_at)); ?>
                    </small>
                </div>

                <div class="notification-content">
                    <?php echo nl2br(htmlspecialchars($notification->message)); ?>
                </div>

                <?php if (!empty($notification->url)): ?>
                    <div class="mt-4">
                        <a href="<?php echo htmlspecialchars($notification->url); ?>" class="btn btn-primary" target="_blank">
                            <i class="bi bi-link"></i> Buka Link
                        </a>
                    </div>
                <?php endif; ?>

                <div class="mt-5 pt-3 border-top">
                    <a href="<?php echo site_url('admin/notification_controller'); ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Informasi</h6>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong>ID:</strong><br>
                        <small class="text-muted"><?php echo $notification->id; ?></small>
                    </li>
                    <li class="mb-3">
                        <strong>Status:</strong><br>
                        <span class="badge bg-<?php echo $notification->is_read ? 'success' : 'warning'; ?>">
                            <?php echo $notification->is_read ? 'Sudah Dibaca' : 'Belum Dibaca'; ?>
                        </span>
                    </li>
                    <li class="mb-3">
                        <strong>Tipe:</strong><br>
                        <small class="text-muted"><?php echo htmlspecialchars($notification->type); ?></small>
                    </li>
                    <li>
                        <strong>Tanggal:</strong><br>
                        <small class="text-muted"><?php echo date('d-m-Y H:i:s', strtotime($notification->created_at)); ?></small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
