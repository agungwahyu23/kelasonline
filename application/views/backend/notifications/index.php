<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?php echo $is_admin ? 'Kirim Notifikasi ke Siswa' : 'Notifikasi Saya'; ?></h4>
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
    <?php if ($is_admin): ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo base_url('admin/notification_controller/send'); ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Penerima</label>
                        <select name="recipient" class="form-select" required>
                            <option value="all">Semua Siswa</option>
                            <?php foreach ($students as $s): ?>
                                <option value="<?php echo $s->id; ?>"><?php echo $s->name; ?> (<?php echo $s->username; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea name="message" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link (opsional)</label>
                        <input type="text" name="url" class="form-control" placeholder="https://...">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-md-<?php echo $is_admin ? '6' : '12'; ?>">
        <div class="card">
            <div class="card-body">
                <h5><?php echo $is_admin ? 'Riwayat Notifikasi' : 'Notifikasi Saya'; ?></h5>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <?php if ($is_admin): ?>
                                    <th>Penerima</th>
                                <?php endif; ?>
                                <th>Judul</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($notifications)): ?>
                                <tr><td colspan="<?php echo $is_admin ? '4' : '3'; ?>" class="text-center text-muted">Belum ada notifikasi</td></tr>
                            <?php else: ?>
                                <?php foreach ($notifications as $n): ?>
                                    <tr style="cursor: pointer;" onclick="window.location.href='<?php echo site_url('admin/notification_controller/detail/' . $n->id); ?>'">
                                        <td><?php echo date('d-m-Y H:i', strtotime($n->created_at)); ?></td>
                                        <?php if ($is_admin): ?>
                                            <td><?php echo $n->user_id; ?></td>
                                        <?php endif; ?>
                                        <td><?php echo htmlspecialchars($n->title); ?></td>
                                        <td><?php echo substr(htmlspecialchars($n->message), 0, 50) . (strlen($n->message) > 50 ? '...' : ''); ?></td>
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