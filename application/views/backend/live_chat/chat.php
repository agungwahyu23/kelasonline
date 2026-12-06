<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chat dengan <?php echo htmlspecialchars($chat->student_name); ?></h4>
            <div>
                <?php if ($chat->status == 'pending'): ?>
                    <span class="badge bg-warning">Menunggu Respon</span>
                    <button type="button" class="btn btn-sm btn-success" id="btnAcceptChat">
                        <i class="bi bi-check-circle"></i> Terima Chat
                    </button>
                <?php elseif ($chat->status == 'open'): ?>
                    <span class="badge bg-success">Aktif</span>
                    <a href="<?php echo site_url('admin/live_chat_controller/close_chat/' . $chat->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tutup chat ini?')">
                        <i class="bi bi-x-circle"></i> Tutup Chat
                    </a>
                <?php else: ?>
                    <span class="badge bg-secondary">Ditutup</span>
                    <button type="button" class="btn btn-sm btn-info" id="btnEmailArchive">
                        <i class="bi bi-envelope"></i> Email Archive
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><?php echo htmlspecialchars($chat->subject); ?></h5>

                <!-- Chat Messages -->
                <div class="chat-box" style="height: 500px; overflow-y: auto; border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin-bottom: 20px; background: #f9f9f9;">
                    <div id="chat-messages-container">
                        <?php if (empty($chat->messages)): ?>
                            <p class="text-muted text-center mt-5">Belum ada pesan</p>
                        <?php else: ?>
                            <?php foreach ($chat->messages as $msg): ?>
                                <div class="mb-3">
                                    <div style="<?php echo $msg->sender_type == 'admin' ? 'margin-left: 50px;' : ''; ?>">
                                        <div style="<?php echo $msg->sender_type == 'admin' ? 'background: #e3f2fd; border-left: 4px solid #007bff;' : 'background: #f0f0f0; border-left: 4px solid #999;'; ?> padding: 10px; border-radius: 3px;">
                                            <strong style="<?php echo $msg->sender_type == 'admin' ? 'color: #007bff;' : ''; ?>">
                                                <?php echo $msg->sender_type == 'admin' ? 'Admin (' . htmlspecialchars($msg->sender_name) . ')' : 'Student (' . htmlspecialchars($msg->sender_name) . ')'; ?>
                                            </strong>
                                            <small class="text-muted d-block"><?php echo date('d-m-Y H:i', strtotime($msg->created_at)); ?></small>
                                            <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($msg->message)); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reply Form -->
                <?php if ($chat->status != 'closed'): ?>
                    <form id="replyForm">
                        <input type="hidden" name="chat_id" value="<?php echo $chat->id; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Ketik pesan..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pesan
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info">
                        Chat ditutup. <a href="<?php echo site_url('admin/live_chat_controller'); ?>">Kembali ke daftar chat</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Informasi Chat</h6>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong>Student:</strong><br>
                        <small><?php echo htmlspecialchars($chat->student_name); ?></small><br>
                        <small class="text-muted"><?php echo htmlspecialchars($chat->student_email); ?></small>
                    </li>
                    <li class="mb-3">
                        <strong>Status:</strong><br>
                        <span class="badge <?php echo $chat->status == 'open' ? 'bg-success' : 'bg-warning'; ?>">
                            <?php echo ucfirst($chat->status); ?>
                        </span>
                    </li>
                    <li class="mb-3">
                        <strong>Admin Penangani:</strong><br>
                        <small><?php echo $chat->admin_name ? htmlspecialchars($chat->admin_name) : 'Belum diassign'; ?></small>
                    </li>
                    <li class="mb-3">
                        <strong>Dibuat:</strong><br>
                        <small><?php echo date('d-m-Y H:i:s', strtotime($chat->created_at)); ?></small>
                    </li>
                    <li class="mb-3">
                        <strong>Update Terakhir:</strong><br>
                        <small><?php echo date('d-m-Y H:i:s', strtotime($chat->updated_at)); ?></small>
                    </li>
                    <?php if ($chat->closed_at): ?>
                        <li>
                            <strong>Ditutup:</strong><br>
                            <small><?php echo date('d-m-Y H:i:s', strtotime($chat->closed_at)); ?></small>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="mt-3">
                    <a href="<?php echo site_url('admin/live_chat_controller'); ?>" class="btn btn-secondary btn-sm w-100">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh messages setiap 2 detik
let adminChatPolling = null;
let isJustSent = false;

function startPolling() {
    adminChatPolling = setInterval(() => {
        fetch(window.location.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newMessages = doc.querySelector('#chat-messages-container').innerHTML;
            const currentMessages = document.querySelector('#chat-messages-container').innerHTML;
            
            // Update HANYA messages container, form tetap stabil
            if (newMessages !== currentMessages) {
                document.querySelector('#chat-messages-container').innerHTML = newMessages;
                // Auto scroll ke bottom
                const chatBox = document.querySelector('.chat-box');
                if (chatBox) {
                    setTimeout(() => {
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }, 100);
                }
            }
            
            // Reset flag setelah polling
            isJustSent = false;
        })
        .catch(err => console.log('Polling error:', err));
    }, 2000);
}

document.addEventListener('DOMContentLoaded', function() {
    // Attach form listener
    attachFormListener();
    // Start polling
    startPolling();
});

function attachFormListener() {
    document.getElementById('replyForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // STOP polling immediately
        if (adminChatPolling) {
            clearInterval(adminChatPolling);
            adminChatPolling = null;
        }
        
        const form = this;
        const formData = new FormData(this);
        const chatId = formData.get('chat_id');
        const message = formData.get('message');
        
        fetch('<?php echo site_url('admin/live_chat_controller/send_reply'); ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'chat_id=' + chatId + '&message=' + encodeURIComponent(message)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reset form - clear SEMUA field
                form.reset();
                // Double check textarea
                const textarea = form.querySelector('textarea[name="message"]');
                if (textarea) {
                    textarea.value = '';
                    textarea.focus();
                }
                console.log('Form reset successful, textarea value:', textarea.value);
                
                // Restart polling setelah 1 second
                setTimeout(() => {
                    console.log('Restarting polling...');
                    startPolling();
                }, 1000);
            } else {
                console.error('Error:', data.message);
                // Restart polling even if error
                setTimeout(() => startPolling(), 1000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Restart polling if error
            setTimeout(() => startPolling(), 1000);
        });
    });
}

// Stop polling saat page unload
window.addEventListener('beforeunload', () => {
    if (adminChatPolling) clearInterval(adminChatPolling);
});

// Accept chat button
document.getElementById('btnAcceptChat')?.addEventListener('click', function() {
    const chatId = <?php echo (int)$chat->id; ?>;
    
    if (!confirm('Terima chat ini?')) return;
    
    this.disabled = true;
    const originalText = this.innerHTML;
    this.innerHTML = '<i class="bi bi-hourglass-split"></i> Menerima...';
    
    fetch('<?php echo site_url('admin/live_chat_controller/accept_chat'); ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'chat_id=' + chatId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            console.error('Error:', data.message);
            this.innerHTML = originalText;
            this.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        this.innerHTML = originalText;
        this.disabled = false;
    });
});

// Email archive button
document.getElementById('btnEmailArchive')?.addEventListener('click', function() {
    const chatId = <?php echo (int)$chat->id; ?>;
    
    if (!confirm('Kirim arsip chat ke email?')) return;
    
    this.disabled = true;
    const originalText = this.innerHTML;
    this.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
    
    fetch('<?php echo site_url('admin/live_chat_controller/send_archive'); ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'chat_id=' + chatId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            this.innerHTML = '<i class="bi bi-check-circle"></i> Archive Terkirim';
        } else {
            console.error('Error:', data.message);
            this.innerHTML = originalText;
            this.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        this.innerHTML = originalText;
        this.disabled = false;
    });
});
</script>
