<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat dengan Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .chat-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            height: 70vh;
            display: flex;
            flex-direction: column;
            margin: 20px;
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .chat-info {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 5px;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f9f9f9;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .message {
            display: flex;
            margin-bottom: 10px;
            animation: slideIn 0.3s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.guest {
            justify-content: flex-end;
        }

        .message.admin {
            justify-content: flex-start;
        }

        .message-bubble {
            padding: 12px 15px;
            border-radius: 10px;
            max-width: 70%;
            word-wrap: break-word;
            font-size: 14px;
            line-height: 1.4;
        }

        .message.guest .message-bubble {
            background: #667eea;
            color: white;
            border-bottom-right-radius: 2px;
        }

        .message.admin .message-bubble {
            background: #e9ecef;
            color: #333;
            border-bottom-left-radius: 2px;
        }

        .message-time {
            font-size: 11px;
            color: #999;
            margin-top: 5px;
            padding: 0 5px;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #999;
            text-align: center;
        }

        .empty-state i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 15px;
        }

        .chat-input-area {
            padding: 15px 20px;
            border-top: 1px solid #e0e0e0;
            background: white;
            border-radius: 0 0 12px 12px;
        }

        .input-group {
            display: flex;
            gap: 10px;
        }

        .input-group input {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-send {
            background: #667eea;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-send:hover {
            background: #764ba2;
        }

        .btn-send:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #28a745;
            margin-left: 5px;
        }

        .status-indicator.typing {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            align-items: center;
            padding: 10px 15px;
            background: #e9ecef;
            border-radius: 10px;
            width: fit-content;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #999;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }

        .error-message {
            color: #dc3545;
            font-size: 12px;
            padding: 10px 15px;
            background: #fff5f5;
            border-left: 3px solid #dc3545;
            border-radius: 4px;
            margin: 10px 0;
        }

        .success-message {
            color: #28a745;
            font-size: 12px;
            padding: 10px 15px;
            background: #f5fff5;
            border-left: 3px solid #28a745;
            border-radius: 4px;
            margin: 10px 0;
        }

        @media (max-width: 768px) {
            .chat-container {
                height: 100vh;
                max-width: 100%;
                border-radius: 0;
                margin: 0;
            }

            .message-bubble {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <div>
                <h5><?php echo htmlspecialchars($chat->subject); ?></h5>
                <div class="chat-info">
                    <?php echo htmlspecialchars($chat->guest_name); ?> (<?php echo htmlspecialchars($chat->guest_email); ?>)
                    <span class="status-indicator"></span>
                </div>
            </div>
            <button type="button" class="btn btn-light btn-sm" onclick="window.close(); return false;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <p>Mulai percakapan dengan admin</p>
            </div>
        </div>

        <div class="chat-input-area">
            <div id="messageStatus"></div>
            <div class="input-group" id="inputArea">
                <input 
                    type="text" 
                    id="messageInput" 
                    placeholder="Ketik pesan..." 
                    autocomplete="off"
                >
                <button type="button" class="btn-send" id="btnSend">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const chatId = <?php echo (int)$chat->id; ?>;
        const baseUrl = "<?php echo base_url(); ?>";
        let lastMessageCount = 0;
        let pollingInterval = null;
        let isChatClosed = <?php echo $chat->status === 'closed' ? 'true' : 'false'; ?>;

        const $chatMessages = $('#chatMessages');
        const $messageInput = $('#messageInput');
        const $btnSend = $('#btnSend');
        const $messageStatus = $('#messageStatus');
        const $inputArea = $('#inputArea');

        // Initialize
        loadMessages();
        startPolling();
        
        // Check if chat already closed
        if (isChatClosed) {
            showChatClosedUI();
        }

        // Enter key send
        $messageInput.on('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        // Send button
        $btnSend.on('click', sendMessage);

        function loadMessages() {
            $.ajax({
                url: baseUrl + 'live_chat_api/get_guest_chat/' + chatId,
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    if (response.success) {
                        const chat = response.data;
                        const messages = chat.messages || [];

                        // Check if chat status changed to closed
                        if (chat.status === 'closed' && !isChatClosed) {
                            isChatClosed = true;
                            showChatClosedUI();
                        }

                        // Clear empty state jika ada message
                        if (messages.length > 0 && $chatMessages.find('.empty-state').length) {
                            $chatMessages.empty();
                        }

                        // Add new messages
                        if (messages.length > lastMessageCount) {
                            const newMessages = messages.slice(lastMessageCount);
                            newMessages.forEach(msg => {
                                addMessageBubble(msg);
                            });
                            lastMessageCount = messages.length;
                        }

                        scrollToBottom();
                    }
                },
                error: function() {
                    showError('Gagal memuat pesan');
                }
            });
        }

        function addMessageBubble(msg) {
            const isGuest = msg.sender_type === 'student' && msg.guest_sender;
            const bubbleClass = isGuest ? 'guest' : 'admin';
            const senderName = msg.sender_name || (isGuest ? 'Anda' : 'Admin');
            const time = new Date(msg.created_at).toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });

            const html = `
                <div class="message ${bubbleClass}">
                    <div>
                        <div class="message-bubble">${escapeHtml(msg.message)}</div>
                        <div class="message-time">${time}</div>
                    </div>
                </div>
            `;

            $chatMessages.append(html);
        }

        function sendMessage() {
            if (isChatClosed) {
                showError('Chat telah ditutup. Anda tidak bisa mengirim pesan lagi.');
                return;
            }

            const message = $messageInput.val().trim();

            if (!message) {
                showError('Pesan tidak boleh kosong');
                return;
            }

            $btnSend.prop('disabled', true);
            $messageStatus.html('');

            $.ajax({
                url: baseUrl + 'live_chat_api/send_guest_message',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: {
                    chat_id: chatId,
                    message: message
                },
                success: function(response) {
                    if (response.success) {
                        $messageInput.val('');
                        // Message sudah tampil via polling
                        showSuccess('Pesan terkirim');
                        setTimeout(() => $messageStatus.html(''), 2000);
                    } else {
                        showError(response.message || 'Gagal mengirim pesan');
                    }
                },
                error: function() {
                    showError('Gagal mengirim pesan');
                },
                complete: function() {
                    $btnSend.prop('disabled', false);
                    $messageInput.focus();
                }
            });
        }

        function showChatClosedUI() {
            // Disable input
            $inputArea.html(`
                <div style="text-align: center; padding: 15px; background: #fff3cd; border-radius: 5px; margin-bottom: 10px; color: #856404;">
                    <i class="fas fa-info-circle"></i> Chat telah ditutup
                </div>
                <button type="button" class="btn btn-info btn-sm w-100" id="btnEmailArchive" style="margin-bottom: 10px;">
                    <i class="fas fa-envelope"></i> Kirim Arsip Chat ke Email
                </button>
            `);

            // Attach email archive handler
            document.getElementById('btnEmailArchive').addEventListener('click', sendArchiveEmail);
        }

        function sendArchiveEmail() {
            if (!confirm('Kirim arsip chat ke email?')) return;

            const $btn = document.getElementById('btnEmailArchive');
            $btn.disabled = true;
            const originalText = $btn.innerHTML;
            $btn.innerHTML = '<i class="fas fa-hourglass-split"></i> Mengirim...';

            $.ajax({
                url: baseUrl + 'live_chat_api/send_guest_archive',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: {
                    chat_id: chatId
                },
                success: function(response) {
                    if (response.success) {
                        $btn.innerHTML = '<i class="fas fa-check-circle"></i> Archive Terkirim ke Email';
                        $btn.classList.add('btn-success');
                        $btn.classList.remove('btn-info');
                        showSuccess(response.message);
                    } else {
                        showError(response.message || 'Gagal mengirim arsip');
                        $btn.innerHTML = originalText;
                        $btn.disabled = false;
                    }
                },
                error: function() {
                    showError('Terjadi kesalahan');
                    $btn.innerHTML = originalText;
                    $btn.disabled = false;
                }
            });
        }

        function startPolling() {
            loadMessages();
            pollingInterval = setInterval(loadMessages, 3000);
        }

        function stopPolling() {
            if (pollingInterval) {
                clearInterval(pollingInterval);
            }
        }

        function scrollToBottom() {
            setTimeout(() => {
                $chatMessages.scrollTop($chatMessages[0].scrollHeight);
            }, 100);
        }

        function showError(msg) {
            $messageStatus.html(`<div class="error-message"><i class="fas fa-exclamation-circle"></i> ${escapeHtml(msg)}</div>`);
        }

        function showSuccess(msg) {
            $messageStatus.html(`<div class="success-message"><i class="fas fa-check-circle"></i> ${escapeHtml(msg)}</div>`);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Stop polling when window closes
        $(window).on('beforeunload', stopPolling);
    </script>
</body>
</html>
