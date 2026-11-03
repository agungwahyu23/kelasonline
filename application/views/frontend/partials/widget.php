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
        appendMessage('Baik, terima kasih. Apakah Anda ingin mengirim salinan percakapan ini ke email?', 'bot');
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

});

</script>