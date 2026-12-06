<!-- Chatbot Floating Button -->
<div id="chatbot-button" class="chatbot-button">
	<i class="fas fa-solid fa-comment"></i>
</div>

<!-- Chatbot Window -->
<div id="chatbot-window" class="chatbot-window d-none">
	<!-- Header -->
	<div class="chatbot-header">
		<div class="d-flex align-items-center">
			<div class="chatbot-avatar me-2" style="margin-right:15px">
				<i class="fas fa-user"></i>
			</div>
			<div>
				<div class="fw-semibold">
					Asisten Foreneco
				</div>
				<small class="opacity-75">
					Siap membantu Anda
				</small>
			</div>
		</div>
		<div class="d-flex gap-1">
			<!-- Minimize -->
			<!-- <button type="button" id="chatbot-minimize" class="btn-widget text-white" title="Minimize">
				<i class="fas fa-window-minimize"></i>
			</button> -->
			<!-- Close -->
			<button type="button" id="chatbot-close" class="btn-widget btn-close-chat" title="Tutup">
                <i class="fas fa-solid fa-xmark"></i>X
			</button>
		</div>
	</div>

	<!-- Messages -->
	<div id="chatbot-messages" class="chatbot-messages">
		<div class="chatbot-message chatbot-message-bot">
			Halo 👋<br>
			Saya Asisten Foreneco.
			<br><br>
			Silakan pilih pertanyaan umum berikut atau ketik pertanyaan Anda.
		</div>
		<div id="chatbot-suggestions" class="chatbot-suggestions" aria-live="polite"></div>
	</div>

	<!-- Input -->
	<div class="chatbot-input-container">
		<form id="chatbot-form" autocomplete="off">
			<div class="input-group">
				<input type="text" id="chatbot-input" class="form-input-widget" placeholder="Ketik pertanyaan..."
					autocomplete="off" maxlength="500" aria-label="Ketik pertanyaan chatbot">
				<button type="submit" class="btn-widget btn-primary" id="chatbot-send" aria-label="Kirim pertanyaan">
					<i class="fas fa-solid fa-paper-plane"></i>
				</button>
			</div>
		</form>
		
		<!-- Email Form (hidden by default) -->
		<div class="chatbot-email-form" style="display: none;">
			<input type="email" id="chatbot-email-input" class="chatbot-email-input" placeholder="Masukkan alamat email...">
			<div class="chatbot-email-actions">
				<button type="button" id="chatbot-send-email" class="btn-email btn-email-primary">
					<i class="fas fa-paper-plane"></i> Kirim
				</button>
				<button type="button" id="chatbot-cancel-email" class="btn-email btn-email-secondary">
					Batal
				</button>
			</div>
		</div>
	</div>
</div>

<style>
    .btn-close-chat{
        background: #ffff !important;
        color: orange;
    }
    .btn-widget{
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        background: orange;
    }

    .form-input-widget{
        display: block;
        width: 80%;
        height: calc(4.25rem + 2px);
        padding: 1.375rem 0.75rem;
        font-size: 1.3rem;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 2.25rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    .chatbot-suggestions {
        display: inline; /*flex*/
        line-height: 2.6;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
        margin-bottom: 12px;
    }

    .chatbot-suggestion-btn {
        border: 1px solid #ffd0b0;
        background: #fff7f2;
        color: #a64f15;
        border-radius: 999px;
        padding: 8px 12px;
        font-size: 12px;
        line-height: 1.4;
        cursor: pointer;
        text-align: left;
        transition: all 0.2s ease;
    }

    .chatbot-suggestion-btn:hover,
    .chatbot-suggestion-btn:focus-visible {
        background: #ffe7d7;
        border-color: #ff9f67;
        outline: none;
    }

    .chatbot-suggestion-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .chatbot-button {
        position: fixed;
        right: 25px;
        bottom: 85px;

        width: 50px;
        height: 50px;

        border-radius: 50%;

        background: #FF9F67;
        color: #fff;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 25px;

        cursor: pointer;

        box-shadow: 0 4px 15px rgba(0,0,0,.25);

        z-index: 9999;

        transition: all .2s ease;
    }

    .chatbot-button:hover {
        transform: scale(1.08);
    }


    .chatbot-window {
        position: fixed;

        right: 25px;
        bottom: 25px;

        width: 360px;
        height: 520px;

        background: #fff;

        border-radius: 12px;

        box-shadow: 0 5px 30px rgba(0,0,0,.25);

        overflow: hidden;

        z-index: 10000;

        display: flex;
        flex-direction: column;
    }


    .chatbot-header {
        background: #FF9F67;
        color: #fff;

        padding: 12px 15px;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }


    .chatbot-avatar {
        width: 38px;
        height: 38px;

        border-radius: 50%;

        background: rgba(255,255,255,.2);

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 18px;
    }


    .chatbot-messages {
        flex: 1;

        padding: 15px;

        overflow-y: auto;

        background: #f5f6f8;
    }


    .chatbot-message {
        max-width: 85%;

        padding: 10px 13px;

        border-radius: 12px;

        margin-bottom: 10px;

        font-size: 14px;

        line-height: 1.5;

        word-wrap: break-word;
    }


    .chatbot-message-bot {
        background: #fff;

        border-top-left-radius: 3px;

        box-shadow: 0 1px 3px rgba(0,0,0,.08);
    }


    .chatbot-message-user {
        background: #FF9F67;

        color: #fff;

        margin-left: auto;

        border-top-right-radius: 3px;
    }


    .chatbot-input-container {
        padding: 10px;

        background: #fff;

        border-top: 1px solid #eee;
    }

    .chatbot-email-form {
        padding: 10px 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .chatbot-email-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
        box-sizing: border-box;
        transition: border-color 0.2s ease;
    }

    .chatbot-email-input:focus {
        outline: none;
        border-color: #FF9F67;
        box-shadow: 0 0 0 3px rgba(255, 159, 103, 0.1);
    }

    .chatbot-email-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-email {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-email-primary {
        background: #FF9F67;
        color: #fff;
    }

    .btn-email-primary:hover {
        background: #ff8844;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(255, 159, 103, 0.3);
    }

    .btn-email-primary:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
    }

    .btn-email-secondary {
        background: #f0f0f0;
        color: #666;
        border: 1px solid #ddd;
    }

    .btn-email-secondary:hover {
        background: #e0e0e0;
        border-color: #bbb;
    }


    .chatbot-typing {
        font-size: 13px;

        color: #777;

        font-style: italic;

        margin-bottom: 10px;
    }


    @media (max-width: 576px) {

        .chatbot-window {
            right: 10px;
            bottom: 10px;

            width: calc(100% - 20px);

            height: 70vh;
        }

        .chatbot-button {
            right: 15px;
            bottom: 15px;
        }

    }

</style>


<script>

$(document).ready(function () {

    const chatbotButton = $('#chatbot-button');
    const chatbotWindow = $('#chatbot-window');
    const chatbotInput = $('#chatbot-input');
    const chatbotMessages = $('#chatbot-messages');
    const chatbotForm = $('#chatbot-form');
    const chatbotSend = $('#chatbot-send');
    const chatbotSuggestions = $('#chatbot-suggestions');

    // Email Form elements
    const chatbotEmailForm = $('.chatbot-email-form');
    const chatbotEmailInput = $('#chatbot-email-input');
    const chatbotSendEmail = $('#chatbot-send-email');
    const chatbotCancelEmail = $('#chatbot-cancel-email');

    // Idle Timer logic
    let idleTimer = null;
    const idleTimeLimit = 5000; // 10 seconds

    function resetIdleTimer() {
        clearTimeout(idleTimer);
        if (!chatbotWindow.hasClass('d-none') && !chatbotForm.is(':hidden')) {
            idleTimer = setTimeout(showIdlePrompt, idleTimeLimit);
        }
    }

    function showIdlePrompt() {
        // Only show if there are messages and no prompt already shown
        if (chatbotMessages.find('.chatbot-message').length > 1 && !$('#btn-finished').length) {
            const promptHtml = `
                <div class="chatbot-message chatbot-message-bot" id="idle-prompt">
                    Apakah pertanyaan Anda sudah terjawab? 
                    <div style="margin-top: 10px;">
                        <button type="button" class="btn-widget btn-sm btn-outline-primary" id="btn-finished" style="padding: 5px 15px; font-size: 12px;">Sudah Selesai</button>
                    </div>
                </div>
            `;
            chatbotMessages.append(promptHtml);
            scrollToBottom();
        }
    }

    // Handle "Sudah Selesai" click
    $(document).on('click', '#btn-finished', function() {
        $(this).closest('.chatbot-message').remove();
        chatbotForm.hide();
        chatbotEmailForm.show();
        chatbotEmailInput.focus();
        
        appendMessage('Saya ingin mengakhiri percakapan ini.', 'user');
        appendMessage('Baik, terima kasih. Apa yang ingin Anda lakukan?', 'bot');
        
        // Show options
        const optionsHtml = `
            <div class="chatbot-message chatbot-message-bot" id="chat-options">
                <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 8px;">
                    <button type="button" class="btn-widget btn-sm" id="btn-send-email" style="padding: 8px 12px; font-size: 12px; background: #FF9F67;">
                        <i class="fas fa-envelope"></i> Kirim ke Email
                    </button>
                    <button type="button" class="btn-widget btn-sm" id="btn-chat-admin" style="padding: 8px 12px; font-size: 12px; background: #17a2b8;">
                        <i class="fas fa-headset"></i> Chat dengan Admin
                    </button>
                </div>
            </div>
        `;
        chatbotMessages.append(optionsHtml);
        scrollToBottom();
    });

    // Handle "Chat dengan Admin" click
    $(document).on('click', '#btn-chat-admin', function() {
        const messages = [];
        chatbotMessages.find('.chatbot-message').not('.chatbot-typing').not('#chat-options').each(function () {
            const isUser = $(this).hasClass('chatbot-message-user');
            const text = $(this).find('button').length ? '' : $(this).text();
            if (text) {
                messages.push({
                    sender: isUser ? 'user' : 'bot',
                    message: text
                });
            }
        });

        // Check if user is logged in
        const isLoggedIn = <?php echo $this->session->userdata('user_id') ? 'true' : 'false'; ?>;

        if (isLoggedIn) {
            // Logged in - show form untuk input subject saja
            showChatSubjectForm(messages);
        } else {
            // Not logged in - show form untuk guest data
            showGuestChatForm(messages);
        }
    });

    function showChatSubjectForm(messages) {
        if ($('#admin-chat-form').length) return;
        const formHtml = `
            <div id="admin-chat-form" style="padding: 15px; background: white; border-radius: 8px; margin-top: 10px;">
                <h6 style="margin-bottom: 10px;">Hubung dengan Admin</h6>
                <input type="text" id="chat-subject" class="form-control form-control-sm" placeholder="Subjek..." style="margin-bottom: 10px;">
                <button type="button" id="btn-submit-chat" class="btn btn-sm btn-info" style="width: 100%;">Hubungkan</button>
            </div>
        `;
        
        chatbotMessages.append(formHtml);
        scrollToBottom();

        submitChatForm(messages, true);
    }

    function showGuestChatForm(messages) {
        if ($('#admin-chat-form').length) return;
        const formHtml = `
            <div id="admin-chat-form" style="padding: 15px; background: white; border-radius: 8px; margin-top: 10px;">
                <h6 style="margin-bottom: 10px;">Hubung dengan Admin</h6>
                <input type="text" id="guest-name" class="form-control form-control-sm" placeholder="Nama Anda..." style="margin-bottom: 10px;" required>
                <input type="email" id="guest-email" class="form-control form-control-sm" placeholder="Email Anda..." style="margin-bottom: 10px;" required>
                <input type="text" id="chat-subject" class="form-control form-control-sm" placeholder="Subjek..." style="margin-bottom: 10px;" required>
                <button type="button" id="btn-submit-chat" class="btn btn-sm btn-info" style="width: 100%;">Hubungkan dengan Admin</button>
            </div>
        `;
        
        chatbotMessages.append(formHtml);
        scrollToBottom();

        submitChatForm(messages, false);
    }

    function submitChatForm(messages, isLoggedIn) {
        $(document).off('click', '#btn-submit-chat').on('click', '#btn-submit-chat', function() {
            const chatContent = messages.map(m => m.message).join('\n');
            const subject = $('#chat-subject').val().trim();

            if (!subject) {
                console.warn('Silakan masukkan subjek');
                return;
            }

            const formData = {
                subject: subject,
                message: chatContent
            };

            // Add guest data jika tidak login
            if (!isLoggedIn) {
                const guestName = $('#guest-name').val().trim();
                const guestEmail = $('#guest-email').val().trim();

                if (!guestName || !guestEmail) {
                    console.warn('Silakan isi nama dan email');
                    return;
                }

                formData.guest_name = guestName;
                formData.guest_email = guestEmail;
            }

            // Disable button dan show spinner
            const $btn = $(this);
            $btn.prop('disabled', true);
            const originalText = $btn.html();
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Menghubungkan...');

            $.ajax({
                url: "<?= site_url('live_chat_api/request_chat'); ?>",
                type: 'POST',
                dataType: 'json',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        $('#admin-chat-form').remove();
                        
                        if (isLoggedIn) {
                            // Student login - redirect ke admin panel
                            window.location.href = "<?= site_url('admin/live_chat_controller/chat/'); ?>" + response.chat_id;
                        } else {
                            // Guest - switch widget ke chat mode
                            switchToGuestChatMode(response.chat_id);
                        }
                    } else {
                        console.error('Error:', response.message);
                        $btn.prop('disabled', false);
                        $btn.html(originalText);
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                    $btn.prop('disabled', false);
                    $btn.html(originalText);
                }
            });
        });
    }

    // Handle "Kirim ke Email" click
    $(document).on('click', '#btn-send-email', function() {
        $('#chat-options').remove();
        chatbotEmailForm.show();
        chatbotEmailInput.focus();
    });

    // Handle Cancel Email
    chatbotCancelEmail.on('click', function() {
        chatbotEmailForm.hide();
        chatbotForm.show();
    });

    // Reset timer on interaction
    chatbotInput.on('keydown', resetIdleTimer);
    chatbotButton.on('click', resetIdleTimer);

    const suggestionLimit = 5;

    /*
     * Open chatbot.
     */
    chatbotButton.on('click', function () {

        chatbotButton.addClass('d-none');
        chatbotWindow.removeClass('d-none');
        chatbotInput.focus();
        loadSuggestions();
        ensureAdminChatButton();

    });

    /*
     * Show "Chat dengan Admin" button on first open.
     */
    function ensureAdminChatButton() {
        if ($('#direct-admin-option').length || chatbotMessages.data('admin-option-added')) {
            return;
        }

        const optionHtml = `
            <div class="chatbot-message chatbot-message-bot" id="direct-admin-option" style="margin-top: 10px;">
                <div style="font-size: 13px; margin-bottom: 8px;">Butuh bantuan lebih lanjut? Hubungi admin kami langsung.</div>
                <button type="button" class="btn-widget btn-sm" id="btn-direct-admin" style="padding: 8px 12px; font-size: 12px; background: #17a2b8; width: 100%;">
                    <i class="fas fa-headset"></i> Chat dengan Admin
                </button>
            </div>
        `;
        chatbotMessages.append(optionHtml);
        chatbotMessages.data('admin-option-added', true);
        scrollToBottom();
    }

    // Direct admin chat button (first open)
    $(document).on('click', '#btn-direct-admin', function() {
        const messages = [];
        chatbotMessages.find('.chatbot-message').not('.chatbot-typing').not('#chat-options').not('#direct-admin-option').each(function () {
            const isUser = $(this).hasClass('chatbot-message-user');
            const text = $(this).find('button').length ? '' : $(this).text();
            if (text) {
                messages.push({
                    sender: isUser ? 'user' : 'bot',
                    message: text
                });
            }
        });

        const isLoggedIn = <?php echo $this->session->userdata('user_id') ? 'true' : 'false'; ?>;

        if (isLoggedIn) {
            showChatSubjectForm(messages);
        } else {
            showGuestChatForm(messages);
        }
    });


    /*
     * Archive Chat.
     */
    $('#chatbot-archive').on('click', function () {
        const messages = [];
        chatbotMessages.find('.chatbot-message').not('.chatbot-typing').each(function () {
            const isUser = $(this).hasClass('chatbot-message-user');
            messages.push({
                sender: isUser ? 'user' : 'bot',
                message: $(this).text()
            });
        });

        if (messages.length === 0) {
            alert('Tidak ada percakapan untuk diarsipkan.');
            return;
        }

        const chatData = {
            messages: messages
        };

        $.ajax({
            url: "<?= site_url('chatbot/archive'); ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                chat_content: JSON.stringify(chatData)
            },
            success: function (response) {
                if (response.success) {
                    alert(response.message || 'Percakapan berhasil diarsipkan.');
                    if (confirm('Lihat daftar arsip sekarang?')) {
                        window.location.href = "<?= site_url('chatbot/archives'); ?>";
                    }
                } else {
                    alert(response.message || 'Gagal mengarsipkan percakapan.');
                }
            },
            error: function (xhr) {
                let msg = 'Terjadi kesalahan saat mengarsipkan.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                alert(msg);
            }
        });
    });

    /*
     * Send Email via Form.
     */
    chatbotSendEmail.on('click', function () {
        const email = chatbotEmailInput.val().trim();
        if (!email) {
            alert('Silakan masukkan alamat email.');
            return;
        }

        const messages = [];
        chatbotMessages.find('.chatbot-message').not('.chatbot-typing').not('#idle-prompt').each(function () {
            const isUser = $(this).hasClass('chatbot-message-user');
            const text = $(this).find('button').length ? '' : $(this).text();
            if (text) {
                messages.push({
                    sender: isUser ? 'user' : 'bot',
                    message: text
                });
            }
        });

        if (messages.length === 0) {
            alert('Tidak ada percakapan untuk dikirim.');
            return;
        }

        const chatData = {
            messages: messages
        };

        chatbotSendEmail.prop('disabled', true).text('Mengirim...');

        $.ajax({
            url: "<?= site_url('chatbot/email_direct'); ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                chat_content: JSON.stringify(chatData),
                email: email
            },
            success: function (response) {
                if (response.success) {
                    alert(response.message || 'Percakapan berhasil dikirim.');
                    chatbotWindow.addClass('d-none');
                    chatbotButton.removeClass('d-none');
                    chatbotMessages.html(
                        '<div class="chatbot-message chatbot-message-bot">' +
                        'Halo 👋<br>Saya Asisten Foreneco.<br><br>Bagaimana saya bisa membantu Anda? 😊' +
                        '</div>'
                    );
                    chatbotEmailForm.hide();
                    chatbotForm.show();
                    chatbotEmailInput.val('');
                } else {
                    alert(response.message || 'Gagal mengirim email.');
                }
            },
            error: function (xhr) {
                let msg = 'Email terkirim.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                alert(msg);
            },
            complete: function() {
                chatbotSendEmail.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Kirim');
            }
        });
    });

    $('#chatbot-minimize').on('click', function () {

        chatbotWindow.addClass('d-none');
        chatbotButton.removeClass('d-none');

    });


    /*
     * Close chatbot.
     */
    $('#chatbot-close').on('click', function () {

        chatbotWindow.addClass('d-none');
        chatbotButton.removeClass('d-none');
        $('.chatbot-actions').hide();

    });

    function loadSuggestions() {
        if (chatbotSuggestions.data('loaded')) {
            return;
        }

        $.ajax({
            url: "<?= site_url('chatbot/suggestions'); ?>",
            type: 'GET',
            dataType: 'json',
            data: { limit: suggestionLimit },
            success: function (response) {
                if (!response.success || !Array.isArray(response.data) || !response.data.length) {
                    chatbotSuggestions.hide();
                    return;
                }

                response.data.forEach(function (item) {
                    const button = $('<button>')
                        .addClass('chatbot-suggestion-btn')
                        .attr({
                            type: 'button',
                            title: item.question || '',
                            'aria-label': 'Pilih pertanyaan: ' + (item.question || '')
                        })
                        .text(item.question || 'Pertanyaan umum');

                    button.on('click', function () {
                        sendQuestion(item.question || '');
                    });

                    chatbotSuggestions.append(button);
                    chatbotSuggestions.append($('<br>'));
                });

                chatbotSuggestions.data('loaded', true);
                chatbotSuggestions.show();
            },
            error: function () {
                chatbotSuggestions.hide();
            }
        });
    }

    /*
     * Submit question.
     */
    chatbotForm.on('submit', function (e) {

        e.preventDefault();
        sendQuestion(chatbotInput.val());

    });

    function sendQuestion(question) {
        const trimmedQuestion = (question || '').trim();

        if (!trimmedQuestion) {
            return;
        }

        appendMessage(trimmedQuestion, 'user');
        chatbotInput.val('');
        setLoading(true);

        const typing = appendTyping();

        $.ajax({
            url: "<?= site_url('chatbot/ask'); ?>",
            type: 'POST',
            dataType: 'json',
            data: {
                question: trimmedQuestion
            },
            success: function (response) {

                typing.remove();

                if (!response.success) {
                    appendMessage(
                        response.message || 'Terjadi kesalahan.',
                        'bot'
                    );
                    return;
                }

                if (response.found && response.data) {
                    appendMessage(
                        response.data.answer,
                        'bot'
                    );
                } else {
                    appendMessage(
                        response.message,
                        'bot'
                    );
                }
            },
            error: function (xhr) {
                typing.remove();

                let message =
                    'Maaf, terjadi kesalahan ketika memproses pertanyaan Anda.';

                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {
                    message = xhr.responseJSON.message;
                }

                appendMessage(message, 'bot');
            },
            complete: function () {
                setLoading(false);
                chatbotInput.focus();
            }
        });
    }

    /*
     * Append chat message.
     */
    function appendMessage(message, type) {

        const messageClass =
            type === 'user'
                ? 'chatbot-message-user'
                : 'chatbot-message-bot';

        const safeMessage = escapeHtml(message)
            .replace(/\n/g, '<br>');

        const element = $('<div>')
            .addClass('chatbot-message')
            .addClass(messageClass)
            .html(safeMessage);

        chatbotMessages.append(element);
        scrollToBottom();

        // Reset idle timer
        resetIdleTimer();
    }

    /*
     * Typing indicator.
     */
    function appendTyping() {

        const element = $('<div>')
            .addClass('chatbot-message chatbot-message-bot chatbot-typing')
            .text('Sedang mencari jawaban...');

        chatbotMessages.append(element);
        scrollToBottom();

        return element;
    }

    /*
     * Loading state.
     */
    function setLoading(loading) {

        chatbotInput.prop('disabled', loading);
        chatbotSend.prop('disabled', loading);
        chatbotSuggestions.find('button').prop('disabled', loading);
    }

    /*
     * Scroll chat to bottom.
     */
    function scrollToBottom() {

        chatbotMessages.scrollTop(
            chatbotMessages[0].scrollHeight
        );
    }

    /*
     * Escape HTML.
     */
    function escapeHtml(text) {

        return $('<div>')
            .text(text)
            .html();

    }

    /**
     * Switch widget to guest chat mode
     */
    let guestChatPolling = null;
    let guestChatLastMessageCount = 0;
    let guestIdleTimer = null;
    let guestLastActivity = null;

    function switchToGuestChatMode(chatId) {
        // Hide form, clear ALL messages including initial greet
        chatbotForm.hide();
        chatbotMessages.empty();
        chatbotSuggestions.empty();

        // Build fresh chat interface - hanya status connected
        const chatHtml = `
            <div class="chatbot-message chatbot-message-bot">
                <i class="fas fa-check-circle" style="color: green;"></i> Chat terhubung dengan admin
            </div>
            <div id="guest-chat-messages" style="min-height: 100px; margin: 10px 0;"></div>
        `;
        chatbotMessages.html(chatHtml);

        // Replace input area with chat input
        chatbotEmailForm.hide();
        chatbotForm.show();
        chatbotInput.attr('placeholder', 'Ketik pesan ke admin...').val('');
        chatbotInput.attr('id', 'guest-chat-input');
        chatbotInput.focus();

        // Start polling
        guestChatLastMessageCount = 0;
        guestLastActivity = Date.now();
        loadGuestChatMessages(chatId);
        guestChatPolling = setInterval(() => loadGuestChatMessages(chatId), 3000);

        // Idle timer - tampil "sudah selesai" setelah 1 menit TANPA aktivitas
        startGuestIdleTimer(chatId);

        // Update form submit handler untuk guest chat
        chatbotForm.off('submit').on('submit', function(e) {
            e.preventDefault();
            const message = chatbotInput.val().trim();
            if (!message) {
                console.warn('Pesan tidak boleh kosong');
                return;
            }

            $.ajax({
                url: "<?= site_url('live_chat_api/send_guest_message'); ?>",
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
                        // Clear input - gunakan jquery dan native
                        chatbotInput.val('');
                        document.getElementById('guest-chat-input').value = '';
                        chatbotInput.focus();
                        guestLastActivity = Date.now();
                        resetGuestIdleTimer(chatId);
                        // Message muncul via polling
                    } else {
                        console.error('Error:', response.message);
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                }
            });
        });

        // Track activity
        chatbotInput.on('keypress', function() {
            guestLastActivity = Date.now();
            resetGuestIdleTimer(chatId);
        });

        scrollToBottom();
    }

    function startGuestIdleTimer(chatId) {
        guestIdleTimer = setTimeout(() => {
            showGuestFinishOption(chatId);
        }, 60000); // 1 menit
    }

    function resetGuestIdleTimer(chatId) {
        if (guestIdleTimer) clearTimeout(guestIdleTimer);
        startGuestIdleTimer(chatId);
    }

    function showGuestFinishOption(chatId) {
        const $messagesContainer = $('#guest-chat-messages');
        const optionHtml = `
            <div id="guest-finish-option" style="padding: 10px; background: #d4edda; border-radius: 5px; margin: 10px 0; text-align: center; color: #155724; border: 1px solid #c3e6cb;">
                <i class="fas fa-check"></i> Apakah pertanyaan Anda sudah terjawab?
                <div style="margin-top: 8px;">
                    <button type="button" class="btn btn-sm btn-success" onclick="finishGuestChat(${chatId})" style="margin-right: 5px;">
                        Ya, Selesai
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="continueGuestChat()">
                        Lanjut Chat
                    </button>
                </div>
            </div>
        `;
        
        // Check if option belum ada
        if (!document.getElementById('guest-finish-option')) {
            $messagesContainer.append(optionHtml);
            scrollToBottom();
        }
    }

    function continueGuestChat() {
        const option = document.getElementById('guest-finish-option');
        if (option) option.remove();
        guestLastActivity = Date.now();
        const chatId = <?php echo isset($chat) ? (int)$chat->id : 0; ?>;
        resetGuestIdleTimer(chatId);
    }

    function finishGuestChat(chatId) {
        const option = document.getElementById('guest-finish-option');
        if (option) option.remove();
        
        // Hide input, show finish message
        chatbotForm.hide();
        const $messagesContainer = $('#guest-chat-messages');
        const finishHtml = `
            <div style="padding: 15px; background: #d4edda; border-radius: 5px; margin: 10px 0; text-align: center; color: #155724;">
                <i class="fas fa-check-circle" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                <strong>Terima kasih!</strong><br>
                <small>Arsip chat akan dikirim ke email Anda segera.</small>
            </div>
        `;
        $messagesContainer.append(finishHtml);
        scrollToBottom();
        
        // Auto-send archive ke email
        sendGuestChatArchiveAuto(chatId);
    }

    function sendGuestChatArchiveAuto(chatId) {
        $.ajax({
            url: "<?= site_url('live_chat_api/send_guest_archive'); ?>",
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
                    console.log('Archive sent to email');
                    // Auto-close chat di admin
                    closeGuestChatAuto(chatId);
                }
            },
            error: function(xhr) {
                console.error('Error sending archive:', xhr);
            }
        });
    }

    function closeGuestChatAuto(chatId) {
        $.ajax({
            url: "<?= site_url('admin/live_chat_controller/close_chat/'); ?>" + chatId,
            type: 'GET',
            success: function() {
                console.log('Chat closed');
            },
            error: function(xhr) {
                console.error('Error closing chat:', xhr);
            }
        });
    }

    function loadGuestChatMessages(chatId) {
        $.ajax({
            url: "<?= site_url('live_chat_api/get_guest_chat/'); ?>" + chatId,
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    const chat = response.data;
                    const messages = chat.messages || [];
                    const $messagesContainer = $('#guest-chat-messages');

                    // Check if chat closed
                    if (chat.status === 'closed' && guestChatPolling) {
                        clearInterval(guestChatPolling);
                        guestChatPolling = null;
                        chatbotForm.hide();
                        const statusHtml = `
                            <div style="padding: 10px; background: #fff3cd; border-radius: 5px; margin: 10px 0; text-align: center; color: #856404;">
                                <i class="fas fa-info-circle"></i> Chat telah ditutup oleh admin
                            </div>
                        `;
                        $messagesContainer.append(statusHtml);
                    }

                    // Add new messages
                    if (messages.length > guestChatLastMessageCount) {
                        const newMessages = messages.slice(guestChatLastMessageCount);
                        newMessages.forEach(msg => {
                            const isGuest = msg.sender_type === 'student' && msg.guest_sender;
                            const bubbleClass = isGuest ? 'chatbot-message-user' : 'chatbot-message-bot';
                            const time = new Date(msg.created_at).toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                            
                            const messageHtml = `
                                <div class="chatbot-message ${bubbleClass}" style="margin-bottom: 8px; font-size: 12px;">
                                    <div>${escapeHtml(msg.message)}</div>
                                    <small style="opacity: 0.7; margin-top: 2px; display: block;">${time}</small>
                                </div>
                            `;
                            $messagesContainer.append(messageHtml);
                        });
                        guestChatLastMessageCount = messages.length;
                    }

                    scrollToBottom();
                }
            },
            error: function(xhr) {
                console.error('Error loading messages:', xhr);
            }
        });
    }

});

</script>