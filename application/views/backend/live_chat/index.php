<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Live Chat dengan Student</h4>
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
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="pending-tab" data-bs-toggle="tab" href="#pending" role="tab">
                            Menunggu Respon
                            <?php if (count($pending_chats) > 0): ?>
                                <span class="badge bg-danger"><?php echo count($pending_chats); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="open-tab" data-bs-toggle="tab" href="#open" role="tab">
                            Aktif
                        </a>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <!-- Pending Chats -->
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        <?php if (empty($pending_chats)): ?>
                            <p class="text-muted text-center">Tidak ada chat yang menunggu respon</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Subjek</th>
                                            <th>Waktu</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pending_chats as $chat): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($chat->student_name); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($chat->student_email); ?></small>
                                                </td>
                                                <td><?php echo htmlspecialchars($chat->subject); ?></td>
                                                <td>
                                                    <small><?php echo date('d-m-Y H:i', strtotime($chat->created_at)); ?></small>
                                                </td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/live_chat_controller/chat/' . $chat->id); ?>" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-chat-dots"></i> Respon
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Open Chats -->
                    <div class="tab-pane fade" id="open" role="tabpanel">
                        <?php if (empty($open_chats)): ?>
                            <p class="text-muted text-center">Tidak ada chat aktif</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Subjek</th>
                                            <th>Admin</th>
                                            <th>Update</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($open_chats as $chat): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($chat->student_name); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($chat->student_email); ?></small>
                                                </td>
                                                <td><?php echo htmlspecialchars($chat->subject); ?></td>
                                                <td><?php echo $chat->admin_name ? htmlspecialchars($chat->admin_name) : '-'; ?></td>
                                                <td>
                                                    <small><?php echo date('d-m-Y H:i', strtotime($chat->updated_at)); ?></small>
                                                </td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/live_chat_controller/chat/' . $chat->id); ?>" class="btn btn-sm btn-info">
                                                        <i class="bi bi-chat-dots"></i> Lanjut Chat
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
